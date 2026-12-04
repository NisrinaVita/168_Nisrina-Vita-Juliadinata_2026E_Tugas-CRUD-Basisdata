<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {$nim           = mysqli_real_escape_string($koneksi,$_POST['nim']);
    $nama_lengkap  = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);$prodi         = mysqli_real_escape_string($koneksi,$_POST['prodi']);
    $angkatan      = mysqli_real_escape_string($koneksi, $_POST['angkatan']);$jenis_kelamin = mysqli_real_escape_string($koneksi,$_POST['jenis_kelamin']);

    $cek_nim = mysqli_query($koneksi, "SELECT nim FROM mahasiswa WHERE nim = '$nim'");
    if (mysqli_num_rows($cek_nim) > 0) {
        $error = "NIM $nim sudah terdaftar di sistem!";
    } else {
        $query = "INSERT INTO mahasiswa (nim, nama_lengkap, prodi, angkatan, jenis_kelamin) 
                  VALUES ('$nim', '$nama_lengkap', '$prodi', '$angkatan', '$jenis_kelamin')";
        
        if (mysqli_query($koneksi,$query)) {
            echo "<script>alert('Data mahasiswa berhasil ditambahkan!'); window.location='index.php';</script>";
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
    }
}

$daftar_prodi = [
    "D4 Manajemen Informatika", "D4 Teknik Informatika", "D4 Teknik Sipil",
    "D4 Teknik Mesin", "D4 Teknik Listrik", "D4 Transportasi",
    "D4 Administrasi Negara", "D4 Akuntansi", "D4 Tata Boga",
    "D4 Tata Busana", "D4 Desain Grafis", "D4 Kepelatihan Olahraga"
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - Vokasi UNESA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(-45deg, #090d16, #1e3a8a, #0369a1, #0f766e, #1d4ed8);
            background-size: 400% 400%;
            animation: gradientBG 14s ease infinite;
            display: flex;
            align-items: center;
            padding: 30px 0;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .form-card {
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #f8fafc;
        }
        .form-banner {
            background: linear-gradient(135deg, rgba(30, 58, 138, 0.85) 0%, rgba(2, 132, 199, 0.85) 100%);
            padding: 28px 32px;
            color: white;
            border-bottom: 3px solid #FACC15;
        }
        .logo-circle {
            width: 56px;
            height: 56px;
            background: white;
            border-radius: 14px;
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 11px 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        .form-select option {
            background-color: #0f172a;
            color: #ffffff;
        }
        .form-control:focus, .form-select:focus {
            background-color: rgba(255, 255, 255, 0.16);
            border-color: #38bdf8;
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.2);
            color: #ffffff;
        }
        .form-label {
            font-weight: 600;
            color: #cbd5e1;
            font-size: 0.9rem;
        }
        .btn-unesa {
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 11px 24px;
            font-weight: 600;
            transition: all 0.25s ease;
        }
        .btn-unesa:hover {
            color: #FEF08A;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(56, 189, 248, 0.35);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card form-card">
                <div class="form-banner d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="logo-circle">
                            <img src="logo_unesa.png" alt="Logo UNESA" style="max-width: 100%; max-height: 100%; object-fit: contain;"
                                 onerror="this.outerHTML='<div class=\'fw-bold text-primary text-center lh-1\' style=\'font-size:10px;\'>🏛️<br>UNESA</div>'">
                        </div>
                        <div>
                            <span class="badge bg-warning text-dark fw-bold mb-1">FAKULTAS VOKASI UNESA</span>
                            <h5 class="mb-0 fw-bold">Pendataan Mahasiswa Baru</h5>
                        </div>
                    </div>
                    <div class="logo-circle">
                        <img src="logo_vokasi.png" alt="Logo Vokasi UNESA" style="max-width: 100%; max-height: 100%; object-fit: contain;"
                             onerror="this.outerHTML='<div class=\'fw-bold text-primary text-center lh-1\' style=\'font-size:9px;\'>VOKASI<br>UNESA</div>'">
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    <?php if (isset($error)) : ?>
                        <div class="alert alert-danger rounded-3"><i class="bi bi-exclamation-triangle me-2"></i><?= $error; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nomor Induk Mahasiswa (NIM)</label>
                            <input type="text" name="nim" class="form-control" placeholder="Contoh: 26091397001" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap sesuai KTM" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Program Studi (Sarjana Terapan)</label>
                            <select name="prodi" class="form-select" required>
                                <option value="">-- Pilih Program Studi Vokasi --</option>
                                <?php foreach ($daftar_prodi as$p) : ?>
                                    <option value="<?= $p; ?>"><?= $p; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Angkatan</label>
                                <input type="number" name="angkatan" class="form-control" min="2019" max="2030" value="2026" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between pt-2">
                            <a href="index.php" class="btn btn-outline-light px-4 rounded-3 fw-semibold">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" name="simpan" class="btn btn-unesa">
                                <i class="bi bi-check-circle me-1"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>