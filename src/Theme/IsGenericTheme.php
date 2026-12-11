<?php

declare(strict_types=1);

/**
 * Contains the IsGenericTheme trait.
 *
 * @copyright   Copyright (c) 2020 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2020-03-22
 *
 */

namespace Konekt\AppShell\Theme;

use Illuminate\Support\Facades\Auth;
use Konekt\AppShell\Contracts\ColorScheme;
use Konekt\AppShell\Exceptions\UnknownLayoutException;
use Konekt\AppShell\Preferences\ColorSchemePreference;
use Konekt\Gears\Facades\Preferences;
use LogicException;

trait IsGenericTheme
{
    /** @var array<string, ColorScheme>|null */
    private ?array $colorSchemeInstances = null;

    private ?string $pickedColorScheme = null;

    private static ?string $defaultColorSchemeId = null;

    /**
     * Sets the theme's default color scheme, eg. in a service provider: TridentTheme::setDefaultColorScheme('slate-blue').
     * The default is the first color scheme of the theme, unless it's set; null restores that.
     */
    public static function setDefaultColorScheme(?string $id): void
    {
        self::$defaultColorSchemeId = $id;
    }

    public static function getName(): string
    {
        return self::$name;
    }

    public function layout(string $variant): string
    {
        if (!isset($this->layouts[$variant])) {
            throw new UnknownLayoutException(
                sprintf(
                    'Layout variant %s does not exist within the %s theme',
                    $variant,
                    $this->getName()
                )
            );
        }

        return $this->layouts[$variant];
    }

    public function themeColorToHex(?string $themeColorName): string
    {
        return $this->colorScheme()->themeColorToHex($themeColorName);
    }

    public function hexToThemeColor(string $hexColor): ?string
    {
        return $this->colorScheme()->hexToThemeColor($hexColor);
    }

    public function viewNamespace(): string
    {
        return self::$viewNamespace;
    }

    public function colorSchemes(): array
    {
        if (null === $this->colorSchemeInstances) {
            $this->colorSchemeInstances = [];
            foreach ($this->defineColorSchemes() as $colorScheme) {
                $this->colorSchemeInstances[$colorScheme->id()] = $colorScheme;
            }

            if (empty($this->colorSchemeInstances)) {
                throw new LogicException(sprintf('The %s theme must define at least one color scheme', $this->getName()));
            }
        }

        return $this->colorSchemeInstances;
    }

    public function defaultColorScheme(): ColorScheme
    {
        $colorSchemes = $this->colorSchemes();
        if (null === self::$defaultColorSchemeId) {
            return reset($colorSchemes);
        }

        return $colorSchemes[self::$defaultColorSchemeId] ?? throw new LogicException(
            sprintf(
                'The default color scheme of the %s theme is set to `%s`, but the theme has no such color scheme',
                $this->getName(),
                self::$defaultColorSchemeId,
            )
        );
    }

    public function colorScheme(): ColorScheme
    {
        // Guests have no preferences
        $id = $this->pickedColorScheme ?? (Auth::check() ? Preferences::get(ColorSchemePreference::KEY) : null);

        return (is_string($id) ? $this->colorSchemes()[$id] ?? null : null) ?? $this->defaultColorScheme();
    }

    public function withColorScheme(string $id): static
    {
        $clone = clone $this;
        $clone->pickedColorScheme = $id;

        return $clone;
    }

    /**
     * The theme's color schemes; the first one is the default
     *
     * @return ColorScheme[]
     */
    abstract protected function defineColorSchemes(): array;
}
