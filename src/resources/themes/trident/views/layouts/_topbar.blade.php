<header class="page-header-titlebar">
    @php($activeApp ??= helper('apps')->active())
    <h2 class="page-header-app-title">{{ $activeApp?->title }}</h2>
    <div class="page-header-search">
        @include('trident::layouts._search')
    </div>
    @if ($appshell->quick_links['enabled'])
        <div class="page-header-tools">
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
        </div>
    @endif
</header>
