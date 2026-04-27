@extends('layouts.app')

@section('title', 'Dashboard')

@php $active = 'dashboard'; @endphp

@section('content')

    <div class="page-header">
        <h1>Dashboard</h1>
        <div class="fire-line"></div>
        <p>Halo, <strong style="color: var(--fire-yellow)">{{ $username }}</strong>! Selamat datang kembali di NGO Speedshop.</p>
    </div>

    <div class="stats-grid">
        @foreach($stats as $stat)
            <div class="stat-card {{ $stat['color'] }}">
                <div class="stat-value">{{ $stat['value'] }}</div>
                <div class="stat-label">{{ $stat['label'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-title">Aksi Cepat</div>

        <div style="color: var(--muted); font-size: 13px; margin-bottom: 14px; line-height: 1.6;">
            Halo <span style="color: var(--fire-yellow); font-weight: 600;">{{ $username }}</span>,
            kamu login sebagai <span style="color: var(--fire-orange);">Administrator</span>.
        </div>

        <div class="quick-grid">
            <a href="{{ route('pengelolaan', ['username' => $username]) }}" class="qa-item">
                <span class="qa-icon"></span>
                <span>Kelola Produk</span>
            </a>
            <a href="{{ route('profile', ['username' => $username]) }}" class="qa-item">
                <span class="qa-icon"></span>
                <span>Lihat Profil</span>
            </a>
            <div class="qa-item">
                <span class="qa-icon"></span>
                <span>Laporan</span>
            </div>
            <div class="qa-item">
                <span class="qa-icon"></span>
                <span>Import Parts</span>
            </div>
        </div>

        <div style="margin-top: 18px; padding: 14px; background: rgba(255,107,0,0.05); border: 1px solid rgba(255,107,0,0.12); border-radius: 8px; font-size: 12px; color: var(--muted); line-height: 1.7;">
            <strong style="color: var(--fire-yellow)">NGO Asian Limited</strong><br>
            Melayani Spareparts Vietnam · Philippines · Thailand · Malaysia · Indonesia
        </div>
    </div>

@endsection