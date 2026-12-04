const STORAGE_KEY = 'unesa_vokasi_mahasiswa_js';

// Data awal contoh jika penyimpanan masih kosong
const defaultData = [
    { nim: '26091397158', nama: 'Khadijah Al Kubro', jurusan: 'D4 Manajemen Informatika', kelas: '2026E' },
    { nim: '26091397168', nama: 'Nisrina Vita Juliadinata', jurusan: 'D4 Manajemen Informatika', kelas: '2026E' }
];

// Ambil data dari LocalStorage
function getMahasiswa() {
    const data = localStorage.getItem(STORAGE_KEY);
    if (!data) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(defaultData));
        return defaultData;
    }
    return JSON.parse(data);
}

// Simpan data ke LocalStorage
function saveMahasiswa(list) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
}

// Tampilkan Notifikasi Alert
function showAlert(type, message) {
    const container = document.getElementById('alertContainer');
    const icon = type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
    container.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show rounded-4 border-0 shadow mb-4" role="alert">
            <i class="fa-solid ${icon} me-2"></i>
            <strong>Info:</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
}

// Render Tabel & Hitung Statistik Otomatis
function renderApp(searchFilter = '') {
    const list = getMahasiswa();
    const tbody = document.getElementById('tableBody');
    const emptyState = document.getElementById('emptyState');
    const tableWrapper = document.getElementById('tableWrapper');

    // Update 3 Kartu Statistik
    document.getElementById('statTotal').textContent = list.length;
    const uniqueProdi = new Set(list.map(m => m.jurusan.trim().toLowerCase())).size;
    const uniqueKelas = new Set(list.map(m => m.kelas.trim().toLowerCase())).size;
    document.getElementById('statProdi').textContent = uniqueProdi;
    document.getElementById('statKelas').textContent = uniqueKelas;

    // Filter pencarian
    const filtered = list.filter(m =>
        m.nama.toLowerCase().includes(searchFilter) ||
        m.nim.toLowerCase().includes(searchFilter) ||
        m.jurusan.toLowerCase().includes(searchFilter) ||
        m.kelas.toLowerCase().includes(searchFilter)
    );

    if (list.length === 0) {
        emptyState.classList.remove('d-none');
        tableWrapper.classList.add('d-none');
        return;
    } else {
        emptyState.classList.add('d-none');
        tableWrapper.classList.remove('d-none');
    }

    tbody.innerHTML = filtered.map(mhs => `
        <tr>
            <td>
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-neon">${mhs.nama.substring(0, 2).toUpperCase()}</div>
                    <div class="fw-bold text-white">${mhs.nama}</div>
                </div>
            </td>
            <td class="fw-semibold text-info">${mhs.nim}</td>
            <td><span class="pill-prodi">${mhs.jurusan}</span></td>
            <td><span class="pill-kelas">${mhs.kelas}</span></td>
            <td class="text-end">
                <div class="d-inline-flex gap-2">
                    <button onclick="openEditModal('${mhs.nim}')" class="btn btn-sm btn-outline-warning rounded-3 px-2" title="Edit Data">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button onclick="hapusMahasiswa('${mhs.nim}')" class="btn btn-sm btn-outline-danger rounded-3 px-2" title="Hapus Data">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

// 1. TAMBAH DATA
document.getElementById('formTambah').addEventListener('submit', function(e) {
    e.preventDefault();
    const nim = document.getElementById('addNim').value.trim();
    const nama = document.getElementById('addNama').value.trim();
    const jurusan = document.getElementById('addJurusan').value.trim();
    const kelas = document.getElementById('addKelas').value.trim();

    const list = getMahasiswa();
    if (list.some(m => m.nim === nim)) {
        showAlert('danger', `NIM ${nim} sudah terdaftar!`);
        return;
    }

    list.push({ nim, nama, jurusan, kelas });
    saveMahasiswa(list);

    this.reset();
    bootstrap.Modal.getInstance(document.getElementById('modalTambah')).hide();
    renderApp(document.getElementById('searchInput').value.toLowerCase());
    showAlert('success', `Data ${nama} berhasil ditambahkan!`);
});

// 2. BUKA MODAL EDIT
window.openEditModal = function(nim) {
    const mhs = getMahasiswa().find(m => m.nim === nim);
    if (!mhs) return;

    document.getElementById('editOldNim').value = mhs.nim;
    document.getElementById('editNim').value = mhs.nim;
    document.getElementById('editNama').value = mhs.nama;
    document.getElementById('editJurusan').value = mhs.jurusan;
    document.getElementById('editKelas').value = mhs.kelas;

    new bootstrap.Modal(document.getElementById('modalEdit')).show();
};

// 3. SIMPAN PERUBAHAN EDIT
document.getElementById('formEdit').addEventListener('submit', function(e) {
    e.preventDefault();
    const oldNim = document.getElementById('editOldNim').value;
    const nim = document.getElementById('editNim').value.trim();
    const nama = document.getElementById('editNama').value.trim();
    const jurusan = document.getElementById('editJurusan').value.trim();
    const kelas = document.getElementById('editKelas').value.trim();

    const list = getMahasiswa();
    if (nim !== oldNim && list.some(m => m.nim === nim)) {
        showAlert('danger', `NIM ${nim} sudah digunakan mahasiswa lain!`);
        return;
    }

    const index = list.findIndex(m => m.nim === oldNim);
    if (index !== -1) {
        list[index] = { nim, nama, jurusan, kelas };
        saveMahasiswa(list);
    }

    bootstrap.Modal.getInstance(document.getElementById('modalEdit')).hide();
    renderApp(document.getElementById('searchInput').value.toLowerCase());
    showAlert('success', `Data ${nama} berhasil diperbarui!`);
});

// 4. HAPUS DATA
window.hapusMahasiswa = function(nim) {
    const list = getMahasiswa();
    const target = list.find(m => m.nim === nim);
    if (!target) return;

    if (confirm(`Yakin ingin menghapus data ${target.nama}?`)) {
        const updated = list.filter(m => m.nim !== nim);
        saveMahasiswa(updated);
        renderApp(document.getElementById('searchInput').value.toLowerCase());
        showAlert('warning', `Data ${target.nama} telah dihapus.`);
    }
};

// 5. PENCARIAN INSTAN
document.getElementById('searchInput').addEventListener('keyup', function() {
    renderApp(this.value.toLowerCase());
});

// Jalankan pertama kali saat halaman dibuka
renderApp();