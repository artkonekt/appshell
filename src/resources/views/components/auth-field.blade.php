@php($error = $errors->first($name))
<div class="mb-3">
    <div class="d-flex justify-content-between align-items-baseline">
        <label for="{{ $id }}" class="form-label">{{ $label }}</label>
        {{ $aside ?? '' }}
    </div>
    <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}"
           {{ $attributes->class(['form-control', 'is-invalid' => $error]) }}
           @if($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
    />
    @if($error)
        <div id="{{ $id }}-error" class="invalid-feedback">{{ $error }}</div>
    @endif
</div>
