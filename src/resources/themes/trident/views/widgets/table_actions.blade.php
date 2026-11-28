@php
    $canEdit = isset($actions['edit']) && \Illuminate\Support\Facades\Gate::allows($actions['edit']['can']);
    $canDelete = isset($actions['delete']) && \Illuminate\Support\Facades\Gate::allows($actions['delete']['can']);
@endphp
@if($canEdit || $canDelete)
<div class="dropdown d-inline-block table-actions">
    <button type="button" class="btn btn-sm btn-outline-secondary table-actions-toggle"
            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="{{ __('Actions') }}">...</button>

    <div class="dropdown-menu dropdown-menu-end">
        @if($canEdit)
            <a href="{{ route($actions['edit']['route'], $actions['edit']['route_parameters'] ?? $model) }}" class="dropdown-item">
                {!! icon('edit') !!} {{ __('Edit') }}
            </a>
        @endif

        @if($canDelete)
            {!! Form::open(['route' => [$actions['delete']['route'], $actions['delete']['route_parameters'] ?? $model],
                            'method' => 'DELETE',
                            'data-confirmation-text' => $actions['delete']['confirmation_text'],
                            ])
            !!}
            <button type="submit" class="dropdown-item text-danger">
                {!! icon('delete') !!} {{ __('Delete') }}
            </button>
            {!! Form::close() !!}
        @endif
    </div>
</div>
@endif
