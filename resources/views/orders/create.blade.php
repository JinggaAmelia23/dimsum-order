@extends('layouts.app')

@section('title', 'Buat Pesanan')

@section('content')
    <h1 class="page-title">Buat Pesanan</h1>

    <form method="POST" action="{{ route('orders.store') }}" class="card" id="order-form">
        @csrf

        <div class="form-group">
            <label for="customer_name">Nama Pelanggan</label>
            <input type="text" id="customer_name" name="customer_name" maxlength="100"
                   value="{{ old('customer_name') }}" placeholder="Contoh: Budi" required>
        </div>

        <div class="table-wrap">
            <table class="order-table">
                <thead>
                    <tr><th>Menu</th><th>Harga</th><th>Stok</th><th>Jumlah</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    @foreach ($menus as $menu)
                        <tr>
                            <td>{{ $menu->name }}</td>
                            <td>@rupiah($menu->price)</td>
                            <td>{{ $menu->stock }}</td>
                            <td>
                                <input type="number" class="qty" name="items[{{ $menu->id }}]"
                                       min="0" max="{{ $menu->stock }}" step="1"
                                       value="{{ old('items.' . $menu->id, 0) }}"
                                       data-price="{{ $menu->price }}" {{ $menu->stock < 1 ? 'disabled' : '' }}>
                            </td>
                            <td class="subtotal">Rp0</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4">Total Harga</th>
                        <th id="grand-total">Rp0</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <p class="hint">Total dihitung otomatis. Saat disimpan, harga dan stok diperiksa ulang oleh server.</p>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        const rupiah = n => 'Rp' + n.toLocaleString('id-ID');
        const inputs = document.querySelectorAll('.qty');

        function hitung() {
            let total = 0;
            inputs.forEach(input => {
                const qty = Math.max(0, parseInt(input.value, 10) || 0);
                const subtotal = qty * parseInt(input.dataset.price, 10);
                input.closest('tr').querySelector('.subtotal').textContent = rupiah(subtotal);
                total += subtotal;
            });
            document.getElementById('grand-total').textContent = rupiah(total);
        }

        inputs.forEach(input => input.addEventListener('input', hitung));
        hitung();
    })();
</script>
@endpush
