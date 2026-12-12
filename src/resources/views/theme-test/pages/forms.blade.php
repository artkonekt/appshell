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
        <div class="col col-md-6">
            <x-appshell::card accent="primary">
                <x-slot:title>Switches</x-slot:title>
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="theme-test-switch-on" checked>
                        <label class="form-check-label" for="theme-test-switch-on">Checked switch</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="theme-test-switch-off">
                        <label class="form-check-label" for="theme-test-switch-off">Unchecked switch</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="theme-test-switch-disabled" disabled checked>
                        <label class="form-check-label" for="theme-test-switch-disabled">Disabled switch</label>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check form-switch form-check-inline">
                        <input class="form-check-input" type="checkbox" role="switch" id="theme-test-switch-inline-1" checked>
                        <label class="form-check-label" for="theme-test-switch-inline-1">Inline</label>
                    </div>
                    <div class="form-check form-switch form-check-inline">
                        <input class="form-check-input" type="checkbox" role="switch" id="theme-test-switch-inline-2">
                        <label class="form-check-label" for="theme-test-switch-inline-2">Switches</label>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-form-label col-md-4" for="theme-test-switch-horizontal">Horizontal</label>
                    <div class="col-md-8">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="theme-test-switch-horizontal" checked>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input is-invalid" type="checkbox" role="switch" id="theme-test-switch-invalid">
                        <label class="form-check-label" for="theme-test-switch-invalid">Invalid switch</label>
                    </div>
                    <div class="invalid-feedback d-block">This switch must be turned on.</div>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" checked>
                    Toggle switch
                </label>
            </x-appshell::card>
        </div>
        <div class="col col-md-6">
            <x-appshell::card accent="warning">
                <x-slot:title>Checks and Radios</x-slot:title>
                <label class="form-label">Name</label>
                <div class="mb-3">
                    <input class="form-control" placeholder="The checks below line up with this input">
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="theme-test-check-1" checked>
                        <label class="form-check-label" for="theme-test-check-1">Checked checkbox</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="theme-test-check-2">
                        <label class="form-check-label" for="theme-test-check-2">A checkbox with a long label that wraps to multiple lines, and the lines stay aligned with each other</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="theme-test-check-3" disabled>
                        <label class="form-check-label" for="theme-test-check-3">Disabled checkbox</label>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="theme-test-check-inline-1" checked>
                        <label class="form-check-label" for="theme-test-check-inline-1">Inline</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="theme-test-check-inline-2">
                        <label class="form-check-label" for="theme-test-check-inline-2">Checkboxes</label>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="theme-test-radio" id="theme-test-radio-1" checked>
                        <label class="form-check-label" for="theme-test-radio-1">First radio</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="theme-test-radio" id="theme-test-radio-2">
                        <label class="form-check-label" for="theme-test-radio-2">Second radio</label>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-form-label col-md-4" for="theme-test-priority">Priority</label>
                    <div class="col-md-8">
                        <input class="form-control" type="number" id="theme-test-priority" value="48">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-form-label col-md-4">Type</label>
                    <div class="col-md-8">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="theme-test-type" id="theme-test-type-1">
                            <label class="form-check-label" for="theme-test-type-1">Bug</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="theme-test-type" id="theme-test-type-2" checked>
                            <label class="form-check-label" for="theme-test-type-2">Task</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="theme-test-type" id="theme-test-type-3">
                            <label class="form-check-label" for="theme-test-type-3">Ticket</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <label class="col-form-label col-md-4">Severity</label>
                    <div class="col-md-8">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="theme-test-severity" id="theme-test-severity-1">
                            <label class="form-check-label" for="theme-test-severity-1">Critical</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="theme-test-severity" id="theme-test-severity-2" checked>
                            <label class="form-check-label" for="theme-test-severity-2">Normal</label>
                        </div>
                    </div>
                </div>
            </x-appshell::card>
        </div>
    </div>


@endsection
