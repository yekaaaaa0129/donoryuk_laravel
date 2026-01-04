@include('layouts.header')

<main class="admin-dashboard-container">
    <h1>Dashboard Admin</h1>
    <p>Kelola rumah sakit, stok darah, dan calon pendonor.</p>

    {{-- ===================== --}}
    {{-- MANAJEMEN RUMAH SAKIT --}}
    {{-- ===================== --}}
    <section>
        <h2>Manajemen Rumah Sakit</h2>

        {{-- FORM TAMBAH RS --}}
        <form method="POST" action="/admin/hospital">
            @csrf

            <label>Nama Rumah Sakit</label>
            <input type="text" name="name" required>

            <label>Alamat</label>
            <input type="text" name="address" required>

            <label>No. Telepon</label>
            <input type="text" name="phone">

            <label>Jam Operasional</label>
            <input type="text" name="hours">

            <label>Latitude</label>
            <input type="text" name="latitude">

            <label>Longitude</label>
            <input type="text" name="longitude">

            <button type="submit" class="register">
                Tambah Rumah Sakit
            </button>
        </form>

        <h3>Daftar Rumah Sakit</h3>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($hospitals as $rs)
                <tr>
                    <td>{{ $rs->id }}</td>
                    <td>{{ $rs->name }}</td>
                    <td>{{ $rs->address }}</td>
                    <td>
                        <form action="/admin/hospital/{{ $rs->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="delete" onclick="return confirm('Yakin hapus rumah sakit ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center;">
                        Belum ada data rumah sakit
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    {{-- ===================== --}}
    {{-- MANAJEMEN STOK DARAH --}}
    {{-- ===================== --}}
    <section>
        <h2>Manajemen Stok Darah</h2>

        <form method="POST" action="/admin/blood-stock">
            @csrf

            <label>Rumah Sakit</label>
            <select name="hospital_id" required>
                <option value="">-- Pilih Rumah Sakit --</option>
                @foreach ($hospitals as $rs)
                    <option value="{{ $rs->id }}">{{ $rs->name }}</option>
                @endforeach
            </select>

            <label>Golongan Darah</label>
            <select name="blood_group" required>
                <option value="">-- Pilih --</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="AB">AB</option>
                <option value="O">O</option>
            </select>

            <label>Jumlah Kantong</label>
            <input type="number" name="quantity" min="0" required>

            <button type="submit">Simpan Stok</button>
        </form>

        <h3>Stok Darah Saat Ini</h3>

        @foreach ($hospitals as $rs)
            <p><strong>{{ $rs->name }}</strong></p>

            @if ($rs->bloodStocks->count())
                <ul>
                    @foreach ($rs->bloodStocks as $stock)
                        <li>
                            Golongan {{ $stock->blood_group }} :
                            {{ $stock->quantity }} kantong
                        </li>
                    @endforeach
                </ul>
            @else
                <p><i>Belum ada stok darah</i></p>
            @endif
        @endforeach
    </section>

    {{-- DATA CALON PENDONOR --}}
<section>
    <h3>Daftar Calon Pendonor</h3>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Gol. Darah</th>
                <th>RS</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($donors as $donor)
                <tr>
                    <td>{{ $donor->fullname }}</td>
                    <td>{{ $donor->blood_group }}</td>
                    <td>{{ $donor->hospital->name ?? '-' }}</td>
                    <td>{{ ucfirst($donor->status) }}</td>
                    <td>
                        @if ($donor->status === 'pending')
                            <form method="POST" action="{{ route('admin.donor.approve', $donor->id) }}">
                                @csrf
                                <button type="submit" class="btn-approve">
                                    Approve
                                </button>
                            </form>
                        @else
                            <span style="color: green;">✔ Approved</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada calon pendonor</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>


    <a href="/" class="home-btn">Kembali ke Home</a>
</main>

@include('layouts.footer')
