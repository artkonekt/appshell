{{-- A select of the theme's color schemes, that shows each color scheme's swatch next to its name --}}
@php($colorSchemes = $theme->colorSchemes())
@php($selectedColorScheme = $colorSchemes[(string) $value] ?? $theme->defaultColorScheme())
@php($fieldId = 'color-scheme-select-' . md5($name))
<label class="form-label" id="{{ $fieldId }}-label">{{ $label }}</label>
<div class="mb-3">
    <div class="dropdown color-scheme-select" data-trident-color-scheme-select>
        <input type="hidden" name="{{ $name }}" value="{{ $selectedColorScheme->id() }}">
        <button type="button" class="form-select color-scheme-select-toggle @if ($errors->has($name)) is-invalid @endif" data-bs-toggle="dropdown"
                aria-haspopup="listbox" aria-expanded="false" aria-labelledby="{{ $fieldId }}-label {{ $fieldId }}-value" id="{{ $fieldId }}">
            <span data-trident-color-scheme-selected id="{{ $fieldId }}-value">
                @include('trident::layouts._color_scheme_swatch', ['colorScheme' => $selectedColorScheme])
                <span>{{ $selectedColorScheme->name() }}</span>
            </span>
        </button>
        <ul class="dropdown-menu" role="listbox" aria-labelledby="{{ $fieldId }}-label">
            @foreach($colorSchemes as $colorScheme)
                <li>
                    <button type="button" class="dropdown-item" role="option" data-trident-color-scheme-option="{{ $colorScheme->id() }}"
                            aria-selected="{{ $colorScheme->id() === $selectedColorScheme->id() ? 'true' : 'false' }}">
                        @include('trident::layouts._color_scheme_swatch')
                        <span>{{ $colorScheme->name() }}</span>
                    </button>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="invalid-feedback @if ($errors->has($name)) d-block @endif">{{ $errors->first($name) }}</div>
</div>
