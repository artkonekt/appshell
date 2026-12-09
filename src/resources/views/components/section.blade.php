{{-- The default theme has no bare sections, so they're rendered as cards --}}
<{{$tag}} {{ $attributes->class(['card', 'mb-4']) }}>
    @if(isset($title) || isset($actions))
        <div class="card-header my-1">
            <h5 class="card-title pb-1" @isset($title){{ $title->attributes }}@endisset>{{ $title ?? '' }}</h5>
            @isset($actions)
                <div class="card-actionbar" {{ $actions->attributes }}>
                    {!! $actions !!}
                </div>
            @endisset
        </div>
    @endif
    <div class="card-body">
        {{ $slot }}
    </div>
</{{$tag}}>
