<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Donor Yuk</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header>
    <div class="logo-container">
        <div class="logo-image">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Donor Yuk">
        </div>
    </div>

    <nav>
    <ul>
        <li><a href="/">Home</a></li>
        <li><a href="/about">About Us</a></li>

        {{-- DROPDOWN DONOR --}}
        <li class="dropdown">
            <a href="#" class="dropbtn">Donor ▾</a>
            <div class="dropdown-content">
                <a href="/daftar-pendonor">Menjadi Pendonor</a>
                <a href="/donor">Mengambil Darah</a>
            </div>
        </li>

        <li><a href="/contact">Contact</a></li>

        {{-- JIKA SUDAH LOGIN --}}
        @auth
            <li class="nav-username">
                <span>{{ auth()->user()->name }}</span>
            </li>

            <li class="nav-logout">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-logout-btn">Logout</button>
                </form>
            </li>
        @endauth

        {{-- JIKA BELUM LOGIN --}}
        @guest
            <li><a href="/login">Login</a></li>
            <li><a href="/register">Register</a></li>
        @endguest
    </ul>
</nav>
</header>
