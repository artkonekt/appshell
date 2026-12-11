<div class="col-md-8 col-lg-6 col-xl-5">
    <x-appshell::card class="auth-panel">
        <h2 class="text-center">{{ $title }}</h2>
        @if($subtitle)
            <p class="text-center text-muted">{{ $subtitle }}</p>
        @endif
        <hr>

        {{ $slot }}
    </x-appshell::card>
</div>
