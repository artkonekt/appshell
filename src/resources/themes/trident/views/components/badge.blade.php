@if($classic)
<span {{ $attributes->merge(array_filter(['style' => $classicStyle()]))->class(["badge badge-{$variant} rounded-pill", "fs-$fontSize" => $fontSize]) }}>{{ $slot }}</span>
@else
<span {{ $attributes->class(['label-chip', "fs-$fontSize" => $fontSize]) }}><i class="label-chip-dot" style="background-color: {{ $hexColor() }}"></i>{{ $slot }}</span>
@endif
