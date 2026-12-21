# AppShell Changelog

## 5.x - Unreleased
##### 2026-XX-YY

- Dropped PHP 8.3 support
- Added PHP 8.6 support
- Changed the minimum Laravel versions to v12.77 and v13.46, respectively
- Changed the minimum ACL version to v2.4 (brings a significant performance gain)
- Changed the minimum Gears version to v1.16 (performance improvements)
- BC: Added the `setParent()` method to the `Widget` interface
- Removed the default logo (/images/appshell/logo.svg) from the default config
- Added the theme tester route, only available in local env, at `/_appshell/theme/`
- Changed the Customer module requirement to 4.x
- Added the `dismissable` attribute to the Alert component
- Added support for the `onlyIf/onlyIfNot` directives on embedded url definitions on widgets
- Completed the Trident Theme
- Fixed the Trident dropdowns requiring two clicks to open when the Bootstrap JS is also loaded on the page
- Added the `color` (hex) and `classic` attributes to the Badge component
- Added the `classic` option to the Badge widget
- Fixed the cancel button having no effect in Firefox by rendering it as a `<button>` instead of an `<a href="#">`
- Improved view rendering performance by registering the theme view composer as a static closure (the composer object is no longer resolved via the container for every view)
- Improved widget rendering performance by parsing the `$model.*` substitution templates and data paths only once
- Improved the Text, Link, MultiText and Badge widgets' rendering performance by bypassing Blade when the theme uses AppShell's stock widget views (overridden views are still rendered via Blade). The bypass can be turned off with `StockView::disableBladeBypass()`, eg. to see the widget views in the debugbar
- Fixed the Text widget's bold and color classes being appended to the existing classes without a separating space
- Fixed the Text widget's color style accumulating, and the color's implicit wrapper tag leaking into subsequent renders when the same widget instance renders multiple items (eg. table rows)
- Added the `auth-panel` and `auth-field` components, for the public pages like login, password reset and invitations
- Redesigned the public invitation pages with the auth components, so that they look right in the Trident theme as well
- Fixed the script of the invitation page (that removes the autocompletion trap) not being rendered in the Trident theme
- Added the `footer-scripts` stack to the public layout of the default theme
- Added the `PeriodFilter`, that filters to predefined periods (eg. "Last Month", "Last Working Day") and free-form periods like `2025`, `2025-09-2025-11` or `2026-11-15-2026-11-30`
- Added the `PredefinedPeriod` enum and the `PeriodQuery` class (parses, formats and describes free-form periods)
- Added the `DescribesCriteria` interface: filters implementing it get their active criteria displayed as the selected option, even if it's not among their possible values
- Redesigned the publishable auth views (login, register, password request and reset) with the auth components, so that they look right in the Trident theme as well
- Fixed the `text_if_empty` modifier throwing a TypeError on non-string (eg. numeric) values
- Added the Section component (a borderless card alternative) and the page rail, stat strip, segmented control, item list, accent item and date tile styles to the Trident theme
- Added the Placeholder component and the Bootstrap 5.3 compatible placeholder (loading skeleton) styles to the Trident theme
- Added Apps: root menu items with children are apps (opt-out with `data('app', false)`), shown in the Trident app bar; their items make up the sidebar menu. Available via `helper('apps')`
- Added the `icon`, `placement` (`primary`/`secondary`) and `home` menu item data for apps; the Settings app is placed at the bottom of the app bar
- Changed the CRM menu group icon to `users`
- Fixed the menu items not getting activated when running on Laravel Octane (the activation is refreshed when the route gets matched)
- Changed the minimum konekt/menu version to 1.15
- Updated the Tabler icon to v3.56.0 + added display inline-block to it
- Changed the Trident theme's filter set to a filter bar: a search field (text filters) and a segmented control (a single-select filter with a few short options) in the header, the other filters as chips with popovers, applied instantly (other themes are unchanged)
- Added the `FilterBarLayout` class that decides how each filter of a filter set appears on a filter bar
- Added the `HasSegmentedPreference` filter trait with the `displayAsSegmented()` and `neverDisplayAsSegmented()` methods, used by the `HasWidgetType` trait and the `BoolTriState` filter
- Added the async loader to the filter set (`useAsyncLoader()`, Trident theme only): changing the filters reloads only the filtered list fragment of the page, and updates the URL via the history API
- Added the `RespondsWithFilteredList` controller trait, that responds to the async loader's requests with the filtered list fragment (+ optional out-of-band fragments) only
- Added the `filtered-list` component, the fragment + root element of the list that the async loader reloads
- Changed the customer list to use the async loader (with the Trident theme, filtering doesn't reload the entire page)
- Added the `topbar-tools` stack to the Trident theme for pushing app-specific buttons to the top right
- BC: The Trident theme takes its colors from color scheme tokens (`--tr-*` CSS custom properties); its Sass color variables (`$color-primary`, etc.) can no longer be passed to Sass color functions, use `tr-alpha()` and `tr-mix()` instead
- Added color schemes: each theme has one or more (the first one is the default, unless set by eg. `TridentTheme::setDefaultColorScheme('slate-blue')`), and users can pick one in their preferences (`appshell.ui.color_scheme`, shown when the theme has more than one)
- BC: Added the `colorSchemes()`, `defaultColorScheme()`, `colorScheme()` and `withColorScheme()` methods to the `Theme` interface; `themeColorToHex()` and `hexToThemeColor()` use the current color scheme
- BC: Themes using the `IsGenericTheme` trait define their colors with the `defineColorSchemes()` method, instead of the `$themeColors` property
- Added the `data-trident-scheme` attribute to the `<html>` element of the Trident layouts, with the current color scheme's id
- Added the color schemes to the theme tester (`?scheme=<id>` to preview one)
- Added the Slate blue color scheme to the Trident theme: the colors of the AppShell 4 theme (navy apps bar and menu, slate blue primary, green accents)
- Added color scheme tokens for the active menu link and the selected app of the Trident theme (they have no visual effect in the default color scheme)
- Added the dark chrome flag to the color schemes (`ColorScheme::hasDarkChrome()`): the apps bar, the menu and the public pages' background are dark
- Added the `appshell.ui.logo_uri_on_dark` setting (config: `ui.logo_uri_on_dark`), the logo used by the color schemes with dark chrome; `UiConfig::logoUriFor($colorScheme)` returns the logo for a color scheme
- Fixed the Trident public layout's brand name color on a dark frame background
- BC: Added the `swatch()` method to the `ColorScheme` interface: the two colors that represent the color scheme in a picker (defaults to the light/dark and the primary color, can be set via the `swatch` constructor argument)
- Added the color scheme dots to the Trident account menu: clicking one switches to the color scheme right away and saves it as the user's preference, while the menu stays open
- Added the `appshell.preferences.color_scheme` route (`PUT preferences/color-scheme`), that saves the color scheme preference alone and responds with JSON
- Added the color scheme widget to the Trident theme: the preferences page shows the color schemes with their swatches (themes without a `widgets.form.color_scheme` view keep using the select widget)
- Added the collapsible sidebar (Trident) - the state is saved as the `appshell.ui.sidebar_collapsed` user preference
- Added the `appshell.preferences.sidebar` route (`PUT preferences/sidebar`), that saves the sidebar collapsed preference and responds with JSON

## 4.19.0
##### 2026-07-28

- Changed the visibility of the `$partialMatchPattern` attribute to protected in the `HasPartialMatchPattern` trait
- Added support for raw HTML in the MultiText widget's `secondary` attribute
- Dropped Laravel 11 support (due to security vulnerabilities)
- Changed the minimum Laravel version requirements to v12.61.1 and v13.12 

## 4.18.0
##### 2026-05-07

- Changed (Improved) the link widget so that it doesn't generate the link if it's denied by `onlyIf` or `onlyIfCan` directives

## 4.17.0
##### 2026-04-20

- Added Laravel 13 support
- Dropped Laravel 10 support
- Dropped PHP 8.2 support
- Changed the minimum Laravel version requirements to v11.46.2, v12.50 and v13.2

## 4.16.2
##### 2025-12-22

- Fixed the broken Tabler Icon glyphs by locking the CSS version to v3.35.0 (the issue was introduced with Tabler Icons Webfont v3.36)
   - See: https://github.com/tabler/tabler-icons/issues/1436
   - Once the bug gets fixed this needs a subsequent review/update

## 4.16.1
##### 2025-12-11

- Fixed the bug introduced in v4.16 with color calculation by passing the pre-rendered text as first closure argument again, and the model as the second:
   - **v4.15 and before**: `'color' => fn ($text) => ...`
   - **v4.16.0**: `'color' => fn ($model) => ...` (it was a breaking change)
   - **v4.16.1+**: `'color' => fn ($text, $model) => ...` (compatible with 4.15 and prior again)

## 4.16.0
##### 2025-12-10

- Added closure-based interpolation support to Text widget attributes like class, style and title
- Changed the closure parameter passed to the contextual color calculation to be the "model, pre-rendered text" - earlier it was the pre-rendered text only

## 4.15.0
##### 2025-12-08

- Added the possibility to use "ilike" in all generic partial matching filters
- Added the possibility to use a different field for the query than the id of the filter
- Added the `NotNullTriState` filter type: it is very similar to `BoolTriState` except that it checks against null/not null on a given field
- Changed the minimum Laravel version requirements to v10.48, v11.46.2 and v12.38 respectively
- Added PHP 8.5 support
- Added node v24 support

## 4.14.0
##### 2025-09-05

- Changed the minimum Laravel version from 10.0 to 10.48
- Removed the doctrine/dbal >= 4 conflict from composer.json

## 4.13.0
##### 2025-05-22

- Fixed the comment icon in the Lineicons 2 theme
- Added default address editing option for customers
- Changed the minimum requirements:
  - konekt/customer: v3.3 => v3.5
  - konekt/address: v3.4 => v3.7

## 4.12.0
##### 2025-03-21

- Added `appshell.standalone.commonjs.js` and `appshell.standalone.esm.js` variants

## 4.11.0
##### 2025-03-19

- Added controller hooks support to every action that renders views

## 4.10.0
##### 2025-03-19

- Added support for konekt/xtend 2.0

## 4.9.1
##### 2025-03-04

- Fixed PHP 8.4 deprecation notices on implicitly nullable method arguments

## 4.9.0
##### 2025-03-03

- Added Laravel 12 support
- Fixed the duplicate `SendEmailVerificationNotification` registration by adding an empty
   `configureEmailVerification()` method to the `EventServiceProvider` class - [Fixes #35](https://github.com/artkonekt/appshell/issues/35)  
   See also: [Laravel 11.x Upgrade Guide](https://laravel.com/docs/11.x/upgrade#email-verification-notification-on-registration)

## 4.8.0
##### 2025-01-13

- Added the `customer_number` field to the customer views and forms
- Changed the minimal customer module requirement to v3.3

## 4.7.0
##### 2025-01-09

- Added the `url` option to the avatar widget

## 4.6.0
##### 2024-12-19

- Added the play, stop and pause icons

## 4.5.0
##### 2024-12-02

- Added Customer purchases chart to the Customer show page
- Changed the minimal Customer library dependency to v3.1
- Fixed the icons (zone -> globe) on the country form

## 4.4.0
##### 2024-11-23

- Added CRUD for Countries and Provinces
- Added the `globe` and `flag` icons
- Added support for setting `empty.html` on the table widget
- Added PHP 8.4 support

## 4.3.0
##### 2024-10-29

- Added the possibility to extend/override "for" definitions in requests with the `HasFor` trait

## 4.2.0
##### 2024-10-29

- Added missing support to pass a callback as the badge widget's `text` option

## 4.1.0
##### 2024-09-16

- Upgraded the Tabler Icon Theme to use the v3.x assets from the CDN (from 1.x)

## 4.0.1
##### 2024-07-29

- Fixed the invalid Eloquent Sluggable package version requirement

## 4.0.0
##### 2024-07-04

- BC: Added the `supportedIcons()` static method to the `IconTheme` interface
- BC: Upgrade to Bootstrap 5.3
- BC: Renamed the `group` widget/component to `card`
- BC: Upgrade to Konekt Acl v2
- Added Laravel 11 support
- Added Components based on the Laravel Blade Components Feature
- Added `page-actions` blade stack that themes need to define
- Added colored enum icon feature via the `color_enum_icon()` helper
- Added feature to specify the color of text widgets
- Added `hover` option to table widget (adds `table-hover` if enabled)
- Added the `hideIf` directive to table columns (widget)
- Added the `rowAttributes` option to the table widget
- Added the `searchable()` method to the `Filter` interface
- Added the `HasControllerHooks` trait to the base controller class
- Added the Trident Theme - it has been written from scratch with new visual style
- Added the Lucide Icon Theme (see https://lucide.dev)
- Added the following blade components:
  - Alert
  - Badge
  - Floating Label
  - CancelButton, SaveButton, CreateAction, StandardActions
- Added custom `tag` support for card component
- Added the following icons: `upload`, `download`, `comment`
- Added the feature to substitute array values and/or object properties of any depth in widgets
- Added the feature to use closures in widget color definitions
- Added support for using closures as widget text prefix and suffix
- Added the `text_if_null` widget modifier
- Added the image widget
- Added the `enum_color` feature to the widget color options
- Added the following icons: folder, file
- Added the `Currencies` helper class and the `CurrencyExists` validation rule
- Added the konekt/xtend package dependency
- Fixed settings/preferences TreeBuilder related issues with premature loading, and possible stale/corrupt data in Octane environment
- Dropped Laravel 9 support
- Dropped Enum v3 support
- Dropped PHP 8.1 support & added PHP 8.3 support
- Replaced all bcrypt calls with `Hash::make()`
- Replaced the multiselect dropdown with a nice-select2 implementation
- Replaced the abandoned laravelcollective/html package with the konekt/html fork for Laravel 11 compatibility
- Changed minimum version requirements:
  - Enum v4.1
  - Address v3.0
  - Gears v1.12
  - Concord v1.15
- Changed Breadcrumbs dependency from v7 to v8
- Changed `bcrypt()` to `Hash::make()` in the make:superuser command
- Changed the filename of `resources/database/currencies.json` (removed the leading space from the filename)

## 3.10.0
##### 2023-12-17

- Added PHP 8.3 support
- Added the `supportedIcons()` method to all icon themes (the method is a v4 `IconTheme` interface method candidate)

## 3.9.0
##### 2023-03-10

- Added enum color support via `EnumColors` registry class and `enum_color()` helper function

## 3.8.0
##### 2023-03-05

- Added Laravel 10 Support
- Added the `onlyIf` option to links that can conditionally render links based on closures or model properties

## 3.7.0
##### 2023-01-26

- Added the `PartialMatchInMultipleFields` filter
- Changed customer list name filter to search in `firstname`, `lastname` fields as well besides the `company_name` 

## 3.6.0
##### 2023-01-26

- Added pagination to customer and user lists (fixed 100 record page size)
- Added changing the Laravel Paginator style to Bootstrap 4
- Added `disable.paginator_style` configuration

## 3.5.1
##### 2022-12-05

- Fixed missing Tabler Icon assets by changing their CDN URL from unpkg to jsdelivr 🎅

## 3.5.0
##### 2022-09-21

- Fixed Unparenthesized ternary PHP Deprecation Error; thanks [Peterson Umoke](https://github.com/peterson-umoke)!
- Added explicit route parameters support for table actions widget
- Added PHP 8.2 support

## 3.4.0
##### 2022-09-02

- Added `spinner` and `plug` icons
- Added Font Awesome 6 Pro icon theme support
- Upgraded FontAwesome 6 Free icon theme to v6.2

## 3.3.0
##### 2022-08-31

- Added the `addAlias()` method to the resource permission mapper

## 3.2.0
##### 2022-08-31

- Added option to define ACL resource name aliases (eg 'master product' => 'product')

## 3.1.2
##### 2022-08-27

- Changed Laravel requirements to min v9.2 and to exclude v9.15.0 that puts the entire application down
- Reverted TreeBuilder container service to singleton (changed in 2.8.2) - as it never actually worked well
  The real fix for Octane based setup was added in Gears 1.10.0

## 3.1.1
##### 2022-06-02

- Changed the preferences tree container service from `singleton` to `scoped` (to fix corrupt data in Octane setup)

## 3.1.0
##### 2022-05-31

- Fixed Google Font import link at the top of appshell.sass that caused issues with newer Laravel Mix/SASS lib versions. See [laravel-mix#2430](https://github.com/laravel-mix/laravel-mix/issues/2430).
- Added custom asset links feature to the AppShell theme 

## 3.0.1
##### 2022-05-01

- Fixed the extra font loading by removing the surplus *Montserrat* font import from the layouts

> Added Frontend CI tests

## 3.0.0
##### 2022-04-29

- Dropped Laravel 8 Support (Laravel 9+ only)
- BC: Removed Vue.js and replaced it with Alpinejs (existing functionality has been ported to alpine)
- Changed the default AppShell theme (dark sidebar, narrower font, slightly different colors, and other visual aspects)
- Changed the `scripts` blade section from `yield()` to `stack()`
- Changed the footer position to the bottom of the sidebar
- Changed the default footer content to be empty (populate the `footer` blade section to add content)
- Fixed the footer underflow issue
- Deprecated the `id="app"` at the top of the layout in the default theme:
  - Applications should no longer rely on its existence
  - It will be removed in AppShell v4

## 2.8.1
##### 2022-04-27

- Fixed impossibility of editing own avatar without `edit users` permission

## 2.8.0
##### 2022-03-15

- Added opportunity to assign users to customers
- Added `timezone`, `currency` and `ltv` (Customer Lifetime Value) fields to customers (via Customers v2.3)
- Added model substitution to text widget's suffix and prefix options
- Added the default currency setting
- Improved the Customer create/edit forms
- Dropped Laravel 6 and 7 support
- Changed customer list so that inactive ones are hidden by default
- Changed minimal Laravel requirement to 8.22.1, see [CVE-2021-21263](https://blog.laravel.com/security-laravel-62011-7302-8221-released)
- Changed minimal package requirements to:
    - ACL module: 1.5
    - Address module: 2.1
    - Customer module: 2.3
    - Concord: 1.10.1
    - Eloquent Sluggable: 8.0.2
    - Enum Eloquent: 1.7
    - Gears module: 1.7
    - Laracasts Flash: 3.2
    - Laravel Collective HTML (Forms): 6.2.1
    - Menu module: 1.8

## 2.7.0
##### 2022-03-09

- Added `empty` option to "badges" widget that displays a default badge if the list is empty

## 2.6.0
##### 2022-02-22

- Added Laravel 9 support
- Added animation support to icons
- Added Font Awesome 6 icon theme

## 2.5.2
##### 2021-12-02

- Fixed misplaced form tags on quicklinks form
- Proven to work with PHP 8.1

## 2.5.1
##### 2021-10-23

- Fixed bug when search route wasn't defined

## 2.5.0
##### 2021-10-18

- Dropped PHP 7.4 Support
- Added actionbar and footer slots to the group widget
- Added possibility to omit the title from group widget
- Added "empty" option to table widget to render a text instead of table on empty dataset
- Added "header:false" option to hide table headers
- Added "value" option for getting a contextual color directly from the model
- Added Footer support to the table widget
- Added Raw HTML widget
- Added support for conditional widget rendering
- Added support for extra elements in multi text widget's primary row
- Added size and tooltip rendering to Avatar widget
- Added feature to fetch widget text from multiple model "depths" eg.: `$model.country.name`
- Changed customer and user show/edit/create pages to use group widget instead of hard coded Bootstrap
- Changed widget text modifiers so that they can modify non-string field values as well
- Converted address list partial to use the group widget instead of hardcoded bootstrap HTML
- Converted Invitations to render widgets instead of hardcoded Bootstrap HTML
- Converted Roles to render widgets instead of hardcoded Bootstrap HTML
- Fixed Table actions widget when delete confirmation was without translations parameters

## 2.4.2
##### 2021-10-04

- Fixed variable typo in public/print layouts that made them unusable

## 2.4.1
##### 2021-10-04

- Fixed greedy SHIFT keydown detection issue for search shortcut

## 2.4.0
##### 2021-10-04

- Added configuration (`ui.use_mix`) that allows applications to use `mix()` for AppShell Theme layout assets
- Added Search Feature

## 2.3.2
##### 2021-09-29

- Fixed rendering of custom classes on icon themes

## 2.3.1
##### 2021-09-22

- Fixed "stuck" old assets by replacing `asset()` with `mix()` in AppShell layouts

## 2.3.0
##### 2021-09-22

- Added Widgets feature
- Added Filters feature
- Replaced User and Customer list tables to be rendered via a table widget
- Added (enabled the Tabler Icon theme with

## 2.2.0
##### 2021-03-14

- Added print layout

## 2.1.0
##### 2020-12-21

- Added PHP 8 support 
- Added User Invitation Feature
- Changed placement of role on user form: moved to a new sidebar box on the right
- Changed CI from Travis to Github Actions

## 2.0.0
##### 2020-10-31

- Dropped Core UI
- AppShell Theme rework on top of plain Bootstrap 4
- AppShell Theme facelift
- Dropped Laravel 5 Support
- Dropped PHP 7.2 & 7.3 Support
- Renamed `appshell:super` artisan command to `make:superuser`
- BC: `semantic_color_to_hex` helper has been renamed to `theme_color`
- BC: ACL permission naming of resources with multipart names has been changed (eg. mapping of `userTypes`: was `user_types`/`usertypes` in 1.x, has become `user types` in 2.x)
- BC: Removed the configuration based asset injection support
- Added a blade based asset injection (into the default theme/layout)
- Added proper Theme support
- Added Icon Theme support
- Added Lineicons 2 and Fontawesome 5 icon themes besides Material Icons (ZMDI)
- Deprecated the `ResourcePermissions` static class in favour of the `ResourcePermissionMapper` singleton
- Improved Menu item activation (js workaround has been removed)
- AppShell logo uri can be set in config/settings
- Added config option `acl.allow_action_as_verb` to allow non-standard actions to be guarded by ACL
- Added possibility to configure the login/logout URLs
- Added Datetime format preferences and corresponding view helper functions (`show_date()`, `show_datetime()`, `show_time()`) 

## 1.8.1
##### 2020-09-24

- Fixed lazy loading issue with AppShell's default settings UI Tree. Thanks [majka brisova](https://github.com/briska)!

## 1.8.0
##### 2020-09-13

- Added Laravel 8 Support

## 1.7.0
##### 2020-05-24

- Added option to override default plurals for Resource permission generator

## 1.6.1
##### 2020-03-21

- Fixed buggy route definition for user activate/deactive

## 1.6.0
##### 2020-03-15

- Added Laravel 7 Support
- Added PHP 7.4 Support
- Dropped PHP 7.1 Support
- Concord 1.5+ is required

## 1.5.1
##### 2019-11-29

- Fixed displaying disallowed top level items on side menu

## 1.5.0
##### 2019-11-24

- Added Laravel 6 support
- Dropped Laravel 5.4 Support
- Concord 1.4+ is required

## 1.4.1
##### 2019-06-06

- Improved print CSS

## 1.4.0
##### 2019-06-06

- Minimalist Theme support has been added
- User preferences have been added (extensible, no defaults)

## 1.3.3
##### 2019-03-19

- Bugfix: Made migrations great again for cases when the `admin` role is not present in the system.

## 1.3.2
##### 2019-03-17

- Laravel 5.8 Compatibility fix

## 1.3.1
##### 2019-01-20

- Fixed can't build SASS issue (due to 'Top-level selectors may not contain the parent selector "&".')
- Documentation fixes

## 1.3.0
##### 2019-01-10

- Added possibility to define header/footer location of assets
- Removed PHP 7.0 support

## 1.2.0
##### 2018-11-11

- Custom URL function can be specified for individual assets (instead of default `asset()`)
- Fixed "Default Country too pushy" bug on address form
- Fixed bug of not-displaying "Address type" on address form
- Fixed validations on all forms to be Bootstrap 4 compliant
- Sidebar menu groups are opened when there's an active item (cheap solution)
- Works with PHP 7.3 (RC)

## 1.1.0
##### 2018-11-04

- Fixed missing bootstrap grid offset CSS classes
- Auth layout and AppShell look&feel login, register, pw reset views have been added
- Login counter feature can be disabled
- Documentation updates

## 1.0.0
##### 2018-11-02

- Profile, password change works
- Updated, standardized UI
- Delete confirmation globally works on DELETE forms
- Customer Address CRUD works
- Default Country can be set
- Improved Gravatar handling
- Added missing breadcrumbs
- Default layout assets are configurable
- Gears v1.1+
- Customer Module bumped to min. v0.9.6: customer has `last_purchase_at` field
- Documentation separated from readme. [Available here](https://artkonekt.github.io/appshell).

# 0.9

## 0.9.10
##### 2018-09-21

- Laravel 5.7 Support

## 0.9.9
##### 2018-07-23

- Menu items are authorized (based on ACL)
- Menu version bumped to 1.2

## 0.9.8
##### 2018-06-09

- A print stylesheet has been added
- Gears version bumped to 1.0+

## 0.9.7
##### 2018-05-27

- Settings support available (using gears 0.9.1)
- Minimum Concord version is 1.1


## 0.9.6
##### 2018-02-19

- Using konekt/acl v1.0 (for Laravel 5.6 support)
- Restored broken Laravel 5.4 compatibility

## 0.9.5
##### 2018-02-18

- Laravel 5.6 compatible
- UI improvements

## 0.9.4
##### 2018-01-10

- NEW FEATURE: Customer address editing
- Sidebar: security menu has been renamed to settings

## 0.9.3
##### 2017-12-11

- Composer deps bumped

## 0.9.2
##### 2017-12-08

- Concord min version is 0.9.9
- Documentation fixes

### 0.9.1
##### 2017-11-29

- Konekt Client library has been replaced with konekt/customer
- Default route prefix is /appshell => /admin

### 0.9.0
##### 2017-11-24

- Version tracking and Changelog has started
