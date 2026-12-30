@if ($crud->hasAccess('research', $entry))
    <a href="{{ url($crud->route.'/'.$entry->getKey().'/research') }}" bp-button="research" class="btn btn-sm btn-link">
        <i class="la la-search"></i> <span>{{ __('automatio-backpack::research.title') }}</span>
    </a>
@endif
