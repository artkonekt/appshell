<?php

declare(strict_types=1);

/**
 * Contains the UiConfig class.
 *
 * @copyright   Copyright (c) 2020 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2020-10-17
 *
 */

namespace Konekt\AppShell\Ui;

use Konekt\AppShell\Contracts\ColorScheme;
use Konekt\AppShell\Settings\UiLogoUriOnDarkSetting;
use Konekt\AppShell\Settings\UiLogoUriSetting;
use Konekt\AppShell\Settings\UiNameSetting;
use Konekt\AppShell\Settings\UiThemeSetting;
use Konekt\Gears\Facades\Settings;

/**
 * @property-read string $name
 * @property-read string $url
 */
final class UiConfig
{
    public bool $useMix;

    /** property name => Setting name */
    private static array $settingBased = [
        'name' => UiNameSetting::KEY,
        'theme' => UiThemeSetting::KEY,
        'logoUri' => UiLogoUriSetting::KEY,
        'logoUriOnDark' => UiLogoUriOnDarkSetting::KEY,
    ];

    private array $data;

    public function __construct(array $uiConfiguration)
    {
        $this->data = $uiConfiguration;
        $this->useMix = (bool) ($uiConfiguration['use_mix'] ?? false);
        $this->fixMissingDefaults();
    }

    public function __get(string $name)
    {
        if (isset(self::$settingBased[$name])) {
            return Settings::get(self::$settingBased[$name]);
        }

        return $this->data[$name];
    }

    /** Returns the logo that fits the color scheme: the one for dark backgrounds if the scheme has a dark chrome and there's such a logo */
    public function logoUriFor(ColorScheme $colorScheme): ?string
    {
        if ($colorScheme->hasDarkChrome() && !empty($logoOnDark = $this->logoUriOnDark)) {
            return $logoOnDark;
        }

        return $this->logoUri;
    }

    public function isSearchEnabled(): bool
    {
        return (bool) ($this->data['routes']['search'] ?? null);
    }

    private function fixMissingDefaults(): void
    {
        if (!isset($this->data['routes'])) {
            $this->data['routes']['login'] = 'login';
            $this->data['routes']['logout'] = 'logout';
            $this->data['routes']['search'] = null;
        }

        if (!isset($this->data['quick_links'])) {
            $this->data['quick_links']['enabled'] = true;
        }
    }
}
