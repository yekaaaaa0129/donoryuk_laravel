@include('layouts.header')

<main class="confirmation-container">
    <h1>Konfirmasi Pengambilan Darah</h1>

    <p>
        Berikut adalah detail permintaan pengambilan darah Anda.
        Silakan tunjukkan QR Code ini kepada petugas rumah sakit.
    </p>

    {{-- 
        NANTI DATA AKAN DIKIRIM DARI CONTROLLER:
        $transaction, $hospital
    --}}
    <div class="info">
        <h3>Detail Permintaan:</h3>
        <p><strong>ID Transaksi:</strong> TRX-001</p>
        <p><strong>Nama Pengambil:</strong> Contoh Nama</p>
        <p><strong>Usia Pengambil:</strong> 30</p>
        <p><strong>Alamat Pengambil:</strong> Yogyakarta</p>
        <p><strong>Golongan Darah:</strong> A</p>
        <p><strong>Jumlah Kantong:</strong> 2</p>

        <br>

        <h3>Detail Rumah Sakit:</h3>
        <p><strong>Nama RS:</strong> RS Contoh</p>
        <p><strong>Alamat RS:</strong> Yogyakarta</p>
        <p><strong>No. Telp:</strong> 0274-123456</p>
        <p><strong>Jam Operasional:</strong> 24 Jam</p>
    </div>

    <div class="qr-section">
        <h2>Scan QR Code ini:</h2>
        <canvas id="qr-code"></canvas>
        <p style="margin-top:10px;">
            *QR Code ini berisi ID transaksi.
        </p>
    </div>

    <div class="map-button">
        <a href="https://www.google.com/maps" target="_blank" class="gmaps-btn">
            Lihat di Google Maps
        </a>
    </div>

    <div class="home-button">
        <a href="/" class="home-btn">Kembali ke Home</a>
    </div>
</main>

{{-- QR Code Library --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
<script>
    new QRious({
        element: document.getElementById('qr-code'),
        value: 'TRX-001 | RS Contoh | Gol A | 2 Kantong',
        size: 200,
        level: 'H'
    });
</script>

@include('layouts.footer')
