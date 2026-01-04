@include('layouts.header')

<section class="hero">
    <div class="hero-text">
        <p class="greeting">Halo, Selamat Datang</p>

        <h1>
            Temukan <span class="highlight">darah</span> yang sesuai<br>
            dengan golongan <span class="highlight">darah</span> mu
        </h1>

        <p class="description">
            Dengan <span class="highlight">Donor Yuk!</span> semua jadi lebih mudah<br>
            Daftar sekarang gratis.
        </p>

        <div class="buttons" id="auth-buttons">

        @guest
            <a href="/register" class="register">Register</a>
            <a href="/login" class="login">Login</a>
        @endguest

        @auth
            @if (auth()->user()->role === 'admin')
                <a href="/admin/dashboard" class="register">
                    Dashboard Admin
                </a>
            @else
                <a href="/daftar-pendonor" class="register">
                    Daftar Donor
                </a>
            @endif
        @endauth
    </div>

    </div>  

    <div class="hero-image">
        <img src="{{ asset('images/gambar darah.png') }}" alt="Blood Drop">
    </div>
</section>

@include('layouts.footer')
