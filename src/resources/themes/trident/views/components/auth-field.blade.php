@php($error = $errors->first($name))
<div class="auth-field">
    <div class="auth-label-row">
        <label for="{{ $id }}" class="auth-label">{{ $label }}</label>
        {{ $aside ?? '' }}
    </div>
    <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}"
           {{ $attributes->class(['form-control', 'is-invalid' => $error]) }}
           @if($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
    />
    @if($error)
        <div id="{{ $id }}-error" class="auth-error">{{ $error }}</div>
    @endif
</div>
