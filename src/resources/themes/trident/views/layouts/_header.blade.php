<header class="page-header">
    <div class="page-header-titlebar">
        @include('trident::layouts._search')
    </div>

    <div class="page-header-breadcrumbbar">
        @include('trident::layouts._breadcrumbs')
        <div class="page-actionbar">
            @stack('page-actions')
        </div>
    </div>
</header>
