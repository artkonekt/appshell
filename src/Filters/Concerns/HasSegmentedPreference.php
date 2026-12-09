<?php

declare(strict_types=1);

/**
 * Contains the HasSegmentedPreference trait.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Filters\Concerns;

/**
 * Lets a filter tell themes that support it (eg. Trident) whether to display it as a segmented control.
 * Themes without segmented controls ignore it.
 */
trait HasSegmentedPreference
{
    /** Null means: let the theme decide */
    private ?bool $segmented = null;

    /**
     * Displays the filter as a segmented control, regardless of the number of its options,
     * and even if another filter that comes earlier would qualify for it
     */
    public function displayAsSegmented(): self
    {
        $this->segmented = true;

        return $this;
    }

    /** Prevents themes from displaying the filter as a segmented control */
    public function neverDisplayAsSegmented(): self
    {
        $this->segmented = false;

        return $this;
    }

    public function segmentedPreference(): ?bool
    {
        return $this->segmented;
    }
}
