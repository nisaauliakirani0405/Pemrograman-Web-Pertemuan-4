<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pojok Membaca - Novel Favorit</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <header class="site-header">
        <div class="container">
            <h1 class="main-title">Pojok Membaca</h1>
            <nav class="main-nav">
                <a href="#tentang" class="nav-link">Tentang Saya</a>
                <a href="#favorit" class="nav-link">Novel Favorit</a>
                <a href="#review" class="nav-link">Bagikan Review</a>
                <a href="page2.html" class="nav-link">Tentang Novel Lainnya</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <!-- Tentang Saya -->
        <section id="tentang" class="section tentang">
            <h2>Tentang Saya</h2>
            <p>
                Halo! Saya <strong>Nisa Aulia Kirani</strong> dari Mataram.<br>
                Saya sangat menyukai dunia novel, terutama genre <em>romance</em>, <em>action</em>, dan <em>thriller</em>.<br>
                Membaca adalah cara saya melepas penat dan menjelajahi cerita-cerita luar biasa.
            </p>
            <p>
                Salah satu novel yang saya baca adalah <u>Laut Bercerita</u>.<br>
                Novel ini memiliki cover yang bagus bertemakan laut. Bercerita tentang perjuangan aktivis di masa Orde Baru.
            </p>
            <img src="cover_novel.jpeg" alt="Cover Novel Laut Bercerita" class="novel-img">
        </section>

        <!-- Novel Favorit -->
        <section id="favorit" class="section favorit">
            <h2>Novel Favorit Saya</h2>
            <table class="novel-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>Laut Bercerita</td><td>Leila S. Chudori</td><td>2017</td></tr>
                    <tr><td>2</td><td>Bumi dan Lukanya</td><td>Reviana Aprilliandini</td><td>2022</td></tr>
                    <tr><td>3</td><td>Everything Becomes F: The Perfect Insider</td><td>Hiroshi Mori</td><td>1996</td></tr>
                </tbody>
            </table>
        </section>

              <!-- Bagikan Review -->
        <section id="review" class="section review">
            <h2>Bagikan Review Novel Favoritmu</h2>

            <?php
            include 'config.php';

            $pesan = "";

            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                $nama    = trim($_POST['nama'] ?? '');
                $email   = trim($_POST['email'] ?? '');
                $tanggal = $_POST['tanggal'] ?? null;
                $rating  = $_POST['rating'] ?? null;
                $ulasan  = trim($_POST['ulasan'] ?? '');

                if ($nama && $email && $ulasan) {

                    $stmt = $conn->prepare("INSERT INTO ulasan (nama, email, tanggal, rating, ulasan) VALUES (?, ?, ?, ?, ?)");

                    if ($stmt) {
                        $stmt->bind_param("sssis", $nama, $email, $tanggal, $rating, $ulasan);

                        if ($stmt->execute()) {
                            $pesan = "<p style='color:green; font-weight:bold; padding:15px; background:#d4edda; border:2px solid green; border-radius:8px;'>
                                        ✅ BERHASIL! Ulasan dari <strong>" . htmlspecialchars($nama) . "</strong> telah disimpan ke database.
                                      </p>";
                        } else {
                            $pesan = "<p style='color:red; padding:15px; background:#f8d7da; border:2px solid red; border-radius:8px;'>
                                        ❌ Gagal menyimpan (Execute Error): " . $stmt->error . "
                                      </p>";
                        }
                        $stmt->close();
                    } else {
                        $pesan = "<p style='color:red; padding:15px; background:#f8d7da; border:2px solid red; border-radius:8px;'>
                                    ❌ Prepare Statement Gagal: " . $conn->error . "
                                  </p>";
                    }
                } else {
                    $pesan = "<p style='color:red; padding:15px; background:#f8d7da; border:2px solid red; border-radius:8px;'>
                                ❌ Nama, Email, dan Ulasan wajib diisi.
                              </p>";
                }
            }

            $conn->close();
            ?>

            <?= $pesan ?>

            <form action="" method="post" class="review-form" novalidate>
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="tanggal">Tanggal Selesai Membaca</label>
                    <input type="date" id="tanggal" name="tanggal">
                </div>
                <div class="form-group">
                    <label for="rating">Rating (1–5)</label>
                    <input type="number" id="rating" name="rating" min="1" max="5" step="1">
                </div>
                <div class="form-group">
                    <label for="ulasan">Ulasan / Kesan</label>
                    <textarea id="ulasan" name="ulasan" rows="5" required
                              placeholder="Ceritakan apa yang kamu rasakan setelah membaca..."></textarea>
                </div>
                <button type="submit" class="btn-submit">Kirim Ulasan</button>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>© 2026 – Dibuat oleh Nisa Aulia Kirani (F1D02410131)</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>