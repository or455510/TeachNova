@extends('Dashbord.layout')

@section('title', 'TechNova Admin - Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
    @php
        $statCards = [
            ['label' => 'Total Products', 'value' => number_format($stats['products']), 'icon' => 'fa-box-open'],
            ['label' => 'Total Categories', 'value' => number_format($stats['categories']), 'icon' => 'fa-layer-group'],
            ['label' => 'Total Orders', 'value' => number_format($stats['orders']), 'icon' => 'fa-cart-shopping'],
            ['label' => 'Total Users', 'value' => number_format($stats['users']), 'icon' => 'fa-users'],
            ['label' => 'Total Revenue', 'value' => '$' . number_format($stats['revenue'], 2), 'icon' => 'fa-dollar-sign'],
            ['label' => 'Pending Orders', 'value' => number_format($stats['pending_orders']), 'icon' => 'fa-clock'],
            ['label' => 'Completed Orders', 'value' => number_format($stats['completed_orders']), 'icon' => 'fa-circle-check'],
            ['label' => 'Low Stock Products', 'value' => number_format($stats['low_stock']), 'icon' => 'fa-triangle-exclamation'],
        ];
    @endphp

    <section class="tn-stats-grid">
        @foreach ($statCards as $card)
            <article class="tn-card tn-stat">
                <div class="tn-stat-top">
                    <span class="tn-stat-icon"><i class="fa-solid {{ $card['icon'] }}"></i></span>
                </div>
                <p class="tn-stat-label">{{ $card['label'] }}</p>
                <p class="tn-stat-value">{{ $card['value'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="tn-grid-2" style="margin-bottom: 18px;">
        <div class="tn-card tn-card-pad">
            <h2 class="tn-section-title">Low Stock Products</h2>
            @forelse ($lowStockProducts as $product)
                <div class="tn-mini-row">
                    <img class="tn-thumb" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    <div>
                        <strong>{{ $product->name }}</strong>
                        <div class="tn-muted">{{ $product->category?->name ?? 'Uncategorized' }}</div>
                    </div>
                    <span class="tn-badge {{ $product->stock <= 5 ? 'tn-badge-low' : 'tn-badge-ok' }}">{{ $product->stock }} left</span>
                </div>
            @empty
                <div class="tn-empty">No low-stock products right now.</div>
            @endforelse
        </div>

        <div class="tn-card tn-card-pad">
            <h2 class="tn-section-title">Recent Products</h2>
            @forelse ($recentProducts as $product)
                <div class="tn-mini-row">
                    <img class="tn-thumb" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    <div>
                        <strong>{{ $product->name }}</strong>
                        <div class="tn-muted">${{ number_format($product->price, 2) }}</div>
                    </div>
                    <span class="tn-badge {{ $product->stock <= 5 ? 'tn-badge-low' : 'tn-badge-ok' }}">Stock {{ $product->stock }}</span>
                </div>
            @empty
                <div class="tn-empty">No products yet.</div>
            @endforelse
        </div>
    </section>

    <section class="tn-card tn-card-pad">
        <div class="tn-toolbar">
            <div>
                <h2 class="tn-section-title" style="margin-bottom: 4px;">Orders</h2>
                <p class="tn-muted" style="margin: 0;">Track orders, payment method, totals, and fulfillment status.</p>
            </div>
            <form class="tn-filter-form" method="GET" action="{{ route('admin.orders.index') }}">
                <input class="tn-input" type="search" name="search" placeholder="Search order, customer, phone..." value="{{ request('search') }}">
                <select class="tn-select" name="status">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button class="tn-btn tn-btn-primary" type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
            </form>
        </div>

        <div class="tn-table-wrap">
            <table class="tn-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Items</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>
                                <strong>{{ $order->name }}</strong>
                                <div class="tn-muted">{{ $order->phone }} · {{ $order->city }}</div>
                            </td>
                            <td>${{ number_format($order->total, 2) }}</td>
                            <td>{{ strtoupper($order->payment_method) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
                                    @csrf
                                    <select class="tn-select" name="status" onchange="this.form.submit()">
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>{{ $order->created_at?->format('M d, Y H:i') }}</td>
                            <td>
                                @forelse ($order->items as $item)
                                    <div class="tn-order-item">
                                        <img class="tn-thumb" src="{{ $item->product?->image_url ?? asset('assets/img/products/default-electronics.jpg') }}" alt="{{ $item->product?->name ?? 'Product' }}">
                                        <span>{{ $item->product?->name ?? 'Deleted product' }} × {{ $item->qty }}</span>
                                    </div>
                                @empty
                                    <span class="tn-muted">No items</span>
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="tn-empty">No orders found.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="tn-pagination">{{ $orders->links() }}</div>
    </section>
@endsection
