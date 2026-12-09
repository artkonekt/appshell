<nav class="segmented" aria-label="{{ $control->label }}" data-filterset-segmented="{{ $control->id }}">
    @foreach($control->segments() as $segment)
        @if($segment->isSelected)
            <a href="{{ $segment->url }}" class="segmented-item active" aria-current="true">{{ $segment->label }}</a>
        @else
            <a href="{{ $segment->url }}" class="segmented-item">{{ $segment->label }}</a>
        @endif
    @endforeach
</nav>
