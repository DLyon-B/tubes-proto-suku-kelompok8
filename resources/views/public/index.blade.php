<x-public-layout title="ProtoSuku — Peta Suku Indonesia Interaktif">
    <x-slot:hero>
        <div class="container pt-4 pb-5" style="padding-bottom: 6.5rem !important;">
            <div class="row align-items-end g-4">
                <div class="col-lg-7">
                    <h1 class="display-5 fw-bold mb-3">Kenali suku-suku<br>Indonesia lewat peta</h1>
                    <p class="text-white-50 mb-4" style="max-width: 540px;">
                        Klik titik di peta atau cari nama suku untuk melihat bahasa, adat istiadat, rumah adat, pakaian adat, dan kesenian, lengkap dengan sumbernya.
                    </p>
                    <form id="searchForm" class="d-flex gap-2" style="max-width: 520px;">
                        <input type="text" id="searchInput" class="form-control form-control-lg" placeholder="Cari suku (contoh: Minangkabau)">
                        <button type="submit" class="btn btn-ps-gold btn-lg px-4">Cari</button>
                    </form>
                </div>
                <div class="col-lg-5 d-flex justify-content-lg-end gap-5 pb-2">
                    <div>
                        <div class="ps-stat-num">1.340</div>
                        <div class="small text-white-50">suku bangsa (BPS, 2010)</div>
                    </div>
                    <div>
                        <div class="ps-stat-num">704</div>
                        <div class="small text-white-50">bahasa daerah hidup</div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot:hero>

    <div class="container" id="peta">
        <div class="ps-map-wrapper mb-5">
            <div class="row g-0">
                <div class="col-lg-8">
                    <div id="map"></div>
                </div>
                <div class="col-lg-4 border-start bg-white d-flex flex-column justify-content-center p-4" id="summaryPanel">
                    <p class="text-muted text-center my-auto">Klik salah satu titik kuning di peta untuk melihat profil suku.</p>
                </div>
            </div>
        </div>

        <section id="daftar-suku" class="mb-5">
            <h4 class="fw-bold mb-3">Telusuri berdasarkan pulau</h4>
            <div class="d-flex flex-wrap gap-2 mb-4" id="islandChips">
                @foreach (['Semua', 'Sumatera', 'Jawa', 'Bali', 'Kalimantan', 'Sulawesi', 'Nusa Tenggara', 'Maluku', 'Papua'] as $pulau)
                    <button type="button" class="ps-chip {{ $loop->first ? 'active' : '' }}" data-pulau="{{ $pulau }}">{{ $pulau }}</button>
                @endforeach
            </div>

            <div id="emptyAlert" class="alert alert-danger d-none">
                Suku tidak ditemukan. Coba nama lain atau pilih pulau, lalu peta akan ditampilkan kembali.
            </div>

            <div class="row g-3" id="sukuCards"></div>
        </section>

        <section id="cara-pakai" class="row g-4 pt-3 border-top">
            <div class="col-md-6">
                <h5 class="fw-bold">Cara pakai</h5>
                <p class="text-muted small mb-0">
                    Pilih salah satu titik kuning pada peta Indonesia, ketik nama suku di kolom pencarian, atau saring berdasarkan pulau untuk membaca ringkasan budaya dan membuka halaman profil lengkap beserta referensinya.
                </p>
            </div>
            <div class="col-md-6" id="tentang">
                <h5 class="fw-bold">Tentang ProtoSuku</h5>
                <p class="text-muted small mb-0">
                    ProtoSuku adalah sistem informasi geografis berbasis web yang memetakan keragaman suku bangsa di Indonesia beserta bahasa daerah, warisan budaya, media, dan sumber ilmiah terverifikasi.
                </p>
            </div>
        </section>
    </div>

    <x-slot:scripts>
        <script>
            const sukusData = @json($sukus, JSON_HEX_TAG | JSON_HEX_AMP);
            const map = L.map('map').setView([-2.5, 118.0], 5);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const markersLayer = L.layerGroup().addTo(map);
            let activePulau = 'Semua';

            function showSummary(suku) {
                const panel = document.getElementById('summaryPanel');
                const bahasaList = (suku.bahasas || []).map(b => b.nama_bahasa).join(', ') || '-';
                panel.innerHTML = `
                    <div>
                        <span class="badge text-bg-warning mb-2">${suku.pulau}</span>
                        <h4 class="fw-bold mb-1">${suku.nama_suku}</h4>
                        <p class="text-muted small mb-3">${suku.provinsi}, ${suku.pulau}</p>
                        <p class="small mb-3" style="max-height: 180px; overflow-y: auto;">${suku.deskripsi ?? 'Belum ada deskripsi.'}</p>
                        <p class="small text-muted mb-3"><strong>Bahasa:</strong> ${bahasaList}</p>
                        <a href="/suku/${suku.id}" class="btn btn-ps-gold w-100">Lihat profil lengkap</a>
                    </div>
                `;
            }

            function renderAll() {
                const keyword = document.getElementById('searchInput').value.trim().toLowerCase();
                const filtered = sukusData.filter(s => {
                    const matchPulau = activePulau === 'Semua' || s.pulau.toLowerCase() === activePulau.toLowerCase();
                    const matchKeyword = !keyword || s.nama_suku.toLowerCase().includes(keyword) || s.provinsi.toLowerCase().includes(keyword);
                    return matchPulau && matchKeyword;
                });

                markersLayer.clearLayers();
                const cardsContainer = document.getElementById('sukuCards');
                const emptyAlert = document.getElementById('emptyAlert');
                cardsContainer.innerHTML = '';

                if (filtered.length === 0) {
                    emptyAlert.classList.remove('d-none');
                    return;
                }
                emptyAlert.classList.add('d-none');

                filtered.forEach(suku => {
                    if (suku.latitude !== null && suku.longitude !== null) {
                        const marker = L.circleMarker([suku.latitude, suku.longitude], {
                            radius: 8,
                            fillColor: '#eab308',
                            color: '#0f292e',
                            weight: 2.5,
                            opacity: 1,
                            fillOpacity: 0.95
                        }).addTo(markersLayer);

                        marker.bindTooltip(suku.nama_suku);
                        marker.on('click', () => {
                            showSummary(suku);
                            map.flyTo([suku.latitude, suku.longitude], 6);
                        });
                    }

                    cardsContainer.innerHTML += `
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h6 class="fw-bold mb-0">${suku.nama_suku}</h6>
                                        <span class="badge bg-light text-dark border">${suku.pulau}</span>
                                    </div>
                                    <p class="text-muted small mb-2">${suku.provinsi}</p>
                                    <p class="small text-secondary flex-grow-1">${(suku.deskripsi ?? '').slice(0, 100)}...</p>
                                    <a href="/suku/${suku.id}" class="btn btn-outline-dark btn-sm mt-2">Lihat profil lengkap</a>
                                </div>
                            </div>
                        </div>
                    `;
                });

                if (filtered.length === 1 && filtered[0].latitude !== null) {
                    showSummary(filtered[0]);
                    map.flyTo([filtered[0].latitude, filtered[0].longitude], 6);
                }
            }

            document.getElementById('searchForm').addEventListener('submit', (e) => {
                e.preventDefault();
                renderAll();
            });

            document.getElementById('searchInput').addEventListener('input', renderAll);

            document.querySelectorAll('#islandChips .ps-chip').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('#islandChips .ps-chip').forEach(c => c.classList.remove('active'));
                    btn.classList.add('active');
                    activePulau = btn.dataset.pulau;
                    renderAll();
                });
            });

            renderAll();
        </script>
    </x-slot:scripts>
</x-public-layout>