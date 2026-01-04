@include('layouts.header')

<main class="admin-dashboard-container">
    <h1>Data Calon Pendonor</h1>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <table class="admin-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Gol. Darah</th>
                <th>RS</th>
                <th>Jam</th>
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
                <td>{{ $donor->preferred_time }}</td>
                <td>
                    <span style="color:
                        {{ $donor->status === 'pending' ? 'orange' : 'green' }}">
                        {{ ucfirst($donor->status) }}
                    </span>
                </td>
                <td>
                    @if ($donor->status === 'pending')
                        <form method="POST" action="/admin/donor/{{ $donor->id }}/approve" style="display:inline">
                            @csrf
                            <button>Approve</button>
                        </form>
                    @endif

                    <form method="POST" action="/admin/donor/{{ $donor->id }}" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="delete"
                            onclick="return confirm('Yakin hapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align:center">
                    Belum ada data pendonor
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <a href="/admin/dashboard" class="home-btn">Kembali</a>
</main>

@include('layouts.footer')
