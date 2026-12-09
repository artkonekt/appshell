<?php

declare(strict_types=1);

/**
 * Contains the App class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Apps;

use Illuminate\Support\Collection;
use Konekt\Menu\Item;

/**
 * An app is a major area of the application, shown in the app bar.
 * The menu items of the active app are shown in the sidebar menu.
 *
 * Apps are not stored separately, they're derived from the root items of the AppShell menu:
 * every root item that has children is an app. The menu item data can fine-tune them:
 *  - `app`: set to false to opt-out, ie. keep the item as a plain menu group
 *  - `icon`: the (abstract) icon of the app
 *  - `placement`: `primary` (default) or `secondary` (bottom of the app bar, eg. settings)
 *  - `home`: the URL the app icon links to, defaults to the first allowed link of the app
 */
final class App
{
    /**
     * @param Collection<int, Item> $items The top level menu items of the app
     */
    public function __construct(
        public readonly string $name,
        public readonly string $title,
        public readonly ?string $icon,
        public readonly AppPlacement $placement,
        private readonly Collection $items,
        private readonly ?string $home = null,
        private readonly ?Item $menuItem = null,
    ) {
    }

    public static function fromMenuItem(Item $item): self
    {
        $home = $item->data('home');
        if (null === $home && $item->hasLink()) {
            $home = $item->url();
        }

        return new self(
            name: $item->name,
            title: strip_tags((string) $item->title),
            icon: $item->data('icon'),
            placement: AppPlacement::tryFrom((string) $item->data('placement')) ?? AppPlacement::Primary,
            items: $item->children()->values(),
            home: $home,
            menuItem: $item,
        );
    }

    /**
     * Returns whether a menu item is meant to be an app
     */
    public static function isApp(Item $item): bool
    {
        return !$item->hasParent() && false !== $item->data('app') && $item->hasChildren();
    }

    /**
     * Returns the top level menu items of the app that the current user is allowed to see
     *
     * @return Collection<int, Item>
     */
    public function items(): Collection
    {
        return $this->items->filter(fn (Item $item) => $item->isAllowed())->values();
    }

    /**
     * The menu item the app was created from (null for the implicit default app)
     */
    public function menuItem(): ?Item
    {
        return $this->menuItem;
    }

    /**
     * An app is visible if the user is allowed to access at least one of its links
     */
    public function isAllowed(): bool
    {
        if (null !== $this->menuItem && !$this->menuItem->isAllowed()) {
            return false;
        }

        return null !== $this->home || null !== $this->firstAllowedUrl($this->items);
    }

    /**
     * Returns whether the current page belongs to any of the app's menu items
     */
    public function containsActiveItem(): bool
    {
        if (null !== $this->menuItem && $this->menuItem->isItemOrLinkActive()) {
            return true;
        }

        return $this->hasActiveItem($this->items);
    }

    /**
     * The URL the app icon points to
     */
    public function url(): ?string
    {
        return $this->home ?? $this->firstAllowedUrl($this->items);
    }

    private function hasActiveItem(Collection $items): bool
    {
        foreach ($items as $item) {
            /** @var Item $item */
            if ($item->isItemOrLinkActive() || $this->hasActiveItem($item->children())) {
                return true;
            }
        }

        return false;
    }

    private function firstAllowedUrl(Collection $items): ?string
    {
        foreach ($items as $item) {
            /** @var Item $item */
            if (!$item->isAllowed()) {
                continue;
            }

            if ($item->hasLink()) {
                return $item->url();
            }

            if (null !== $url = $this->firstAllowedUrl($item->children())) {
                return $url;
            }
        }

        return null;
    }
}
