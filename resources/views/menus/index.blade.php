@extends('layouts.app')

@section('title', 'Menu Dimsum')

@section('content')
    <h1 class="page-title">Menu Dimsum</h1>

    <section class="menu-grid">
        @forelse ($menus as $menu)
            <article class="menu-card">
                <h2>{{ $menu->name }}</h2>
                <p class="menu-desc">{{ $menu->description }}</p>
                <div class="menu-meta">
                    <span class="price">@rupiah($menu->price)</span>
                    <span class="badge {{ $menu->stock > 0 ? 'badge-ok' : 'badge-empty' }}">
                        Stok: {{ $menu->stock }}
                    </span>
                </div>
            </article>
        @empty
            <p class="empty">Belum ada menu.</p>
        @endforelse
    </section>

    <div class="actions">
        <a href="{{ route('orders.create') }}" class="btn btn-primary">Pesan Sekarang</a>
    </div>
@endsection
