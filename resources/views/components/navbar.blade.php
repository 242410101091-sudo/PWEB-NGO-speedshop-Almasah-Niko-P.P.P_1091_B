@props(['username' => 'Guest', 'active' => ''])

<nav class="navbar">

    <a href="{{ route('dashboard') }}" class="brand">
        <div class="brand-icon">
            <img src="{{ asset('images/ngo-logo.jpeg') }}" 
                alt="NGO Logo"
                style="width: 15%; height: 15%; object-fit: cover; border-radius: 100%;">
        </div>
        <div class="brand-text">
            <span class="brand-main">NGO Speedshop</span>
            <span class="brand-sub">Fast Style · Elegant</span>
        </div>
    </a>

    <div class="nav-links">
        <a href="{{ route('dashboard') }}" class="nav-link {{ $active === 'dashboard' ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('pengelolaan') }}" class="nav-link {{ $active === 'pengelolaan' ? 'active' : '' }}">Pengelolaan</a>
        <a href="{{ route('profile') }}" class="nav-link {{ $active === 'profile' ? 'active' : '' }}">Profile</a>
    </div>

    <div class="nav-right">
        <div class="user-pill">
            <div class="user-avatar">{{ strtoupper(substr($username, 0, 1)) }}</div>
            <span>{{ $username }}</span>
        </div>
        <a href="{{ route('logout') }}" class="btn-logout">Logout</a>
    </div>

</nav>