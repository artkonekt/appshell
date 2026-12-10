@php($activeApp ??= helper('apps')->active())
@php($searchExpanded = $appshell->isSearchEnabled() && filled(request('q')))
{{-- On narrow screens the search collapses into an icon that opens it over the topbar, see trident.js --}}
<header @class(['page-header-titlebar', 'search-open' => $searchExpanded])>
    <button type="button" class="page-header-tool sidebar-toggle" data-trident-toggle="sidebar"
            aria-controls="sidebar-menu" aria-expanded="false" aria-label="{{ __('Menu') }}" title="{{ __('Menu') }}">
        {!! icon('hamburger') !!}
    </button>
    <h2 class="page-header-app-title">{{ $activeApp?->title }}</h2>
    <div class="page-header-search" id="page-header-search">
        <button type="button" class="page-header-tool page-search-close" data-trident-dismiss="search"
                aria-label="{{ __('Close search') }}" title="{{ __('Close search') }}">
            {!! icon('<') !!}
        </button>
        @include('trident::layouts._search')
    </div>
    @if($appshell->isSearchEnabled())
        <button type="button" class="page-header-tool page-search-toggle" data-trident-toggle="search"
                aria-controls="page-header-search" aria-expanded="{{ $searchExpanded ? 'true' : 'false' }}"
                aria-label="{{ __('Search') }}" title="{{ __('Search') }}">
            {!! icon('search') !!}
        </button>
    @endif
    <div class="page-header-tools">
        {{-- Apps can add their own icons here with @push('topbar-tools'), using the .page-header-tool class --}}
        @stack('topbar-tools')
        @if ($appshell->quick_links['enabled'])
            <div class="dropdown">
                <button class="page-header-tool" data-bs-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false" id="quicklinks" type="button" title="{{ __('Quick links') }}">
                    {!! icon('quick-links') !!}
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="quicklinks">
                    <li><h6 class="dropdown-header">{{ __('Quick links') }}</h6></li>
                    @foreach(helper('quickLinks')->links() as $item)
                        <li><a class="dropdown-item" href="{{ $item['link'] }}">{{ $item['label'] }}</a></li>
                    @endforeach
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('appshell.quicklinks.index') }}">{{ __('Add or remove quick links') }}...</a></li>
                </ul>
            </div>
        @endif
    </div>
</header>
