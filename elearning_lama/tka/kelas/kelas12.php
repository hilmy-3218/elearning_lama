<?php
session_start();
require_once("../../auth/db.php");

// Proteksi halaman
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TKA Kelas 12 — E-Learning</title>
<link rel="shortcut icon" href="../../logo.png" type="image/x-icon">
<link rel="stylesheet" href="../assets/css/tka.css">
<style>
  body, html {
    background: #2c3e50;
  }
    /* Container */
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
  position: relative;
  font-family: 'Segoe UI', sans-serif;
}

/* Tombol Kembali */
.back-btn {
  position: absolute;
  top: 20px;
  left: 20px;
  padding: 8px 16px;
  background: #1e3c72;
  color: #fff;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 16px;
  transition: background 0.3s ease;
}
.back-btn:hover { background: #2a5298; }

/* Judul */
h1 {
  text-align: center;
  margin-bottom: 40px;
  font-size: 32px;
  color: #fff;
}

/* List Card */
.tka-list {
  display: flex;
  justify-content: center;
  gap: 30px;
  flex-wrap: wrap;
}

/* Card */
.tka-card {
  flex: 1 1 250px;
  max-width: 300px;
  background: linear-gradient(135deg, #4facfe, #00f2fe); /* gradien biru gelap */
  color: #fff;
  padding: 30px 20px;
  border-radius: 20px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.3);
  cursor: pointer;
  position: relative;
  text-align: center;
  transition: all 0.4s ease;
}
.tka-card:hover {
  transform: translateY(-10px) scale(1.05);
  box-shadow: 0 12px 30px rgba(0,0,0,0.5);
}
.tka-card .icon {
  font-size: 50px;
  margin-bottom: 15px;
  transition: transform 0.3s ease;
}
.tka-card:hover .icon { transform: rotate(10deg) scale(1.2); }
.tka-card h2 { margin: 10px 0; font-size: 26px; }
.tka-card p { font-size: 14px; margin-bottom: 15px; }
.tka-card .badge {
  position: absolute;
  top: 15px;
  right: 15px;
  background: #fff;
  color: #ff4e50;
  padding: 5px 10px;
  border-radius: 12px;
  font-size: 12px;
  font-weight: bold;
}

/* Responsif */

/* Mobile ≤480px */
@media (max-width: 480px) {
  .tka-list { flex-direction: column; align-items: center; gap: 20px; }
  .back-btn { top: 10px; left: 10px; padding: 6px 12px; font-size: 14px; }
  h1 { font-size: 24px; }
  .tka-card { max-width: 90%; padding: 20px; }
}

/* Tablet 481–768px */
@media (min-width: 481px) and (max-width: 768px) {
  .tka-list { gap: 25px; }
  h1 { font-size: 28px; }
  .tka-card { max-width: 250px; }
}

/* Laptop 769–1200px */
@media (min-width: 769px) and (max-width: 1200px) {
  .tka-list { gap: 30px; }
  h1 { font-size: 32px; }
  .tka-card { max-width: 280px; }
}

/* Monitor >1200px */
@media (min-width: 1201px) {
  .tka-list { gap: 40px; }
  h1 { font-size: 36px; }
  .tka-card { max-width: 300px; padding: 30px 25px; }
}

</style>
</head>
<body>
<div class="container">
  <button class="back-btn" onclick="window.location.href='../list.php'">← Kembali</button>
  <h1>TKA Kelas 12</h1>

  <div class="tka-list">
    <div class="tka-card" onclick="location.href='duabelas/bindo.php'">
      <div class="icon">📖</div>
      <h2>B. Indonesia</h2>
      <p>Uji kemampuan bahasa Indonesia kelas 12</p>
      <div class="badge">TKA</div>
    </div>

    <div class="tka-card" onclick="location.href='duabelas/mtk.php'">
      <div class="icon">➗</div>
      <h2>MTK</h2>
      <p>Uji kemampuan matematika kelas 12</p>
      <div class="badge">TKA</div>
    </div>

    <div class="tka-card" onclick="location.href='duabelas/bing.php'">
      <div class="icon">📚</div>
      <h2>B. inggris</h2>
      <p>Uji kemampuan bahasa inggris kelas 12</p>
      <div class="badge">TKA</div>
    </div>
  </div>
</div>
</body>
</html>
