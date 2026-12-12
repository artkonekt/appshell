@extends($theme->layout('private'))

@section('title')Dashboard
@endsection

@php
    $user = auth()->user();
    $firstName = \Illuminate\Support\Str::before($user?->name ?: 'John Doe', ' ');
    $greeting = match (true) {
        now()->hour < 12 => 'Good morning',
        now()->hour < 18 => 'Good afternoon',
        default => 'Good evening',
    };
    $avatar = fn (string $email, int $size = 64) => avatar_image_url((object) ['email' => $email], $size);

    $stats = [
        ['label' => 'Revenue today', 'value' => '18,420', 'unit' => 'EUR', 'bar' => 74, 'marker' => 60, 'variant' => 'success', 'delta' => '+12.4%', 'deltaVariant' => 'success', 'note' => 'vs. last Saturday'],
        ['label' => 'Orders', 'value' => '146', 'unit' => null, 'bar' => 58, 'marker' => 70, 'variant' => null, 'delta' => '−4.1%', 'deltaVariant' => 'warning', 'note' => 'behind the daily target'],
        ['label' => 'Conversion rate', 'value' => '3.2', 'unit' => '%', 'bar' => 64, 'marker' => 50, 'variant' => 'info', 'delta' => '+0.3 pp', 'deltaVariant' => 'success', 'note' => 'target: 2.5%'],
        ['label' => 'Avg. order value', 'value' => '126.16', 'unit' => 'EUR', 'bar' => 81, 'marker' => 80, 'variant' => null, 'delta' => 'on track', 'deltaVariant' => 'primary', 'note' => 'target: 125 EUR'],
        ['label' => 'Refund rate', 'value' => '1.8', 'unit' => '%', 'bar' => 72, 'marker' => 40, 'variant' => 'danger', 'delta' => '+0.6 pp', 'deltaVariant' => 'danger', 'note' => 'limit: 1.0%'],
    ];

    $orders = [
        ['number' => 'NW-10482', 'customer' => 'Emma Lindqvist', 'email' => 'emma.lindqvist@example.com', 'placed' => '2 min ago', 'payment' => ['Paid', 'success'], 'fulfillment' => ['Unfulfilled', 'warning'], 'total' => '249.00'],
        ['number' => 'NW-10481', 'customer' => 'Kofi Mensah', 'email' => 'kofi.mensah@example.com', 'placed' => '14 min ago', 'payment' => ['Pending', 'warning'], 'fulfillment' => ['Unfulfilled', 'warning'], 'total' => '89.90'],
        ['number' => 'NW-10480', 'customer' => 'Sofía Herrera', 'email' => 'sofia.herrera@example.com', 'placed' => '38 min ago', 'payment' => ['Paid', 'success'], 'fulfillment' => ['Partially shipped', 'info'], 'total' => '1,204.50'],
        ['number' => 'NW-10479', 'customer' => 'Northwind Retail GmbH', 'email' => 'purchasing@example.org', 'placed' => '1 h ago', 'payment' => ['Paid', 'success'], 'fulfillment' => ['Shipped', 'success'], 'total' => '3,860.00'],
        ['number' => 'NW-10478', 'customer' => 'Liam O’Connor', 'email' => 'liam.oconnor@example.com', 'placed' => '2 h ago', 'payment' => ['Failed', 'danger'], 'fulfillment' => ['On hold', 'secondary'], 'total' => '64.00'],
        ['number' => 'NW-10477', 'customer' => 'Hana Watanabe', 'email' => 'hana.watanabe@example.com', 'placed' => '3 h ago', 'payment' => ['Refunded', 'secondary'], 'fulfillment' => ['Returned', 'danger'], 'total' => '172.40'],
        ['number' => 'NW-10476', 'customer' => 'Mateo Rossi', 'email' => 'mateo.rossi@example.com', 'placed' => '5 h ago', 'payment' => ['Paid', 'success'], 'fulfillment' => ['Shipped', 'success'], 'total' => '418.75'],
    ];

    $products = [
        ['name' => 'Merino Trail Hoodie', 'sku' => 'MTH-204', 'color' => '#4f7cac', 'sold' => 412, 'revenue' => '18,540', 'delta' => '+18%', 'variant' => 'success'],
        ['name' => 'Alpine Down Jacket', 'sku' => 'ADJ-110', 'color' => '#c05746', 'sold' => 168, 'revenue' => '33,432', 'delta' => '+6%', 'variant' => 'success'],
        ['name' => 'Waxed Canvas Backpack', 'sku' => 'WCB-031', 'color' => '#8a6d3b', 'sold' => 231, 'revenue' => '20,559', 'delta' => '−3%', 'variant' => 'warning'],
        ['name' => 'Wool Beanie (2-pack)', 'sku' => 'WBN-002', 'color' => '#5b8c5a', 'sold' => 590, 'revenue' => '11,210', 'delta' => '+41%', 'variant' => 'success'],
    ];

    $lowStock = [
        ['name' => 'Alpine Down Jacket — M / Rust', 'sku' => 'ADJ-110-M-RS', 'left' => 3, 'runsOut' => 'in ~2 days', 'variant' => 'danger'],
        ['name' => 'Merino Trail Hoodie — L / Navy', 'sku' => 'MTH-204-L-NV', 'left' => 9, 'runsOut' => 'in ~5 days', 'variant' => 'warning'],
        ['name' => 'Insulated Bottle 750ml', 'sku' => 'IBT-750', 'left' => 14, 'runsOut' => 'in ~6 days', 'variant' => 'warning'],
    ];

    $customers = [
        ['name' => 'Northwind Retail GmbH', 'email' => 'purchasing@example.org', 'orders' => 38, 'ltv' => '48,210', 'vip' => true],
        ['name' => 'Sofía Herrera', 'email' => 'sofia.herrera@example.com', 'orders' => 21, 'ltv' => '6,904', 'vip' => true],
        ['name' => 'Emma Lindqvist', 'email' => 'emma.lindqvist@example.com', 'orders' => 12, 'ltv' => '2,318', 'vip' => false],
    ];

    $campaigns = [
        ['name' => 'Holiday Sale 2026', 'meta' => '−20% sitewide · ends Dec 23', 'color' => '#c05746', 'revenue' => '€9.4k'],
        ['name' => 'Free shipping weekend', 'meta' => 'Orders over €50 · ends tomorrow', 'color' => '#4f7cac', 'revenue' => '€3.1k'],
        ['name' => 'December newsletter', 'meta' => '12,480 recipients · 41% opened', 'color' => '#5b8c5a', 'revenue' => '€1.7k'],
    ];

    // Deterministic, made-up revenue figures for the chart
    $daily = collect(range(89, 0))->map(function (int $ago) {
        $date = now()->subDays($ago);
        $base = 14000 + 3500 * sin($ago / 5) + ($ago * 37 % 1900);
        $current = (int) round($date->isWeekend() ? $base * 1.25 : $base);

        return ['label' => $date->format('M j'), 'current' => $current, 'previous' => (int) round($current * (0.8 + ($ago * 13 % 25) / 100))];
    });
    $monthly = collect(range(11, 0))->map(function (int $ago) {
        $current = (int) round(380000 + 60000 * cos($ago / 2) + ($ago * 7919 % 45000));

        return ['label' => now()->subMonthsNoOverflow($ago)->format('M'), 'current' => $current, 'previous' => (int) round($current * (0.78 + ($ago * 17 % 20) / 100))];
    });
    $chartData = [
        '7d' => $daily->slice(-7)->values(),
        '30d' => $daily->slice(-30)->values(),
        '90d' => $daily->values(),
        '12m' => $monthly->values(),
    ];
@endphp

@push('page-actions')
    <x-appshell::button variant="outline-secondary" size="sm" icon="download" id="dashboard-export">Export</x-appshell::button>
    <div class="dropdown d-inline-block">
        <x-appshell::button variant="primary" size="sm" icon="+" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">New</x-appshell::button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><h6 class="dropdown-header">Create</h6></li>
            <li><a class="dropdown-item dropdown-item-icon" href="#" data-bs-toggle="modal" data-bs-target="#dashboard-new-order">{!! icon('file') !!} Order</a></li>
            <li><a class="dropdown-item dropdown-item-icon" href="#" data-bs-toggle="modal" data-bs-target="#dashboard-new-customer">{!! icon('user') !!} Customer</a></li>
            <li><a class="dropdown-item dropdown-item-icon" href="#" data-bs-toggle="modal" data-bs-target="#dashboard-new-discount">{!! icon('tag') !!} Discount code</a></li>
            <li><a class="dropdown-item dropdown-item-icon disabled" aria-disabled="true">{!! icon('image') !!} Product (no permission)</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item dropdown-item-icon" href="#" data-bs-toggle="modal" data-bs-target="#dashboard-invite">{!! icon('users') !!} Invite a teammate</a></li>
        </ul>
    </div>
@endpush

@section('content')
<div class="page-with-rail">
    <div class="page-main">

        <div class="page-intro">
            <h1 class="page-intro-title">{{ $greeting }}, {{ $firstName }}</h1>
            <p class="page-intro-subtitle">Here's how Northwind Outfitters is doing today, {{ now()->format('l, F j') }}.</p>
        </div>

        <x-appshell::alert variant="info" :dismissable="true" class="mb-4">
            {!! icon('info') !!} Holiday mode is scheduled from <strong>Dec 24</strong> to <strong>Jan 2</strong>; orders placed during this time ship on Jan 3.
            <a href="#" class="alert-link">Edit holiday settings</a>
        </x-appshell::alert>

        {{-- Key figures --}}
        <x-appshell::section>
            <div class="stat-strip">
                @foreach($stats as $stat)
                    <div class="stat">
                        <div class="stat-label">{{ $stat['label'] }}</div>
                        <div class="stat-value">{{ $stat['value'] }}@if($stat['unit'])<span class="stat-unit">{{ $stat['unit'] }}</span>@endif</div>
                        <div class="stat-meter" title="{{ $stat['bar'] }}% of the target">
                            <div @class(['stat-meter-bar', 'is-' . $stat['variant'] => $stat['variant']]) style="width: {{ $stat['bar'] }}%"></div>
                            <div class="stat-meter-marker" style="left: {{ $stat['marker'] }}%"></div>
                        </div>
                        <div class="stat-note">
                            <span class="status-pill is-{{ $stat['deltaVariant'] }}">{{ $stat['delta'] }}</span>
                            {{ $stat['note'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </x-appshell::section>

        {{-- System status --}}
        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xxl-3">
                <x-appshell::card-with-icon type="success" icon="check" subtitle="All 3 gateways operational">Payments</x-appshell::card-with-icon>
            </div>
            <div class="col-md-6 col-xxl-3">
                <x-appshell::card-with-icon type="warning" icon="email" subtitle="Delayed by ~6 minutes">Email delivery</x-appshell::card-with-icon>
            </div>
            <div class="col-md-6 col-xxl-3">
                <x-appshell::card-with-icon type="danger" icon="plug" subtitle="3 SKUs failed at 11:42">Inventory sync</x-appshell::card-with-icon>
            </div>
            <div class="col-md-6 col-xxl-3">
                <x-appshell::card-with-icon type="info" icon="money" subtitle="€42,180 on Dec 15">Next payout</x-appshell::card-with-icon>
            </div>
        </div>

        {{-- Revenue chart --}}
        <x-appshell::section>
            <x-slot:title>Revenue</x-slot:title>
            <x-slot:actions>
                <div class="section-legend">
                    <span class="section-legend-item"><span class="section-legend-swatch" style="background-color: var(--tr-primary, {{ theme_color('primary') }})"></span>This period</span>
                    <span class="section-legend-item"><span class="section-legend-swatch" style="background-color: var(--tr-muted-text, {{ theme_color('muted') }})"></span>Previous period</span>
                </div>
                <div class="btn-group btn-group-sm" role="group" aria-label="Period" id="dashboard-revenue-period">
                    <button type="button" class="btn btn-outline-secondary" data-period="7d">7D</button>
                    <button type="button" class="btn btn-outline-secondary active" data-period="30d">30D</button>
                    <button type="button" class="btn btn-outline-secondary" data-period="90d">90D</button>
                    <button type="button" class="btn btn-outline-secondary" data-period="12m">12M</button>
                </div>
            </x-slot:actions>
            <x-appshell::card>
                <div id="dashboard-revenue-chart" style="height: 280px"></div>
            </x-appshell::card>
        </x-appshell::section>

        {{-- Orders table --}}
        <x-appshell::card>
            <x-slot:title>Recent orders <x-appshell::badge variant="secondary" :classic="true">214</x-appshell::badge></x-slot:title>
            <x-slot:actions>
                <nav class="segmented" aria-label="Order status">
                    <a href="#" class="segmented-item active" aria-current="true">All <span class="segmented-count">214</span></a>
                    <a href="#" class="segmented-item">Unpaid <span class="segmented-count">12</span></a>
                    <a href="#" class="segmented-item">Unfulfilled <span class="segmented-count">27</span></a>
                    <a href="#" class="segmented-item">Refunded</a>
                </nav>
            </x-slot:actions>

            <div class="input-group input-group-sm mb-3" style="max-width: 22rem">
                <span class="input-group-text">{!! icon('search') !!}</span>
                <input type="search" class="form-control" placeholder="Search by order number, customer or email">
            </div>

            <table class="table rounded-1 table-hover">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Placed</th>
                        <th>Payment</th>
                        <th>Fulfillment</th>
                        <th style="text-align: right">Total</th>
                        <th style="width: 3rem"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><a href="#" class="fw-medium">{{ $order['number'] }}</a></td>
                            <td>
                                <span class="avatar-name">
                                    <img src="{{ $avatar($order['email'], 44) }}" alt="" class="img-avatar img-avatar-22">
                                    {{ $order['customer'] }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $order['placed'] }}</td>
                            <td><x-appshell::badge :variant="$order['payment'][1]" :classic="true">{{ $order['payment'][0] }}</x-appshell::badge></td>
                            <td><x-appshell::badge :variant="$order['fulfillment'][1]">{{ $order['fulfillment'][0] }}</x-appshell::badge></td>
                            <td class="tabular-nums" style="text-align: right">€{{ $order['total'] }}</td>
                            <td>
                                <div class="dropdown d-inline-block table-actions">
                                    <button type="button" class="btn btn-sm btn-link table-actions-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Actions">···</button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="#" class="dropdown-item">{!! icon('edit') !!} Edit</a>
                                        <a href="#" class="dropdown-item">{!! icon('file') !!} Print invoice</a>
                                        <a href="#" class="dropdown-item">{!! icon('email') !!} Resend confirmation</a>
                                        <div class="dropdown-divider"></div>
                                        <button type="button" class="dropdown-item text-danger">{!! icon('delete') !!} Cancel order</button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <x-slot:footer>
                <div class="d-flex gap-2" style="justify-content: space-between; align-items: center; flex-wrap: wrap">
                    <span class="font-sm text-muted">Showing 1–{{ count($orders) }} of 214 orders</span>
                    <nav aria-label="Orders pagination">
                        <ul class="pagination pagination-sm">
                            <li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
                            <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item disabled"><span class="page-link">…</span></li>
                            <li class="page-item"><a class="page-link" href="#">31</a></li>
                            <li class="page-item"><a class="page-link" href="#">&rsaquo;</a></li>
                        </ul>
                    </nav>
                </div>
            </x-slot:footer>
        </x-appshell::card>

        <div class="row">
            {{-- Tabbed lists --}}
            <div class="col-lg-6">
                <x-appshell::tab_control>
                    @slot('tabs')
                        <x-appshell::tab.tabs>
                            <x-appshell::tab.tab id="dashboard-tab-products" :active="true" label="Top products" />
                            <x-appshell::tab.tab id="dashboard-tab-stock" :active="false" label="Low stock (3)" />
                            <x-appshell::tab.tab id="dashboard-tab-customers" :active="false" label="Top customers" />
                        </x-appshell::tab.tabs>
                    @endslot
                    @slot('panes')
                        <x-appshell::tab.panes>
                            <x-appshell::tab.pane id="dashboard-tab-products" :active="true">
                                <x-appshell::card>
                                    <ul class="item-list item-list-plain">
                                        @foreach($products as $product)
                                            <li class="item-row">
                                                <span class="color-dot" style="background-color: {{ $product['color'] }}"></span>
                                                <div class="item-row-main">
                                                    <div class="item-row-title"><a href="#">{{ $product['name'] }}</a><span class="item-row-id">{{ $product['sku'] }}</span></div>
                                                    <div class="item-row-meta">
                                                        <span>{{ $product['sold'] }} sold</span>
                                                        <span>·</span>
                                                        <span>€{{ $product['revenue'] }}</span>
                                                    </div>
                                                </div>
                                                <div class="item-row-aside">
                                                    <span class="status-pill is-{{ $product['variant'] }}">{{ $product['delta'] }}</span>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="item-list-more">View all products</button>
                                </x-appshell::card>
                            </x-appshell::tab.pane>
                            <x-appshell::tab.pane id="dashboard-tab-stock" :active="false">
                                <x-appshell::card>
                                    <x-appshell::alert variant="warning">
                                        {!! icon('warning') !!} 3 variants will sell out within a week at the current pace.
                                    </x-appshell::alert>
                                    <ul class="item-list">
                                        @foreach($lowStock as $item)
                                            <li class="item-row">
                                                <div class="item-row-main">
                                                    <div class="item-row-title">{{ $item['name'] }}</div>
                                                    <div class="item-row-meta">
                                                        <span>{{ $item['sku'] }}</span>
                                                        <span>·</span>
                                                        <span>runs out {{ $item['runsOut'] }}</span>
                                                    </div>
                                                </div>
                                                <div class="item-row-aside">
                                                    <span class="status-pill is-{{ $item['variant'] }}">{{ $item['left'] }} left</span>
                                                    <x-appshell::button variant="outline-primary" size="xs">Reorder</x-appshell::button>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </x-appshell::card>
                            </x-appshell::tab.pane>
                            <x-appshell::tab.pane id="dashboard-tab-customers" :active="false">
                                <x-appshell::card>
                                    <ul class="item-list item-list-plain">
                                        @foreach($customers as $customer)
                                            <li class="item-row">
                                                <span class="item-row-avatar"><img src="{{ $avatar($customer['email']) }}" alt="" class="img-avatar img-avatar-37"></span>
                                                <div class="item-row-main">
                                                    <div class="item-row-title"><a href="#">{{ $customer['name'] }}</a></div>
                                                    <div class="item-row-meta">
                                                        <span>{{ $customer['email'] }}</span>
                                                        <span>·</span>
                                                        <span>{{ $customer['orders'] }} orders</span>
                                                    </div>
                                                </div>
                                                <div class="item-row-aside">
                                                    @if($customer['vip'])
                                                        <x-appshell::badge color="#8b5cf6">VIP</x-appshell::badge>
                                                    @endif
                                                    <span class="fw-medium tabular-nums">€{{ $customer['ltv'] }}</span>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </x-appshell::card>
                            </x-appshell::tab.pane>
                        </x-appshell::tab.panes>
                    @endslot
                </x-appshell::tab_control>
            </div>

            <div class="col-lg-6">
                {{-- Onboarding checklist --}}
                <x-appshell::card accent="primary">
                    <x-slot:title>Finish setting up your store</x-slot:title>
                    <x-slot:actions>
                        <button type="button" class="btn btn-xs btn-ghost" title="Hide the checklist">Dismiss</button>
                    </x-slot:actions>

                    <div class="meter" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" aria-label="Setup progress">
                        <div class="meter-bar" style="width: 60%"></div>
                    </div>
                    <div class="meter-legend mb-3">
                        <span>3 of 5 steps done</span>
                        <span>60%</span>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="dashboard-setup-1" checked disabled>
                        <label class="form-check-label" for="dashboard-setup-1">Add your first product</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="dashboard-setup-2" checked disabled>
                        <label class="form-check-label" for="dashboard-setup-2">Set up payments</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="dashboard-setup-3" checked disabled>
                        <label class="form-check-label" for="dashboard-setup-3">Configure shipping zones</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="dashboard-setup-4">
                        <label class="form-check-label" for="dashboard-setup-4">Connect a custom domain — <a href="#">set up DNS</a></label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="dashboard-setup-5">
                        <label class="form-check-label" for="dashboard-setup-5">Invite your team</label>
                    </div>
                </x-appshell::card>

                {{-- A card that is still loading --}}
                <x-appshell::card aria-busy="true">
                    <x-slot:title>Traffic sources</x-slot:title>
                    <x-slot:actions><span class="font-sm text-muted">Loading…</span></x-slot:actions>
                    <div class="placeholder-glow">
                        @foreach(['85%', '60%', '40%', '25%'] as $width)
                            <div class="d-flex gap-2 mb-2" style="align-items: center">
                                <x-appshell::placeholder width="6rem" size="sm" />
                                <span style="flex: 1"><x-appshell::placeholder :width="$width" variant="primary" /></span>
                            </div>
                        @endforeach
                    </div>
                </x-appshell::card>

                {{-- Empty state --}}
                <x-appshell::section>
                    <x-slot:title>Open disputes</x-slot:title>
                    <div class="empty-state">
                        {!! icon(':)') !!} No open disputes. Nice work!
                    </div>
                </x-appshell::section>
            </div>
        </div>
    </div>

    <aside class="page-rail">
        {{-- Running campaigns --}}
        <x-appshell::section>
            <x-slot:title><span class="live-dot"></span> Running campaigns</x-slot:title>
            <x-slot:actions><a href="#" class="font-sm">Manage</a></x-slot:actions>
            @foreach($campaigns as $campaign)
                <div class="accent-item" style="--accent-color: {{ $campaign['color'] }}">
                    <div class="accent-item-body">
                        <span class="accent-item-title">{{ $campaign['name'] }}</span>
                        <div class="accent-item-meta">{{ $campaign['meta'] }}</div>
                    </div>
                    <div class="accent-item-aside">{{ $campaign['revenue'] }}</div>
                </div>
            @endforeach
        </x-appshell::section>

        {{-- Upcoming --}}
        <x-appshell::section>
            <x-slot:title>Upcoming</x-slot:title>
            <ul class="item-list item-list-plain">
                @foreach([
                    [now()->addDays(3), 'Payout of €42,180', 'Stripe · to the account ending in 4821'],
                    [now()->addDays(6), 'Holiday shipping cutoff', 'DHL Express · orders until 14:00'],
                    [now()->addDays(12), 'Holiday mode starts', 'Store stays open, shipping pauses'],
                ] as [$date, $title, $meta])
                    <li class="item-row">
                        <div class="date-tile">
                            <span class="date-tile-month">{{ $date->format('M') }}</span>
                            <span class="date-tile-day">{{ $date->format('j') }}</span>
                        </div>
                        <div class="item-row-main">
                            <div class="item-row-title">{{ $title }}</div>
                            <div class="item-row-meta">{{ $meta }}</div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </x-appshell::section>

        {{-- Plan --}}
        <x-appshell::section>
            <x-slot:title>Subscription</x-slot:title>
            <div class="property">
                <span class="property-label">Plan</span>
                <span class="property-value"><span class="property-text">Business</span> <x-appshell::badge variant="success">active</x-appshell::badge></span>
            </div>
            <div class="property">
                <span class="property-label">Billing</span>
                <button type="button" class="property-value"><span class="property-text">Annually</span><span class="property-hint">€1,188/yr</span></button>
            </div>
            <div class="property">
                <span class="property-label">Renews</span>
                <span class="property-value">{!! icon('calendar') !!}<span class="property-text">{{ now()->addMonths(3)->format('M j, Y') }}</span></span>
            </div>
            <div class="property">
                <span class="property-label">Domain</span>
                <span class="property-value"><span class="property-placeholder">Not connected</span></span>
            </div>
            <div class="property-separator"></div>
            <h3 class="property-group-title">Orders this month <span class="property-group-value">8,420 / 10,000</span></h3>
            <div class="meter"><div class="meter-bar" style="width: 84.2%"></div></div>
            <div class="meter-legend"><span>84% used</span><span>resets in 19 days</span></div>
            <h3 class="property-group-title mt-4">Storage <span class="property-group-value">9.7 / 10 GB</span></h3>
            <div class="meter"><div class="meter-bar meter-bar-danger" style="width: 97%"></div></div>
            <div class="meter-legend"><span>97% used</span><a href="#">Upgrade</a></div>
        </x-appshell::section>

        {{-- Activity --}}
        <x-appshell::section>
            <x-slot:title>Activity</x-slot:title>
            <ul class="timeline">
                <li class="timeline-heading">Today</li>
                <li class="timeline-item">
                    <img src="{{ avatar_image_url($user, 42) }}" alt="" class="timeline-avatar">
                    <div class="timeline-body">
                        <span class="timeline-actor">{{ $user?->name ?: 'John Doe' }}</span>
                        <p>refunded order <a href="#">NW-10477</a></p>
                        <div class="font-xs text-muted">12 minutes ago</div>
                    </div>
                </li>
                <li class="timeline-item">
                    <img src="{{ $avatar('maria.costa@example.com', 42) }}" alt="" class="timeline-avatar">
                    <div class="timeline-body">
                        <span class="timeline-actor">Maria Costa</span>
                        <p>commented on <a href="#">NW-10480</a></p>
                        <div class="timeline-comment">
                            <p>The customer asked to ship the jacket separately, the hoodie is back-ordered until Monday.</p>
                        </div>
                        <div class="font-xs text-muted">1 hour ago</div>
                    </div>
                </li>
                <li class="timeline-item">
                    <span class="timeline-avatar avatar-placeholder"></span>
                    <div class="timeline-body">
                        <span class="timeline-actor">Inventory sync</span>
                        <p>failed for 3 SKUs</p>
                        <x-appshell::badge variant="danger">error</x-appshell::badge>
                        <div class="font-xs text-muted">11:42</div>
                    </div>
                </li>
            </ul>
            <div class="collapse" id="dashboard-older-activity">
                <ul class="timeline">
                    <li class="timeline-heading">Yesterday</li>
                    <li class="timeline-item">
                        <img src="{{ $avatar('jonas.weber@example.com', 42) }}" alt="" class="timeline-avatar">
                        <div class="timeline-body">
                            <span class="timeline-actor">Jonas Weber</span>
                            <p>launched the <a href="#">Holiday Sale 2026</a> campaign</p>
                            <div class="font-xs text-muted">Yesterday, 17:05</div>
                        </div>
                    </li>
                    <li class="timeline-item">
                        <img src="{{ $avatar('maria.costa@example.com', 42) }}" alt="" class="timeline-avatar">
                        <div class="timeline-body">
                            <span class="timeline-actor">Maria Costa</span>
                            <p>added 12 products to <a href="#">Winter essentials</a></p>
                            <div class="font-xs text-muted">Yesterday, 09:31</div>
                        </div>
                    </li>
                </ul>
            </div>
            <button type="button" class="item-list-more" data-bs-toggle="collapse" data-bs-target="#dashboard-older-activity" aria-expanded="false" aria-controls="dashboard-older-activity">Show older activity</button>

            <div class="composer">
                <img src="{{ avatar_image_url($user, 56) }}" alt="" class="composer-avatar img-avatar">
                <div class="composer-box">
                    <textarea placeholder="Leave a note for the team…" aria-label="Note"></textarea>
                    <div class="composer-bar">
                        <span class="composer-hint">Markdown supported</span>
                        <x-appshell::button variant="primary" size="xs">Post</x-appshell::button>
                    </div>
                </div>
            </div>
        </x-appshell::section>

        {{-- Quick form --}}
        <x-appshell::card>
            <x-slot:title>Quick discount code</x-slot:title>
            <form onsubmit="return false">
                <div class="mb-3">
                    <x-appshell::floating-label label="Code" :is-invalid="true">
                        <input class="form-control is-invalid" placeholder="Code" value="HOLIDAY20">
                    </x-appshell::floating-label>
                    <div class="invalid-feedback d-block">This code is already in use.</div>
                </div>
                <div class="mb-3">
                    <div class="input-group">
                        <x-appshell::floating-label label="Discount">
                            <input class="form-control" type="number" placeholder="Discount" value="15">
                        </x-appshell::floating-label>
                        <span class="input-group-text">%</span>
                    </div>
                </div>
                <div class="mb-3">
                    <x-appshell::floating-label label="Applies to">
                        <select class="form-select">
                            <option>All products</option>
                            <option selected>Outerwear</option>
                            <option>Accessories</option>
                        </select>
                    </x-appshell::floating-label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="dashboard-discount-once" checked>
                    <label class="form-check-label" for="dashboard-discount-once">One use per customer</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="dashboard-discount-active">
                    <label class="form-check-label" for="dashboard-discount-active">Activate right away</label>
                </div>
            </form>
            <x-slot:footer>
                <x-appshell::button variant="primary" size="sm">Create code</x-appshell::button>
                <x-appshell::button variant="link" size="sm">Cancel</x-appshell::button>
            </x-slot:footer>
        </x-appshell::card>
    </aside>
</div>

{{-- Invite modal (opened from the "New" dropdown) --}}
<div class="modal fade" id="dashboard-invite" tabindex="-1" aria-labelledby="dashboard-invite-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" onsubmit="return false">
            <div class="modal-header">
                <h5 class="modal-title" id="dashboard-invite-title">Invite a teammate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="dashboard-invite-email">E-mail</label>
                <div class="mb-3">
                    <input class="form-control" type="email" id="dashboard-invite-email" placeholder="name@company.com">
                </div>
                <label class="form-label" for="dashboard-invite-role">Role</label>
                <div class="mb-3">
                    <select class="form-select" id="dashboard-invite-role">
                        <option>Admin</option>
                        <option selected>Staff</option>
                        <option>Accountant</option>
                    </select>
                </div>
                <div class="mb-3">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="dashboard-invite-access" id="dashboard-invite-access-all" checked>
                        <label class="form-check-label" for="dashboard-invite-access-all">All sales channels</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="dashboard-invite-access" id="dashboard-invite-access-online">
                        <label class="form-check-label" for="dashboard-invite-access-online">Online store only</label>
                    </div>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="dashboard-invite-welcome" checked>
                    <label class="form-check-label" for="dashboard-invite-welcome">Send a welcome e-mail</label>
                </div>
            </div>
            <div class="modal-footer">
                <x-appshell::button variant="link" data-bs-dismiss="modal" type="button">Cancel</x-appshell::button>
                <x-appshell::button variant="primary" type="submit">Send invitation</x-appshell::button>
            </div>
        </form>
    </div>
</div>

{{-- New discount code modal: small, a handful of stacked fields --}}
<div class="modal fade" id="dashboard-new-discount" tabindex="-1" aria-labelledby="dashboard-new-discount-title" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form class="modal-content" onsubmit="return false">
            <div class="modal-header">
                <h5 class="modal-title" id="dashboard-new-discount-title">New discount code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="dashboard-discount-code">Code</label>
                <div class="input-group mb-3">
                    <input class="form-control" id="dashboard-discount-code" value="WINTER-7QX2" style="text-transform: uppercase">
                    <button type="button" class="btn btn-outline-secondary" title="Generate a random code">Generate</button>
                </div>
                <label class="form-label" for="dashboard-discount-value">Discount</label>
                <div class="input-group mb-3">
                    <input class="form-control" type="number" id="dashboard-discount-value" value="10" min="0">
                    <select class="form-select" aria-label="Discount type" style="max-width: 6rem">
                        <option selected>%</option>
                        <option>EUR</option>
                    </select>
                </div>
                <label class="form-label" for="dashboard-discount-expires">Expires on</label>
                <div class="mb-3">
                    <input class="form-control" type="date" id="dashboard-discount-expires" value="{{ now()->addMonth()->format('Y-m-d') }}">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="dashboard-discount-modal-active" checked>
                    <label class="form-check-label" for="dashboard-discount-modal-active">Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <x-appshell::button variant="link" data-bs-dismiss="modal" type="button">Cancel</x-appshell::button>
                <x-appshell::button variant="primary" type="submit">Create</x-appshell::button>
            </div>
        </form>
    </div>
</div>

{{-- New customer modal: large, sectioned form with a two-column grid, a validation error and an optional (collapsed) address --}}
<div class="modal fade" id="dashboard-new-customer" tabindex="-1" aria-labelledby="dashboard-new-customer-title" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" onsubmit="return false">
            <div class="modal-header">
                <h5 class="modal-title" id="dashboard-new-customer-title">New customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="dashboard-customer-type" id="dashboard-customer-type-individual" checked>
                        <label class="form-check-label" for="dashboard-customer-type-individual">Individual</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="dashboard-customer-type" id="dashboard-customer-type-organization">
                        <label class="form-check-label" for="dashboard-customer-type-organization">Organization</label>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <x-appshell::floating-label label="First name">
                            <input class="form-control" placeholder="First name" value="Lena">
                        </x-appshell::floating-label>
                    </div>
                    <div class="col-md-6">
                        <x-appshell::floating-label label="Last name">
                            <input class="form-control" placeholder="Last name" value="Hoffmann">
                        </x-appshell::floating-label>
                    </div>
                    <div class="col-md-6">
                        <x-appshell::floating-label label="E-mail" :is-invalid="true">
                            <input class="form-control is-invalid" type="email" placeholder="E-mail" value="emma.lindqvist@example.com">
                        </x-appshell::floating-label>
                        <div class="invalid-feedback d-block">A customer with this e-mail already exists. <a href="#">Open Emma Lindqvist</a></div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <select class="form-select" aria-label="Country code" style="max-width: 6.5rem">
                                <option selected>🇩🇪 +49</option>
                                <option>🇦🇹 +43</option>
                                <option>🇨🇭 +41</option>
                            </select>
                            <x-appshell::floating-label label="Phone">
                                <input class="form-control" type="tel" placeholder="Phone">
                            </x-appshell::floating-label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <x-appshell::floating-label label="Currency">
                            <select class="form-select">
                                <option selected>EUR — Euro</option>
                                <option>CHF — Swiss franc</option>
                                <option>USD — US dollar</option>
                            </select>
                        </x-appshell::floating-label>
                    </div>
                    <div class="col-md-6">
                        <x-appshell::floating-label label="Language">
                            <select class="form-select">
                                <option selected>German</option>
                                <option>English</option>
                            </select>
                        </x-appshell::floating-label>
                    </div>
                </div>

                <label class="form-label">Tags</label>
                <div class="label-chips mt-1 mb-3">
                    <x-appshell::badge variant="info">Wholesale</x-appshell::badge>
                    <x-appshell::badge color="#8b5cf6">VIP</x-appshell::badge>
                    <button type="button" class="label-chip label-chip-add">{!! icon('+') !!} Add tag</button>
                </div>

                <button type="button" class="item-list-more mt-1 mb-3" data-bs-toggle="collapse" data-bs-target="#dashboard-customer-address" aria-expanded="false" aria-controls="dashboard-customer-address">+ Add a shipping address</button>
                <div class="collapse" id="dashboard-customer-address">
                    <div class="row g-3 mb-3">
                        <div class="col-12">
                            <x-appshell::floating-label label="Street address">
                                <input class="form-control" placeholder="Street address">
                            </x-appshell::floating-label>
                        </div>
                        <div class="col-md-4">
                            <x-appshell::floating-label label="Postal code">
                                <input class="form-control" placeholder="Postal code">
                            </x-appshell::floating-label>
                        </div>
                        <div class="col-md-8">
                            <x-appshell::floating-label label="City">
                                <input class="form-control" placeholder="City">
                            </x-appshell::floating-label>
                        </div>
                        <div class="col-12">
                            <x-appshell::floating-label label="Country">
                                <select class="form-select">
                                    <option selected>Germany</option>
                                    <option>Austria</option>
                                    <option>Switzerland</option>
                                </select>
                            </x-appshell::floating-label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <x-appshell::floating-label label="Internal notes">
                        <textarea class="form-control" placeholder="Internal notes" style="height: 80px"></textarea>
                    </x-appshell::floating-label>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="dashboard-customer-newsletter" checked>
                    <label class="form-check-label" for="dashboard-customer-newsletter">Subscribed to the newsletter</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="dashboard-customer-taxexempt">
                    <label class="form-check-label" for="dashboard-customer-taxexempt">Tax exempt</label>
                </div>
            </div>
            <div class="modal-footer">
                <x-appshell::button variant="link" data-bs-dismiss="modal" type="button">Cancel</x-appshell::button>
                <x-appshell::button variant="outline-primary" type="button">Save &amp; add another</x-appshell::button>
                <x-appshell::button variant="primary" type="submit">Save customer</x-appshell::button>
            </div>
        </form>
    </div>
</div>

{{-- New order modal: extra large & scrollable; line items, a summary sidebar and live recalculated totals --}}
<div class="modal fade" id="dashboard-new-order" tabindex="-1" aria-labelledby="dashboard-new-order-title" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form class="modal-content" onsubmit="return false">
            <div class="modal-header">
                <h5 class="modal-title" id="dashboard-new-order-title">New order <span class="status-pill">Draft</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <h6 class="detail-section-title mb-2">Customer</h6>
                        <div class="accent-item mb-4">
                            <img src="{{ $avatar('sofia.herrera@example.com', 64) }}" alt="" class="img-avatar img-avatar-37">
                            <div class="accent-item-body">
                                <span class="accent-item-title">Sofía Herrera <x-appshell::badge color="#8b5cf6">VIP</x-appshell::badge></span>
                                <div class="accent-item-meta">sofia.herrera@example.com · 21 orders · Calle de Alcalá 42, 28014 Madrid</div>
                            </div>
                            <button type="button" class="btn btn-xs btn-ghost">Change</button>
                        </div>

                        <div class="detail-section-header">
                            <h6 class="detail-section-title">Items <span class="detail-section-meta" id="dashboard-order-item-count">3 products</span></h6>
                        </div>
                        <div class="detail-table-scroll mb-3">
                            <table class="detail-table" id="dashboard-order-items">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th style="width: 6rem">Qty</th>
                                        <th class="is-numeric">Unit price</th>
                                        <th class="is-numeric">Total</th>
                                        <th style="width: 2.5rem"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach([
                                        ['Merino Trail Hoodie', 'MTH-204-L-NV · L / Navy', 2, 89.00, '#4f7cac'],
                                        ['Alpine Down Jacket', 'ADJ-110-M-RS · M / Rust', 1, 199.00, '#c05746'],
                                        ['Wool Beanie (2-pack)', 'WBN-002 · One size', 3, 19.00, '#5b8c5a'],
                                    ] as [$name, $variant, $qty, $price, $color])
                                        <tr data-price="{{ $price }}">
                                            <td>
                                                <div class="d-flex gap-2" style="align-items: center">
                                                    <span class="color-dot" style="background-color: {{ $color }}"></span>
                                                    <div>
                                                        <div class="fw-medium">{{ $name }}</div>
                                                        <div class="font-xs text-muted">{{ $variant }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><input class="form-control form-control-sm" type="number" min="0" value="{{ $qty }}" aria-label="Quantity of {{ $name }}" data-order-qty></td>
                                            <td class="is-numeric">€{{ number_format($price, 2) }}</td>
                                            <td class="is-numeric" data-order-line-total>€{{ number_format($qty * $price, 2) }}</td>
                                            <td><button type="button" class="btn btn-xs btn-ghost" title="Remove" data-order-remove>{!! icon('delete') !!}</button></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="input-group input-group-sm mb-4">
                            <span class="input-group-text">{!! icon('search') !!}</span>
                            <input type="search" class="form-control" placeholder="Search products by name or SKU to add…">
                            <button type="button" class="btn btn-outline-secondary">Browse catalog</button>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <x-appshell::floating-label label="Sales channel">
                                    <select class="form-select">
                                        <option selected>Phone order</option>
                                        <option>Online store</option>
                                        <option>Retail — Munich</option>
                                    </select>
                                </x-appshell::floating-label>
                            </div>
                            <div class="col-md-6">
                                <x-appshell::floating-label label="Customer PO number">
                                    <input class="form-control" placeholder="Customer PO number">
                                </x-appshell::floating-label>
                            </div>
                            <div class="col-12">
                                <x-appshell::floating-label label="Note to the customer (printed on the invoice)">
                                    <textarea class="form-control" placeholder="Note" style="height: 80px">Ship the jacket separately, the hoodie is back-ordered until Monday.</textarea>
                                </x-appshell::floating-label>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <h6 class="detail-section-title mb-2">Shipping</h6>
                        <div class="mb-4" id="dashboard-order-shipping">
                            @foreach([['Standard (DHL)', '3–5 business days', 4.90, false], ['Express (DHL)', 'Next business day', 12.90, true], ['Store pickup', 'Munich, Leopoldstr. 8', 0, false]] as $i => [$method, $eta, $price, $checked])
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="dashboard-order-shipping" id="dashboard-order-shipping-{{ $i }}" data-price="{{ $price }}" @checked($checked)>
                                    <label class="form-check-label" for="dashboard-order-shipping-{{ $i }}">
                                        {{ $method }} · <span class="tabular-nums">{{ $price ? '€' . number_format($price, 2) : 'free' }}</span>
                                        <span class="d-block font-xs text-muted">{{ $eta }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <h6 class="detail-section-title mb-2">Discount</h6>
                        <div class="mb-4">
                            <div class="input-group input-group-sm has-validation">
                                <input class="form-control is-valid" value="HOLIDAY20" aria-label="Discount code">
                                <button type="button" class="btn btn-outline-secondary">Apply</button>
                                <div class="valid-feedback">Holiday Sale 2026: −20% applied.</div>
                            </div>
                        </div>

                        <h6 class="detail-section-title mb-2">Summary</h6>
                        <table class="table mb-3">
                            <tbody>
                                <tr><td>Subtotal</td><td class="tabular-nums" style="text-align: right" data-order-subtotal>€434.00</td></tr>
                                <tr><td>Discount (20%)</td><td class="tabular-nums text-success" style="text-align: right" data-order-discount>−€86.80</td></tr>
                                <tr><td>Shipping</td><td class="tabular-nums" style="text-align: right" data-order-shipping>€12.90</td></tr>
                                <tr><td class="fw-bold">Total</td><td class="tabular-nums fw-bold" style="text-align: right" data-order-total>€360.10</td></tr>
                                <tr><td class="text-muted">incl. 19% VAT</td><td class="tabular-nums text-muted" style="text-align: right" data-order-vat>€57.50</td></tr>
                            </tbody>
                        </table>

                        <div class="mb-3">
                            <x-appshell::floating-label label="Payment">
                                <select class="form-select">
                                    <option>Card (send a payment link)</option>
                                    <option selected>Bank transfer</option>
                                    <option>Cash on pickup</option>
                                    <option>Invoice — net 30</option>
                                </select>
                            </x-appshell::floating-label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="dashboard-order-paid">
                            <label class="form-check-label" for="dashboard-order-paid">Mark as paid</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="dashboard-order-confirm" checked>
                            <label class="form-check-label" for="dashboard-order-confirm">E-mail the order confirmation</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="dashboard-order-reserve" checked>
                            <label class="form-check-label" for="dashboard-order-reserve">Reserve the stock</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <span class="font-xs text-muted" style="margin-right: auto">Draft saved 1 min ago</span>
                <x-appshell::button variant="link" data-bs-dismiss="modal" type="button">Discard</x-appshell::button>
                <x-appshell::button variant="outline-secondary" type="button">Save draft</x-appshell::button>
                <x-appshell::button variant="primary" type="submit">Create order</x-appshell::button>
            </div>
        </form>
    </div>
</div>

{{-- Toast (shown by the "Export" button) --}}
<div class="toast-container">
    <div class="toast toast-success bg-success-gradient" id="dashboard-export-toast" role="status" aria-live="polite" aria-atomic="true" data-bs-autohide="true" data-bs-delay="6000">
        <div class="toast-header">
            {!! icon('download') !!}
            <strong>Export ready</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">Your orders export (CSV, 214 rows) is ready. <a href="#">Download</a></div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/echarts@5.5.1/dist/echarts.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const data = @json($chartData);
            const chartEl = document.getElementById('dashboard-revenue-chart');
            const chart = echarts.init(chartEl);
            const money = (value) => '€' + Number(value).toLocaleString('en');
            // Prefer the color scheme's CSS custom properties (Trident), so that the chart follows the active scheme
            const cssColor = (name, fallback) => getComputedStyle(document.documentElement).getPropertyValue(name).trim() || fallback;
            const primary = cssColor('--tr-primary', '{{ theme_color('primary') }}');
            const muted = cssColor('--tr-muted-text', '{{ theme_color('muted') }}');

            function render(period) {
                const rows = data[period];
                chart.setOption({
                    grid: {left: 56, top: 16, right: 8, bottom: 24},
                    tooltip: {trigger: 'axis', valueFormatter: money},
                    legend: false,
                    xAxis: {type: 'category', data: rows.map((row) => row.label), axisTick: {show: false}},
                    yAxis: {type: 'value', axisLabel: {formatter: (value) => '€' + (value / 1000) + 'k'}},
                    series: [
                        {
                            name: 'This period',
                            type: 'bar',
                            data: rows.map((row) => row.current),
                            itemStyle: {color: primary, borderRadius: [4, 4, 0, 0]},
                        },
                        {
                            name: 'Previous period',
                            type: 'line',
                            smooth: true,
                            symbol: 'none',
                            data: rows.map((row) => row.previous),
                            lineStyle: {color: muted, type: 'dashed', width: 2},
                            itemStyle: {color: muted},
                        },
                    ],
                }, true);
            }

            render('30d');
            window.addEventListener('resize', () => chart.resize());

            document.querySelectorAll('#dashboard-revenue-period [data-period]').forEach(function (button) {
                button.addEventListener('click', function () {
                    button.parentElement.querySelectorAll('.active').forEach((el) => el.classList.remove('active'));
                    button.classList.add('active');
                    render(button.dataset.period);
                });
            });

            // New order modal: recalculate the totals when the quantities or the shipping method change
            const order = document.getElementById('dashboard-new-order');
            const euro = (value) => '€' + value.toLocaleString('en', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            const setText = (selector, text) => order.querySelector(selector).textContent = text;
            function recalculateOrder() {
                const rows = order.querySelectorAll('#dashboard-order-items tbody tr');
                let subtotal = 0;
                rows.forEach(function (row) {
                    const line = (parseFloat(row.querySelector('[data-order-qty]').value) || 0) * parseFloat(row.dataset.price);
                    row.querySelector('[data-order-line-total]').textContent = euro(line);
                    subtotal += line;
                });
                const discount = subtotal * 0.2;
                const shipping = parseFloat(order.querySelector('#dashboard-order-shipping input:checked')?.dataset.price || 0);
                const total = subtotal - discount + shipping;
                setText('#dashboard-order-item-count', rows.length + (1 === rows.length ? ' product' : ' products'));
                setText('[data-order-subtotal]', euro(subtotal));
                setText('[data-order-discount]', '−' + euro(discount));
                setText('[data-order-shipping]', shipping ? euro(shipping) : 'free');
                setText('[data-order-total]', euro(total));
                setText('[data-order-vat]', euro(total * 19 / 119));
            }
            order.addEventListener('input', recalculateOrder);
            order.addEventListener('change', recalculateOrder);
            order.addEventListener('click', function (event) {
                const remove = event.target.closest('[data-order-remove]');
                if (remove) {
                    remove.closest('tr').remove();
                    recalculateOrder();
                }
            });

            document.getElementById('dashboard-export').addEventListener('click', function () {
                window.bootstrap.Toast.getOrCreateInstance(document.getElementById('dashboard-export-toast')).show();
            });
        });
    </script>
@endsection
