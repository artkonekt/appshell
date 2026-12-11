@php([$swatchFrom, $swatchTo] = $colorScheme->swatch())
<span class="color-scheme-swatch" style="--tr-swatch-from: {{ $swatchFrom }}; --tr-swatch-to: {{ $swatchTo }}" aria-hidden="true"></span>
