<x-admin-layout title="Data Suku — ProtoSuku Admin">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Data suku</h3>
        <a href="{{ route('admin.sukus.create') }}" class="btn btn-ps-gold">+ Tambah suku</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>NAMA SUKU</th>
                        <th>PULAU</th>
                        <th>PROVINSI</th>
                        <th>BAHASA</th>
                        <th>BUDAYA</th>
                        <th>MEDIA</th>
                        <th>REFERENSI</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sukus as $suku)
                        <tr>
                            <td class="fw-semibold">{{ $suku->nama_suku }}</td>
                            <td>{{ $suku->pulau }}</td>
                            <td>{{ $suku->provinsi }}</td>
                            <td>{{ $suku->bahasas_count }}</td>
                            <td>{{ $suku->budayas_count }}</td>
                            <td>{{ $suku->media_count }}</td>
                            <td>{{ $suku->referensis_count }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.sukus.show', $suku) }}" class="btn btn-dark btn-sm">Kelola</a>
                                <a href="{{ route('admin.sukus.edit', $suku) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                                <a href="{{ route('public.show', $suku) }}" target="_blank" class="btn btn-outline-primary btn-sm">Lihat</a>
                                <form action="{{ route('admin.sukus.destroy', $suku) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus suku ini beserta seluruh data turunannya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data suku. Klik Tambah suku untuk memulai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>