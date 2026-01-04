@include('layouts.header')

<div class="auth-wrapper">
    <div class="auth-container">
        <h2 class="auth-title">Daftar Akun</h2>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div style="color: green; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if ($errors->any())
            <div style="color: red; margin-bottom: 15px;">
                <ul style="padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM REGISTER --}}
        <form method="POST" action="/register" class="auth-form">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="fullname"
                    value="{{ old('fullname') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    required
                >
            </div>

            <button type="submit" class="auth-button">
                Daftar
            </button>
        </form>

        <p class="auth-footer">
            Sudah punya akun?
            <a href="/login">Login di sini</a>
        </p>

        <a href="/" class="back-button">
            Kembali ke Home
        </a>
    </div>
</div>

@include('layouts.footer')
