@include('layouts.header')

<main class="confirmation-container">
    <div class="confirmation-card">
        <h1 class="confirmation-title">
            🎉 Pendaftaran Calon Pendonor Berhasil!
        </h1>

        <p class="confirmation-subtitle">
            Terima kasih telah mendaftar sebagai calon pendonor darah.
        </p>

        <div class="confirmation-info">
            <h3>Apa langkah selanjutnya?</h3>

            <ol>
                <li>
                    <strong>Verifikasi Data</strong><br>
                    Tim kami akan memverifikasi data Anda dalam waktu
                    <span class="highlight">1×24 jam kerja</span>.
                </li>

                <li>
                    <strong>Notifikasi</strong><br>
                    Setelah terverifikasi, kami akan menghubungi Anda melalui
                    <span class="highlight">WhatsApp</span> untuk informasi jadwal donor.
                </li>

                <li>
                    <strong>Persiapan Donor</strong><br>
                    Pastikan Anda dalam kondisi sehat dan memahami kembali
                    syarat donor sebelum hari-H.
                </li>
            </ol>
        </div>

        <p class="confirmation-footer">
            Dengan setetes darah Anda, Anda bisa menyelamatkan nyawa ❤️
        </p>

        <a href="/" class="home-btn">
            Kembali ke Beranda
        </a>
    </div>
</main>

@include('layouts.footer')
