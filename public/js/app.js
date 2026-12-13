// Proto Suku - data diambil dari MySQL melalui index.php.
const SUKU = window.SUKU_DATA || [];

const mapElement = document.getElementById('map');
const map = L.map('map', { scrollWheelZoom: false }).setView([-2.5, 118], 5);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 18,
  attribution: '© OpenStreetMap contributors'
}).addTo(map);

const icon = L.divIcon({
  className: '',
  html: '<div class="marker-suku"></div>',
  iconSize: [18, 18]
});

let markers = {};

function escapeHTML(value) {
  return String(value ?? '').replace(/[&<>"']/g, char => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
  })[char]);
}

function tampilPanel(s) {
  document.getElementById('panel').innerHTML = `
    <h2>${escapeHTML(s.nama)}</h2>
    <p class="lokasi">${escapeHTML(s.provinsi)}, ${escapeHTML(s.pulau)}</p>
    <p>${escapeHTML(s.ringkas)}</p>
    <a class="btn" href="profil.php?id=${encodeURIComponent(s.id)}">Lihat profil lengkap</a>`;
}

function render(daftar) {
  Object.values(markers).forEach(marker => map.removeLayer(marker));
  markers = {};

  daftar.forEach(s => {
    // Hanya tampilkan marker jika koordinat tersedia.
    if (s.lat !== null && s.lng !== null && Number.isFinite(s.lat) && Number.isFinite(s.lng)) {
      markers[s.id] = L.marker([s.lat, s.lng], { icon, title: s.nama })
        .addTo(map)
        .on('click', () => tampilPanel(s));
    }
  });

  document.getElementById('grid').innerHTML = daftar.map(s => `
    <a class="kartu" href="profil.php?id=${encodeURIComponent(s.id)}">
      <div class="foto">${escapeHTML((s.nama || '?').charAt(0))}</div>
      <div class="isi">
        <span class="pulau">${escapeHTML(s.pulau)}</span>
        <h3>${escapeHTML(s.nama)}</h3>
        <p>${escapeHTML(s.ringkas)}</p>
      </div>
    </a>`).join('');

  document.getElementById('pesan').classList.toggle('tampil', daftar.length === 0);
}

let pulauAktif = 'Semua';

function terapkan() {
  const q = document.getElementById('cari').value.trim().toLowerCase();
  const hasil = SUKU.filter(s =>
    (pulauAktif === 'Semua' || s.pulau === pulauAktif) &&
    (s.nama || '').toLowerCase().includes(q)
  );
  render(hasil);
}

document.getElementById('formCari').addEventListener('submit', event => {
  event.preventDefault();
  terapkan();

  const q = document.getElementById('cari').value.trim().toLowerCase();
  const hasil = SUKU.filter(s => (s.nama || '').toLowerCase().includes(q));

  if (hasil.length === 1) {
    if (hasil[0].lat !== null && hasil[0].lng !== null) {
      map.flyTo([hasil[0].lat, hasil[0].lng], 7);
    }
    tampilPanel(hasil[0]);
  }
});

document.getElementById('chips').addEventListener('click', event => {
  const button = event.target.closest('.chip');
  if (!button) return;

  document.querySelectorAll('.chip').forEach(chip => chip.classList.remove('aktif'));
  button.classList.add('aktif');
  pulauAktif = button.dataset.pulau;
  terapkan();
});

render(SUKU);
