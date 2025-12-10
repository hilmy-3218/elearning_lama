<?php
// Mulai sesi agar bisa menyimpan data login pengguna
session_start();

// Menghubungkan ke file database
require_once __DIR__ . '/db.php';

// Inisialisasi array untuk menampung pesan error
$errors = [];

// Mengecek apakah form dikirim dengan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mengambil input email dan password dari form
    $email = strtolower(trim($_POST['email'] ?? '')); // trim() hilangkan spasi, strtolower() ubah ke huruf kecil
    $password = $_POST['password'] ?? '';

    // Validasi email dan password
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
    if (!$password) $errors[] = 'Password wajib diisi.';

    // Jika tidak ada error
    if (empty($errors)) {
        // Mempersiapkan query untuk mencari user berdasarkan email
        $stmt = $conn->prepare('SELECT id, nama, email, password, foto FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email); // Bind parameter email ke query
        $stmt->execute(); // Jalankan query
        $res = $stmt->get_result(); // Ambil hasil query

        // Jika user ditemukan
        if ($row = $res->fetch_assoc()) {
            // Verifikasi password dengan hash yang tersimpan di database
            if (password_verify($password, $row['password'])) {
                // Jika cocok, simpan data user ke session
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['nama']      = $row['nama'];
                $_SESSION['email']     = $row['email'];
                $_SESSION['foto']      = $row['foto'];

                // Arahkan ke halaman dashboard
                header('Location: ../dashboard/dashboard.php');
                exit;
            } else {
                // Jika password salah
                $errors[] = 'Email atau password salah.';
            }
        } else {
            // Jika email tidak ditemukan di database
            $errors[] = 'Email atau password salah.';
        }

        // Tutup statement setelah digunakan
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="shortcut icon" href="../logo.png" type="image/x-icon">
<title>Login — HilLearn</title>
<link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
  <button class="btn-back" onclick="window.location='../index.php'">← Kembali</button>
      <!-- kabut -->
  <div class="fog fog1"></div>
  <div class="fog fog2"></div>
  <div class="fog fog3"></div>
      <!-- Bulan -->
    <div class="moon"></div>
    <!-- bintang -->
     <div class="galaxy" id="galaxy"></div>
        <!-- Awan -->
    <div class="sky" id="sky"></div>
        <!-- Gradient untuk awan -->
    <svg width="0" height="0">
      <defs>
        <linearGradient id="grad" x1="0" x2="0" y1="0" y2="1">
          <stop offset="0%" stop-color="#555" />
          <stop offset="100%" stop-color="#222" />
        </linearGradient>
      </defs>
    </svg>
<main class="auth-card">
    <h1>Login</h1>

    <!-- Menampilkan pesan sukses jika ada -->
    <?php if(!empty($_SESSION['success'])): ?>
      <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
      <?php unset($_SESSION['success']); // hapus setelah ditampilkan ?>
    <?php endif; ?>

    <!-- Menampilkan pesan error jika ada -->
    <?php if(!empty($errors)): ?>
      <div class="alert alert-error">
        <ul>
          <?php foreach($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li> <!-- Tampilkan pesan error secara aman -->
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <!-- Form login -->

    <form method="post" novalidate>
        <label>Email
          <!-- Input email, isi ulang otomatis jika terjadi error -->
          <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </label>

        <label>Password
          <!-- Input password -->
          <input type="password" name="password" required>
        </label>

        <button class="btn" type="submit">Masuk</button>
    </form>

    <!-- Link ke halaman register -->
    <p class="muted">Belum punya akun? <a href="../auth/register.php">Daftar</a></p>
</main>
    <div class="boat">
      <img src="../assets/images/buoy_bird.png" alt="Boat">
    </div>

    <div class="fotr">
        <div class="wave wave1"></div>
        <div class="wave wave2"></div>
        <div class="wave wave3"></div>
        <div class="wave wave4"></div>
    </div>
    <script>
          // awan mendung
      const sky = document.getElementById("sky");

    // Path SVG berbentuk awan bergelombang lebih realistis
    const cloudPath = `
      M60,60
      C50,40 20,40 15,60
      C-5,65 -5,90 20,90
      C25,105 55,105 60,90
      C80,110 120,110 130,90
      C150,90 150,60 130,60
      C125,40 95,35 80,55
      C75,40 65,40 60,60 Z
    `;

    function createCloud(){
      const cloud = document.createElement("div");
      cloud.className = "cloud";

      // random size, position, opacity, duration
      const size = Math.random() * 200 + 150; // 200–450px
      const y = Math.random() * 6 + -20; 
      const o = Math.random() * 0.4 + 0.6; // 0.6–1
      const dur = Math.random() * 40 + 60; // 60–100s

      cloud.style.setProperty("--s", size+"px");
      cloud.style.setProperty("--y", y+"%");
      cloud.style.setProperty("--o", o);
      cloud.style.setProperty("--dur", dur+"s");

      cloud.innerHTML = `
        <svg viewBox="0 0 160 120" preserveAspectRatio="xMidYMid meet">
          <path d="${cloudPath}" />
        </svg>
      `;

      return cloud;
    }

    // generate beberapa awan
    for(let i=0; i<15; i++){
      sky.appendChild(createCloud());
    }
    // bintang jatuh
        // bintang jatuh
  const galaxy = document.querySelector("#galaxy");

  // Buat bintang kecil twinkle
function createTwinkle() {
  const star = document.createElement("div");
  star.classList.add("twinkle");
  galaxy.appendChild(star);

  const posY = Math.random() * galaxy.clientHeight;
  const posX = Math.random() * galaxy.clientWidth;

  // hitung skala: makin ke bawah makin kecil
  const scale = 1 - (posY / galaxy.clientHeight) * 0.7; 
  // atas = 1, bawah = 0.3

  star.style.top = posY + "px";
  star.style.left = posX + "px";
  star.style.transform = `scale(${scale})`;
  star.style.animationDuration = (Math.random() * 3 + 2) + "s";
}

  // Buat shooting star
  function createShootingStar() {
    const star = document.createElement("div");
    star.classList.add("shooting-star");
    galaxy.appendChild(star);

    star.style.top = Math.random() * galaxy.clientHeight/2 + "px";
    star.style.left = Math.random() * galaxy.clientWidth + "px";

    const duration = Math.random() * 1.5 + 1; 
    star.style.animationDuration = duration + "s";

    setTimeout(() => star.remove(), duration * 1000);
  }

  // Tambah banyak twinkle sekali di awal
  for (let i = 0; i < 100; i++) {
    createTwinkle();
  }

  // Shooting star muncul random
  setInterval(() => {
    if (Math.random() > 0.6) {
      createShootingStar();
    }
  }, 800);

    </script>
</body>
</html>
