<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporkan Kejadian - SelfTalk</title>
    <link rel="stylesheet" href="../asets/css/lapor.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    <div class="header">
        <a href="home.php" class="back-btn">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
        <h2>Laporkan Kejadian</h2>
    </div>

    <div class="card">
        <form action="lapor_sistem/proses_lapor.php" method="POST">
            
            <div class="form-group">
                <label>Kategori Masalah</label>
                <select name="kategori" required>
                    <option value="" disabled selected>Pilih Kategori</option>
                    <option value="Perundungan">Perundungan (Bullying)</option>
                    <option value="Pelecehan">Pelecehan</option>
                    <option value="Kesehatan Mental">Masalah Pribadi</option>
                </select>
            </div>

            <div class="form-group">
                <label>Ceritakan Kejadiannya</label>
                <textarea name="isi_laporan" placeholder="Tuliskan apa yang terjadi..." required></textarea>
            </div>

            <button type="submit" name="kirim_laporan" class="btn-submit">Kirim Laporan</button>
        </form>
    </div>

    <div class="help-banner">
        <div class="help-text">
            <p>Butuh Konseling Tatap Muka?</p>
            <span>Jadwalkan pertemuan dengan Guru BK</span>
        </div>
        <a href="konseling.php" class="btn-konseling">Klik Sini</a>
    </div>
</div>

</body>
</html>