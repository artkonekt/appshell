<?php

declare(strict_types=1);

/**
 * Contains the TridentTheme class.
 *
 * @copyright   Copyright (c) 2023 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2023-06-07
 *
 */

namespace Konekt\AppShell\Theme;

use Illuminate\Support\Facades\View;
use Konekt\AppShell\Contracts\Theme;

class TridentTheme implements Theme
{
    use IsGenericTheme;

    public const ID = 'trident';

    private static string $name = 'Trident';

    private static string $viewNamespace = 'trident';

    private static bool $viewNamespaceRegistered = false;

    private array $layouts = [
        'private' => 'trident::layouts.private',
        'public' => 'trident::layouts.public',
        'print' => 'trident::layouts.print',
    ];

    public function __construct()
    {
        if (!self::$viewNamespaceRegistered) {
            View::addNamespace(self::$viewNamespace, dirname(__DIR__) . '/resources/themes/trident/views');
        }
    }

    protected function defineColorSchemes(): array
    {
        return [
            new ColorScheme('zinc', 'Zinc', [
                ThemeColor::PRIMARY => '#041727',
                ThemeColor::SECONDARY => '#E8E8E4',
                ThemeColor::INFO => '#146EBE',
                ThemeColor::SUCCESS => '#9593C4',
                ThemeColor::WARNING => '#FFB072',
                ThemeColor::DANGER => '#CF5F89',
                ThemeColor::TEXT => '#0D1D32',
                ThemeColor::DARK => '#0D1D32',
                ThemeColor::LIGHT => '#F1F0F0',
                ThemeColor::MUTED => '#c6bfc7',
                ColorScheme::NONE_COLOR_KEY => '#444444',
            ], swatch: ['#E8E8E4', '#041727']),
            // The colors of the AppShell 4 theme; keep in sync with sass/schemes/_slate-blue.sass
            new ColorScheme('slate-blue', 'Slate blue', [
                ThemeColor::PRIMARY => '#385170',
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
            ], darkChrome: true, swatch: ['#0E1C2C', '#29C79C']),
            // Radix Colors v3 (slate) with the Tailwind sky accent; keep in sync with sass/schemes/_sky.sass
            new ColorScheme('sky', 'Sky', [
                ThemeColor::PRIMARY => '#0369A1',
                ThemeColor::SECONDARY => '#8B8D98',
                ThemeColor::INFO => '#00A2C7',
                ThemeColor::SUCCESS => '#30A46C',
                ThemeColor::WARNING => '#FFC53D',
                ThemeColor::DANGER => '#CE2C31',
                ThemeColor::TEXT => '#1C2024',
                ThemeColor::DARK => '#1C2024',
                ThemeColor::LIGHT => '#F0F0F3',
                ThemeColor::MUTED => '#8B8D98',
                ColorScheme::NONE_COLOR_KEY => '#60646C',
            ]),
        ];
    }
}
