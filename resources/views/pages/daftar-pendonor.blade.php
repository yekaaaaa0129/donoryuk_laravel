@include('layouts.header')

<main class="pendonor-main-container">
    <h1>Daftar Menjadi Pendonor</h1>
    <p>Silakan baca kriteria di bawah ini dengan seksama.</p>

    {{-- POPUP KRITERIA --}}
    <div id="criteria-popup" class="popup-overlay">
        <div class="popup-content">
            <h2>Penting! Syarat Menjadi Pendonor Darah</h2>
            <p>Sebelum melanjutkan, pastikan Anda memenuhi kriteria dasar berikut:</p>

            <ul>
                <li>Usia 17-65 tahun.</li>
                <li>Berat badan minimal 45 kg.</li>
                <li>Sehat jasmani dan rohani.</li>
                <li>Tidak sedang demam, flu, atau sakit lainnya.</li>
                <li>Tidak sedang hamil atau menyusui.</li>
                <li>Tidak memiliki riwayat penyakit berat.</li>
                <li>Jarak donor terakhir minimal 3 bulan.</li>
            </ul>

            <div class="popup-buttons">
                <button id="agree-criteria-btn" class="register">
                    Saya Memenuhi Syarat & Lanjutkan
                </button>
                <button id="disagree-criteria-btn" class="login">
                    Saya Belum Memenuhi Syarat
                </button>
            </div>
        </div>
    </div>

    {{-- FORM PENDAFTARAN --}}
    <div id="donor-form-section" class="ambil-darah-container" style="display:none;">
        <h2>Formulir Data Diri Pendonor</h2>

        {{-- NANTI action akan diarahkan ke Controller Laravel --}}
        <form method="POST" action="/daftar-pendonor" class="ambil-form">
            @csrf

            <label>Nama Lengkap:</label>
            <input type="text" name="fullname" required>

            <label>NIK:</label>
            <input type="text" name="nik" minlength="16" maxlength="16" required>

            <label>Tanggal Lahir:</label>
            <input type="date" name="birthdate" required>

            <label>Jenis Kelamin:</label>
            <select name="gender" required>
                <option value="">-- Pilih --</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>

            <label>Golongan Darah:</label>
            <select name="blood_group" required>
                <option value="">-- Pilih --</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="AB">AB</option>
                <option value="O">O</option>
            </select>

            <label>Rhesus:</label>
            <select name="rhesus" required>
                <option value="">-- Pilih --</option>
                <option value="Positive">Positif</option>
                <option value="Negative">Negatif</option>
            </select>


            <label>No. Telepon:</label>
            <input type="tel" name="phone" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Alamat:</label>
            <textarea name="address" rows="3" required></textarea>

            <label>Tanggal Donor Terakhir:</label>
            <input type="date" name="last_donor_date">

            <label>Pilih Rumah Sakit:</label>
            <select name="hospital_id" required>
            <option value="">-- Pilih Rumah Sakit --</option>
            @foreach ($hospitals as $rs)
                <option value="{{ $rs->id }}">
                    {{ $rs->name }}
                </option>
            @endforeach
            </select>

            <label>Jam Donor:</label>
            <input type="time" name="preferred_time" required>

            <button type="submit" class="register">
                Daftar sebagai Pendonor
            </button>
        </form>
    </div>
</main>

{{-- JS POPUP SAJA (AMAN, TANPA API) --}}
<script>
    const popup = document.getElementById('criteria-popup');
    const agreeBtn = document.getElementById('agree-criteria-btn');
    const disagreeBtn = document.getElementById('disagree-criteria-btn');
    const formSection = document.getElementById('donor-form-section');

    document.addEventListener('DOMContentLoaded', () => {
        popup.style.display = 'flex';
    });

    agreeBtn.addEventListener('click', () => {
        popup.style.display = 'none';
        formSection.style.display = 'block';
    });

    disagreeBtn.addEventListener('click', () => {
        alert('Anda belum memenuhi syarat.');
        window.location.href = '/';
    });
</script>

@include('layouts.footer')
