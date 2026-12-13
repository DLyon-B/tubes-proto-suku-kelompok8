<x-admin-layout :title="'Kelola ' . $suku->nama_suku">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <div class="small text-muted">Dashboard / {{ $suku->nama_suku }}</div>
            <h2 class="fw-bold mb-0">{{ $suku->nama_suku }}</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.sukus.edit', $suku) }}" class="btn btn-outline-dark btn-sm">Edit data suku</a>
            <a href="{{ route('public.show', $suku) }}" target="_blank" class="btn btn-outline-primary btn-sm">Lihat profil publik</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 mb-3 small">
                <div class="col-md-4"><strong>Pulau:</strong> {{ $suku->pulau }}</div>
                <div class="col-md-4"><strong>Provinsi:</strong> {{ $suku->provinsi }}</div>
                <div class="col-md-4"><strong>Koordinat:</strong> {{ $suku->latitude }}, {{ $suku->longitude }}</div>
            </div>
            <p class="small mb-0" style="white-space: pre-line;">{{ $suku->deskripsi }}</p>
        </div>
    </div>

    {{-- Bahasa --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">Bahasa ({{ $suku->bahasas->count() }})</div>
        <div class="card-body">
            <form action="{{ route('admin.sukus.bahasas.store', $suku) }}" method="POST" class="row g-2 mb-3">
                @csrf
                <div class="col-md-9">
                    <input type="text" name="nama_bahasa" class="form-control form-control-sm" placeholder="Nama bahasa (contoh: Minang)" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-ps-gold btn-sm w-100">+ Tambah bahasa</button>
                </div>
            </form>
            <table class="table table-sm align-middle mb-0">
                <thead><tr class="small text-muted"><th>NAMA BAHASA</th><th width="90">AKSI</th></tr></thead>
                <tbody>
                    @foreach ($suku->bahasas as $bahasa)
                        <tr>
                            <td>{{ $bahasa->nama_bahasa }}</td>
                            <td>
                                <form action="{{ route('admin.bahasas.destroy', $bahasa) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Budaya --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">Budaya ({{ $suku->budayas->count() }})</div>
        <div class="card-body">
            <form action="{{ route('admin.sukus.budayas.store', $suku) }}" method="POST" class="row g-2 mb-3">
                @csrf
                <div class="col-md-3">
                    <input type="text" name="kategori" class="form-control form-control-sm" placeholder="Kategori (Rumah adat)" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="nama_budaya" class="form-control form-control-sm" placeholder="Nama budaya" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="deskripsi" class="form-control form-control-sm" placeholder="Deskripsi singkat">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-ps-gold btn-sm w-100">+ Tambah budaya</button>
                </div>
            </form>
            <table class="table table-sm align-middle mb-0">
                <thead><tr class="small text-muted"><th>KATEGORI</th><th>NAMA</th><th>DESKRIPSI</th><th width="90">AKSI</th></tr></thead>
                <tbody>
                    @foreach ($suku->budayas as $budaya)
                        <tr>
                            <td>{{ $budaya->kategori }}</td>
                            <td class="fw-semibold">{{ $budaya->nama_budaya }}</td>
                            <td class="small">{{ $budaya->deskripsi }}</td>
                            <td>
                                <form action="{{ route('admin.budayas.destroy', $budaya) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Foto dan Video --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">Foto dan video ({{ $suku->media->count() }})</div>
        <div class="card-body">
            <form action="{{ route('admin.sukus.media.store', $suku) }}" method="POST" enctype="multipart/form-data" class="row g-2 mb-3">
                @csrf
                <div class="col-md-2">
                    <select name="jenis" class="form-select form-select-sm">
                        <option value="foto">Foto</option>
                        <option value="video">Video (URL)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="file" name="file_foto" accept="image/*" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <input type="url" name="url_video" placeholder="URL video (jika jenis Video)" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <input type="text" name="keterangan" placeholder="Keterangan" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-ps-gold btn-sm w-100">+ Tambah media</button>
                </div>
            </form>
            <table class="table table-sm align-middle mb-0">
                <thead><tr class="small text-muted"><th>PRATINJAU</th><th>JENIS</th><th>KETERANGAN</th><th width="90">AKSI</th></tr></thead>
                <tbody>
                    @foreach ($suku->media as $item)
                        <tr>
                            <td>
                                @if ($item->jenis === 'foto')
                                    <img src="{{ asset('storage/' . $item->alamat_file) }}" width="70" height="50" style="object-fit: cover;" class="rounded" alt="">
                                @else
                                    <a href="{{ $item->alamat_file }}" target="_blank" class="small">Tautan Video</a>
                                @endif
                            </td>
                            <td>{{ $item->jenis }}</td>
                            <td>{{ $item->keterangan }}</td>
                            <td>
                                <form action="{{ route('admin.media.destroy', $item) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Referensi --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">Referensi ({{ $suku->referensis->count() }})</div>
        <div class="card-body">
            <form action="{{ route('admin.sukus.referensis.store', $suku) }}" method="POST" class="row g-2 mb-3">
                @csrf
                <div class="col-md-4">
                    <input type="text" name="judul_sumber" placeholder="Judul sumber" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="tahun" placeholder="Tahun" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <input type="url" name="tautan" placeholder="https://..." class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-ps-gold btn-sm w-100">+ Tambah referensi</button>
                </div>
            </form>
            <table class="table table-sm align-middle mb-0">
                <thead><tr class="small text-muted"><th>JUDUL SUMBER</th><th>TAHUN</th><th>TAUTAN</th><th width="90">AKSI</th></tr></thead>
                <tbody>
                    @foreach ($suku->referensis as $ref)
                        <tr>
                            <td class="small">{{ $ref->judul_sumber }}</td>
                            <td>{{ $ref->tahun }}</td>
                            <td class="small break-link"><a href="{{ $ref->tautan }}" target="_blank">{{ $ref->tautan }}</a></td>
                            <td>
                                <form action="{{ route('admin.referensis.destroy', $ref) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>