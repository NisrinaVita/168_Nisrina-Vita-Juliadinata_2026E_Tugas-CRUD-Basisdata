<?php
include 'koneksi.php';

$keyword = "";
if (isset($_GET['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $query = "SELECT * FROM mahasiswa WHERE nim LIKE '%$keyword%' OR nama_lengkap LIKE '%$keyword%' OR prodi LIKE '%$keyword%' ORDER BY id DESC";
} else {
    $query = "SELECT * FROM mahasiswa ORDER BY id DESC";
}

$result = mysqli_query($koneksi, $query);
$total_mhs = mysqli_num_rows($result);

// Query Statistik Keseluruhan (otomatis dari database)
$stat_query = mysqli_query($koneksi, "SELECT 
    COUNT(*) as total,
    COUNT(DISTINCT prodi) as total_prodi,
    SUM(CASE WHEN jenis_kelamin = 'Laki-laki' THEN 1 ELSE 0 END) as total_lk,
    SUM(CASE WHEN jenis_kelamin = 'Perempuan' THEN 1 ELSE 0 END) as total_pr
    FROM mahasiswa");
$stats = mysqli_fetch_assoc($stat_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendataan Mahasiswa - Fakultas Vokasi UNESA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(-45deg, #090d16, #1e3a8a, #0369a1, #0f766e, #1d4ed8);
            background-size: 400% 400%;
            animation: gradientBG 14s ease infinite;
            background-attachment: fixed;
            color: #f8fafc;
            position: relative;
            overflow-x: hidden;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        body::before {
            content: "";
            position: fixed;
            top: -120px;
            right: -80px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(250, 204, 21, 0.28) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }
        body::after {
            content: "";
            position: fixed;
            bottom: -150px;
            left: -100px;
            width: 550px;
            height: 550px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.3) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }
        .bg-watermark-text {
            position: fixed;
            top: -18px;
            left: 50%;
            transform: translateX(-50%);
            font-size: clamp(3.5rem, 9.5vw, 8.5rem);
            font-weight: 800;
            letter-spacing: 14px;
            text-transform: uppercase;
            white-space: nowrap;
            color: transparent;
            -webkit-text-stroke: 1.5px rgba(255, 255, 255, 0.09);
            background: linear-gradient(180deg, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0.01) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            z-index: 0;
            pointer-events: none;
            user-select: none;
        }
        .main-wrapper {
            position: relative;
            z-index: 1;
        }
        .campus-ribbon {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 0 8px 12px 8px;
            font-size: 0.78rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.72);
            font-weight: 600;
        }
        .campus-ribbon .motto {
            color: #fde047;
            font-weight: 700;
        }
        .hero-header {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 24px;
            padding: 24px 30px;
            color: white;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }
        /* Mini Bento Stats Card */
        .mini-stat-card {
            background: rgba(15, 23, 42, 0.48);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 20px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transition: transform 0.25s ease, border-color 0.25s ease;
        }
        .mini-stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 255, 255, 0.32);
        }
        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .glass-card {
            background: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.35);
        }
        .badge-unesa {
            background: linear-gradient(135deg, #FDE047, #F59E0B);
            color: #0f172a;
            font-weight: 800;
            padding: 5px 13px;
            border-radius: 50px;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
        .search-glass .input-group-text,
        .search-glass .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }
        .search-glass .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }
        .search-glass .form-control:focus {
            background: rgba(255, 255, 255, 0.16);
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.25);
            color: #ffffff;
        }
        /* Quick Filter Pills */
        .filter-pill {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: rgba(255, 255, 255, 0.78);
            border-radius: 50px;
            padding: 6px 15px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .filter-pill:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
        }
        .filter-pill.active {
            background: rgba(56, 189, 248, 0.22);
            border-color: #38bdf8;
            color: #7dd3fc;
            box-shadow: 0 0 12px rgba(56, 189, 248, 0.25);
        }
        .btn-unesa {
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            color: white;
            border: none;
            border-radius: 14px;
            padding: 10px 22px;
            font-weight: 600;
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
            transition: all 0.25s ease;
        }
        .btn-unesa:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(56, 189, 248, 0.5);
            color: #FEF08A;
        }
        .table-glass {
            --bs-table-bg: transparent;
            --bs-table-color: #f1f5f9;
            --bs-table-border-color: rgba(255, 255, 255, 0.1);
            --bs-table-hover-bg: rgba(255, 255, 255, 0.08);
            --bs-table-hover-color: #ffffff;
        }
        .table-glass thead th {
            background: rgba(255, 255, 255, 0.08);
            color: #93c5fd;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.76rem;
            letter-spacing: 0.8px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            padding: 15px 16px;
        }
        .table-glass thead th:first-child { border-top-left-radius: 14px; border-bottom-left-radius: 14px; }
        .table-glass thead th:last-child { border-top-right-radius: 14px; border-bottom-right-radius: 14px; }
        .table-glass tbody td {
            padding: 16px;
            vertical-align: middle;
        }
        /* Avatar Inisial Nama */
        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.25), rgba(37, 99, 235, 0.35));
            border: 1px solid rgba(125, 211, 252, 0.35);
            color: #e0f2fe;
            font-weight: 700;
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .nim-glow {
            color: #38bdf8;
            font-weight: 700;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }
        .badge-prodi {
            background: rgba(56, 189, 248, 0.16);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: #7dd3fc;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.82rem;
            display: inline-block;
            white-space: nowrap;
        }
        .badge-angkatan {
            background: rgba(255, 255, 255, 0.12);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 5px 11px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.8rem;
            display: inline-block;
            white-space: nowrap;
        }
        .badge-female {
            background: rgba(244, 114, 182, 0.18);
            border: 1px solid rgba(244, 114, 182, 0.4);
            color: #f9a8d4;
            white-space: nowrap;
        }
        .badge-male {
            background: rgba(96, 165, 250, 0.18);
            border: 1px solid rgba(96, 165, 250, 0.4);
            color: #93c5fd;
            white-space: nowrap;
        }
        .logo-box {
            width: 62px;
            height: 62px;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 16px;
            padding: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        }
        .glass-footer {
            margin-top: 28px;
            padding: 14px 20px;
            border-radius: 16px;
            background: rgba(15, 23, 42, 0.32);
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.65);
        }
    </style>
</head>
<body>

<div class="bg-watermark-text">VOKASI UNESA</div>

<div class="container py-4 main-wrapper">
    <div class="campus-ribbon">
        <div><i class="bi bi-mortarboard-fill text-warning me-2"></i>KAMPUS VOKASI • UNIVERSITAS NEGERI SURABAYA</div>
        <div class="motto">✦ SATU LANGKAH DI DEPAN</div>
    </div>

    <!-- HERO HEADER -->
    <div class="hero-header mb-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="logo-box">
                <img src="logo_unesa.png" alt="Logo UNESA" style="max-width: 100%; max-height: 100%; object-fit: contain;"
                     onerror="this.outerHTML='<div class=\'fw-bold text-primary text-center lh-1\' style=\'font-size:11px;\'>🏛️<br>UNESA</div>'">
            </div>
            <div>
                <span class="badge-unesa mb-1 d-inline-block">FAKULTAS VOKASI • UNESA</span>
                <h4 class="mb-0 fw-bold">Sistem Pendataan Mahasiswa</h4>
                <small class="text-white-50">Universitas Negeri Surabaya — Kampus Ketintang</small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="logo-box" title="Logo Fakultas Vokasi UNESA">
                <img src="logo_vokasi.png" alt="Logo Vokasi UNESA" style="max-width: 100%; max-height: 100%; object-fit: contain;"
                     onerror="this.outerHTML='<div class=\'fw-bold text-primary text-center lh-1\' style=\'font-size:10px;\'>VOKASI<br>UNESA</div>'">
            </div>
            <div class="px-3 py-2 rounded-4 text-end" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.16);">
                <small class="text-white-50 d-block">Total Terdaftar</small>
                <span class="fs-5 fw-bold text-warning"><?= $stats['total'] ?? 0; ?> Mahasiswa</span>
            </div>
        </div>
    </div>

    <!-- 4 MINI BENTO STATS CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="mini-stat-card">
                <div>
                    <small class="text-white-50 d-block" style="font-size: 0.76rem;">Total Mahasiswa</small>
                    <span class="fs-4 fw-bold text-white"><?= $stats['total'] ?? 0; ?></span>
                </div>
                <div class="stat-icon" style="background: rgba(56, 189, 248, 0.16); color: #38bdf8;">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="mini-stat-card">
                <div>
                    <small class="text-white-50 d-block" style="font-size: 0.76rem;">Program Studi</small>
                    <span class="fs-4 fw-bold text-warning"><?= $stats['total_prodi'] ?? 0; ?></span>
                </div>
                <div class="stat-icon" style="background: rgba(250, 204, 21, 0.16); color: #fde047;">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="mini-stat-card">
                <div>
                    <small class="text-white-50 d-block" style="font-size: 0.76rem;">Laki-laki</small>
                    <span class="fs-4 fw-bold" style="color: #93c5fd;"><?= $stats['total_lk'] ?? 0; ?></span>
                </div>
                <div class="stat-icon" style="background: rgba(96, 165, 250, 0.16); color: #60a5fa;">
                    <i class="bi bi-gender-male"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="mini-stat-card">
                <div>
                    <small class="text-white-50 d-block" style="font-size: 0.76rem;">Perempuan</small>
                    <span class="fs-4 fw-bold" style="color: #f9a8d4;"><?= $stats['total_pr'] ?? 0; ?></span>
                </div>
                <div class="stat-icon" style="background: rgba(244, 114, 182, 0.16); color: #f472b6;">
                    <i class="bi bi-gender-female"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL CARD -->
    <div class="glass-card p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <form action="" method="GET" class="d-flex gap-2 flex-grow-1 search-glass" style="max-width: 430px;">
                <div class="input-group">
                    <span class="input-group-text border-end-0 rounded-start-3"><i class="bi bi-search text-info"></i></span>
                    <input type="text" name="cari" class="form-control border-start-0 rounded-end-3" placeholder="Cari NIM, Nama, atau Prodi..." value="<?= htmlspecialchars($keyword) ?>">
                </div>
                <button type="submit" class="btn btn-light fw-semibold px-3 rounded-3">Cari</button>
                <?php if($keyword != ""): ?>
                    <a href="index.php" class="btn btn-outline-warning rounded-3">Reset</a>
                <?php endif; ?>
            </form>

            <a href="tambah.php" class="btn btn-unesa">
                <i class="bi bi-plus-circle me-1"></i> Tambah Mahasiswa
            </a>
        </div>

        <!-- QUICK FILTER PILLS -->
        <div class="d-flex align-items-center flex-wrap gap-2 mb-4">
            <span class="text-white-50 me-1" style="font-size: 0.8rem;"><i class="bi bi-funnel me-1"></i>Filter Cepat:</span>
            <button type="button" class="filter-pill active" onclick="filterGender('all', this)">Semua</button>
            <button type="button" class="filter-pill" onclick="filterGender('Laki-laki', this)">Laki-laki</button>
            <button type="button" class="filter-pill" onclick="filterGender('Perempuan', this)">Perempuan</button>
        </div>

        <div class="table-responsive">
            <table class="table table-glass table-hover align-middle mb-0" id="tabelMahasiswa">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="14%">NIM</th>
                        <th width="25%">Nama Lengkap</th>
                        <th width="27%">Program Studi</th>
                        <th width="9%">Angkatan</th>
                        <th width="10%">Gender</th>
                        <th width="10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($total_mhs > 0) :
                        while ($row = mysqli_fetch_assoc($result)) : 
                            $parts = explode(' ', trim($row['nama_lengkap']));
                            $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                    ?>
                    <tr data-gender="<?= htmlspecialchars($row['jenis_kelamin']); ?>">
                        <td class="text-white-50 fw-semibold"><?= $no++; ?></td>
                        <td class="nim-glow"><?= htmlspecialchars($row['nim']); ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar-circle"><?= $initials; ?></span>
                                <span class="fw-semibold text-white text-nowrap"><?= htmlspecialchars($row['nama_lengkap']); ?></span>
                            </div>
                        </td>
                        <td><span class="badge-prodi"><?= htmlspecialchars($row['prodi']); ?></span></td>
                        <td><span class="badge-angkatan"><?= htmlspecialchars($row['angkatan']); ?></span></td>
                        <td>
                            <?php if($row['jenis_kelamin'] == 'Laki-laki'): ?>
                                <span class="badge badge-male rounded-pill px-3 py-2">Laki-laki</span>
                            <?php else: ?>
                                <span class="badge badge-female rounded-pill px-3 py-2">Perempuan</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm rounded-3 me-1" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm rounded-3" title="Hapus" onclick="return confirm('Yakin ingin menghapus data <?= htmlspecialchars($row['nama_lengkap']); ?>?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else : 
                    ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-white-50">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada data mahasiswa yang tersimpan.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MINIMALIST GLASS FOOTER -->
    <footer class="glass-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>© 2026 <strong>Fakultas Vokasi</strong> — Universitas Negeri Surabaya</div>
        <div>Sistem Informasi Akademik • Kampus Ketintang</div>
    </footer>
</div>

<script>
    function filterGender(gender, btn) {
        document.querySelectorAll('.filter-pill').forEach(el => el.classList.remove('active'));
        btn.classList.add('active');

        const rows = document.querySelectorAll('#tabelMahasiswa tbody tr[data-gender]');
        rows.forEach(row => {
            if (gender === 'all' || row.getAttribute('data-gender') === gender) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>

</body>
</html>