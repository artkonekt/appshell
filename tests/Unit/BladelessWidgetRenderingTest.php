<?php

declare(strict_types=1);

/**
 * Contains the BladelessWidgetRenderingTest class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\HtmlString;
use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\AppShellTheme;
use Konekt\AppShell\Theme\TridentTheme;
use Konekt\AppShell\Widgets\Badge;
use Konekt\AppShell\Widgets\Link;
use Konekt\AppShell\Widgets\MultiText;
use Konekt\AppShell\Widgets\Support\StockView;
use Konekt\AppShell\Widgets\Text;

class BladelessWidgetRenderingTest extends TestCase
{
    private array $tempDirs = [];

    public function setUp(): void
    {
        parent::setUp();

        StockView::flushCache();
        StockView::enableBladeBypass();
        Route::get('/testing-users/{user}', ['as' => 'testing-user']);
    }

    protected function tearDown(): void
    {
        StockView::flushCache();
        StockView::enableBladeBypass();
        foreach ($this->tempDirs as $dir) {
            array_map('unlink', glob("$dir/widgets/*"));
            rmdir("$dir/widgets");
            rmdir($dir);
        }

        parent::tearDown();
    }

    /** @test */
    public function the_stock_views_of_the_frequently_used_widgets_are_not_rendered_via_blade()
    {
        $renderedViews = [];
        Event::listen('composing: *', function (string $event) use (&$renderedViews) {
            $renderedViews[] = $event;
        });

        foreach ([new AppShellTheme(), new TridentTheme()] as $theme) {
            Text::create($theme, ['text' => 'Hello', 'wrap' => 'span'])->render();
            Link::create($theme, ['text' => 'Hello', 'url' => ['path' => '/hello']])->render();
            Badge::create($theme, ['text' => 'Hello', 'color' => 'success'])->render();
            MultiText::create($theme, [
                'primary' => ['text' => 'Hello', 'url' => ['path' => '/hello'], 'extras' => [['badge' => 'New']]],
                'secondary' => ['text' => 'World'],
            ])->render();
        }

        $this->assertEmpty($renderedViews);
    }

    /** @test */
    public function the_text_widget_output_is_identical_to_the_blade_rendered_one()
    {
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
                $this->assertIdenticalOutputs(fn (Theme $theme) => Text::create($theme, ['text' => $text] + $variant));
            }
        }
    }

    /** @test */
    public function the_link_widget_output_is_identical_to_the_blade_rendered_one()
    {
        $variants = [
            ['text' => 'Plain', 'url' => ['path' => '/plain']],
            ['text' => '$model.name', 'url' => ['path' => '/search?q="x"&y=<z>']],
            ['text' => ['text' => '$model.name', 'wrap' => 'span', 'bold' => true], 'url' => ['route' => 'testing-user', 'parameters' => ['$model.count']]],
            ['text' => '$model.html', 'url' => ['route' => 'testing-user', 'parameters' => ['$model.count']]],
            ['text' => '$model.name', 'url' => ['path' => '/x'], 'onlyIf' => '$model.nothing'],
            ['text' => '$model.name', 'url' => ['path' => '/x'], 'onlyIf' => '$model.count'],
            ['text' => '$model.name', 'url' => ['path' => '/x', 'onlyIf' => '$model.nothing']],
            ['text' => '$model.name', 'url' => fn ($m) => "/custom/{$m->count}?a&b"],
        ];

        foreach ($variants as $variant) {
            $this->assertIdenticalOutputs(fn (Theme $theme) => Link::create($theme, $variant));
        }
    }

    /** @test */
    public function the_badge_widget_output_is_identical_to_the_blade_rendered_one()
    {
        $variants = [
            ['text' => 'Plain'],
            ['text' => '$model.name', 'color' => 'success'],
            ['text' => '$model.name', 'color' => '#ff0000', 'class' => 'extra', 'title' => 'A "title"'],
            ['text' => '$model.count', 'color' => ['bool' => ['success', 'danger']], 'style' => 'margin: 0'],
            ['text' => '$model.name', 'color' => 'info', 'title' => fn ($m) => "Count: {$m->count} & more"],
            ['text' => '$model.name', 'color' => 'warning', 'onlyIf' => '$model.nothing'],
            ['text' => '$model.name', 'color' => 'warning', 'classic' => true],
            ['text' => '$model.amount', 'modifier' => 'text_if_empty:N/A', 'wrap' => 'div'],
        ];

        foreach ($variants as $variant) {
            $this->assertIdenticalOutputs(fn (Theme $theme) => Badge::create($theme, $variant));
        }
    }

    /** @test */
    public function the_multi_text_widget_output_is_identical_to_the_blade_rendered_one()
    {
        $variants = [
            ['primary' => ['text' => '$model.name'], 'secondary' => null],
            ['primary' => ['text' => '$model.name'], 'secondary' => ['text' => '$model.count pcs']],
            [
                'primary' => [
                    'text' => '$model.name',
                    'url' => ['route' => 'testing-user', 'parameters' => ['$model.count']],
                    'extras' => [
                        ['text' => '$model.amount'],
                        ['html' => '<i class="x"></i>'],
                        ['badge' => 'New', 'color' => 'success'],
                        ['badge' => 'Hidden', 'onlyIf' => '$model.nothing'],
                        ['icon' => 'user'],
                    ],
                ],
                'secondary' => ['text' => '$model.amount', 'url' => ['path' => '/amount']],
            ],
            ['primary' => ['text' => ['text' => '$model.name', 'modifier' => 'text_if_empty:-'], 'url' => ['path' => '/x']], 'secondary' => ['html' => '<b>$model.count</b>']],
        ];

        foreach ($variants as $variant) {
            $this->assertIdenticalOutputs(fn (Theme $theme) => MultiText::create($theme, $variant));
        }
    }

    /** @test */
    public function overridden_widget_views_get_rendered_via_blade()
    {
        $appshell = $this->overrideViews('appshell', ['text' => 'Text: {{ $text }}', 'link' => 'Link: {!! $text !!} @ {{ $url }}']);
        $trident = $this->overrideViews('trident', ['badge' => 'Badge: {!! $content !!}', 'multi_text' => 'Multi: {!! $primary->render($model) !!}']);

        $this->assertEquals('Text: Hello', Text::create($appshell, ['text' => 'Hello'])->render());
        $this->assertEquals('Link: Text: Hello @ http://localhost/hello', Link::create($appshell, ['text' => 'Hello', 'url' => ['path' => '/hello']])->render());
        $this->assertEquals('Badge: Hello', Badge::create($trident, ['text' => 'Hello'])->render());
        $this->assertEquals('Multi: <span class="fw-bolder">Hello</span>', MultiText::create($trident, ['primary' => ['text' => 'Hello'], 'secondary' => null])->render());
    }

    /** @test */
    public function the_blade_bypass_can_be_disabled()
    {
        $renderedViews = [];
        Event::listen('composing: *', function (string $event) use (&$renderedViews) {
            $renderedViews[] = $event;
        });

        StockView::disableBladeBypass();
        Text::create(new TridentTheme(), ['text' => 'Hello'])->render();

        $this->assertEquals(['composing: trident::widgets.text'], $renderedViews);
    }

    /** Renders the widget with both themes, both with and without Blade, and asserts the outputs are the same */
    private function assertIdenticalOutputs(callable $widgetFactory): void
    {
        $model = $this->model();
        foreach ([new AppShellTheme(), new TridentTheme()] as $theme) {
            StockView::enableBladeBypass();
            $withoutBlade = $widgetFactory($theme)->render($model);

            StockView::disableBladeBypass();
            $withBlade = $widgetFactory($theme)->render($model);

            $this->assertSame($withBlade, $withoutBlade, get_class($theme) . ' output differs');
        }
        StockView::enableBladeBypass();
    }

    private function overrideViews(string $namespace, array $views): Theme
    {
        $theme = 'trident' === $namespace ? new TridentTheme() : new AppShellTheme();

        $dir = sys_get_temp_dir() . "/appshell-$namespace-override-" . uniqid();
        mkdir("$dir/widgets", 0777, true);
        foreach ($views as $name => $content) {
            file_put_contents("$dir/widgets/$name.blade.php", $content);
        }
        $this->tempDirs[] = $dir;

        View::prependNamespace($namespace, $dir);
        StockView::flushCache();

        return $theme;
    }

    private function model(): object
    {
        return new class () {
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
    }
}
