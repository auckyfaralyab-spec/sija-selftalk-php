<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Sandi - SelfTalk Skomda</title>
    <link rel="stylesheet" href="asets/css/lupasandi.css">
    <link rel="stylesheet" href="js/lupasandi.js">


<body>

    <div class="container">
        <div class="card-lupa-sandi">
            <div class="header-back">
                <a href="login.php" class="btn-back">
                    <span>&#8592;</span> Kembali ke Login
                </a>
            </div>

            <div class="icon-section">
                <img src="assets/img/icon-key.svg" alt="Key Icon" class="main-icon">
            </div>

            <div class="text-section">
                <h1>Lupa Sandi?</h1>
                <p>Masukkan email siswa Anda untuk mengatur ulang kata sandi.</p>
            </div>

            <form action="proses_lupa_sandi.php" method="POST">
                <div class="input-group">
                    <label>Email Siswa</label>
                    <div class="input-box">
                        <span class="icon-mail">&#9993;</span>
                        <input type="email" name="email" placeholder="nama@student.telkom-sda.sch.id" required>
                    </div>
                </div>

                <button type="submit" name="submit" class="btn-submit">
                    Kirim Instruksi <span>&rarr;</span>
                </button>
            </form>
        </div>

        <footer class="footer-text">
            <p><strong>SelfTalk Skomda</strong></p>
            <p>&copy; 2026 SelfTalk. Media Internal Pendukung Kesejahteraan Siswa.</p>
        </footer>
    </div>

</body>
</html>