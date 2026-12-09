<?php

declare(strict_types=1);

/**
 * Contains the TextWidgetBladelessRenderingTest class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\HtmlString;
use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\AppShellTheme;
use Konekt\AppShell\Theme\TridentTheme;
use Konekt\AppShell\Widgets\Text;
use ReflectionProperty;

class TextWidgetBladelessRenderingTest extends TestCase
{
    protected function tearDown(): void
    {
        $this->setStockViewCache([]);

        parent::tearDown();
    }

    /** @test */
    public function the_stock_text_view_is_not_rendered_via_blade()
    {
        $renderedViews = [];
        Event::listen('composing: *', function (string $event) use (&$renderedViews) {
            $renderedViews[] = $event;
        });

        foreach ([new AppShellTheme(), new TridentTheme()] as $theme) {
            $this->assertEquals('<span>Hello</span>', Text::create($theme, ['text' => 'Hello', 'wrap' => 'span'])->render());
        }

        $this->assertEmpty($renderedViews);
    }

    /** @test */
    public function the_output_is_identical_to_the_blade_rendered_one_with_the_appshell_theme()
    {
        $this->assertIdenticalOutputs(new AppShellTheme());
    }

    /** @test */
    public function the_output_is_identical_to_the_blade_rendered_one_with_the_trident_theme()
    {
        $this->assertIdenticalOutputs(new TridentTheme());
    }

    /** @test */
    public function an_overridden_text_view_gets_rendered_via_blade()
    {
        $dir = sys_get_temp_dir() . '/appshell-text-override-' . uniqid();
        mkdir("$dir/widgets", 0777, true);
        file_put_contents("$dir/widgets/text.blade.php", 'Overridden: {{ $text }}');
        View::prependNamespace('appshell', $dir);

        try {
            $this->assertEquals('Overridden: Hello', Text::create(new AppShellTheme(), ['text' => 'Hello'])->render());
        } finally {
            unlink("$dir/widgets/text.blade.php");
            rmdir("$dir/widgets");
            rmdir($dir);
        }
    }

    private function assertIdenticalOutputs(Theme $theme): void
    {
        $model = new class () {
            public string $name = 'Fish & "Chips" <b>\'n\'</b>';
            public int $count = 7;
            public float $amount = 12.5;
            public ?string $nothing = null;
            public HtmlString $html;

            public function __construct()
            {
                $this->html = new HtmlString('<em>raw</em>');
            }
        };

        $texts = ['Plain', '$model.name', '$model.count', '$model.amount', '$model.nothing', '$model.html', '$model.count pcs of $model.name'];
        $variants = [
            [],
            ['wrap' => 'span'],
            ['wrap' => 'div', 'class' => 'some class', 'title' => 'A "title"'],
            ['bold' => true],
            ['bold' => true, 'class' => 'x'],
            ['color' => 'success'],
            ['color' => 'danger', 'bold' => true, 'wrap' => 'strong', 'class' => 'y'],
            ['color' => '#ff0000'],
            ['style' => 'color: red', 'wrap' => 'span'],
            ['prefix' => '[', 'suffix' => ' $model.name]'],
            ['prefix' => fn ($m) => '<' . $m->count, 'suffix' => '>', 'wrap' => 'i'],
            ['modifier' => 'text_if_empty:N/A', 'wrap' => 'span'],
            ['onlyIf' => '$model.nothing'],
        ];

        foreach ($texts as $text) {
            foreach ($variants as $variant) {
                $options = ['text' => $text] + $variant;

                $this->setStockViewCache([]);
                $withoutBlade = Text::create($theme, $options)->render($model);

                $this->setStockViewCache([$theme->viewNamespace() . '::widgets.text' => false]);
                $withBlade = Text::create($theme, $options)->render($model);

                $this->assertSame($withBlade, $withoutBlade, 'Options: ' . json_encode(array_map(fn ($o) => is_callable($o) ? 'fn' : $o, $options)));
            }
        }
    }

    private function setStockViewCache(array $value): void
    {
        (new ReflectionProperty(Text::class, 'usesStockView'))->setValue(null, $value);
    }
}
