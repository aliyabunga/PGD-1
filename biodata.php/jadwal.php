<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Pelajaran & Piket Hello Kitty ✨</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Comic Sans MS', cursive; 
            background: #fff0f5; 
            color: #333; 
            overflow-x: hidden;
        }

        /* --- DEKORASI HELLO KITTY --- */
        body::before, body::after {
            content: "";
            position: fixed;
            width: 180px;
            height: 180px;
            z-index: -1; 
            opacity: 0.8;
            background-size: contain;
            background-repeat: no-repeat;
            pointer-events: none;
        }

        /* Hello Kitty Kiri Atas */
        body::before {
            top: 20px;
            left: -20px;
            background-image: url('https://i.pinimg.com/originals/f3/8c/9b/f38c9b9802069695d38863f699047913.png'); /* Hello Kitty waving */
            animation: floating 3s ease-in-out infinite;
        }

        /* Hello Kitty Kanan Bawah */
        body::after {
            bottom: 20px;
            right: -10px;
            background-image: url('https://www.pngall.com/wp-content/uploads/4/Hello-Kitty-PNG-Images.png'); 
            animation: floating 4s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        .bow-decor {
            position: fixed;
            top: 10px;
            right: 10px;
            width: 80px;
            z-index: 1000;
            opacity: 0.9;
        }
        /* --- END DEKORASI --- */

        h1 { 
            text-align: center; 
            color: #ff3399; 
            font-weight: bold;
            margin-top: 30px;
            text-shadow: 2px 2px #ffcce0; 
        }
        
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 20px;
            border: 3px solid #ffb3d9;
            box-shadow: 0 8px 20px rgba(255, 51, 153, 0.1);
            margin-bottom: 40px;
            overflow-x: auto;
        }
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        th { background: #ffb3d9; color: #660033; padding: 12px; text-align: center; border: 1px solid #ff99cc; }
        td { border: 1px solid #ff99cc; padding: 10px; text-align: center; font-size: 0.9rem; }
        .hari-kolom { background: #ffccd5; font-weight: bold; color: #b30059; }

        .piket-card {
            background: white;
            border: 2px dashed #ff99cc;
            border-radius: 20px;
            padding: 15px;
            height: 100%;
            transition: transform 0.3s;
            position: relative;
        }
        .piket-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(255, 51, 153, 0.2);
        }
        .piket-header {
            background: #ff66b2;
            color: white;
            border-radius: 15px;
            padding: 8px;
            margin-bottom: 15px;
            font-weight: bold;
            text-align: center;
        }
        .piket-list {
            list-style: none;
            padding: 0 10px;
            margin: 0;
            text-align: left; /* Rata Kiri sesuai request */
        }
        .piket-list li {
            padding: 6px 0;
            border-bottom: 1px dotted #ffcce6;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
        }
        .piket-list li:last-child { border-bottom: none; }
        
        /* Ikon Pita Hello Kitty */
        .piket-list li i { 
            color: #ff3399; 
            margin-right: 10px; 
            width: 20px; 
            text-align: center;
        }

        .btn-back {
            background-color: #ff3399;
            color: white;
            border-radius: 50px;
            padding: 10px 25px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-back:hover {
            background-color: #cc0066;
            color: white;
            box-shadow: 0 4px 10px rgba(204, 0, 102, 0.3);
        }
    </style>
</head>
<body>

<img src="https://www.pngmart.com/files/12/Hello-Kitty-Bow-PNG-Clipart.png" class="bow-decor">

<div class="container py-4">
    <h1>🎀 Jadwal Pelajaran 🎀</h1>
    
    <div class="table-container mt-4 shadow-sm">
        <table>
            <thead>
                <tr>
                    <th>Hari</th>
                    <?php for($i=1;$i<=10;$i++){ echo "<th>Jam $i</th>"; } ?>
                </tr>
            </thead>
            <tbody>
                <tr><td class="hari-kolom">Senin</td><td>B. Inggris</td><td>B. Inggris</td><td>Informatika</td><td>Informatika</td><td>KKA</td><td>KKA</td><td>GIM</td><td>GIM</td><td>GIM</td><td>GIM</td></tr>
                <tr><td class="hari-kolom">Selasa</td><td>MTK</td><td>MTK</td><td>Seni Musik</td><td>Seni Musik</td><td>IPAS</td><td>IPAS</td><td>IPAS</td><td>IPAS</td><td>B. Indo</td><td>B. Indo</td></tr>
                <tr><td class="hari-kolom">Rabu</td><td>PABP</td><td>PABP</td><td>PABP</td><td>POR</td><td>POR</td><td>POR</td><td>B. Jawa</td><td>B. Jawa</td><td>Sejarah</td><td>Sejarah</td></tr>
                <tr><td class="hari-kolom">Kamis</td><td>B. Inggris</td><td>B. Inggris</td><td>PGD 2</td><td>PGD 2</td><td>PGD 2</td><td>PGD 2</td><td>PGD 1</td><td>PGD 1</td><td>PGD 1</td><td>PGD 1</td></tr>
                <tr><td class="hari-kolom">Jumat</td><td>IPAS</td><td>IPAS</td><td>MTK</td><td>MTK</td><td>PPS</td><td>PPS</td><td>B. Indo</td><td>B. Indo</td><td>-</td><td>-</td></tr>
            </tbody>
        </table>
    </div>

    <h1><i class="fas fa-broom"></i> Jadwal Piket Kelas</h1>
    
    <div class="row g-4 mt-2 justify-content-center">
        <div class="col-6 col-md-4 col-lg-2">
            <div class="piket-card">
                <div class="piket-header">Senin</div>
                <ul class="piket-list">
                    <li><i class="fas fa-heart"></i> Fanezza</li>
                    <li><i class="fas fa-heart"></i> Cahaya</li>
                    <li><i class="fas fa-heart"></i> Aca</li>
                    <li><i class="fas fa-heart"></i> Azka</li>
                    <li><i class="fas fa-heart"></i> Rama</li>
                    <li><i class="fas fa-heart"></i> Nafi'u</li>
                    <li><i class="fas fa-heart"></i> Ridwan</li>
                </ul>
            </div>
        </div>

        <div class="col-6 col-md-4 col-lg-2">
            <div class="piket-card">
                <div class="piket-header">Selasa</div>
                <ul class="piket-list">
                    <li><i class="fas fa-star"></i> Love</li>
                    <li><i class="fas fa-star"></i> Diva</li>
                    <li><i class="fas fa-star"></i> Angel</li>
                    <li><i class="fas fa-star"></i> Galuh</li>
                    <li><i class="fas fa-star"></i> Teo</li>
                    <li><i class="fas fa-star"></i> Syaarif</li>
                    <li><i class="fas fa-star"></i> Zidni</li>
                </ul>
            </div>
        </div>

        <div class="col-6 col-md-4 col-lg-2">
            <div class="piket-card">
                <div class="piket-header">Rabu</div>
                <ul class="piket-list">
                    <li><i class="fas fa-cloud"></i> Ines</li>
                    <li><i class="fas fa-cloud"></i> Nashwa</li>
                    <li><i class="fas fa-cloud"></i> Oliv</li>
                    <li><i class="fas fa-cloud"></i> Kirey</li>
                    <li><i class="fas fa-cloud"></i> Martha</li>
                    <li><i class="fas fa-cloud"></i> Khoyru</li>
                    <li><i class="fas fa-cloud"></i> Reizo</li>
                </ul>
            </div>
        </div>

        <div class="col-6 col-md-4 col-lg-2">
            <div class="piket-card">
                <div class="piket-header">Kamis</div>
                <ul class="piket-list">
                    <li><i class="fas fa-seedling"></i> Jihan</li>
                    <li><i class="fas fa-seedling"></i> Valen</li>
                    <li><i class="fas fa-seedling"></i> Jason</li>
                    <li><i class="fas fa-seedling"></i> Tata</li>
                    <li><i class="fas fa-fan"></i> <b>Bunga</b></li>
                    <li><i class="fas fa-seedling"></i> Qais</li>
                    <li><i class="fas fa-seedling"></i> Gavian</li>
                </ul>
            </div>
        </div>

        <div class="col-6 col-md-4 col-lg-2">
            <div class="piket-card">
                <div class="piket-header">Jumat</div>
                <ul class="piket-list">
                    <li><i class="fas fa-paw"></i> Alin</li>
                    <li><i class="fas fa-paw"></i> Virda</li>
                    <li><i class="fas fa-paw"></i> Windy</li>
                    <li><i class="fas fa-paw"></i> Nove</li>
                    <li><i class="fas fa-paw"></i> Ubay</li>
                    <li><i class="fas fa-paw"></i> Kael</li>
                    <li><i class="fas fa-paw"></i> Leon</li>
                    <li><i class="fas fa-paw"></i> Ihsan</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="index.php" class="btn-back shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Biodata
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>