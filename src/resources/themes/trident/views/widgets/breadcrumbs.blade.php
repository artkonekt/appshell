@php($breadcrumbParent = collect($breadcrumbs)->slice(0, -1)->reverse()->first(fn ($breadcrumb) => filled($breadcrumb->url)))
<nav aria-label="breadcrumb">
    {{-- On phones only the current page is shown, with a back link to its parent --}}
    @if($breadcrumbParent)
        <a href="{{ $breadcrumbParent->url }}" class="breadcrumb-back"
           aria-label="{{ __('Back to :page', ['page' => $breadcrumbParent->title]) }}" title="{{ $breadcrumbParent->title }}">
            {!! icon('<') !!}
        </a>
    @endif
    <ol class="breadcrumb">
        @forelse ($breadcrumbs as $breadcrumb)
            @if ($breadcrumb->url && !$loop->last)
                <li class="breadcrumb-item"><a href="{{ $breadcrumb->url }}">@isset($breadcrumb->icon){!! icon($breadcrumb->icon) !!}@endisset{{ $breadcrumb->title }}</a></li>
            @else
                <li class="breadcrumb-item active">@isset($breadcrumb->icon){!! icon($breadcrumb->icon) !!}@endisset{{ $breadcrumb->title }}</li>
            @endif
        @empty
            <li class="breadcrumb-item active">&nbsp;</li>
        @endforelse
    </ol>
</nav>
