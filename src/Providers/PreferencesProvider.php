<?php

declare(strict_types=1);

/**
 * Contains the PreferencesProvider class.
 *
 * @copyright   Copyright (c) 2020 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2020-09-07
 *
 */

namespace Konekt\AppShell\Providers;

use Illuminate\Support\ServiceProvider;
use Konekt\AppShell\Preferences\ColorSchemePreference;
use Konekt\AppShell\Preferences\DateFormatPreference;
use Konekt\AppShell\Preferences\DateTimeFormatPreference;
use Konekt\AppShell\Preferences\QuickLinksPreference;
use Konekt\AppShell\Preferences\SidebarCollapsedPreference;
use Konekt\AppShell\Preferences\TimeFormatPreference;
use Konekt\Gears\Registry\PreferencesRegistry;
use Konekt\Gears\UI\TreeBuilder;

class PreferencesProvider extends ServiceProvider
{
    private PreferencesRegistry $preferencesRegistry;

    private bool $preferencesTreeIsBuilt = false;

    private ?TreeBuilder $appearanceNodeIsBuiltOn = null;

    public function register()
    {
        parent::register();

        $this->app->singleton('appshell.preferences_tree_builder', function ($app) {
            $instance = new TreeBuilder($app['gears.settings'], $app['gears.preferences']);
            $this->buildPreferencesTree($instance);

            return $instance;
        });

        $this->app->bind('appshell.preferences_tree', function ($app) {
            $builder = $app['appshell.preferences_tree_builder'];
            $this->buildAppearanceNode($builder);

            return $builder->getTree();
        });
    }

    public function boot()
    {
        $this->preferencesRegistry = $this->app['gears.preferences_registry'];
        $this->bootDateTimeFormats();
    }

    protected function bootDateTimeFormats()
    {
        $this->preferencesRegistry->add(new DateFormatPreference());
        $this->preferencesRegistry->add(new DateTimeFormatPreference());
        $this->preferencesRegistry->add(new TimeFormatPreference());
        $this->preferencesRegistry->add(new QuickLinksPreference());
        $this->preferencesRegistry->add(new ColorSchemePreference());
        $this->preferencesRegistry->add(new SidebarCollapsedPreference());
    }

    protected function buildPreferencesTree(TreeBuilder $ui)
    {
        if ($this->preferencesTreeIsBuilt) {
            return;
        }

        $ui->addRootNode('general', __('General Settings'), 100)
           ->addChildNode('general', 'defaults', __('Defaults'))
           ->addPreferenceItem(
               'defaults',
               ['select', ['label' => __('Date Format')]],
               DateFormatPreference::KEY
           )
           ->addPreferenceItem(
               'defaults',
               ['select', ['label' => __('DateTime Format')]],
               DateTimeFormatPreference::KEY
           )
           ->addPreferenceItem(
               'defaults',
               ['select', ['label' => __('Time Format')]],
               TimeFormatPreference::KEY
           );

        $this->preferencesTreeIsBuilt = true;
    }

    /**
     * The appearance node depends on the active theme, which comes from the settings (ie. the database).
     * Apps resolve the tree builder at boot time to add their own nodes, and booting must not
     * hit the database or the cache, therefore this node is only added when the tree gets used.
     */
    protected function buildAppearanceNode(TreeBuilder $ui): void
    {
        if ($this->appearanceNodeIsBuiltOn === $ui) {
            return;
        }
        $this->appearanceNodeIsBuiltOn = $ui;

        // There's nothing to pick from if the theme has a single color scheme
        if (count(theme()->colorSchemes()) > 1) {
            // Themes can have a dedicated color scheme widget (eg. Trident's shows the swatches), others get a plain select
            $widget = view()->exists(theme_widget('form.color_scheme')) ? 'color_scheme' : 'select';
            $ui->addChildNode('general', 'appearance', __('Appearance'))
               ->addPreferenceItem(
                   'appearance',
                   [$widget, ['label' => __('Color Scheme')]],
                   ColorSchemePreference::KEY
               );
        }
    }
}
