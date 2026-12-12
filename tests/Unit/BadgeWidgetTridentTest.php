<?php

declare(strict_types=1);

/**
 * Contains the BadgeWidgetTridentTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-08
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\TridentTheme;
use Konekt\AppShell\Widgets\Badge;

class BadgeWidgetTridentTest extends TestCase
{
    /** @test */
    public function it_renders_a_label_chip_by_default()
    {
        $html = trim(Badge::create(new TridentTheme(), ['text' => 'Hot Deal'])->render());

        $this->assertStringStartsWith('<span class="label-chip">', $html);
        $this->assertStringContainsString('<i class="label-chip-dot label-chip-dot-primary"></i>Hot Deal</span>', $html);
        $this->assertStringNotContainsString('badge', $html);
    }

    /** @test */
    public function semantic_colors_are_rendered_as_a_dot_class_so_that_they_follow_the_color_scheme()
    {
        $html = Badge::create(new TridentTheme(), ['text' => 'Expired', 'color' => 'danger'])->render();

        $this->assertStringContainsString('<i class="label-chip-dot label-chip-dot-danger"></i>', $html);
        $this->assertStringNotContainsString('style=', $html);
        $this->assertStringNotContainsString('text-bg-danger', $html);
    }

    /** @test */
    public function explicit_hex_colors_are_used_for_the_dot()
    {
        $html = Badge::create(new TridentTheme(), ['text' => 'Lollobrigida', 'color' => '#EE1212'])->render();

        $this->assertStringContainsString('<span class="label-chip">', $html);
        $this->assertStringContainsString('style="background-color: #EE1212"', $html);
        $this->assertStringNotContainsString('#FFFFFF', $html);
    }

    /** @test */
    public function boolean_color_definitions_are_supported()
    {
        $badge = Badge::create(new TridentTheme(), ['text' => '$model', 'color' => ['bool' => ['success', '#123456']]]);

        $this->assertStringContainsString('label-chip-dot-success', $badge->render(true));
        $this->assertStringContainsString('background-color: #123456', $badge->render(false));
    }

    /** @test */
    public function it_renders_a_classic_badge_if_requested()
    {
        $html = Badge::create(new TridentTheme(), ['text' => 'Expired', 'color' => 'danger', 'classic' => true])->render();

        $this->assertStringContainsString('class="badge rounded-pill text-bg-danger', $html);
        $this->assertStringNotContainsString('label-chip', $html);
        $this->assertStringNotContainsString('classic', $html);
    }

    /** @test */
    public function classic_badges_use_the_explicit_color_as_background()
    {
        $html = Badge::create(new TridentTheme(), ['text' => 'McQueen', 'color' => '#333333', 'classic' => '1'])->render();

        $this->assertStringContainsString('class="badge rounded-pill', $html);
        $this->assertStringContainsString('background-color: #333333', $html);
        $this->assertStringContainsString('color: #FFFFFF', $html);
    }

    /** @test */
    public function title_class_and_conditional_rendering_work_with_label_chips()
    {
        $m = new \stdClass();
        $m->text = 'Text <b>';
        $m->attr = 'Some Title';
        $m->visible = true;
        $badge = Badge::create(new TridentTheme(), [
            'text' => '$model.text',
            'title' => fn ($m) => $m->attr,
            'class' => 'ms-1',
            'onlyIf' => '$model.visible',
        ]);

        $html = $badge->render($m);
        $this->assertStringContainsString('<span class="label-chip ms-1" title="Some Title">', $html);
        $this->assertStringContainsString('Text &lt;b&gt;</span>', $html);

        $m->visible = false;
        $this->assertSame('', $badge->render($m));
    }
}
