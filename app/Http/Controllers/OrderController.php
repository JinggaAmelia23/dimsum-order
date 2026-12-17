<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        return view('orders.index', [
            'orders' => Order::withCount('items')->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return view('orders.create', [
            'menus' => Menu::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'items'         => ['required', 'array'],
            'items.*'       => ['nullable', 'integer', 'min:0', 'max:1000'],
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'items.*.integer'        => 'Jumlah pesanan harus berupa angka.',
            'items.*.min'            => 'Jumlah pesanan tidak boleh negatif.',
        ]);

        // hanya menu dengan jumlah > 0 yang dipesan
        $quantities = collect($data['items'])
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn ($qty) => $qty > 0);

        if ($quantities->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Pilih minimal satu menu dengan jumlah lebih dari 0.',
            ]);
        }

        // transaksi: pesanan, detail pesanan, dan pengurangan stok
        // berhasil semua atau dibatalkan semua
        $order = DB::transaction(function () use ($data, $quantities) {
            // kunci baris menu agar stok tidak dipakai dua pesanan sekaligus
            $menus = Menu::whereIn('id', $quantities->keys())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $errors = [];
            foreach ($quantities as $menuId => $qty) {
                $menu = $menus->get($menuId);
                if (! $menu) {
                    $errors["items.$menuId"] = 'Menu tidak ditemukan.';
                } elseif ($menu->stock < $qty) {
                    $errors["items.$menuId"] = "Stok {$menu->name} tidak cukup (sisa {$menu->stock}).";
                }
            }
            if ($errors) {
                throw ValidationException::withMessages($errors);
            }

            $order = Order::create([
                'customer_name' => $data['customer_name'],
                'total_price'   => 0,
            ]);

            $total = 0;
            foreach ($quantities as $menuId => $qty) {
                $menu = $menus->get($menuId);

                // harga diambil dari database, bukan dari browser
                $order->items()->create([
                    'menu_id'  => $menu->id,
                    'quantity' => $qty,
                    'price'    => $menu->price,
                ]);

                $menu->decrement('stock', $qty);
                $total += $menu->price * $qty;
            }

            $order->update(['total_price' => $total]);

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil disimpan.');
    }

    public function show(Order $order)
    {
        $order->load('items.menu');

        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            // stok dikembalikan karena pesanan dibatalkan
            foreach ($order->items()->lockForUpdate()->get() as $item) {
                Menu::whereKey($item->menu_id)->increment('stock', $item->quantity);
            }
            $order->delete(); // order_items ikut terhapus (cascade)
        });

        return redirect()
            ->route('orders.index')
            ->with('success', "Pesanan #{$order->id} berhasil dihapus dan stok dikembalikan.");
    }
}
