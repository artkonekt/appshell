@extends($theme->layout('private'))

@section('title')Forms
@endsection

@section('content')
    <div class="row">
        <div class="col col-md-6">
            <x-appshell::card accent="success">
                <x-slot:title>Simple Form</x-slot:title>
                <label class="form-control-label">Name</label>
                <input class="form-control" value="" placeholder="Enter text here">

                <label class="form-control-label">E-mail</label>
                <input class="form-control" type="email" value="x@y.com" placeholder="Enter email">

                <x-slot:footer>
                    <x-appshell::button variant="primary">Submit</x-appshell::button>
                    <x-appshell::button variant="link">Cancel</x-appshell::button>
                </x-slot:footer>
            </x-appshell::card>
        </div>
        <div class="col col-md-6">
            <x-appshell::card accent="info">
                <x-slot:title>Floating Labels</x-slot:title>
                <div class="mb-3">
                    <x-appshell::floating-label label="Name">
                        <input class="form-control" placeholder="Name">
                    </x-appshell::floating-label>
                </div>
                <div class="mb-3">
                    <x-appshell::floating-label label="E-mail">
                        <input class="form-control form-control-lg" type="email" value="x@y.com" placeholder="E-mail">
                    </x-appshell::floating-label>
                </div>
                <div class="mb-3">
                    <x-appshell::floating-label label="Country">
                        <select class="form-select">
                            <option>Germany</option>
                            <option>Romania</option>
                        </select>
                    </x-appshell::floating-label>
                </div>
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">{!! icon('user') !!}</span>
                        <x-appshell::floating-label label="Full name">
                            <input class="form-control" placeholder="Full name">
                        </x-appshell::floating-label>
                    </div>
                </div>
                <div class="mb-3">
                    <x-appshell::floating-label label="Comments">
                        <textarea class="form-control" placeholder="Comments" style="height: 100px">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</textarea>
                    </x-appshell::floating-label>
                </div>
                <x-appshell::floating-label label="Disabled">
                    <input class="form-control" placeholder="Disabled" disabled>
                </x-appshell::floating-label>
            </x-appshell::card>
        </div>
        <div class="col col-md-6">
            <x-appshell::card accent="danger">
                <x-slot:title>Validation</x-slot:title>
                <label class="form-label">Name</label>
                <div class="mb-3">
                    <input class="form-control is-invalid" placeholder="Enter text here">
                    <div class="invalid-feedback">The name field is required.</div>
                </div>
                <label class="form-label">E-mail</label>
                <div class="mb-3">
                    <input class="form-control is-valid" type="email" value="x@y.com">
                    <div class="valid-feedback">Looks good!</div>
                </div>
                <label class="form-label">Type</label>
                <div class="mb-3">
                    <select class="form-select is-invalid">
                        <option>Choose a type</option>
                    </select>
                    <div class="invalid-feedback">Pick a type.</div>
                </div>
                <div class="mb-3">
                    <div class="input-group has-validation">
                        <span class="input-group-text">{!! icon('user') !!}</span>
                        <x-appshell::floating-label label="Full name" :is-invalid="true">
                            <input class="form-control is-invalid" placeholder="Full name">
                        </x-appshell::floating-label>
                        <div class="invalid-feedback">The full name field is required.</div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check is-invalid">
                        <input class="form-check-input is-invalid" type="checkbox" id="theme-test-terms">
                        <label class="form-check-label" for="theme-test-terms">Accept the terms</label>
                    </div>
                    <div class="invalid-feedback">You must accept the terms.</div>
                </div>
                <form class="was-validated" onsubmit="return false">
                    <label class="form-label">Browser validation</label>
                    <div class="position-relative">
                        <input class="form-control" required placeholder="Required">
                        <div class="invalid-tooltip">Please fill out this field.</div>
                    </div>
                </form>
            </x-appshell::card>
        </div>
    </div>


@endsection
