<?php

declare(strict_types=1);

/**
 * Contains the PreferencesController class.
 *
 * @copyright   Copyright (c) 2019 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2019-06-05
 *
 */

namespace Konekt\AppShell\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Konekt\AppShell\Preferences\ColorSchemePreference;
use Konekt\AppShell\Preferences\SidebarCollapsedPreference;
use Konekt\Gears\Facades\Preferences;

class PreferencesController extends BaseController
{
    public function index()
    {
        return view('appshell::preferences.index', $this->processViewData(__METHOD__, [
            'tree' => app('appshell.preferences_tree')
        ]));
    }

    public function update(Request $request)
    {
        Preferences::update($request->get('preferences'));
        app('appshell.preferences_tree_builder')->bustCache();

        flash()->success(__('Preferences have been saved'));

        return redirect()->route('appshell.preferences.index');
    }

    /** Saves the color scheme preference alone, eg. when it's picked in the account menu */
    public function updateColorScheme(Request $request): JsonResponse
    {
        $colorSchemes = theme()->colorSchemes();
        $request->validate([
            'color_scheme' => ['required', 'string', Rule::in(array_keys($colorSchemes))],
        ]);

        $id = $request->input('color_scheme');
        Preferences::set(ColorSchemePreference::KEY, $id);
        app('appshell.preferences_tree_builder')->bustCache();

        return new JsonResponse(['id' => $id, 'name' => $colorSchemes[$id]->name()]);
    }

    /** Saves whether the sidebar's menu column is collapsed (hidden until hovering the apps) */
    public function updateSidebar(Request $request): JsonResponse
    {
        $request->validate([
            'collapsed' => ['required', 'boolean'],
        ]);

        $collapsed = $request->boolean('collapsed');
        Preferences::set(SidebarCollapsedPreference::KEY, $collapsed);

        return new JsonResponse(['collapsed' => $collapsed]);
    }
}
