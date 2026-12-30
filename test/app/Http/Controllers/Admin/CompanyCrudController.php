<?php

namespace App\Http\Controllers\Admin;

use App\Models\Company;
use Automatio\Backpack\ResearchOperation;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Http\Controllers\Operations;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class CompanyCrudController extends CrudController
{
    use Operations\ListOperation;
    use Operations\ShowOperation;
    use Operations\UpdateOperation;
    use ResearchOperation;

    public function setup(): void
    {
        CRUD::setModel(Company::class);
        CRUD::setRoute(config('backpack.base.route_prefix').'/company');
        CRUD::setEntityNameStrings('company', 'companies');
        CRUD::setAccessCondition('research', fn (): bool => backpack_user()->email === 'editor@example.org');
    }

    protected function setupListOperation(): void
    {
        CRUD::column('name');
    }

    protected function setupUpdateOperation(): void
    {
        CRUD::field('name');
        CRUD::field('research')->type('textarea');
    }

    protected function setupResearchOperation(): void
    {
        CRUD::setOperationSetting('question', fn (Company $entry): string => "What does {$entry->name} make, and who buys it?");
        CRUD::setOperationSetting('saveInto', 'research');
    }
}
