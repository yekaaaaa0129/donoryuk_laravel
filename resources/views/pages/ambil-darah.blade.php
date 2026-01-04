@include('layouts.header')

<main class="ambil-darah-page">
    <div class="ambil-card">

        <h1 class="ambil-title">Formulir Pengambilan Darah</h1>

        {{-- INFO RUMAH SAKIT --}}
        <div class="rs-info">
            <p><strong>Rumah Sakit:</strong> {{ $hospital->name }}</p>
            <p><strong>Alamat:</strong> {{ $hospital->address }}</p>
            <p><strong>No. Telp:</strong> {{ $hospital->phone ?? '-' }}</p>
            <p><strong>Jam Operasional:</strong> {{ $hospital->hours ?? '24 Jam' }}</p>
        </div>

        {{-- FORM --}}
        <form method="POST" action="{{ route('ambil.darah', $hospital->id) }}" class="ambil-form">
            @csrf

            <input type="hidden" name="hospital_id" value="{{ $hospital->id }}">

            <div class="form-group">
                <label>Nama Lengkap Pengambil</label>
                <input type="text" name="user_name" required>
            </div>

            <div class="form-group">
                <label>Alamat Pengambil</label>
                <textarea name="user_address" rows="3" required></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Usia</label>
                    <input type="number" name="user_age" min="0" required>
                </div>

                <div class="form-group">
                    <label>Golongan Darah</label>
                    <select name="blood_group" required>
                        <option value="">-- Pilih --</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="AB">AB</option>
                        <option value="O">O</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Jumlah Kantong</label>
                <input type="number" name="quantity_taken" min="1" required>
            </div>

            <button type="submit" class="btn-submit">
                Ajukan Pengambilan Darah
            </button>
        </form>
    </div>
</main>

{{-- ======================
     POPUP SUCCESS
====================== --}}
@if (session('success'))
<div class="popup-overlay" id="successPopup">
    <div class="popup-box">
        <h2>Berhasil 🎉</h2>
        <p>{{ session('success') }}</p>
        <button class="popup-btn" onclick="closePopup()">OK</button>
    </div>
</div>
@endif


<script>
function closePopup() {
    document.getElementById('successPopup').style.display = 'none';
}
</script>


@include('layouts.footer')
