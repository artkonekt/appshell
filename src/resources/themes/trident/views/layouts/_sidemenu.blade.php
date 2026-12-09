@php($activeApp ??= helper('apps')->active())
{{-- Every app's menu is rendered as a panel; only the active app's one is visible by default.
     Hovering (or tapping) an app in the apps bar previews its panel, see trident.js --}}
<nav id="sidebar-menu" data-active-app="{{ $activeApp?->name }}">
    @unless(Auth::guest())
        @foreach(helper('apps')->available() as $app)
            <div class="sidebar-menu-panel" id="sidebar-menu-panel-{{ $app->name }}" data-app="{{ $app->name }}"
                 @if($app->name !== $activeApp?->name) hidden @endif>
                {{-- Only visible when the sidebar is an off-canvas drawer (narrow screens) --}}
                <div class="sidebar-menu-header">
                    <h3 class="sidebar-menu-app-title">{{ $app->title }}</h3>
                    <button type="button" class="page-header-tool" data-trident-dismiss="sidebar" aria-label="{{ __('Close menu') }}" title="{{ __('Close') }}">
                        {!! icon('cross') !!}
                    </button>
                </div>
                <nav class="sidebar-menu" aria-label="{{ $app->title }}">
                    <div class="sidebar-menu-item sidebar-menu-group">
                        @include('trident::layouts._sidemenu_items', ['app' => $app])
                    </div>
                </nav>
            </div>
        @endforeach
    @endunless
</nav>
