<x-public-layout :title="$suku->nama_suku . ' — ProtoSuku'">
    <div class="container py-4">
        <a href="{{ route('public.index') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Kembali ke Peta</a>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <span class="badge text-bg-warning mb-2">{{ $suku->pulau }} • {{ $suku->provinsi }}</span>
                <h1 class="fw-bold mb-3">{{ $suku->nama_suku }}</h1>
                <p class="mb-0" style="white-space: pre-line;">{{ $suku->deskripsi }}</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white fw-bold">Bahasa Daerah</div>
                    <ul class="list-group list-group-flush">
                        @forelse ($suku->bahasas as $bahasa)
                            <li class="list-group-item">{{ $bahasa->nama_bahasa }}</li>
                        @empty
                            <li class="list-group-item text-muted small">Belum ada data bahasa.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white fw-bold">Adat Istiadat, Rumah Adat, Pakaian & Kesenian</div>
                    <div class="card-body">
                        @forelse ($suku->budayas as $budaya)
                            <div class="mb-3 pb-3 border-bottom">
                                <span class="badge bg-dark mb-1">{{ $budaya->kategori }}</span>
                                <h6 class="fw-bold mb-1">{{ $budaya->nama_budaya }}</h6>
                                <p class="small text-muted mb-0">{{ $budaya->deskripsi }}</p>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Belum ada data budaya.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold">Media (Foto & Video)</div>
                    <div class="card-body">
                        <div class="row g-3">
                            @forelse ($suku->media as $item)
                                <div class="col-md-4">
                                    <div class="border rounded p-2 h-100">
                                        @if ($item->jenis === 'foto')
                                            <img src="{{ asset('storage/' . $item->alamat_file) }}" class="img-fluid rounded mb-2" style="height: 200px; width: 100%; object-fit: cover;" alt="{{ $item->keterangan }}">
                                        @else
                                            <a href="{{ $item->alamat_file }}" target="_blank" class="btn btn-outline-primary btn-sm w-100 mb-2">Tonton Video</a>
                                        @endif
                                        <p class="small text-muted mb-0">{{ $item->keterangan }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">Belum ada media foto atau video.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold">Referensi & Sumber</div>
                    <ul class="list-group list-group-flush">
                        @forelse ($suku->referensis as $ref)
                            <li class="list-group-item">
                                <strong>{{ $ref->judul_sumber }}</strong> {{ $ref->tahun ? "({$ref->tahun})" : '' }}
                                @if ($ref->tautan)
                                    <br><a href="{{ $ref->tautan }}" target="_blank" class="small" style="overflow-wrap: anywhere;">{{ $ref->tautan }}</a>
                                @endif
                            </li>
                        @empty
                            <li class="list-group-item text-muted small">Belum ada referensi.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-public-layout>