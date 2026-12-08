<span {{ $attributes->merge(array_filter(['style' => $classicStyle()]))->class(['badge rounded-pill', "text-bg-{$variant}" => null === $color, "fs-$fontSize" => $fontSize]) }}>{{ $slot }}</span>
