@extends(backpack_view('blank'))

@php
    $breadcrumbs = [
        trans('backpack::crud.admin') => url(config('backpack.base.route_prefix'), 'dashboard'),
        $crud->entity_name_plural => url($crud->route),
        __('automatio-backpack::research.title') => false,
    ];
@endphp

@section('header')
    <div class="container-fluid d-flex justify-content-between my-3">
        <section class="header-operation animated fadeIn d-flex mb-2 align-items-baseline d-print-none" bp-section="page-header">
            <h1 class="text-capitalize mb-0" bp-section="page-heading">{!! $crud->getHeading() ?? $crud->entity_name_plural !!}</h1>
            <p class="ms-2 ml-2 mb-0" bp-section="page-subheading">{{ __('automatio-backpack::research.title') }}</p>
            @if ($crud->hasAccess('list'))
                <p class="ms-2 ml-2 mb-0" bp-section="page-subheading-back-button">
                    <small><a href="{{ url($crud->route) }}" class="font-sm"><i class="la la-angle-double-left"></i> {{ trans('backpack::crud.back_to_all') }} <span>{{ $crud->entity_name_plural }}</span></a></small>
                </p>
            @endif
        </section>
    </div>
@endsection

@section('content')
    <div class="row" bp-section="crud-operation-research">
        <div class="col-md-10">
            <div class="card">
                <div class="card-body automatio-research">
                    @if ($hasKey)
                        <p>{{ __('automatio-backpack::research.intro') }}</p>
                        <div
                            data-automatio-desk
                            data-url="{{ url($crud->route.'/'.$entry->getKey().'/research') }}"
                            data-headers="{{ json_encode(['X-CSRF-TOKEN' => csrf_token()]) }}"
                            data-labels="{{ json_encode(__('automatio-backpack::research.panel')) }}"
                            data-question="{{ $question }}"
                            @if ($saves) data-draft="1" @endif
                        ></div>
                        <p class="text-muted small mt-3 mb-0">{{ __('automatio-backpack::research.sent') }}</p>
                    @else
                        <p class="mb-0">{{ __('automatio-backpack::research.no_key') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('after_styles')
    <style>{!! file_get_contents($files.'desk.css') !!}</style>
    <style>{!! file_get_contents($files.'theme.css') !!}</style>
@endsection

@section('after_scripts')
    <script>{!! file_get_contents($files.'desk.js') !!}</script>
    <script>
        window.AutomatioDesk.all();
        document.querySelectorAll('[data-automatio-desk][data-question]').forEach(function (root) {
            var box = root.querySelector('textarea');
            if (box && !box.value) box.value = root.dataset.question;
        });
    </script>
@endsection
