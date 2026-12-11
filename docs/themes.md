# Themes

A theme gives the admin UI its layouts, components, widget views and styles.
AppShell comes with two themes:

| Theme    | ID         | Notes                                              |
|:---------|:-----------|:---------------------------------------------------|
| AppShell | `appshell` | The theme of AppShell 4, the default in the config |
| Trident  | `trident`  | The new theme of AppShell 5                        |

The active theme is the `appshell.ui.theme` setting. It can be changed on the settings page
(General Settings › Application › UI Theme), and its default comes from the config:

```php
// config/concord.php
return [
    'modules' => [
        Konekt\AppShell\Providers\ModuleServiceProvider::class => [
            'ui' => [
                'theme' => 'trident',
            ],
        ]
    ]
];
```

In the code, the `theme()` helper returns the active theme.

## Color Schemes

> Added in v5.0

A theme has one or more color schemes. Switching the color scheme changes only the colors:
the layouts, components and widgets stay the same.

| Theme    | Color Schemes                                                                                                                                           |
|:---------|:--------------------------------------------------------------------------------------------------------------------------------------------------------|
| Trident  | `zinc` (Zinc, the default), `slate-blue` (Slate blue: the colors of the AppShell 4 theme), `sky` (Sky: Radix Colors slate with the Tailwind sky accent) |
| AppShell | `appshell`                                                                                                                                              |

The color scheme is a per-user preference (`appshell.ui.color_scheme`). Users can pick theirs on
their preferences page, under General Settings › Appearance › Color Scheme. The field is only shown
when the active theme has more than one color scheme.

The Trident theme also shows the color schemes as dots in the account menu (of the apps bar).
Clicking a dot switches the page to that color scheme right away, and saves it as the user's
preference in the background (`PUT <appshell prefix>/preferences/color-scheme`, route `appshell.preferences.color_scheme`).
The menu stays open, so that the color schemes can be tried one after the other.
The current color scheme's dot has a ring in the success color.

### Swatches

Each color scheme has a swatch: two colors that represent it in the color scheme pickers, shown as a
dot split diagonally. It defaults to the light (or, with a dark chrome, the dark) and the primary color,
and can be set with the `swatch` argument:

```php
new ColorScheme('slate-blue', 'Slate blue', [/* ... */], darkChrome: true, swatch: ['#0E1C2C', '#29C79C']);

$colorScheme->swatch(); // ['#0e1c2c', '#29c79c']
```

On the preferences page, a theme can show the color schemes with a dedicated widget:
if the theme has a `widgets.form.color_scheme` view (like Trident has), it is used instead of the
plain `select` widget.

Users who haven't picked one, and guests (eg. on the login page), get the theme's default color
scheme. If the preference holds an id that the theme doesn't have (eg. after switching to another
theme), the default color scheme is used too.

### Changing The Default Color Scheme

The first color scheme of a theme is its default. To change it, call `setDefaultColorScheme()` on
the theme class, typically in the `register()` or `boot()` method of a service provider:

```php
use Konekt\AppShell\Theme\TridentTheme;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        TridentTheme::setDefaultColorScheme('slate-blue');
    }
}
```

The default is also what users get who haven't picked a color scheme.
If the theme has no color scheme with the given id, a `LogicException` is thrown
the first time the default is needed. Passing `null` restores the first color scheme as the default.

### Logos On Dark Backgrounds

Some color schemes have a dark chrome: a dark apps bar, menu and background for the public pages
(eg. Trident's Slate blue color scheme). These color schemes use the
`logo_uri_on_dark` logo, when it is set; the others use `logo_uri`.
See [Logo](configuration.md#logo) in the configuration.

### The Current Color Scheme In The Code

```php
$colorScheme = theme()->colorScheme(); // the current user's color scheme
$colorScheme->id(); // eg. 'slate-blue'
$colorScheme->name(); // eg. 'Slate blue'
$colorScheme->hasDarkChrome(); // true
$colorScheme->swatch(); // ['#0e1c2c', '#29c79c']
$colorScheme->themeColorToHex(ThemeColor::PRIMARY); // '#385170'

theme()->colorSchemes(); // all the color schemes of the theme, keyed by their id
theme()->defaultColorScheme();
```

The `theme_color()` helper, and the theme's `themeColorToHex()` and `hexToThemeColor()` methods
use the current color scheme, so a `theme_color('primary')` in a view follows the user's choice.

`withColorScheme()` returns a copy of the theme that uses the given color scheme,
regardless of the user's preference. The theme itself isn't changed:

```php
theme()->withColorScheme('slate-blue')->themeColorToHex('primary'); // '#385170'
```

To preview the color schemes, open the theme tester (only available in the `local` environment)
at `/_appshell/theme/`, and add `?scheme=<id>` to its URLs.

## Trident Colors In CSS

Every color of the Trident theme comes from a CSS custom property, named `--tr-<token>`,
eg. `--tr-primary`, `--tr-frame-bg`. A color scheme gives a value to each token.

The compiled CSS holds all the color schemes: the default one is on `:root`, the others are
on `:root[data-trident-scheme="<id>"]`. The Trident layouts set the `data-trident-scheme` attribute
of the `<html>` element to the id of the current color scheme.

### Using The Colors In Your Own Sass

The Trident Sass variables (`$color-primary`, `$color-border`, etc.) hold `var(--tr-...)` values.
Thanks to that, your own styles follow the color scheme too, but these variables can't be passed to
the Sass color functions (`color.change()`, `color.mix()`, `rgba()`, etc.), since Sass doesn't know
their value. Use these functions instead, which are resolved by the browser:

| Function                                    | Example                                   | Instead Of                                  |
|:--------------------------------------------|:------------------------------------------|:--------------------------------------------|
| `tr-alpha($color, $alpha)`                  | `tr-alpha($color-info, .08)`              | `color.change($color-info, $alpha: .08)`    |
| `tr-mix($color1, $color2, $weight: 50%)`    | `tr-mix($color-info, $color-surface, 3%)` | `color.mix($color-info, $color-surface, 3%)` |

A few derived colors are computed by the color schemes, since the browser can't change the
lightness of a custom property:

- `--tr-faint-text` (`$color-faint-text`): a lighter version of the secondary text color,
- `--tr-<color>-strong`: a darker version of the `primary`, `secondary-text`, `info`, `success`,
  `warning` and `danger` colors, eg. for text on a tinted background,
- `--tr-rail-bg`: the background of the page rail.

To use the variables and the functions in a stylesheet of your app, import them in this order:

```sass
@import "@vendor/konekt/appshell/src/resources/themes/trident/sass/functions"
@import "@vendor/konekt/appshell/src/resources/themes/trident/sass/variables"

.my-box
  border: 1px solid $color-border
  background-color: tr-alpha($color-success, .2)
  color: var(--tr-success-strong)
```

> The `@vendor` alias points to the `vendor/` folder of the app; set it up in your build tool.

The palette of the default color scheme (`$navy-deep`, `$amethyst`, etc.) is in `schemes/_zinc.sass`.
Its colors don't change with the color scheme, so only use them for colors that shouldn't change
either.

## Adding A Color Scheme To Trident

A color scheme has two parts with the same id:

1. a `ColorScheme` object in the theme class: it makes the color scheme available in the
   preferences, and gives the hex colors to `theme_color()` (eg. for charts),
2. a Sass map with the values of the CSS tokens.

### 1. The Theme Class

Extend the Trident theme, add your color scheme to the ones it defines, and register your class
instead of the stock one:

```php
use Konekt\AppShell\Theme\ColorScheme;
use Konekt\AppShell\Theme\ThemeColor;
use Konekt\AppShell\Theme\TridentTheme;

class MyTridentTheme extends TridentTheme
{
    protected function defineColorSchemes(): array
    {
        return [
            ...parent::defineColorSchemes(),
            new ColorScheme('forest', 'Forest', [
                ThemeColor::PRIMARY => '#1F4D3A',
                ThemeColor::SECONDARY => '#E1E3E3',
                ThemeColor::INFO => '#4A9DBE',
                ThemeColor::SUCCESS => '#29C79C',
                ThemeColor::WARNING => '#E8CC67',
                ThemeColor::DANGER => '#F2504A',
                ThemeColor::TEXT => '#303335',
                ThemeColor::DARK => '#0E1C2C',
                ThemeColor::LIGHT => '#F1F3F3',
                ThemeColor::MUTED => '#ACC0C3',
                ColorScheme::NONE_COLOR_KEY => '#444444',
            ], darkChrome: true),
        ];
    }
}
```

```php
// In a service provider's register() method
\Konekt\AppShell\Themes::override(\Konekt\AppShell\Theme\TridentTheme::ID, MyTridentTheme::class);
```

The hex values should be the same as the ones in the Sass map below.
Set `darkChrome` to `true` if the apps bar and the menu are dark, so that the color scheme
uses the logo made for dark backgrounds.

The subclass shares the default color scheme with `TridentTheme`, so either
`MyTridentTheme::setDefaultColorScheme('forest')` or `TridentTheme::setDefaultColorScheme('forest')`
makes it the default.

### 2. The CSS

The color scheme must give a value to every token. The easiest is to start from an existing color
scheme (`$color-scheme-zinc` or `$color-scheme-slate-blue`) and change the tokens you need.
Put it in a Sass file that is built along with the Trident stylesheet:

```sass
@use "sass:map"
@import "@vendor/konekt/appshell/src/resources/themes/trident/sass/color-schemes"
@import "@vendor/konekt/appshell/src/resources/themes/trident/sass/schemes/slate-blue"

$color-scheme-forest: map.merge($color-scheme-slate-blue, (
  primary: #1F4D3A,
  link: #1F4D3A,
  frame-bg: #17332A,
  workarea-border: #17332A,
  appbar-bg: #0F2119,
  appbar-selected-bg: #17332A,
  appbar-separator: #1F4D3A,
))

:root[data-trident-scheme="forest"]
  +color-scheme($color-scheme-forest)
```

The `color-scheme` mixin writes the custom properties and the derived colors. It stops the build with
an error if a token is missing, or if the map has a key that isn't a token.

The `-strong` colors (darker versions of `primary`, `secondary-text`, `info`, `success`, `warning` and `danger`,
for text on light backgrounds) are computed by default. A color scheme can give them with the optional
`primary-strong`, `secondary-text-strong`, etc. tokens (eg. the Sky color scheme uses step 11 of the Radix scales and Tailwind sky-800).

### The Tokens

| Group           | Tokens                                                                                                                                                                                                                                 |
|:----------------|:---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| Semantic colors | `primary`, `secondary`, `secondary-text`, `info`, `success`, `warning`, `danger`, `light`, `light-text`, `dark`                                                                                                                        |
| Text on fills   | `on-primary`, `on-secondary`, `on-info`, `on-success`, `on-warning`, `on-danger`, `on-dark`: the text color on buttons, badges, etc. of that color                                                                                    |
| Base            | `text`, `text-lighter`, `muted-text`, `link`, `border`, `surface` (cards, inputs), `surface-tinted`, `shadow`                                                                                                                          |
| Frame           | `frame-bg`, `frame-fg` (the titlebar, the menu column and the public pages' background), `frame-tool`, `frame-tool-hover`, `frame-tool-hover-bg`, `menu-link`, `menu-link-hover-bg`, `menu-link-active`, `menu-link-active-bg`, `menu-link-active-indicator`, `workarea-border`, `drawer-backdrop` |
| Apps bar        | `appbar-bg`, `appbar-fg`, `appbar-fg-hover`, `appbar-fg-muted`, `appbar-selected-fg`, `appbar-selected-bg`, `appbar-selected-indicator`, `appbar-separator`, `appbar-ring`                                                             |

The token lists are in `src/resources/themes/trident/sass/_color-schemes.sass`.

## Custom Themes

A theme is a class that implements the `Konekt\AppShell\Contracts\Theme` interface,
and is registered with the `Themes` registry:

```php
\Konekt\AppShell\Themes::add('my_theme', MyTheme::class);
```

The `Konekt\AppShell\Theme\IsGenericTheme` trait implements most of the interface.
The theme class that uses it defines its color schemes in the `defineColorSchemes()` method;
it must return at least one, and the first one is the default:

```php
use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Theme\ColorScheme;
use Konekt\AppShell\Theme\IsGenericTheme;
use Konekt\AppShell\Theme\ThemeColor;

class MyTheme implements Theme
{
    use IsGenericTheme;

    private static string $name = 'My Theme';

    private static string $viewNamespace = 'my-theme';

    private array $layouts = [
        'private' => 'my-theme::layouts.private',
        'public' => 'my-theme::layouts.public',
        'print' => 'my-theme::layouts.print',
    ];

    protected function defineColorSchemes(): array
    {
        return [
            new ColorScheme('default', 'Default', [
                ThemeColor::PRIMARY => '#123456',
                // ... the other theme colors
            ]),
        ];
    }
}
```

Each theme class that uses the trait has its own default color scheme:
`MyTheme::setDefaultColorScheme('...')` doesn't change the default of the other themes.

---

**Next**: [Icon Themes &raquo;](icon-themes.md)
