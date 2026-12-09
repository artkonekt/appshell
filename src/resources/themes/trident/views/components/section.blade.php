<{{$tag}} {{ $attributes->class(['section']) }}>
    @if(isset($title) || isset($actions))
        <header class="section-header">
            <h2 class="section-title" @isset($title){{ $title->attributes }}@endisset>{{ $title ?? '' }}</h2>
            @isset($actions)
                <div class="section-actionbar" {{ $actions->attributes }}>
                    {!! $actions !!}
                </div>
            @endisset
        </header>
    @endif
    {{ $slot }}
</{{$tag}}>
