@extends('layouts.app')

@section('title', 'Data Pesanan')

@section('content')
    <div class="card-header">
        <h1 class="page-title">Data Pesanan</h1>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Buat Pesanan</a>
    </div>

    <section class="card">
        @if ($orders->isEmpty())
            <p class="empty">Belum ada pesanan.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>No. Pesanan</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Waktu</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->items_count }}</td>
                                <td>@rupiah($order->total_price)</td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="row-actions">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-small">Detail</a>
                                    <form method="POST" action="{{ route('orders.destroy', $order) }}"
                                          onsubmit="return confirm('Hapus pesanan #{{ $order->id }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-small btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $orders->links() }}</div>
        @endif
    </section>
@endsection
