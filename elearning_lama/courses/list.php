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
<title>Daftar Kursus</title>
<link rel="shortcut icon" href="../logo.png" type="image/x-icon">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* { margin:0; padding:0; box-sizing:border-box; }
body, html { font-family:'Segoe UI', sans-serif; height:100%; background:#2c3e50; color:#fff; }

.wrapper { display:flex; min-height:100vh; transition:all 0.3s ease; }

/* ===== SIDEBAR ===== */
.sidebar {
  width:220px; color:#fff; padding:20px; flex-shrink:0;
  display:flex; flex-direction:column; transition: all 0.3s;
  backdrop-filter: blur(20px) saturate(180%); /* blur + saturasi lebih hidup */
  -webkit-backdrop-filter: blur(10px) saturate(180%);
  border: 1px solid rgba(255, 255, 255, 0.2); /* border tipis untuk efek glass */
  background: rgba(255, 255, 255, 0.08); /* transparan */
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5); /* shadow lebih dramatis */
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
.sidebar .menu li a:hover { background: rgba(255, 255, 255, 0.08); }

/* ===== KONTEN ===== */
.content { flex:1; padding:30px; }

.courses { animation: fadeIn 1s ease forwards; opacity:0; }
.courses h2 { text-align:center; margin-bottom:25px; font-size:2rem; color:#fff; }

.course-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(250px,1fr)); gap:25px; }

.course-card {
  border-radius:16px;
  display:flex; flex-direction:column; justify-content:space-between;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  opacity:0; transform:translateY(30px);
  animation: fadeUp 0.8s ease forwards;
  backdrop-filter: blur(20px) saturate(180%); /* blur + saturasi lebih hidup */
  -webkit-backdrop-filter: blur(10px) saturate(180%);
  border: 1px solid rgba(255, 255, 255, 0.2); /* border tipis untuk efek glass */
  background: rgba(255, 255, 255, 0.08); /* transparan */
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5); /* shadow lebih dramatis */
}
.course-card:hover { transform:translateY(-5px); box-shadow:0 6px 18px rgba(0,0,0,0.15); }

.course-header {
  background: linear-gradient(135deg, rgba(0, 123, 255, 0.3), rgba(0, 86, 179, 0.4));
  padding:15px; border-radius:16px 16px 0 0; color:#fff; text-align:center;
}
.course-badge { font-size:1rem; font-weight:bold; }

.course-body { padding:20px; flex:1; text-align:center; }
.course-body h3 { margin-bottom:10px; font-size:1.4rem; color:#fff; }
.course-body p { font-size:0.95rem; color:#ffff; }

.course-footer { padding:15px; text-align:center;  }
.course-footer .btn {
  display:inline-block; padding:10px 20px; background:#007bff; color:#fff;
  font-weight:bold; border-radius:8px; text-decoration:none; transition: background 0.2s ease;
}
.course-footer .btn:hover { background:#0056b3; }

@keyframes fadeIn {
  from { opacity:0; transform:translateY(20px); }
  to { opacity:1; transform:translateY(0); }
}
@keyframes fadeUp {
  from { opacity:0; transform:translateY(40px); }
  to { opacity:1; transform:translateY(0); }
}
.course-card:nth-child(1){ animation-delay:0.2s; }
.course-card:nth-child(2){ animation-delay:0.4s; }
.course-card:nth-child(3){ animation-delay:0.6s; }
.course-card:nth-child(4){ animation-delay:0.8s; }
.course-card:nth-child(5){ animation-delay:1s; }
.course-card:nth-child(6){ animation-delay:1.2s; }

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
  .content { padding:15px; }
  .course-grid { grid-template-columns:1fr; gap:15px; }
}
</style>
</head>

<body>
<div class="wrapper">

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar">
    <div class="profile">
      <?php if (!empty($user['foto'])): ?>
        <img src="../<?= htmlspecialchars($user['foto']) ?>" alt="Foto Profil" class="profile-img">
      <?php else: ?>
        <div class="avatar" style="background: <?= $bgColor ?>"><?= htmlspecialchars($initial) ?></div>
      <?php endif; ?>
      <h3 class="profile-name"><?= htmlspecialchars($user['nama']) ?></h3>
      <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
    </div>

    <ul class="menu">
      <li><a href="../dashboard/dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
      <li><a href="list.php" class="active"><i class="fa-solid fa-book"></i> Kursus</a></li>
      <li><a href="../tka/list.php"><i class="fa-solid fa-pencil"></i> Tes TKA</a></li>
      <li><a href="../dashboard/profile.php"><i class="fa-solid fa-user"></i> Profil</a></li>
      <li><a href="../auth/logout.php"><i class="fa-solid fa-door-open"></i> Logout</a></li>
    </ul>
  </aside>

<!-- ===== KONTEN UTAMA ===== -->
<main class="content">
  <section class="courses">
    <h2>Daftar Jurusan</h2>
    <div class="course-grid">

      <!-- TKJ -->
      <div class="course-card">
        <div class="course-header">
          <span class="course-badge"><i class="fa-solid fa-computer"></i> TKJ</span>
        </div>
        <div class="course-body">
          <h3>Teknik Komputer dan Jaringan</h3>
          <p>Mempelajari jaringan komputer, server, keamanan jaringan, dan sistem operasi.</p>
        </div>
        <div class="course-footer">
          <a href="jurusan/tkj.php" class="btn">Lihat Detail</a>
        </div>
      </div>

      <!-- Akuntansi -->
      <div class="course-card">
        <div class="course-header">
          <span class="course-badge"><i class="fa-solid fa-calculator"></i> Akuntansi</span>
        </div>
        <div class="course-body">
          <h3>Akuntansi dan Keuangan Lembaga</h3>
          <p>Fokus pada pengelolaan keuangan, laporan akuntansi, dan administrasi bisnis.</p>
        </div>
        <div class="course-footer">
          <a href="jurusan/akl.php" class="btn">Lihat Detail</a>
        </div>
      </div>

      <!-- Perkantoran -->
      <div class="course-card">
        <div class="course-header">
          <span class="course-badge"><i class="fa-solid fa-briefcase"></i> Perkantoran</span>
        </div>
        <div class="course-body">
          <h3>Otomatisasi dan Tata Kelola Perkantoran</h3>
          <p>Mempelajari tata kelola administrasi, surat menyurat, dan manajemen dokumen.</p>
        </div>
        <div class="course-footer">
          <a href="jurusan/kantor.php" class="btn">Lihat Detail</a>
        </div>
      </div>

      <!-- Multimedia -->
      <div class="course-card">
        <div class="course-header">
          <span class="course-badge"><i class="fa-solid fa-photo-film"></i> Multimedia</span>
        </div>
        <div class="course-body">
          <h3>Multimedia</h3>
          <p>Mempelajari desain grafis, fotografi, videografi, dan produksi konten digital kreatif.</p>
        </div>
        <div class="course-footer">
          <a href="jurusan/multimedia.php" class="btn">Lihat Detail</a>
        </div>
      </div>

      <!-- Pemasaran -->
      <div class="course-card">
        <div class="course-header">
          <span class="course-badge"><i class="fa-solid fa-chart-line"></i> Pemasaran</span>
        </div>
        <div class="course-body">
          <h3>Bisnis Daring dan Pemasaran</h3>
          <p>Mempelajari strategi marketing, e-commerce, branding, dan komunikasi bisnis.</p>
        </div>
        <div class="course-footer">
          <a href="jurusan/pms.php" class="btn">Lihat Detail</a>
        </div>
      </div>

      <!-- Perhotelan -->
      <div class="course-card">
        <div class="course-header">
          <span class="course-badge"><i class="fa-solid fa-bed"></i> Perhotelan</span>
        </div>
        <div class="course-body">
          <h3>Perhotelan</h3>
          <p>Mempelajari pelayanan tamu, tata graha, tata boga, dan manajemen operasional hotel.</p>
        </div>
        <div class="course-footer">
          <a href="jurusan/perhotelan.php" class="btn">Lihat Detail</a>
        </div>
      </div>

    </div>
  </section>
</main>


</div>
</body>
</html>
