@include('layouts.header')

<main class="detail-container">
    <h1>Detail Rumah Sakit</h1>

    {{-- 
        NANTI DATA DIKIRIM DARI CONTROLLER:
        Hospital::with('bloodStocks')->findOrFail($id)
    --}}
    <div class="hospital-info-details">
        <p><b>Nama Rumah Sakit:</b> RS Contoh</p>
        <p><b>Alamat:</b> Yogyakarta</p>
        <p><b>No. Telp:</b> 0274-123456</p>
        <p><b>Jam Operasional:</b> 24 Jam</p>
    </div>

    <div class="stok-section">
        <h2>Stok Darah Tersedia:</h2>

        <div class="stok-item">
            <div class="stok-label">A</div>
            <div class="progress-container">
                <div class="progress-bar" style="width: 70%;"></div>
            </div>
            <div class="stok-count">14 kantong</div>
        </div>

        <div class="stok-item">
            <div class="stok-label">B</div>
            <div class="progress-container">
                <div class="progress-bar" style="width: 40%;"></div>
            </div>
            <div class="stok-count">8 kantong</div>
        </div>

        <div class="stok-item">
            <div class="stok-label">O</div>
            <div class="progress-container">
                <div class="progress-bar" style="width: 90%;"></div>
            </div>
            <div class="stok-count">18 kantong</div>
        </div>
    </div>

    <a href="/ambil-darah/1" class="register">
        Ambil Darah
    </a>
</main>

@include('layouts.footer')
