<?php
session_start();
require_once("../auth/db.php");

// 🔹 Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 🔹 Ambil data user dari database berdasarkan ID
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// 🔹 Ambil huruf pertama nama untuk avatar (jika tidak ada foto)
$initial = strtoupper(substr($user['nama'], 0, 1));

// 🔹 Warna latar avatar ditentukan secara acak berdasarkan nama
$colors = ["#FF5733", "#33B5FF", "#28A745", "#FFC107", "#6F42C1", "#E83E8C"];
$bgColor = $colors[crc32($user['nama']) % count($colors)];

// 🔹 Tentukan apakah user adalah guru
$isGuru = ($user['role'] === 'guru');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<!-- 🔹 Favicon dan ikon -->
<link rel="shortcut icon" href="../logo.png" type="image/x-icon">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- 🔹 Gaya utama -->
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body, html { font-family:'Segoe UI', sans-serif; height:100%; background:#2c3e50; }

.wrapper { display:flex; min-height:100vh; transition:all 0.3s ease; }

/* ===== SIDEBAR ===== */
.sidebar {
  width:220px; color:#fff; padding:20px; flex-shrink:0;
  display:flex; flex-direction:column; transition: all 0.3s;
  backdrop-filter: blur(20px) saturate(180%); 
  -webkit-backdrop-filter: blur(10px) saturate(180%);
  border: 1px solid rgba(255, 255, 255, 0.2); 
  background: rgba(255, 255, 255, 0.08); 
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5); 
}

.sidebar .profile { text-align:center; margin-bottom:30px; }

.profile-img, .avatar {
  width:80px; height:80px; border-radius:50%; margin:0 auto 10px;
  display:flex; align-items:center; justify-content:center;
  font-size:30px; font-weight:bold; color:#fff; text-transform:uppercase;
}

.profile-img { object-fit:cover; }
.profile-name { font-size:22px; font-weight:600; margin:5px 0 2px; }
.profile-email { font-size:14px; color:#ccc; margin:0; word-break:break-all; }

.sidebar .menu {
  list-style:none; padding:0; margin-top:20px;
  display:flex; flex-direction:column;
}

.sidebar .menu li { margin:10px 0; }

.sidebar .menu li a {
  display:flex; align-items:center; gap:10px;
  color:#fff; text-decoration:none;
  padding:8px 12px; border-radius:5px;
  transition:0.3s;
}

.sidebar .menu li a.active,
.sidebar .menu li a:hover { background:rgba(255, 255, 255, 0.08); }

/* ===== HERO / HEADER ===== */
.hero {
  text-align:center;
  background:#2c3e50;
  color:#fff;
  padding:25px 15px;
  margin-bottom:30px;
  box-shadow:0 6px 15px rgba(0,0,0,0.2);
  animation: fadeIn 1s ease-in-out;
}
.hero h1 { font-size:32px; margin-bottom:10px; }
.hero p { font-size:18px; opacity:0.9; }

/* ===== KARTU MENU ===== */
.cards {
  display:flex; flex-wrap:wrap; gap:25px; justify-content:center;
}
.card {
  flex: 1;
  min-width: 250px;
  max-width: 300px;
  background: rgba(255, 255, 255, 0.1); /* transparan */
  border-radius: 16px;
  padding: 25px 20px;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5); /* shadow lebih dramatis */
  text-align: center;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  backdrop-filter: blur(20px) saturate(180%); /* blur + saturasi lebih hidup */
  -webkit-backdrop-filter: blur(20px) saturate(180%);
  border: 1px solid rgba(255, 255, 255, 0.2); /* border tipis untuk efek glass */
  animation: fadeUp 0.8s ease forwards;
  opacity: 0;
}
.card:hover {
  transform: translateY(-10px) scale(1.05);
  box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
  cursor: pointer;
}
.card h2 { font-size:20px; margin:15px 0 10px; color:#fff; }
.card p { font-size:14px; color:#fff; }

.icon-box {
  font-size: 40px;
  color: #00ccffff;
  margin-bottom: 15px;
  transition: transform 0.3s ease;
}
.card:hover .icon-box {
  transform: rotate(15deg) scale(1.2);
}

/* ===== ANIMASI ===== */
@keyframes fadeIn {
  from { opacity:0; transform:translateY(-20px); }
  to { opacity:1; transform:translateY(0); }
}
@keyframes fadeUp {
  from { opacity:0; transform:translateY(30px); }
  to { opacity:1; transform:translateY(0); }
}
.cards .card:nth-child(1){ animation-delay:0.2s; }
.cards .card:nth-child(2){ animation-delay:0.4s; }
.cards .card:nth-child(3){ animation-delay:0.6s; }
.cards .card:nth-child(4){ animation-delay:0.8s; }
.cards .card:nth-child(5){ animation-delay:1s; }
.cards .card:nth-child(6){ animation-delay:1.2s; }
.cards .card:nth-child(7){ animation-delay:1.4s; }

/* ===== RESPONSIVE ===== */
@media (max-width:1024px) {
  .sidebar { width:200px; padding:15px; }
  .profile-img, .avatar { width:70px; height:70px; font-size:26px; }
  .profile-name { font-size:20px; }
}
@media (max-width:768px) {
  .wrapper { flex-direction:column; }
  .sidebar {
    width:100%; height:auto; padding:10px 15px;
    display:flex; justify-content:space-around;
  }
  .sidebar .profile { display:none; }
  .sidebar .menu {
    flex-direction:row; justify-content:space-around; padding:0;
  }
  .sidebar .menu li a {
    flex-direction:column; gap:4px; font-size:12px;
    padding:6px 0; justify-content:center; text-align:center;
  }

}
@media (max-width:480px) {
  .content h1 { font-size:22px; }
  .card { padding:15px; font-size:14px; }
}
</style>
</head>

<body>
<div class="wrapper">

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar">
    <div class="profile">
      <?php if (!empty($user['foto'])): ?>
        <!-- 🔹 Tampilkan foto profil jika tersedia -->
        <img src="../<?= htmlspecialchars($user['foto']) ?>" alt="Foto Profil" class="profile-img">
      <?php else: ?>
        <!-- 🔹 Jika tidak ada foto, tampilkan avatar dengan huruf pertama nama -->
        <div class="avatar" style="background: <?= $bgColor ?>"><?= htmlspecialchars($initial) ?></div>
      <?php endif; ?>

      <h3 class="profile-name"><?= htmlspecialchars($user['nama']) ?></h3>
      <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
    </div>

    <!-- 🔹 Menu navigasi -->
    <ul class="menu">
      <li><a href="dashboard.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a></li>
      <li><a href="../courses/list.php"><i class="fa-solid fa-book"></i> Kursus</a></li>
      <li><a href="../tka/list.php"><i class="fa-solid fa-pencil"></i> Tes TKA</a></li>
      <li><a href="profile.php"><i class="fa-solid fa-user"></i> Profil</a></li>
      <li><a href="../auth/logout.php"><i class="fa-solid fa-door-open"></i> Logout</a></li>
    </ul>
  </aside>

  <!-- ===== KONTEN UTAMA ===== -->
  <main class="content">
    <div class="hero">
      <?php if ($isGuru): ?>
        <h1>Halo, Guru <?= htmlspecialchars($user['nama']) ?> <i class="fa-solid fa-hands-clapping"></i></h1>
      <?php else: ?>
        <h1>Halo, <?= htmlspecialchars($user['nama']) ?> <i class="fa-solid fa-hands-clapping"></i></h1>
      <?php endif; ?>

      <p>Selamat datang kembali di Dashboard HilLearn <i class="fa-solid fa-graduation-cap"></i></p>
    </div>

    <!-- 🔹 Kartu-kartu menu utama -->
    <div class="cards">
      <div class="card" onclick="location.href='../courses/list.php'">
        <div class="icon-box"><i class="fa-solid fa-book"></i></div>
        <h2>Kursus</h2>
        <p>Lihat daftar jurusan & materi pembelajaran.</p>
      </div>

      <div class="card" onclick="location.href='../tka/list.php'">
        <div class="icon-box"><i class="fa-solid fa-pencil"></i></div>
        <h2>TKA</h2>
        <p>Uji kemampuan sesuai tingkat kelasmu.</p>
      </div>

      <div class="card" onclick="location.href='../kalender/kalender.php'">
        <div class="icon-box"><i class="fa-solid fa-calendar-days"></i></div>
        <h2>Hari Penting</h2>
        <p>Hari penting nasional.</p>
      </div>

      <div class="card" onclick="location.href='komentar.php'">
        <div class="icon-box"><i class="fa-solid fa-users"></i></div>
        <h2>Ruang Kita</h2>
        <p>Tempat diskusi siswa.</p>
      </div>

      <div class="card" onclick="location.href='ujian.php'">
        <div class="icon-box"><i class="fa-solid fa-file-pen"></i></div>
        <h2>Ruang Ujian</h2>
        <p>Khusus Ujian.</p>
      </div>

      <?php if ($isGuru): ?>
      <div class="card" onclick="location.href='../guru/kelola.php'">
        <div class="icon-box"><i class="fa-solid fa-chalkboard-teacher"></i></div>
        <h2>Kelola User</h2>
        <p>User di database.</p>
      </div>
      <?php endif; ?>
    </div>
  </main>

</div>
</body>
</html>
