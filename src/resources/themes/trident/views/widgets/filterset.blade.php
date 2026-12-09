{{-- The filters get laid out by the FilterBarLayout: a search field and/or a segmented control in the header,
     and the rest of the filters as chips on a bar below the header (see _filterset.sass & trident.js)
     With the async loader, changing the filters only reloads the filtered list (see FilterSet::useAsyncLoader()) --}}
@php($layout = $filterset->layout())
<div class="filterset" data-filterset @if($filterset->usesAsyncLoader()) data-filterset-async="{{ $filterset->asyncFragment() }}" @endif>
    @if($layout->hasHeaderControls())
        <div class="filterset-controls">
            @if($search = $layout->search())
                @include('trident::widgets.filterset.search', ['control' => $search])
            @endif
            @if($segmented = $layout->segmented())
                @include('trident::widgets.filterset.segmented', ['control' => $segmented])
            @endif
        </div>
    @endif

    @if($layout->hasBar())
        <div class="filterset-bar" role="group" aria-label="{{ __('Filters') }}">
            @foreach($layout->chips() as $chip)
                @include('trident::widgets.filterset.chip', ['control' => $chip])
            @endforeach

            @if($overflown = $layout->overflownChips())
                <div class="dropdown">
                    <button type="button" class="filterset-add" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">+ {{ __('Filter') }}</button>
                    <div class="dropdown-menu">
                        @foreach($overflown as $chip)
                            <button type="button" class="dropdown-item" data-filterset-reveal="{{ $chip->id }}">{{ $chip->label }}</button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($layout->activeCount() > 0)
                <a href="{{ $layout->clearAllUrl() }}" class="filterset-clear-all" data-filterset-apply-now>{{ __('Clear all') }}</a>
            @endif
        </div>
    @endif
</div>
