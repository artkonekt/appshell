{{-- The color scheme dots of the account menu: clicking one switches to it and saves it as the user's preference --}}
@php($currentColorScheme = $theme->colorScheme())
<div class="color-scheme-picker" role="group" aria-label="{{ __('Color Scheme') }}"
     data-trident-color-scheme-picker="{{ route('appshell.preferences.color_scheme') }}">
    @foreach($theme->colorSchemes() as $colorScheme)
        <button type="button" class="color-scheme-picker-dot" title="{{ $colorScheme->name() }}" aria-label="{{ $colorScheme->name() }}"
                aria-pressed="{{ $colorScheme->id() === $currentColorScheme->id() ? 'true' : 'false' }}"
                data-trident-color-scheme="{{ $colorScheme->id() }}" data-logo="{{ $appshell->logoUriFor($colorScheme) ?: '/img/trident.svg' }}">
            @include('trident::layouts._color_scheme_swatch')
        </button>
    @endforeach
</div>
