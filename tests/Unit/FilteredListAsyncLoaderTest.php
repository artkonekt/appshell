<?php

declare(strict_types=1);

/**
 * Contains the FilteredListAsyncLoaderTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View as ViewFactory;
use Illuminate\View\View;
use Konekt\AppShell\Filters\Filters;
use Konekt\AppShell\Filters\Generic\BoolTriState;
use Konekt\AppShell\Http\Concerns\RespondsWithFilteredList;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\TridentTheme;
use Konekt\AppShell\Widgets\FilterSet;
use PHPUnit\Framework\Attributes\Test;

class FilteredListAsyncLoaderTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        ViewFactory::addNamespace('test', dirname(__DIR__) . '/Dummies/views');
    }

    #[Test] public function filtersets_dont_use_the_async_loader_by_default()
    {
        $filterset = $this->filterset();

        $this->assertFalse($filterset->usesAsyncLoader());
        $this->assertNull($filterset->asyncFragment());
    }

    #[Test] public function the_async_loader_uses_the_filtered_list_fragment_by_default()
    {
        $filterset = $this->filterset();

        $this->assertSame($filterset, $filterset->useAsyncLoader());
        $this->assertTrue($filterset->usesAsyncLoader());
        $this->assertEquals('filtered-list', $filterset->asyncFragment());
    }

    #[Test] public function a_custom_fragment_name_can_be_used()
    {
        $this->assertEquals('orders', $this->filterset()->useAsyncLoader('orders')->asyncFragment());
    }

    #[Test] public function the_trident_filterset_tells_the_fragment_name_to_the_frontend()
    {
        $this->assertStringNotContainsString('data-filterset-async', $this->filterset()->render());
        $this->assertStringContainsString('data-filterset-async="orders"', $this->filterset()->useAsyncLoader('orders')->render());
    }

    #[Test] public function the_filtered_list_component_renders_the_root_element_of_the_list()
    {
        $html = Blade::render('<x-appshell::filtered-list class="mt-2">items</x-appshell::filtered-list>');

        $this->assertMatchesRegularExpression('/<div data-filtered-list="filtered-list" class="mt-2">\s*items\s*<\/div>/', $html);
    }

    #[Test] public function the_filtered_list_component_accepts_a_custom_name_and_tag()
    {
        $html = Blade::render('<x-appshell::filtered-list name="orders" tag="section">items</x-appshell::filtered-list>');

        $this->assertStringContainsString('<section data-filtered-list="orders">', $html);
    }

    #[Test] public function the_view_is_returned_as_is_if_the_filterset_doesnt_use_the_async_loader()
    {
        $view = view('test::filtered-list-page', ['status' => 'open']);

        $this->assertSame($view, $this->respond($view, $this->filterset(), [], $this->request()));
    }

    #[Test] public function regular_requests_get_the_entire_page()
    {
        $response = $this->respond(view('test::filtered-list-page', ['status' => 'open']), $this->filterset()->useAsyncLoader(), [], $this->request());

        $this->assertInstanceOf(Response::class, $response);
        $this->assertStringContainsString('<html>', $response->getContent());
        $this->assertStringContainsString('Status: open', $response->getContent());
        $this->assertEquals(FilterSet::ASYNC_REQUEST_HEADER, $response->headers->get('Vary'));
        $this->assertStringNotContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    #[Test] public function the_async_loader_requests_get_only_the_filtered_list_fragment()
    {
        $response = $this->respond(view('test::filtered-list-page', ['status' => 'open']), $this->filterset()->useAsyncLoader(), [], $this->request('filtered-list'));

        $html = $response->getContent();
        $this->assertStringNotContainsString('<html>', $html);
        $this->assertStringNotContainsString('new-button', $html);
        $this->assertMatchesRegularExpression('/^<div data-filtered-list="filtered-list">\s*<p>Status: open<\/p>\s*<\/div>$/', trim($html));
        $this->assertEquals(FilterSet::ASYNC_REQUEST_HEADER, $response->headers->get('Vary'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    #[Test] public function out_of_band_fragments_can_be_added_to_the_async_response()
    {
        $response = $this->respond(view('test::filtered-list-page', ['status' => 'open']), $this->filterset()->useAsyncLoader(), ['new-button'], $this->request('filtered-list'));

        $html = $response->getContent();
        $this->assertStringContainsString('<p>Status: open</p>', $html);
        $this->assertStringContainsString('<a id="new-button" data-filtered-list-oob href="/new?status=open">New</a>', $html);
        $this->assertStringNotContainsString('<html>', $html);
    }

    #[Test] public function custom_fragment_names_are_supported()
    {
        $view = view('test::filtered-list-page', ['status' => 'closed', 'fragmentName' => 'orders']);
        $response = $this->respond($view, $this->filterset()->useAsyncLoader('orders'), [], $this->request('orders'));

        $this->assertMatchesRegularExpression('/^<div data-filtered-list="orders">\s*<p>Status: closed<\/p>\s*<\/div>$/', trim($response->getContent()));
    }

    #[Test] public function requests_for_another_fragment_get_the_entire_page()
    {
        $response = $this->respond(view('test::filtered-list-page', ['status' => 'open']), $this->filterset()->useAsyncLoader(), [], $this->request('orders'));

        $this->assertStringContainsString('<html>', $response->getContent());
    }

    #[Test] public function the_entire_page_is_returned_if_the_view_has_no_such_fragment()
    {
        $response = $this->respond(view('test::unfragmented-page', ['status' => 'open']), $this->filterset()->useAsyncLoader(), ['new-button'], $this->request('filtered-list'));

        $this->assertStringContainsString('<html>', $response->getContent());
        $this->assertStringContainsString('<div data-filtered-list="filtered-list"><p>Status: open</p></div>', $response->getContent());
    }

    private function respond(View $view, FilterSet $filterset, array $outOfBandFragments, Request $request): View|Response
    {
        $controller = new class () {
            use RespondsWithFilteredList {
                filteredListResponse as public;
            }
        };

        return $controller->filteredListResponse($view, $filterset, $outOfBandFragments, $request);
    }

    private function request(?string $fragment = null): Request
    {
        $request = Request::create('/orders?status=open');
        if (null !== $fragment) {
            $request->headers->set(FilterSet::ASYNC_REQUEST_HEADER, $fragment);
        }

        return $request;
    }

    private function filterset(): FilterSet
    {
        return new FilterSet(new TridentTheme(), 'appshell.user.index', Filters::make([new BoolTriState('active', 'Active', 'Inactive', 'All')]));
    }
}
