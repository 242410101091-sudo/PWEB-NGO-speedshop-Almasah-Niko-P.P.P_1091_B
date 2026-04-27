@extends('layouts.app')

@section('title', 'Profile — ' . $username)

@php $active = 'profile'; @endphp

@section('content')

    <div class="page-header">
        <h1>Profile</h1>
        <div class="fire-line"></div>
        <p>Informasi akun dan riwayat aktivitas administrator.</p>
    </div>

    <div class="profile-grid">

        <div class="profile-card">
            <div style="height: 30px;"></div>
            <div class="profile-body">
                <div class="profile-avatar" style="margin-top: 0px;">
                    <img src="{{ asset('images/rayong.jpg') }}"
                        alt="Foto Profil"
                        style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                </div>
                <div class="profile-name">{{ $profileData['nama'] }}</div>
                <div class="profile-role">{{ $profileData['role'] }}</div>

                <div class="p-row">
                    <span class="p-label">Toko</span>
                    <span>{{ $profileData['toko'] }}</span>
                </div>
                <div class="p-row">
                    <span class="p-label">Lokasi</span>
                    <span>{{ $profileData['lokasi'] }}</span>
                </div>
                <div class="p-row">
                    <span class="p-label">Bergabung</span>
                    <span>{{ $profileData['bergabung'] }}</span>
                </div>
                <div class="p-row">
                    <span class="p-label">Email</span>
                    <span style="font-size: 12px; word-break: break-all;">{{ $profileData['email'] }}</span>
                </div>
                <div class="p-row">
                    <span class="p-label">Telp</span>
                    <span>{{ $profileData['telp'] }}</span>
                </div>
                <div class="p-row">
                    <span class="p-label">Toko Part Racing</span>
                    <div class="tag-list">
                        @foreach($profileData['spesialis'] as $s)
                            <span class="tag">{{ $s }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 18px;">

            <div style="background: linear-gradient(135deg, rgba(26,58,143,0.3) 0%, rgba(232,21,13,0.2) 100%); border: 1px solid rgba(255,107,0,0.15); border-radius: 12px; padding: 24px;">
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 22px; font-weight: 700; margin-bottom: 6px;">
                    Halo, <span style="color: var(--fire-yellow)">{{ $username }}</span>!
                </div>
                <div style="color: var(--muted); font-size: 13px; line-height: 1.7;">
                    Kamu sedang login sebagai <span style="color: var(--fire-orange); font-weight: 600;">Administrator</span>
                    di <span style="color: var(--fire-yellow); font-weight: 600;">NGO Speedshop</span>.<br>
                    Data username ini dikirim dari form login melalui Laravel Session.
                </div>
                <div style="margin-top: 14px; padding: 10px 14px; background: rgba(0,0,0,0.3); border-radius: 8px; font-family: monospace; font-size: 12px; color: var(--fire-yellow);">
                    "{{ $username }}"
                </div>
            </div>

            <div class="card">
                <div class="card-title">Riwayat Aktivitas</div>
                @foreach($aktivitas as $item)
                    <div class="activity-item">
                        <div class="act-dot"></div>
                        <div>
                            <div>{{ $item['aksi'] }}</div>
                            <div class="act-time">{{ $item['waktu'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card">
                <div class="card-title">Info Teknis</div>
                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                    @php
                        $techInfo = [
                            ['k' => 'Framework',  'v' => 'Laravel (MVC)'],
                            ['k' => 'Template',   'v' => 'Blade Engine'],
                            ['k' => 'Database',   'v' => 'File Lokal'],
                            ['k' => 'Login User', 'v' => $username],
                        ];
                    @endphp
                    @foreach($techInfo as $info)
                        <div style="display: flex; gap: 10px; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.04);">
                            <span style="color: var(--muted); width: 100px; flex-shrink: 0; font-size: 12px;">{{ $info['k'] }}</span>
                            <span style="color: var(--fire-yellow);">{{ $info['v'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

@endsection