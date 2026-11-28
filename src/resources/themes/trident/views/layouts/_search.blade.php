@php
    $searchEnabled = $appshell->isSearchEnabled();
    $searchMethod = $searchEnabled ? strtoupper(Route::getRoutes()->getByName($appshell->routes['search'])?->methods[0] ?? 'POST') : 'GET';
@endphp
<form class="page-search" role="search"
      @if($searchEnabled) action="{{ route($appshell->routes['search']) }}" @endif
      method="{{ $searchMethod }}"
      @unless($searchEnabled) onsubmit="return false;" @endunless
>
    @if('GET' !== $searchMethod)
        @csrf
    @endif
    <span class="page-search-icon">{!! icon('search') !!}</span>
    <input name="q" type="search" class="form-control page-search-input"
           value="{{ request('q') }}"
           placeholder="{{ __('Search') }}" aria-label="{{ __('Search') }}"
           @unless($searchEnabled) disabled @endunless>
</form>
