<?php

declare(strict_types=1);

/**
 * Contains the RespondsWithFilteredList trait.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Http\Concerns;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Konekt\AppShell\Contracts\Widget;
use Konekt\AppShell\Widgets\FilterSet;

/**
 * For controllers of list pages, whose filter set uses the async loader:
 * the requests of the async loader get only the filtered list fragment of the view
 */
trait RespondsWithFilteredList
{
    /**
     * @param array $outOfBandFragments Further fragments to include in the async response. Their root elements
     *                                  need an `id` and the `data-filtered-list-oob` attribute, and they replace
     *                                  the elements with the same id on the page (eg. buttons that depend on the filters)
     */
    protected function filteredListResponse(View $view, FilterSet|Widget $filterset, array $outOfBandFragments = [], ?Request $request = null): View|Response
    {
        if (!$filterset instanceof FilterSet || !$filterset->usesAsyncLoader()) {
            return $view;
        }

        $request ??= request();
        $fragment = $filterset->asyncFragment();

        if ($fragment !== $request->header(FilterSet::ASYNC_REQUEST_HEADER)) {
            return response($view)->header('Vary', FilterSet::ASYNC_REQUEST_HEADER);
        }

        // The view gets rendered once, and the fragments are picked from it; if the fragment is missing, it's the
        // entire page (the async loader looks the list up in it anyway, and falls back to a full page load if absent)
        $names = array_merge([$fragment], $outOfBandFragments);
        $html = $view->render(function (View $view) use ($names, $fragment) {
            $factory = $view->getFactory();
            if (null === $factory->getFragment($fragment)) {
                return null;
            }

            return implode('', array_map(fn (string $name) => $factory->getFragment($name, ''), $names));
        });

        // Never store it in the browser's cache, otherwise it could show the fragment instead of the page for the same URL
        return response($html)
            ->header('Vary', FilterSet::ASYNC_REQUEST_HEADER)
            ->header('Cache-Control', 'no-store, private');
    }
}
