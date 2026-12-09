<?php

declare(strict_types=1);

/**
 * Contains the MenuActivationTest class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Tests\Feature;

use Konekt\AppShell\Tests\TestCase;
use Konekt\Menu\Facades\Menu;
use PHPUnit\Framework\Attributes\Test;

/**
 * The test application gets booted before the request is made, just like
 * with Octane, so the menu items can't get activated during the boot.
 */
class MenuActivationTest extends TestCase
{
    #[Test]
    public function the_menu_items_get_activated_by_the_actual_request_even_if_the_menu_was_built_before_it()
    {
        $this->actingAs($this->adminUser)->get(route('appshell.user.index'))->assertOk();

        $this->assertTrue(Menu::get('appshell')->getItem('users')->link->isActive);
        $this->assertFalse(Menu::get('appshell')->getItem('customers')->link->isActive);
        $this->assertEquals('settings_group', helper('apps')->active()->name);
    }

    #[Test]
    public function the_menu_activation_follows_subsequent_requests()
    {
        $this->actingAs($this->adminUser)->get(route('appshell.user.index'))->assertOk();
        $this->actingAs($this->adminUser)->get(route('appshell.customer.index'))->assertOk();

        $this->assertFalse(Menu::get('appshell')->getItem('users')->link->isActive);
        $this->assertTrue(Menu::get('appshell')->getItem('customers')->link->isActive);
        $this->assertEquals('crm_group', helper('apps')->active()->name);
    }
}
