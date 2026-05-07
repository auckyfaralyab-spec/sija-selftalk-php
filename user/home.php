 <?php
include '../includes/koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home - SelfTalk Skomda</title>
    

    <link rel="stylesheet" href="../asets/css/home.css">


</head>
<body>


<div class="container">
    <div class="awal">
        <h2>Halo, Siswa Skomda! 👋</h2>
        <p style="font-size: 13px; color: #636e72;">Gunakan waktu sejenak untuk mengecek kondisi emosionalmu hari ini.</p>
    </div>

    <!-- emotionl -->
    <div class="emotional">
        <div style="font-weight: 600;">🧠 Emotional Check-in</div>
        <div class="mood">
            <div class="mood-btn"><span>😊</span>SENANG</div>
            <div class="mood-btn"><span>😢</span>SEDIH</div>
            <div class="mood-btn"><span>😰</span>CEMAS</div>
            <div class="mood-btn"><span>😡</span>MARAH</div>
            <div class="mood-btn"><span>😴</span>LELAH</div>
            <div class="mood-btn"><span>😐</span>BIASA</div>
        </div>

        <textarea placeholder="Tuliskan di sini secara bebas..."></textarea>
        <button class="btn-kirim">Kirim Perasaan</button>
    </div>

    
    <!-- curhat -->
    <div class="curhat">
        <div style="font-weight: 600;">💬 Curhat Anonim</div>
        <textarea placeholder="Bagikan ceritamu secara anonim di sini..."></textarea>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
            <span style="font-size: 10px; color: #b2bec3;">🔒 IDENTITAS AMAN</span>
            <button class="btn-posting">Posting</button>
        </div>
    </div>
</div>


<?php
include '../includes/nav.php';    
include '../includes/footer.php';  
?>



</body>
</html>