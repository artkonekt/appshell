<div {{ $attributes->class(['auth-panel']) }}>
    <div class="auth-panel-header">
        <h2 class="auth-panel-title">{{ $title }}</h2>
        @if($subtitle)
            <p class="auth-panel-subtitle">{{ $subtitle }}</p>
        @endif
    </div>

    {{ $slot }}
</div>
