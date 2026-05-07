<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SelfTalk - Lapor Kejadian</title>
<link rel="stylesheet" href="asets/css/lapor.css"></head>
<body>

    <div class="container-aplikasi">
        <header class="navbar-atas">
            <div class="logo-area">
                <img src="https://cdn-icons-png.flaticon.com/512/628/628283.png" alt="logo"> 
                <span>SelfTalk</span>
            </div>
            <div class="lingkaran-profil">A</div>
        </header>

        <main class="isi-halaman">
            <h2 class="judul-halaman">Lapor Kejadian</h2>
            <p class="sub-judul">Laporkan perundungan yang terjadi di lingkungan SMK Telkom Sidoarjo atau di media sosial. Laporan ini bersifat rahasia.</p>

            <div class="kartu-lapor">
                <form>
                    <div class="input-grup">
                        <label>KATEGORI PERUNDUNGAN</label>
                        <select>
                            <option>Pilih kategori. . .</option>
                            <option value="Fisik">Fisik</option>
                            <option value="Verbal">Verbal</option>
                            <option value="Cyber">Cyber Bullying</option>
                        </select>
                    </div>

                    <div class="input-grup">
                        <label>TANGGAL KEJADIAN</label>
                        <input type="text" placeholder="dd/mm/yyyy">
                    </div>

                    <div class="input-grup">
                        <label>DETAIL KEJADIAN</label>
                        <textarea placeholder="Jelaskan apa yang terjadi, lokasi, dan siapa saja yang terlibat jika memungkinkan. . ."></textarea>
                    </div>

                    <button type="button" class="tombol-merah">Kirim Laporan ke Guru BK</button>
                    
                    <p class="teks-kecil">*LAPORANMU DILINDUNGI OLEH KEBIJAKAN PRIVASI SMK TELKOM SIDOARJO</p>
                </form>
            </div>

            <div class="kartu-konseling">
                <div class="ikon-kotak">
                    <i class="fa-regular fa-calendar-check"></i>
                </div>
                <div class="teks-konseling">
                    <strong>Butuh Konseling Tatap Muka?</strong>
                    <span>Klik di sini</span>
                </div>
            </div>

            <footer class="footer-skomda">
                <strong>SelfTalk Skomda</strong>
                <p>© 2026 SelfTalk. Media Internal Pendukung Kesejahteraan Siswa.</p>
            </footer>
        </main>

        <nav class="navbar-bawah">
            <div class="menu-item">
                <i class="fa-solid fa-house"></i>
                <span>Home</span>
            </div>
            <div class="menu-item">
                <i class="fa-solid fa-comment-dots"></i>
                <span>Cerita</span>
            </div>
            <div class="menu-item aktif">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Lapor</span>
            </div>
            <div class="menu-item">
                <i class="fa-solid fa-book-open"></i>
                <span>Edu</span>
            </div>
            <div class="menu-item">
                <i class="fa-solid fa-scroll"></i>
                <span>Riwayat</span>
            </div>
        </nav>
    </div>

</body>
</html>