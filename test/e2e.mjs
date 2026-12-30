// Works the operation in a real Backpack admin with a real browser. See .github/workflows/tests.yml.
import assert from "node:assert/strict";
import { chromium } from "playwright";
import { checkDesk } from "../automatio-php/testing/desk-check.mjs";

const base = process.env.SITE ?? "http://127.0.0.1:8080";
const browser = await chromium.launch();
let page;

async function signIn(name) {
  page = await (await browser.newContext({ viewport: { width: 1360, height: 900 } })).newPage();
  page.on("pageerror", (error) => console.log("page error:", error.message.slice(0, 300)));
  await page.goto(`${base}/admin/login`);
  await page.locator('input[name="email"]').fill(`${name}@example.org`);
  await page.locator('input[name="password"]').fill("Test-password-1");
  await page.locator('input[name="password"]').press("Enter");
  await page.waitForURL((url) => !url.href.includes("/login"));
  await page.waitForLoadState("networkidle");
  return page;
}

const list = `${base}/admin/company`;
const post = (who, id, form, headers = {}) => who.request.post(`${list}/${id}/research`, { form, headers: { Accept: "application/json", ...headers } });

try {
  const editor = await signIn("editor");
  await editor.goto(list);
  const button = editor.locator('a[bp-button="research"][href$="/company/1/research"]');
  await button.waitFor({ state: "attached" });
  await editor.waitForTimeout(500);
  await editor.screenshot({ path: "shots/list.png" });
  await editor.goto(await button.getAttribute("href"));
  assert.equal(await editor.locator(".automatio-desk__text").inputValue(), "What does Example Heat Pumps make, and who buys it?");
  await editor.screenshot({ path: "shots/question.png" });
  const saved = await checkDesk(editor, { shot: "shots/answer.png", save: "Save into the entry", open: "Open the entry" });
  assert.match(saved.message, /Saved into the entry/);
  assert.ok(!(await editor.content()).includes("test-key"), "The key is in the page");
  await editor.goto(saved.url);
  assert.match(await editor.locator('textarea[name="research"]').inputValue(), /moves heat instead of making it/);
  await editor.goto(`${list}/2/edit`);
  assert.equal(await editor.locator('textarea[name="research"]').inputValue(), "");

  const token = await editor.locator('meta[name="csrf-token"]').getAttribute("content");
  const form = { do: "read", text: "https://example.com" };
  assert.equal((await post(editor, 1, form)).status(), 419);
  assert.equal((await (await post(editor, 1, form, { "X-CSRF-TOKEN": token })).json()).ok, true);
  // A task about one entry is not saved into another one.
  const asked = await (await post(editor, 1, { do: "ask", kind: "draft", text: "Heat pumps", intent: "a".repeat(32) }, { "X-CSRF-TOKEN": token })).json();
  assert.equal(asked.ok, true);
  assert.equal((await (await post(editor, 2, { do: "look", ref: asked.ref }, { "X-CSRF-TOKEN": token })).json()).ok, false);

  // Somebody without the right: no button, no page, no answer.
  const reader = await signIn("reader");
  await reader.goto(list);
  await reader.locator('a[bp-button="show"]').first().waitFor({ state: "attached" });
  assert.equal(await reader.locator('a[bp-button="research"]').count(), 0);
  assert.equal((await reader.goto(`${list}/1/research`)).status(), 403);
  const other = await reader.locator('meta[name="csrf-token"]').getAttribute("content").catch(() => "");
  assert.equal((await post(reader, 1, form, { "X-CSRF-TOKEN": other ?? "" })).ok(), false);

  const outside = await (await browser.newContext()).newPage();
  assert.equal((await post(outside, 1, form)).ok(), false);
  console.log("The operation works in Backpack.");
} catch (error) {
  await page?.screenshot({ path: "shots/error.png" }).catch(() => {});
  throw error;
} finally {
  await browser.close();
}
