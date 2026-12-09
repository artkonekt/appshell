@extends($theme->layout('private'))

@section('title')Placeholders
@endsection

@section('content')
    <div class="row">
        <div class="col col-md-6">
            <h5>Static</h5>
            <p>
                <x-appshell::placeholder width="6" />
                <x-appshell::placeholder width="7" /><x-appshell::placeholder width="4" />
                <x-appshell::placeholder width="8" />
            </p>

            <h5 class="mt-4">Glow</h5>
            <p class="placeholder-glow">
                <x-appshell::placeholder width="12" />
                <x-appshell::placeholder width="9" />
                <x-appshell::placeholder width="5" />
            </p>

            <h5 class="mt-4">Wave</h5>
            <p class="placeholder-wave">
                <x-appshell::placeholder width="12" />
                <x-appshell::placeholder width="9" />
                <x-appshell::placeholder width="5" />
            </p>
        </div>
        <div class="col col-md-6">
            <h5>Sizes</h5>
            <x-appshell::placeholder width="12" size="lg" />
            <x-appshell::placeholder width="12" />
            <x-appshell::placeholder width="12" size="sm" />
            <x-appshell::placeholder width="12" size="xs" />

            <h5 class="mt-4">Variants</h5>
            @foreach(['primary', 'secondary', 'info', 'success', 'warning', 'danger', 'light', 'dark'] as $variant)
                <x-appshell::placeholder width="12" :variant="$variant" />
            @endforeach

            <h5 class="mt-4">Custom widths</h5>
            <x-appshell::placeholder width="8rem" /><br>
            <x-appshell::placeholder width="40%" /><br>
            <x-appshell::placeholder style="width: 32px; height: 32px; border-radius: 50%" />
        </div>
    </div>

    <h5 class="mt-4">Card</h5>
    <div class="row">
        <div class="col col-md-4">
            <x-appshell::card aria-hidden="true">
                <x-slot:title>
                    <span class="placeholder-glow"><x-appshell::placeholder width="6" /></span>
                </x-slot:title>
                <p class="placeholder-glow">
                    <x-appshell::placeholder width="7" />
                    <x-appshell::placeholder width="4" />
                    <x-appshell::placeholder width="4" />
                    <x-appshell::placeholder width="6" />
                    <x-appshell::placeholder width="8" />
                </p>
                <a class="btn btn-primary disabled placeholder col-6" aria-disabled="true"></a>
            </x-appshell::card>
        </div>
    </div>
@endsection
