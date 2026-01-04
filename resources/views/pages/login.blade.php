@include('layouts.header')

<div class="auth-wrapper">
    <div class="auth-container">
        <h2 class="auth-title">Login</h2>

        {{-- NANTI action ini kita arahkan ke Laravel Controller --}}
        <form method="POST" action="#" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    autocomplete="email"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="auth-button">
                Login
            </button>
        </form>

        <p class="auth-footer">
            Belum punya akun?
            <a href="/register">Daftar di sini</a>
        </p>

        <a href="/" class="back-button">
            Kembali ke Home
        </a>
    </div>
</div>

@include('layouts.footer')
