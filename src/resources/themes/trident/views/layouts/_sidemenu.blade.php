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
        {{-- Wide screens only: hides the menu column, it then opens when hovering the apps, like on tablets (see trident.js) --}}
        <div class="sidebar-menu-footer">
            <button type="button" class="page-header-tool sidebar-collapse-toggle sidebar-collapse-hide"
                    data-trident-toggle="sidebar-collapse" data-url="{{ route('appshell.preferences.sidebar') }}"
                    aria-label="{{ __('Hide sidebar') }}" title="{{ __('Hide sidebar') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M9 3v18"/><path d="m16 15-3-3 3-3"/></svg>
            </button>
            <button type="button" class="page-header-tool sidebar-collapse-toggle sidebar-collapse-show"
                    data-trident-toggle="sidebar-collapse" data-url="{{ route('appshell.preferences.sidebar') }}"
                    aria-label="{{ __('Keep sidebar open') }}" title="{{ __('Keep sidebar open') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M9 3v18"/><path d="m14 9 3 3-3 3"/></svg>
            </button>
        </div>
    @endunless
</nav>
