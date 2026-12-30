<?php

namespace Automatio\Backpack;

use Automatio\Client;
use Automatio\Desk;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * Research about an entry, with the Automatio agent.
 *
 *     use \Automatio\Backpack\ResearchOperation;
 *
 *     protected function setupResearchOperation()
 *     {
 *         CRUD::setOperationSetting('question', fn ($entry) => "What does {$entry->name} make, and who buys it?");
 *         CRUD::setOperationSetting('saveInto', 'research');
 *     }
 *
 * Settings: `question` (closure or text, filled into the form), `saveInto` (the field that gets the answer,
 * without it there is no save button), `html` (true saves safe HTML and not Markdown).
 */
trait ResearchOperation
{
    protected function setupResearchRoutes($segment, $routeName, $controller): void
    {
        Route::get($segment.'/{id}/research', [
            'as' => $routeName.'.research',
            'uses' => $controller.'@research',
            'operation' => 'research',
        ]);
        Route::post($segment.'/{id}/research', [
            'as' => $routeName.'.researchDesk',
            'uses' => $controller.'@researchDesk',
            'operation' => 'research',
        ]);
    }

    protected function setupResearchDefaults(): void
    {
        CRUD::allowAccess('research');

        CRUD::operation(['list', 'show'], function () {
            CRUD::addButton('line', 'research', 'view', 'automatio-backpack::button', 'end');
        });
    }

    /** The page with the question about the entry. */
    public function research($id)
    {
        $entry = CRUD::getEntryWithLocale($id);
        CRUD::hasAccessOrFail('research', $entry);

        return view('automatio-backpack::research', [
            'crud' => $this->crud,
            'entry' => $entry,
            'title' => __('automatio-backpack::research.title').' '.$this->crud->entity_name,
            'files' => dirname(__DIR__).'/resources/dist/',
            'hasKey' => filled(config('automatio.key')),
            'question' => (string) value(CRUD::getOperationSetting('question'), $entry),
            'saves' => filled(CRUD::getOperationSetting('saveInto')),
        ]);
    }

    /** Answers the panel. The browser asks again every few seconds, no request waits for a task. */
    public function researchDesk(Request $request, $id): JsonResponse
    {
        $entry = CRUD::getEntryWithLocale($id);
        CRUD::hasAccessOrFail('research', $entry);
        if (blank(config('automatio.key'))) {
            return new JsonResponse(['ok' => false, 'again' => false, 'message' => __('automatio-backpack::research.no_key')]);
        }

        $field = CRUD::getOperationSetting('saveInto');
        $asHtml = (bool) CRUD::getOperationSetting('html');
        $save = function (string $title, string $html, string $markdown) use ($entry, $field, $asHtml): array {
            $entry->setAttribute($field, $asHtml ? $html : $markdown);
            $entry->save();

            return [
                'url' => CRUD::hasAccess('update', $entry) ? url($this->crud->route.'/'.$entry->getKey().'/edit') : '',
                'message' => __('automatio-backpack::research.saved'),
            ];
        };
        $desk = new Desk(
            app(Client::class),
            (string) config('app.key'),
            // The entry is part of it, so an answer about one entry is not saved into another one.
            implode('|', [backpack_guard_name(), backpack_auth()->id(), $this->crud->route, $entry->getKey()]),
            filled($field) ? $save : null,
        );

        return new JsonResponse($desk->handle($request->only(['do', 'kind', 'text', 'intent', 'ref'])));
    }
}
