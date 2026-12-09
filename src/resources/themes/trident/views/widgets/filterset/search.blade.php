<form class="filterset-search" method="get" action="{{ $control->formAction }}" role="search" data-filterset-form>
    @include('trident::widgets.filterset.hidden_fields')
    <input type="search" name="{{ $control->id }}" value="{{ $control->criteria }}" class="form-control form-control-sm"
           placeholder="{{ $control->placeholder ?: $control->label }}…" aria-label="{{ $control->label }}" autocomplete="off"
           data-filterset-search-field @if($control->isActive) data-active @endif
    >
    <kbd class="filterset-search-hint" aria-hidden="true">/</kbd>
</form>
