<x-admin-layout title="Edit Suku — ProtoSuku Admin">
    <h3 class="fw-bold mb-3">Edit suku</h3>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.sukus.update', $suku) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama suku *</label>
                    <input type="text" name="nama_suku" value="{{ old('nama_suku', $suku->nama_suku) }}" class="form-control" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pulau *</label>
                        <select name="pulau" class="form-select" required>
                            @foreach (['Sumatera', 'Jawa', 'Bali', 'Kalimantan', 'Sulawesi', 'Nusa Tenggara', 'Maluku', 'Papua'] as $pulau)
                                <option value="{{ $pulau }}" @selected(old('pulau', $suku->pulau) === $pulau)>{{ $pulau }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Provinsi *</label>
                        <input type="text" name="provinsi" value="{{ old('provinsi', $suku->provinsi) }}" class="form-control" required>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Latitude</label>
                        <input type="text" name="latitude" value="{{ old('latitude', $suku->latitude) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Longitude</label>
                        <input type="text" name="longitude" value="{{ old('longitude', $suku->longitude) }}" class="form-control">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi singkat</label>
                    <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $suku->deskripsi) }}</textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-ps-gold px-4">Simpan</button>
                    <a href="{{ route('admin.sukus.show', $suku) }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>