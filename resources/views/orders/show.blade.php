@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->id)

@section('content')
    <h1 class="page-title">Detail Pesanan #{{ $order->id }}</h1>

    <section class="card">
        <dl class="detail">
            <dt>Nama Pelanggan</dt><dd>{{ $order->customer_name }}</dd>
            <dt>Waktu Pesan</dt><dd>{{ $order->created_at->format('d/m/Y H:i') }} WIB</dd>
        </dl>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Menu</th><th>Harga Satuan</th><th>Jumlah</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->menu->name }}</td>
                            <td>@rupiah($item->price)</td>
                            <td>{{ $item->quantity }}</td>
                            <td>@rupiah($item->subtotal)</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr><th colspan="3">Total Harga</th><th>@rupiah($order->total_price)</th></tr>
                </tfoot>
            </table>
        </div>

        <div class="actions">
            <a href="{{ route('orders.index') }}" class="btn">Kembali</a>
            <form method="POST" action="{{ route('orders.destroy', $order) }}"
                  onsubmit="return confirm('Hapus pesanan #{{ $order->id }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus Pesanan</button>
            </form>
        </div>
    </section>
@endsection
