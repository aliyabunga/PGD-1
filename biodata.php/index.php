<?php
// --- Inisialisasi Variabel (Data Aliya Bunga) ---
$nama_lengkap = "Aliya Bunga Fatima";
$nama_panggilan = "Bunga";
$agama = "Islam";
$tempat_lahir = "Semarang";
$tanggal_lahir = 25;
$bulan_lahir = "September";
$tahun_lahir = 2009;
$alamat = "Jl. Penataran, RT 5/RW 3, Kalipancur, Kec. Ngaliyan, Kota Semarang";
$gender = "Perempuan";
$kewarganegaraan = "Indonesia";
$no_wa = "082139999319";
$email = "aliyabunga2509@gmail.com";
$makanan_favorit = ["French Toast", "Dimsum Mentai"];
$minuman_favorit = ["Matcha", "Boba Milk Tea"];
$hobi = ["Membaca", "Renang", "Nonton Film"];
$skills = [
    ["name" => "Maraton Drakor", "level" => 80],
    ["name" => "Hand Lettering", "level" => 60],
];
$foto = "bunga.JPEG"; //
$motto = "Hidup adalah seni menggambar tanpa menghapus.";

// Hitung umur
$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - $tahun_lahir;
$umur_10_tahun = $umur + 10;
$tahun_10_tahun = $tahun_sekarang + 10;

// Riwayat Pendidikan
$pendidikan = [
    ["tingkat" => "SD", "nama" => "SD Islam Siti Sulaechah", "mulai" => "2016", "lulus" => "2022"],
    ["tingkat" => "SMP", "nama" => "SMP Negeri 13 Semarang", "mulai" => "2022", "lulus" => "2025"],
    ["tingkat" => "SMK", "nama" => "SMK Negeri 8 Semarang", "mulai" => "2025", "lulus" => "2028"],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Biodata ✨ <?= $nama_panggilan ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            background-color: #ffb6ce; /* Lavender Blush */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        .card { 
            border-radius: 20px; 
            border: none;
            box-shadow: 0 8px 15px rgba(255, 51, 153, 0.1); 
            margin-bottom: 25px; 
        }
        .profile-img { 
            width: 180px; height: 180px; 
            object-fit: cover; 
            border: 6px solid #ff99cc; 
            padding: 5px;
            background: white;
        }
        h1, h2, h3 { color: #ff3399; font-weight: bold; }
        .btn-pink { 
            background-color: #ff66b2; 
            color: white; 
            border-radius: 25px; 
            padding: 10px 20px;
        }
        .btn-pink:hover { background-color: #ff3399; color: white; }
        .progress-bar { background-color: #ff99cc; }
        .square-list { list-style-type: square; }
        marquee { 
            font-weight: bold; 
            color: white; 
            background: #ff66b2; 
            padding: 10px; 
            border-radius: 50px; 
            margin: 20px 0;
        }
        .table-pink { background-color: #ffcce6; color: #ff3399; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="text-center mb-5">
        <img src="<?= $foto ?>" class="rounded-circle profile-img mb-3 shadow">
        <h1>✨ <?= $nama_lengkap ?> ✨</h1>
        <p class="text-muted"><i class="fas fa-map-marker-alt"></i> <?= $alamat ?></p>
        <a href="jadwal.php" class="btn btn-pink shadow-sm">
            Lihat Jadwal Pelajaran <i class="fas fa-calendar-heart ms-2"></i>
        </a>
    </div>

    <marquee scrollamount="8">🌸 <?= $motto ?> 🌸 --- 🌸 <?= $motto ?> 🌸</marquee>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card p-4">
                <h3><i class="fas fa-id-card"></i> Biodata Pribadi</h3>
                <hr style="border-top: 2px solid #ffcce6;">
                <p><strong>Nama Panggilan:</strong> <?= $nama_panggilan ?></p>
                <p><strong>TTL:</strong> <?= "$tempat_lahir, $tanggal_lahir $bulan_lahir $tahun_lahir" ?></p>
                <p><strong>Umur:</strong> <?= $umur ?> Tahun</p>
                <p><strong>Gender:</strong> <?= $gender ?> </p>
                <p><strong>Kewarganegaraan:</strong> <?= $kewarganegaraan ?></p>
                <p><strong>Agama:</strong> <?= $agama ?></p>
                <p><strong>Kontak:</strong> <br>
                   <i class="fab fa-whatsapp color-pink"></i> <?= $no_wa ?> <br>
                   <i class="fas fa-envelope"></i> <?= $email ?>
                </p>
            </div>

            <div class="card p-4">
                <h3><i class="fas fa-wand-magic-sparkles"></i> Harapan 10 Tahun Lagi</h3>
                <hr style="border-top: 2px solid #ffcce6;">
                <p>Hai namaku <strong><?= $nama_panggilan ?></strong>, saat ini tahun <strong><?= $tahun_sekarang ?></strong>, aku adalah seorang pelajar yang berumur <strong><?= $umur ?></strong> tahun. 
                10 tahun lagi di tahun <strong><?= $tahun_10_tahun ?></strong>, di umur <strong><?= $umur_10_tahun ?></strong> aku ingin menjadi seorang wanita karir yang mandiri dan profesional. 
                Aku ingin menjadi ahli di bidang manajemen bisnis atau teknologi. Rencana yang akan aku tempuh adalah belajar dengan tekun di SMK, melanjutkan pendidikan ke jenjang yang lebih tinggi, serta mencari pengalaman magang di perusahaan impian.</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4">
                <h3><i class="fas fa-star-beam"></i> Skills</h3>
                <hr style="border-top: 2px solid #ffcce6;">
                <?php foreach($skills as $s): ?>
                    <label class="fw-bold"><?= $s['name'] ?></label>
                    <div class="progress mb-3" style="height: 20px; border-radius: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" 
                             role="progressbar" 
                             style="width: <?= $s['level'] ?>%">
                             <?= $s['level'] ?>%
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="card p-4">
                <h3><i class="fas fa-heart"></i> Hobi & Favorit</h3>
                <hr style="border-top: 2px solid #ffcce6;">
                <div class="row">
                    <div class="col-6">
                        <h6><b>🎨 Hobi:</b></h6>
                        <ol>
                            <?php foreach($hobi as $h) echo "<li>$h</li>"; ?>
                        </ol>
                    </div>
                    <div class="col-6">
                        <h6><b>☕ Minuman:</b></h6>
                        <ol type="A">
                            <?php foreach($minuman_favorit as $min) echo "<li>$min</li>"; ?>
                        </ol>
                    </div>
                </div>
                <h6 class="mt-3"><b>🍰 Makanan Favorit:</b></h6>
                <ul class="square-list">
                    <?php foreach($makanan_favorit as $m) echo "<li>$m</li>"; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="card p-4 shadow">
        <h3><i class="fas fa-graduation-cap"></i> Riwayat Pendidikan</h3>
        <div class="table-responsive">
            <table class="table table-hover mt-3">
                <thead style="background-color: #ff66b2; color: white;">
                    <tr>
                        <th>Tingkat</th>
                        <th>Nama Sekolah</th>
                        <th>Tahun Mulai</th>
                        <th>Tahun Lulus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($pendidikan as $p): ?>
                    <tr>
                        <td><b><?= $p['tingkat'] ?></b></td>
                        <td><?= $p['nama'] ?></td>
                        <td><?= $p['mulai'] ?></td>
                        <td><span class="badge bg-pink" style="background-color: #ff99cc;"><?= $p['lulus'] ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>