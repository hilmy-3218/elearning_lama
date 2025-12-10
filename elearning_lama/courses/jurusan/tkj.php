<?php
session_start();
require_once("../../auth/db.php");

// 🔹 Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Kelas</title>
  <link rel="shortcut icon" href="../../logo.png" type="image/x-icon">
  <link rel="stylesheet" href="../../assets/css/jurusan.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

  <!-- Tombol kembali -->
  <a href="../list.php" class="back-btn">
    <i class="fa-solid fa-arrow-left"></i> Kembali
  </a>

  <section class="courses">
    <h2>Teknik Komputer Dan Jaringan</h2>
    <div class="course-grid">

      <!-- Card Kelas X -->
      <div class="course-card">
        <div class="course-header">
          <span class="course-badge"><i class="fa-solid fa-book"></i> Dasar</span>
        </div>
        <div class="course-body">
          <h3>Materi Dasar</h3>
          <p>Pelajari materi dasar untuk memahami konsep fundamental dan membangun fondasi kuat dalam bidang keahlianmu.</p>
        </div>
        <div class="course-footer">
          <a href="dasar/tkj.php" class="btn">Lihat Materi</a>
        </div>
      </div>

      <!-- Card Kelas XI -->
      <div class="course-card">
        <div class="course-header">
          <span class="course-badge"><i class="fa-solid fa-book-open"></i> Lanjut</span>
        </div>
        <div class="course-body">
          <h3>Materi Lanjut</h3>
          <p>Tingkatkan kemampuanmu dengan materi lanjutan dan proyek praktis untuk memperdalam pemahaman dan keterampilan.</p>
        </div>
        <div class="course-footer">
          <a href="coming.php" class="btn">Lihat Materi</a>
        </div>
      </div>

    </div>
  </section>
</body>
</html>
