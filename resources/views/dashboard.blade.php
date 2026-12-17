@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="page-title">Dashboard</h1>

    <section class="stats">
        <div class="stat-card">
            <span class="stat-label">Jumlah Pesanan</span>
            <span class="stat-value">{{ number_format($totalOrders, 0, ',', '.') }}</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Total Penjualan</span>
            <span class="stat-value">@rupiah($totalSales)</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Jumlah Menu Dimsum</span>
            <span class="stat-value">{{ $totalMenus }}</span>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <h2>Pesanan Terbaru</h2>
            <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Buat Pesanan</a>
        </div>

        @if ($latestOrders->isEmpty())
            <p class="empty">Belum ada pesanan.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>No. Pesanan</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Waktu</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($latestOrders as $order)
                            <tr>
                                <td><a href="{{ route('orders.show', $order) }}">#{{ $order->id }}</a></td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->items_count }}</td>
                                <td>@rupiah($order->total_price)</td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
