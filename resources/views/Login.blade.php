<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — NGO Speedshop</title>
    <link rel="stylesheet" href="{{ asset('css/ngo.css') }}">
</head>
<body>

    <div class="login-page">

        <div class="login-left">
            <div class="orb orb1"></div>
            <div class="orb orb2"></div>
            <div class="orb orb3"></div>

            <div class="login-left-inner">
                <div class="login-big-logo">NGO</div>
                <div class="login-tagline">Speedshop · Asian Racing Parts</div>

                <div style="color: var(--muted); font-size: 13px; margin-top: 20px; line-height: 1.8;">
                    Pusat sparepart modifikasi motor<br>
                    terlengkap untuk pasar Asia Tenggara.
                </div>

                <div class="login-flags">
                    <svg class="flag-svg" viewBox="0 0 30 20" xmlns="http://www.w3.org/2000/svg">
                        <rect width="30" height="20" fill="#DA251D"/>
                        <polygon points="15,3.5 17,9 23,9 18,12.5 20,18 15,14.5 10,18 12,12.5 7,9 13,9" fill="#FFFF00"/>
                    </svg>
                    <svg class="flag-svg" viewBox="0 0 30 20" xmlns="http://www.w3.org/2000/svg">
                        <rect width="30" height="10" fill="#0038A8"/>
                        <rect y="10" width="30" height="10" fill="#CE1126"/>
                        <polygon points="0,0 14,10 0,20" fill="#FFFFFF"/>
                        <circle cx="5" cy="10" r="2.2" fill="#FCD116"/>
                    </svg>
                    <svg class="flag-svg" viewBox="0 0 30 20" xmlns="http://www.w3.org/2000/svg">
                        <rect width="30" height="20" fill="#A51931"/>
                        <rect y="3.3" width="30" height="13.4" fill="#F4F5F8"/>
                        <rect y="6.7" width="30" height="6.6" fill="#2D2A4A"/>
                    </svg>
                    <svg class="flag-svg" viewBox="0 0 30 20" xmlns="http://www.w3.org/2000/svg">
                        <rect width="30" height="20" fill="#CC0001"/>
                        <rect y="2.86" width="30" height="2.86" fill="#fff"/>
                        <rect y="8.57" width="30" height="2.86" fill="#fff"/>
                        <rect y="14.28" width="30" height="2.86" fill="#fff"/>
                        <rect width="15" height="10" fill="#010066"/>
                        <circle cx="6.5" cy="5" r="2.8" fill="#FC0"/>
                        <circle cx="7.5" cy="5" r="2.2" fill="#010066"/>
                    </svg>
                    <svg class="flag-svg" viewBox="0 0 30 20" xmlns="http://www.w3.org/2000/svg">
                        <rect width="30" height="10" fill="#CE1126"/>
                        <rect y="10" width="30" height="10" fill="#FFFFFF"/>
                    </svg>
                </div>

                <div style="margin-top: 40px; display: flex; gap: 20px; justify-content: center; font-size: 11px; color: #444;">
                    <span>100 Produk</span>
                    <span>5 Negara</span>
                    <span>Rating 4.9</span>
                </div>
            </div>
        </div>

        <div class="login-right">
            <div class="login-box">

                <h2>Selamat Datang</h2>
                <p class="sub">Masuk ke panel admin NGO Speedshop</p>

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label class="form-label" for="username">Username</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-control"
                            placeholder="Masukkan username..."
                            value="{{ old('username') }}"
                            autocomplete="username"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password..."
                            autocomplete="current-password"
                        >
                    </div>

                    <button type="submit" class="btn-fire">Login</button>
                </form>

                <div style="margin-top: 28px; padding-top: 20px; border-top: 1px solid var(--border); color: var(--muted); font-size: 12px; text-align: center; line-height: 1.7;">
                    NGO Speedshop — Asian Racing Parts Specialist<br>
                    Jember, East Java, Indonesia 🇮🇩
                </div>

            </div>
        </div>

    </div>

</body>
</html>