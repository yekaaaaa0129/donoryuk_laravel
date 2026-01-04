@include('layouts.header')

<main class="donor-page">
    <div class="donor-container">
        <h1 class="donor-title">Daftar Rumah Sakit & Stok Darah</h1>
        <p class="donor-subtitle">
            Berikut informasi rumah sakit yang bekerja sama dengan <strong>Donor Yuk!</strong>
        </p>

        @forelse ($hospitals as $hospital)
            <div class="rs-card">
                <h2>{{ $hospital->name }}</h2>
                <p class="rs-address">{{ $hospital->address }}</p>

                <h4>Stok Darah</h4>

                @if ($hospital->bloodStocks->count())
                    @foreach ($hospital->bloodStocks as $stock)
                        <div class="stok-row">
                            <span class="stok-label">{{ $stock->blood_group }}</span>
                            <div class="stok-bar">
                                <div class="stok-fill"
                                     style="width: {{ min($stock->quantity * 5, 100) }}%">
                                </div>
                            </div>
                            <span class="stok-qty">{{ $stock->quantity }} kantong</span>
                        </div>
                    @endforeach
                @else
                    <p class="stok-kosong">Belum ada stok darah</p>
                @endif

                <a href="{{ url('/ambil-darah/' . $hospital->id) }}" class="btn-lanjut">
                    Lanjut
                </a>
            </div>
        @empty
            <div class="empty-state">
                <h2>😔 Belum Ada Rumah Sakit</h2>
                <p>Data rumah sakit belum tersedia saat ini.</p>
            </div>
        @endforelse
    </div>
</main>

@include('layouts.footer')
