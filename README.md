# Automatio for Backpack

A research operation for [Backpack for Laravel](https://backpackforlaravel.com). It adds a "Research" button to every entry of a CRUD. The question is filled in from the entry, the [Automatio](https://automatio.ai) agent searches the web, opens public pages and answers with its sources, and the admin saves the answer into a field of the entry.

The same page writes a draft of a text, checks the statements of a text, and reads one public page.

![The Research button in a list](docs/list.png)

![An answer with its sources](docs/answer.png)

## Install

```bash
composer require automatio/backpack-automatio
```

Make an API key at [automatio.ai/integrations](https://automatio.ai/integrations?tab=api-keys), switch on agent runs for it and give it a credit limit. New accounts start with 1,000 free credits, without a card. Put the key into the environment of your app:

```
AUTOMATIO_API_KEY=...
```

## Use

Add the operation to a CrudController:

```php
use Automatio\Backpack\ResearchOperation;

class CompanyCrudController extends CrudController
{
    use ResearchOperation;

    protected function setupResearchOperation()
    {
        CRUD::setOperationSetting('question', fn ($entry) => "What does {$entry->name} make, and who buys it?");
        CRUD::setOperationSetting('saveInto', 'research');
    }
}
```

| Setting | What it does |
|---|---|
| `question` | A closure or a text. It is filled into the form, and the admin can change it. |
| `saveInto` | The field that gets the answer, as Markdown. Use a `text` column. Without it there is no save button. |
| `html` | `true` saves safe HTML and not Markdown. |

## Who may use it

Each question spends credits of your account. Everybody who can open the CRUD may ask, unless you say otherwise:

```php
CRUD::setAccessCondition('research', fn ($entry) => backpack_user()->can('research'));
// or, for everybody
CRUD::denyAccess('research');
```

An admin can read only the tasks they started, and an answer about one entry cannot be saved into another one. The key stays on the server.

A task takes from ten seconds to several minutes. The browser asks for the result every few seconds, so no request waits and no queue worker is needed.

## Change it

```bash
php artisan vendor:publish --tag=automatio-backpack-views
php artisan vendor:publish --tag=automatio-backpack-translations
```

English and German. Tested in a browser with Backpack 7 on PHP 8.4 and Backpack 6.8 on PHP 8.2, both on Laravel 12.

## What is sent where

Only the text in the form goes to automatio.ai, nothing else from your app. See the [privacy policy](https://automatio.ai/privacy). An AI writes the answers. Check the sources before you use them.

For tasks in the background, for example for every new entry, use [automatio/laravel-automatio](https://github.com/automatio-co/laravel-automatio), which this package builds on.

MIT licence. Questions: support@automatio.ai
