<?php
include 'includes/koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SelfTalk - SMK Telkom Sidoarjo</title>
    <link rel="stylesheet" href="asets/css/index.css">
</head>
<body>



    
    <section class="halaman-hero">
        <div class="label">Media Internal SMK Telkom Sidoarjo</div>
        <h1 class="judul">
            Suaramu <span class="teks-merah">Berharga</span>,<br>
            Mentalmu <span class="teks-merah">Utama</span>.
        </h1>
        <p class="sub-judul">
            SelfTalk hadir sebagai ruang aman bagi siswa SMK Telkom Sidoarjo untuk berbagi cerita, menjaga kesehatan mental, dan melawan bullying bersama-sama.
        </p>
        <a href="pilihan.php" class="tombol-masuk">Masuk Platform</a>
    </section>



    
    <section class="halaman-fitur">
    <div class="wadah-kartu"> 
        <div class="kartu1">
            <div class="kartu1-fitur">
                <div class="ikon-kartu">🔒</div>
                <h3>Anonim & Rahasia</h3>
                <p>Ceritakan masalahmu di sekolah atau media sosial tanpa identitas.
                     Kami menjamin privasimu sepenuhnya</p>
            </div>
        </div> 
        
        
        <div class="kartu2">
            <div class="kartu2-fitur">
                <div class="ikon-kartu">🛡️</div>
                <h3>Lapor Guru BK</h3>
                <p>Punya masalah bullying? 
                Lapor secara privat. Laporanmu akan langsung ditinjau oleh Guru BK pilihanmu.</p>
            </div>
        </div> 
        
        <div class="kartu3">
            <div class="kartu3-fitur">
                <div class="ikon-kartu">✨</div>
                <h3>Dukungan Mental</h3>
                <p>Gunakan fitur check-in emosional untuk memantau 
                    kesehatan mentalmu selama masa pembelajaran</p>
            </div>
        </div>
     </div> </section>



        
        <!-- Kotak Kutipan -->
        <div class="kotak-kutipan">
            <p class="teks-kutipan">"Menciptakan lingkungan sekolah yang nyaman dan bebas perundungan adalah tanggung jawab kita bersama."</p>
            <p class="penulis-kutipan">- Tim Bimbingan Konseling SMK Telkom Sidoarjo</p>
        </div>
    </section>

    <!-- BAGIAN FOOTER -->
    <footer class="kaki-halaman">
        <div class="konten-kaki">
            <!-- Kolom Brand -->
            <div class="kolom-kaki">
                <div class="brand-kaki">
                    <img src="logo.png" alt="SelfTalk">
                    <span class="nama-brand">SelfTalk</span>
                </div>
                
            <!-- Kolom Platform -->
            <div class="kolom-kaki">
                <h4 class="judul-kolom">PLATFORM</h4>
                <ul class="daftar-tautan">
                    <li><a href="#">Edukasi Mental</a></li>
                    <li><a href="#">Konseling & Laporan</a></li>
                    <li><a href="#">Berbagi Cerita</a></li>
                </ul>
            </div>
            <!-- Kolom Sekolah -->
            <div class="kolom-kaki">
                <h4 class="judul-kolom">SEKOLAH</h4>
                <p class="info-sekolah">Jl. Raya Pecantingan Sekardangan, Kabupaten Sidoarjo, Jawa Timur</p>
                <div class="kontak-sekolah">
                    <p>📧 info@skandasi.sch.id</p>
                    <p>📞 031-8012627</p>
                </div>
            </div>
            <!-- Kolom Tautan Sosmed -->
            <div class="kolom-kaki">
                <h4 class="judul-kolom">TAUTAN</h4>
                <div class="sosial-media">
                    <a href="#" class="kotak-ikon">🌐</a>
                    <a href="#" class="kotak-ikon">📸</a>
                    <a href="#" class="kotak-ikon">🎬</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>