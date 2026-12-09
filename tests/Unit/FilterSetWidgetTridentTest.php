<?php

declare(strict_types=1);

/**
 * Contains the FilterSetWidgetTridentTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Konekt\AppShell\Filters\Filters;
use Konekt\AppShell\Filters\Generic\BoolTriState;
use Konekt\AppShell\Filters\Generic\ExactMatch;
use Konekt\AppShell\Filters\Generic\ExactMatchMultiple;
use Konekt\AppShell\Filters\Generic\PartialMatch;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\AppShellTheme;
use Konekt\AppShell\Theme\TridentTheme;
use Konekt\AppShell\Widgets\FilterSet;
use PHPUnit\Framework\Attributes\Test;

class FilterSetWidgetTridentTest extends TestCase
{
    #[Test] public function a_single_small_filter_renders_a_segmented_control_without_a_bar()
    {
        $html = $this->render(Filters::make([new BoolTriState('active', 'Active', 'Inactive', 'All')]));

        $this->assertStringContainsString('<nav class="segmented"', $html);
        $this->assertStringContainsString('>Active</a>', $html);
        $this->assertStringContainsString('class="segmented-item active" aria-current="true">All</a>', $html);
        $this->assertStringNotContainsString('filterset-bar', $html);
        $this->assertStringNotContainsString('<form', $html);
    }

    #[Test] public function text_filters_render_a_search_form()
    {
        $html = $this->render(Filters::make([(new PartialMatch('name', 'Name'))->displayAsTextField()]));

        $this->assertStringContainsString('class="filterset-search"', $html);
        $this->assertStringContainsString('name="name"', $html);
        $this->assertStringContainsString('data-filterset-search-field', $html);
    }

    #[Test] public function filters_with_many_options_render_chips_on_a_bar()
    {
        $filters = Filters::make([
            new BoolTriState('unpaid', 'Unpaid', 'Paid', 'All'),
            new ExactMatch('customer', 'Customer', ['' => '--Customer--', 1 => 'Acme', 2 => 'Bibas', 3 => 'Convivis', 4 => 'Duff', 5 => 'Evil Corp']),
        ]);
        $filters->activate('customer', '3');

        $html = $this->render($filters);

        $this->assertStringContainsString('class="filterset-bar"', $html);
        $this->assertStringContainsString('data-filterset-chip="customer"', $html);
        $this->assertStringContainsString('<span class="filter-chip-value">Convivis</span>', $html);
        $this->assertStringContainsString('class="filter-chip-clear"', $html);
        $this->assertStringContainsString('class="filterset-clear-all"', $html);
    }

    #[Test] public function multiselect_filters_render_checkboxes()
    {
        $filters = Filters::make([(new ExactMatchMultiple('channel', 'Channels', ['web' => 'Web', 'pos' => 'POS']))->displayAsMultiSelect()]);
        $filters->activate('channel', ['pos']);

        $html = $this->render($filters);

        $this->assertStringContainsString('type="checkbox" name="channel[]" value="web"', $html);
        $this->assertMatchesRegularExpression('/value="pos"\s+checked/', $html);
        $this->assertStringContainsString('data-filterset-form', $html);
    }

    #[Test] public function the_default_theme_still_renders_the_dropdown_form()
    {
        $widget = new FilterSet(new AppShellTheme(), 'appshell.user.index', Filters::make([new BoolTriState('active', 'Active', 'Inactive', 'All')]));

        $html = $widget->render();

        $this->assertStringContainsString('<form', $html);
        $this->assertStringNotContainsString('segmented', $html);
    }

    private function render(Filters $filters): string
    {
        return (new FilterSet(new TridentTheme(), 'appshell.user.index', $filters))->render();
    }
}
