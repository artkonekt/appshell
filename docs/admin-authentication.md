# Authentication

AppShell's authentication completely relies on
[Laravel Authentication](https://laravel.com/docs/8.x/authentication).

Thus there's no additional functionality implemented in this module, all the related
[routes, controllers, middleware, etc](https://laravel.com/docs/8.x/authentication#authentication-quickstart)
has to be done by the host application (ie. your app).

AppShell only contains very tiny extensions to the stock Laravel authentication system:

- Additional user table fields
- Automatic login counter
- Auth views with AppShell look&feel

## Additional User Table Fields

The underlying [user module](https://konekt.dev/user) adds the following fields to the
user table:

- `type` - `Konekt\User\Models\UserType`
- `is_active` - bool
- `last_login_at` - datetime
- `login_count` - integer

## Automatic Login Count

Whenever a login event happens in the system, the `UpdateUserLoginData` listener will update the
`last_login_at` and `login_count` fields.

This feature is enabled by default, but can be disabled. If the `konekt.app_shell.disable.login_counter`
configuration value is false, then no counting will happen.

To disable the feature add this to the module config:

**config/concord.php:**
```php
//...
'modules' => [
    Konekt\AppShell\Providers\ModuleServiceProvider::class => [
        'disable' => [
            'login_counter' => true
        ],
    //...
```

> If the [module event listener bindings](https://artkonekt.github.io/concord/#/event-listener-bindings)
> are turned off, login counter will be disabled, independently from the value of
> `disable.login_counter`

## Auth Views With AppShell Look&Feel

When you run `php artisan make:auth` in your application, Laravel will generate login, register and
password reset views in the `resources/views/auth/` folder.

These views have a plain Bootstrap look. AppShell provides the very same forms with AppShell look&feel,
that work with both the default and the Trident theme.

To get these views in your app, use this command:

```bash
php artisan vendor:publish --provider='Konekt\AppShell\Providers\ModuleServiceProvider' --tag=auth-views
```

> The command will not overwrite existing files, unless you pass the *--force* flag to it.

The published views use the route names from the `konekt.app_shell.ui.routes` configuration
(`login`, `register`, `password.request` and `password.email`).

### Auth Components

The auth views, as well as the public invitation pages of AppShell, are built from two components,
that you can use for further public (guest) pages of your app as well:

- `<x-appshell::auth-panel>`: the box of the page with a `title` and an optional `subtitle`,
- `<x-appshell::auth-field>`: a labelled input with its validation error. It takes the `name`, `label`,
  `type` (default: `text`) and `id` (default: the name) attributes, the rest of the attributes
  (`value`, `required`, `autocomplete`, etc.) are passed to the input. The optional `aside` slot gets
  placed next to the label.

```blade
<x-appshell::auth-panel :title="__('Forgot your password?')">
    <form method="POST" action="{{ route('password.email') }}" class="auth-form">
        @csrf
        <x-appshell::auth-field name="email" type="email" :label="__('Email')" :value="old('email')" required />

        <button type="submit" class="btn btn-primary auth-submit">{{ __('Send password reset link') }}</button>
    </form>

    <p class="auth-footer">
        <a href="{{ route('login') }}" class="auth-link">{{ __('Back to login') }}</a>
    </p>
</x-appshell::auth-panel>
```

Both themes have their own version of these components and style the `auth-form`, `auth-submit`,
`auth-remember`, `auth-alert`, `auth-footer` and `auth-link` classes.

---

**Next**: [ACL &raquo;](acl.md)
