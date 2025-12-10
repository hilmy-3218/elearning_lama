<?php
session_start();
require_once("../auth/db.php");

// 🔹 Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 🔹 Ambil data user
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

// 🔹 Cek apakah guru
$isGuru = ($user['role'] === 'guru');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tes TKA | HilLearn</title>
<link rel="shortcut icon" href="../logo.png" type="image/x-icon">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
* {margin:0; padding:0; box-sizing:border-box;}
body, html {font-family:'Poppins', sans-serif; height:100%; background:#2c3e50; color:#fff;}
.wrapper {display:flex; min-height:100vh; transition:all 0.3s ease;}

/* ===== Sidebar ===== */
.sidebar {
  width: 220px;
  color: #fff;
  padding: 20px;
  flex-shrink: 0;
  display: flex;
  flex-direction: column;
  transition: all 0.3s;
  backdrop-filter: blur(20px) saturate(180%); /* blur + saturasi lebih hidup */
  -webkit-backdrop-filter: blur(10px) saturate(180%);
  border: 1px solid rgba(255, 255, 255, 0.2); /* border tipis untuk efek glass */
  background: rgba(255, 255, 255, 0.08); /* transparan */
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5); /* shadow lebih dramatis */
}

.sidebar .profile {
  text-align: center;
  margin-bottom: 30px;
}

.profile-img,
.avatar {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  margin: 0 auto 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 30px;
  font-weight: bold;
  color: #fff;
  text-transform: uppercase;
}

.profile-img {
  object-fit: cover;
}

.profile-name {
  font-size: 22px;
  font-weight: 600;
  margin: 5px 0 2px;
}

.profile-email {
  font-size: 14px;
  color: #ccc;
  margin: 0;
  word-break: break-all;
}

/* ===== Menu Sidebar ===== */
.sidebar .menu {
  list-style: none;
  padding: 0;
  margin-top: 20px;
  display: flex;
  flex-direction: column;
}

.sidebar .menu li {
  margin: 10px 0;
}

.sidebar .menu li a {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #fff;
  text-decoration: none;
  padding: 8px 12px;
  border-radius: 5px;
  transition: 0.3s;
}

.sidebar .menu li a.active,
.sidebar .menu li a:hover {
  background: rgba(255, 255, 255, 0.08);
}

/* ===== Konten ===== */
.content {flex:1; padding:30px;}

/* ===== Header ===== */
h1 {
  text-align:center;
  margin-bottom:40px;
  font-size:32px;
  color:#fff;
  animation:fadeInUp 1s ease forwards;
  opacity:0;
}
@keyframes fadeInUp {
  0% {opacity:0; transform:translateY(30px);}
  100% {opacity:1; transform:translateY(0);}
}

/* ===== Grid Kelas ===== */
.kelas-list {
  display:flex;
  flex-wrap:wrap;
  justify-content:center;
  gap:30px;
}

/* ===== Card ===== */
.kelas-card {
  flex:1 1 250px;
  max-width:300px;
  min-width:200px;
  background:linear-gradient(135deg,#1e3c72,#2a5298);
  color:#fff;
  padding:30px 20px;
  border-radius:20px;
  box-shadow:0 8px 20px rgba(0,0,0,0.3);
  cursor:pointer;
  text-align:center;
  transition:all 0.4s ease;
  opacity:0;
  animation:fadeInUp 0.8s ease forwards;
}
.kelas-card:hover {
  transform:translateY(-10px) scale(1.05);
  box-shadow:0 12px 30px rgba(0,0,0,0.5);
}
.kelas-card .icon {
  font-size:50px;
  margin-bottom:15px;
  transition:transform 0.3s ease;
}
.kelas-card:hover .icon {transform:rotate(10deg) scale(1.2);}
.kelas-card h2 {margin:10px 0; font-size:26px;}
.kelas-card p {font-size:14px; margin-bottom:15px;}
.kelas-card .badge {
  position:absolute;
  top:15px; right:15px;
  background:gold; color:#000;
  padding:5px 10px;
  border-radius:12px;
  font-size:12px; font-weight:bold;
}

/* ===== Responsive ===== */
@media (max-width:768px){
  .wrapper{flex-direction:column;}
  .sidebar{
    width:100%; height:auto; padding:10px 15px;
    display:flex; justify-content:space-around;
  }
  .sidebar .profile{display:none;}
  .sidebar .menu{flex-direction:row; justify-content:space-around; padding:0;}
  .sidebar .menu li a{
    flex-direction:column; gap:4px; font-size:12px;
    padding:6px 0; justify-content:center; text-align:center;
  }
  .kelas-list{flex-direction:column;}
  .kelas-card{width:100%; margin-bottom:15px;}
}
</style>
</head>
<body>
<div class="wrapper">

  <!-- ===== Sidebar ===== -->
  <aside class="sidebar">
    <div class="profile">
      <?php if (!empty($user['foto'])): ?>
        <img src="../<?= htmlspecialchars($user['foto']) ?>" alt="Foto Profil" class="profile-img">
      <?php else: ?>
        <div class="avatar" style="background:<?= $bgColor ?>"><?= htmlspecialchars($initial) ?></div>
      <?php endif; ?>

      <h3 class="profile-name"><?= htmlspecialchars($user['nama']) ?></h3>
      <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
    </div>

    <ul class="menu">
      <li><a href="../dashboard/dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
      <li><a href="../courses/list.php"><i class="fa-solid fa-book"></i> Kursus</a></li>
      <li><a href="list.php" class="active"><i class="fa-solid fa-pencil"></i> Tes TKA</a></li>
      <li><a href="../dashboard/profile.php"><i class="fa-solid fa-user"></i> Profil</a></li>
      <li><a href="../auth/logout.php"><i class="fa-solid fa-door-open"></i> Logout</a></li>
    </ul>
  </aside>

  <!-- ===== Konten Utama ===== -->
  <main class="content">
    <h1>📑 Pilih Tes TKA</h1>

    <div class="kelas-list">
      <div class="kelas-card" onclick="location.href='kelas/kelas12.php'">
        <div class="icon">🎓</div>
        <h2>Kelas 12</h2>
        <p>Persiapan TKA SMA sebelum kelulusan</p>
        <span class="badge">20 Soal</span>
      </div>
    </div>
  </main>

</div>
</body>
</html>
