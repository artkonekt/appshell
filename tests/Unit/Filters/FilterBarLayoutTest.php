<?php

declare(strict_types=1);

/**
 * Contains the FilterBarLayoutTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Tests\Unit\Filters;

use Konekt\AppShell\Filters\Filters;
use Konekt\AppShell\Filters\Generic\BoolTriState;
use Konekt\AppShell\Filters\Generic\ExactMatch;
use Konekt\AppShell\Filters\Generic\ExactMatchMultiple;
use Konekt\AppShell\Filters\Generic\PartialMatch;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Widgets\FilterBar\FilterBarLayout;
use Konekt\AppShell\Widgets\FilterBar\FilterOption;
use Konekt\AppShell\Widgets\FilterBar\FilterPresentation;
use PHPUnit\Framework\Attributes\Test;

class FilterBarLayoutTest extends TestCase
{
    private const string URL = 'https://app.test/projects';

    #[Test] public function a_single_tri_state_filter_becomes_a_segmented_control_with_the_true_option_first()
    {
        $layout = $this->layout([$this->activeFilter()]);

        $this->assertNull($layout->search());
        $this->assertFalse($layout->hasBar());
        $this->assertTrue($layout->hasHeaderControls());
        $this->assertSame(FilterPresentation::SEGMENTED, $layout->segmented()->presentation);
        $this->assertSame(['Active', 'Inactive', 'All'], $this->labels($layout->segmented()->segments()));
    }

    #[Test] public function the_any_segment_is_selected_and_points_to_the_unfiltered_url_when_the_filter_is_inactive()
    {
        $segments = $this->layout([$this->activeFilter()])->segmented()->segments();

        $this->assertSame([false, false, true], array_map(fn (FilterOption $o) => $o->isSelected, $segments));
        $this->assertSame(self::URL . '?active=1', $segments[0]->url);
        $this->assertSame(self::URL . '?active=0', $segments[1]->url);
        $this->assertSame(self::URL, $segments[2]->url);
    }

    #[Test] public function the_active_criteria_selects_its_segment()
    {
        $filters = Filters::make([$this->activeFilter()]);
        $filters->activate('active', '0');
        $layout = new FilterBarLayout($filters, self::URL, ['active' => '0']);

        $this->assertSame([false, true, false], array_map(fn (FilterOption $o) => $o->isSelected, $layout->segmented()->segments()));
        $this->assertTrue($layout->segmented()->isActive);
        $this->assertSame(1, $layout->activeCount());
    }

    #[Test] public function segmented_controls_get_an_implicit_all_segment_if_the_filter_has_no_any_option()
    {
        $layout = $this->layout([new ExactMatch('size', 'Size', ['s' => 'Small', 'm' => 'Medium', 'l' => 'Large'])]);

        $this->assertSame(['Small', 'Medium', 'Large', 'All'], $this->labels($layout->segmented()->segments()));
    }

    #[Test] public function text_filters_become_the_search_field()
    {
        $layout = $this->layout([(new PartialMatch('name', 'Name'))->displayAsTextField(), $this->activeFilter()]);

        $this->assertSame('name', $layout->search()->id);
        $this->assertSame(FilterPresentation::SEARCH, $layout->search()->presentation);
        $this->assertSame('active', $layout->segmented()->id);
        $this->assertFalse($layout->hasBar());
    }

    #[Test] public function only_the_first_text_filter_becomes_the_search_field_the_others_become_chips()
    {
        $layout = $this->layout([
            (new PartialMatch('name', 'Name'))->displayAsTextField(),
            (new PartialMatch('sku', 'SKU'))->displayAsTextField(),
        ]);

        $this->assertSame('name', $layout->search()->id);
        $this->assertCount(1, $layout->chips());
        $this->assertSame('sku', $layout->chips()[0]->id);
        $this->assertTrue($layout->chips()[0]->isText());
    }

    #[Test] public function only_the_first_eligible_filter_becomes_a_segmented_control()
    {
        $layout = $this->layout([$this->activeFilter(), new BoolTriState('unpaid', 'Unpaid', 'Paid', 'All')]);

        $this->assertSame('active', $layout->segmented()->id);
        $this->assertSame(['unpaid'], array_map(fn ($c) => $c->id, $layout->chips()));
    }

    #[Test] public function filters_with_many_options_become_chips()
    {
        $layout = $this->layout([new ExactMatch('customer', 'Customer', ['' => '--Customer--', 1 => 'A', 2 => 'B', 3 => 'C', 4 => 'D', 5 => 'E'])]);

        $this->assertNull($layout->segmented());
        $this->assertCount(1, $layout->chips());
        $chip = $layout->chips()[0];
        $this->assertSame(FilterPresentation::CHIP, $chip->presentation);
        $this->assertCount(5, $chip->options);
        $this->assertSame('All', $chip->anyOption->label, 'The "--Customer--" label only repeats the filter label');
    }

    #[Test] public function filters_with_long_option_labels_become_chips()
    {
        $layout = $this->layout([new ExactMatch('kind', 'Kind', ['a' => 'A very long label for an option', 'b' => 'Short'])]);

        $this->assertNull($layout->segmented());
        $this->assertCount(1, $layout->chips());
    }

    #[Test] public function filters_with_grouped_options_become_chips_and_the_any_key_means_no_filtering()
    {
        $filter = new ExactMatch('status', 'Status', ['any' => 'Any status', 'open' => 'Open', 'Specific' => ['new' => 'New', 'won' => 'Won']]);
        $filters = Filters::make([$filter]);
        $filters->activate('status', 'any');
        $layout = new FilterBarLayout($filters, self::URL, ['status' => 'any']);

        $chip = $layout->chips()[0];
        $this->assertTrue($chip->isGrouped());
        $this->assertFalse($chip->isActive);
        $this->assertSame(['', 'Specific'], array_keys($chip->groupedOptions()));
        $this->assertSame('Any status', $chip->anyOption->label);
        $this->assertSame(self::URL, $chip->anyOption->url);
    }

    #[Test] public function the_value_label_of_an_active_chip_is_the_selected_options_label()
    {
        $filter = new ExactMatch('status', 'Status', ['open' => 'Open', 'Specific' => ['new' => 'New', 'won' => 'Won']]);
        $filters = Filters::make([$filter]);
        $filters->activate('status', 'won');

        $chip = (new FilterBarLayout($filters, self::URL))->chips()[0];
        $this->assertTrue($chip->isActive);
        $this->assertSame('Won', $chip->valueLabel());
    }

    #[Test] public function multiselect_filters_become_chips_even_with_a_few_options()
    {
        $filter = (new ExactMatchMultiple('channel', 'Channels', ['web' => 'Web', 'pos' => 'POS', 'b2b' => 'B2B']))->displayAsMultiSelect();
        $filters = Filters::make([$filter]);
        $filters->activate('channel', ['web', 'b2b']);

        $layout = new FilterBarLayout($filters, self::URL, ['channel' => ['web', 'b2b']]);
        $this->assertNull($layout->segmented());
        $chip = $layout->chips()[0];
        $this->assertTrue($chip->isMultiple());
        $this->assertSame(['web', 'b2b'], $chip->criteria);
        $this->assertSame('Web +1', $chip->valueLabel());
        $this->assertSame(['Web', 'B2B'], $this->labels($chip->selectedOptions()));
    }

    #[Test] public function segmented_display_can_be_forced_or_prevented_by_the_filter()
    {
        $many = ['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D', 'e' => 'E', 'f' => 'F'];

        $forced = $this->layout([(new ExactMatch('letter', 'Letter', $many))->displayAsSegmented()]);
        $this->assertSame('letter', $forced->segmented()?->id);

        $prevented = $this->layout([(new ExactMatch('size', 'Size', ['s' => 'S', 'm' => 'M']))->neverDisplayAsSegmented()]);
        $this->assertNull($prevented->segmented());
        $this->assertCount(1, $prevented->chips());
    }

    #[Test] public function tri_state_filters_can_be_forced_to_be_segmented()
    {
        $layout = $this->layout([(new BoolTriState('unpaid', 'Unpaid', 'Paid', 'Paid & Unpaid'))->displayAsSegmented()]);

        $this->assertSame('unpaid', $layout->segmented()?->id);
    }

    #[Test] public function an_explicit_segmented_preference_wins_over_an_earlier_automatically_qualifying_filter()
    {
        $layout = $this->layout([
            new ExactMatch('size', 'Size', ['s' => 'Small', 'm' => 'Medium']),
            (new BoolTriState('unpaid', 'Unpaid', 'Paid', 'Paid & Unpaid'))->displayAsSegmented(),
        ]);

        $this->assertSame('unpaid', $layout->segmented()?->id);
        $this->assertSame(['size'], array_map(fn ($c) => $c->id, $layout->chips()));
    }

    #[Test] public function tri_state_filters_can_be_prevented_from_being_segmented()
    {
        $layout = $this->layout([(new BoolTriState('unpaid', 'Unpaid', 'Paid', 'Paid & Unpaid'))->neverDisplayAsSegmented()]);

        $this->assertNull($layout->segmented());
        $this->assertCount(1, $layout->chips());
    }

    #[Test] public function inactive_chips_above_the_limit_overflow_but_active_ones_are_always_visible()
    {
        $filters = Filters::make([
            $this->chipFilter('a'), $this->chipFilter('b'), $this->chipFilter('c'), $this->chipFilter('d'), $this->chipFilter('e'),
        ]);
        $filters->activate('e', '1');

        $layout = new FilterBarLayout($filters, self::URL, ['e' => '1']);

        $this->assertSame(['a', 'b', 'c', 'e'], array_map(fn ($c) => $c->id, $layout->visibleChips()));
        $this->assertSame(['d'], array_map(fn ($c) => $c->id, $layout->overflownChips()));
    }

    #[Test] public function urls_keep_the_other_query_params_but_drop_the_page()
    {
        $filters = Filters::make([$this->activeFilter(), $this->chipFilter('customer')]);
        $filters->activate('customer', '3');
        $layout = new FilterBarLayout($filters, self::URL, ['customer' => '3', 'sort' => 'name', 'page' => '4']);

        $this->assertSame(self::URL . '?customer=3&sort=name&active=1', $layout->segmented()->segments()[0]->url);
        $this->assertSame(self::URL . '?sort=name', $layout->chips()[0]->clearUrl);
        $this->assertSame(self::URL . '?sort=name', $layout->clearAllUrl());
        $this->assertSame([['sort', 'name']], $layout->chips()[0]->hiddenFields);
    }

    #[Test] public function hidden_fields_contain_array_params()
    {
        $layout = new FilterBarLayout(Filters::make([$this->chipFilter('customer')]), self::URL, ['channel' => ['web', 'pos']]);

        $this->assertSame([['channel[0]', 'web'], ['channel[1]', 'pos']], $layout->chips()[0]->hiddenFields);
    }

    private function layout(array $filters): FilterBarLayout
    {
        return new FilterBarLayout(Filters::make($filters), self::URL);
    }

    private function activeFilter(): BoolTriState
    {
        return new BoolTriState('active', 'Active', 'Inactive', 'All', 'Status');
    }

    private function chipFilter(string $id): ExactMatch
    {
        return (new ExactMatch($id, ucfirst($id), [1 => 'One', 2 => 'Two', 3 => 'Three']))->neverDisplayAsSegmented();
    }

    private function labels(array $options): array
    {
        return array_map(fn (FilterOption $option) => $option->label, $options);
    }
}
