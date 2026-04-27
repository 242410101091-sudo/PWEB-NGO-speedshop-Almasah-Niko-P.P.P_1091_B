@extends('layouts.app')

@section('title', 'Pengelolaan Produk')

@php $active = 'pengelolaan'; @endphp

@section('content')

    <div class="page-header">
        <h1>Pengelolaan Produk</h1>
        <div class="fire-line"></div>
        <p>Total <strong style="color: var(--fire-yellow)">{{ count($produk) }}</strong> produk sparepart modifikasi motor tersedia.</p>
    </div>

    <div class="stats-grid" style="margin-bottom: 24px;">
        <div class="stat-card red">
            <div class="stat-icon"></div>
            <div class="stat-value">{{ count($produk) }}</div>
            <div class="stat-label">Total Produk</div>
        </div>
        <div class="stat-card yellow">
            <div class="stat-icon"></div>
            <div class="stat-value">{{ collect($produk)->where('stok', '>', 10)->count() }}</div>
            <div class="stat-label">Stok Aman</div>
        </div>
        <div class="stat-card blue">
            <div class="stat-icon"></div>
            <div class="stat-value">{{ collect($produk)->where('stok', '<=', 10)->count() }}</div>
            <div class="stat-label">Perlu Restock</div>
        </div>
        <div class="stat-card orange">
            <div class="stat-icon"></div>
            <div class="stat-value">Rp {{ number_format(collect($produk)->sum('harga') / 1000, 0, ',', '.') }}K</div>
            <div class="stat-label">Total Nilai Produk</div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Daftar Sparepart Modifikasi Motor</div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Asal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produk as $item)
                        @php
                            $stokPct = min(100, ($item['stok'] / 50) * 100);
                            $stokClass = $item['stok'] > 20 ? 'stok-high' : ($item['stok'] > 8 ? 'stok-mid' : 'stok-low');
                        @endphp
                        <tr>
                            <td class="td-id">{{ $item['id'] }}</td>
                            <td class="td-name">{{ $item['nama'] }}</td>
                            <td>
                                <span class="badge badge-kat">{{ $item['kategori'] }}</span>
                            </td>
                            <td>
                                <div class="stok-wrap {{ $stokClass }}">
                                    <div class="stok-track">
                                        <div class="stok-fill" style="width: {{ $stokPct }}%"></div>
                                    </div>
                                    <span>{{ $item['stok'] }}</span>
                                </div>
                            </td>
                            <td class="td-price">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                            <td style="font-size: 13px; color: var(--muted);">{{ $item['negara'] }}</td>
                            <td>
                                @if($item['stok'] == 0)
                                    <span class="badge badge-pending">Habis</span>
                                @elseif($item['stok'] <= 8)
                                    <span class="badge badge-lowstock">Low Stock</span>
                                @elseif($item['stok'] <= 20)
                                    <span class="badge badge-proses">Menipis</span>
                                @else
                                    <span class="badge badge-selesai">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection