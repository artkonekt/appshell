<?php

declare(strict_types=1);

/**
 * Contains the AppsTest class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Konekt\AppShell\Apps\App;
use Konekt\AppShell\Apps\AppPlacement;
use Konekt\AppShell\Apps\Apps;
use Konekt\AppShell\Tests\TestCase;
use Konekt\Menu\Facades\Menu;
use Konekt\Menu\Menu as MenuInstance;
use PHPUnit\Framework\Attributes\Test;

class AppsTest extends TestCase
{
    #[Test]
    public function it_is_available_as_a_helper()
    {
        $this->assertInstanceOf(Apps::class, helper('apps'));
    }

    #[Test]
    public function the_builtin_crm_and_settings_groups_are_apps()
    {
        $apps = $this->apps()->all();

        $this->assertEquals(['crm_group', 'settings_group'], $apps->keys()->all());
        $this->assertEquals(AppPlacement::Primary, $apps['crm_group']->placement);
        $this->assertEquals(AppPlacement::Secondary, $apps['settings_group']->placement);
        $this->assertEquals('settings', $apps['settings_group']->icon);
    }

    #[Test]
    public function primary_and_secondary_apps_can_be_retrieved_separately()
    {
        $this->assertEquals(['crm_group'], $this->apps()->primary()->keys()->all());
        $this->assertEquals(['settings_group'], $this->apps()->secondary()->keys()->all());
    }

    #[Test]
    public function a_root_item_with_children_is_an_app_by_default()
    {
        $shop = $this->menu()->addItem('shop', 'Shop');
        $shop->data('icon', 'cart');
        $shop->addSubItem('orders', 'Orders', '/orders');
        $shop->addSubItem('products', 'Products', '/products');

        $app = $this->apps()->get('shop');

        $this->assertInstanceOf(App::class, $app);
        $this->assertEquals('Shop', $app->title);
        $this->assertEquals('cart', $app->icon);
        $this->assertEquals(['orders', 'products'], $app->items()->pluck('name')->all());
        $this->assertStringEndsWith('/orders', $app->url());
    }

    #[Test]
    public function root_items_can_opt_out_of_being_an_app()
    {
        $group = $this->menu()->addItem('just_a_group', 'Just a group');
        $group->data('app', false);
        $group->addSubItem('child', 'Child', '/child');

        $this->assertNull($this->apps()->get('just_a_group'));
        $this->assertEquals(['just_a_group'], $this->apps()->get(Apps::DEFAULT_APP)->items()->pluck('name')->all());
    }

    #[Test]
    public function root_items_without_children_are_collected_into_the_default_app_at_the_position_of_the_first_one()
    {
        $this->menu()->addItem('projects', 'Projects', '/projects');
        $this->menu()->addItem('issues', 'Issues', '/issues');
        $this->menu()->addItem('stats', 'Statistics')->addSubItem('revenue', 'Revenue', '/revenue');

        $apps = $this->apps()->all();

        $this->assertEquals(['crm_group', 'settings_group', Apps::DEFAULT_APP, 'stats'], $apps->keys()->all());
        $this->assertEquals(['projects', 'issues'], $apps[Apps::DEFAULT_APP]->items()->pluck('name')->all());
        $this->assertNull($apps[Apps::DEFAULT_APP]->menuItem());
    }

    #[Test]
    public function the_home_url_of_an_app_can_be_set_explicitly()
    {
        $app = $this->menu()->addItem('shop', 'Shop');
        $app->data('home', '/shop/dashboard');
        $app->addSubItem('orders', 'Orders', '/orders');

        $this->assertEquals('/shop/dashboard', $this->apps()->get('shop')->url());
    }

    #[Test]
    public function apps_without_allowed_links_are_not_available()
    {
        $app = $this->menu()->addItem('secret', 'Secret');
        $app->addSubItem('hidden', 'Hidden', '/hidden')->allowIf(fn () => false);

        $this->assertNotNull($this->apps()->get('secret'));
        $this->assertFalse($this->apps()->get('secret')->isAllowed());
        $this->assertFalse($this->apps()->available()->has('secret'));
    }

    #[Test]
    public function the_url_of_an_app_skips_the_disallowed_items()
    {
        $app = $this->menu()->addItem('shop', 'Shop');
        $app->addSubItem('orders', 'Orders', '/orders')->allowIf(fn () => false);
        $app->addSubItem('products', 'Products', '/products');

        $this->assertStringEndsWith('/products', $this->apps()->get('shop')->url());
        $this->assertEquals(['products'], $this->apps()->get('shop')->items()->pluck('name')->all());
    }

    #[Test]
    public function the_app_containing_the_active_menu_item_is_the_active_one()
    {
        $shop = $this->menu()->addItem('shop', 'Shop');
        $shop->addSubItem('orders', 'Orders', '/orders');
        $shop->addSubItem('products', 'Products', '/products')->activate();

        $this->assertEquals('shop', $this->apps()->active()->name);
        $this->assertTrue($this->apps()->isActive('shop'));
    }

    #[Test]
    public function an_active_item_deeper_in_the_tree_activates_the_app()
    {
        $shop = $this->menu()->addItem('shop', 'Shop');
        $catalog = $shop->addSubItem('catalog', 'Catalog');
        $catalog->addSubItem('products', 'Products', '/products')->activate();

        $this->assertEquals('shop', $this->apps()->active()->name);
    }

    #[Test]
    public function the_active_app_can_be_set_explicitly()
    {
        $shop = $this->menu()->addItem('shop', 'Shop');
        $shop->addSubItem('products', 'Products', '/products')->activate();

        $this->apps()->activate('settings_group');

        $this->assertEquals('settings_group', $this->apps()->active()->name);
    }

    #[Test]
    public function the_first_primary_app_is_active_if_nothing_else_tells_otherwise()
    {
        $this->assertEquals('crm_group', $this->apps()->active()->name);
    }

    #[Test]
    public function the_last_active_app_is_remembered_in_the_session()
    {
        $this->app['request']->setLaravelSession($this->app['session']->driver());

        $shop = $this->menu()->addItem('shop', 'Shop');
        $products = $shop->addSubItem('products', 'Products', '/products');
        $products->activate();

        $this->assertEquals('shop', $this->apps()->active()->name);

        // Simulate navigating to a page that's not in the menu
        $products->link->isActive = false;

        $this->assertEquals('shop', $this->apps()->active()->name);
    }

    private function apps(): Apps
    {
        return helper('apps');
    }

    private function menu(): MenuInstance
    {
        return Menu::get('appshell');
    }
}
