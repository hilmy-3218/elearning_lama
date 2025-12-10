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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="../../logo.png" type="image/x-icon">
  <title>Coming Soon</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      background: linear-gradient(135deg, #0f172a, #1e293b);
      color: #f8fafc;
      text-align: center;
      padding: 20px;
    }

    h1 {
      font-size: 3rem;
      margin-bottom: 15px;
      letter-spacing: 1px;
    }

    p {
      font-size: 1.1rem;
      color: #cbd5e1;
      margin-bottom: 30px;
      max-width: 500px;
    }

    .buttons {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
      justify-content: center;
    }

    a {
      text-decoration: none;
      background-color: #06b6d4;
      color: #0f172a;
      padding: 12px 24px;
      border-radius: 8px;
      font-weight: 600;
      transition: 0.3s ease;
    }

    a:hover {
      background-color: #0891b2;
    }

    .back {
      background-color: #475569;
      color: #f1f5f9;
    }

    .back:hover {
      background-color: #334155;
    }

    @media (max-width: 600px) {
      h1 {
        font-size: 2.2rem;
      }
      p {
        font-size: 1rem;
      }
      a {
        padding: 10px 18px;
      }
    }
  </style>
</head>
<body>
  <h1>Coming Soon</h1>
  <p>Jika Anda ingin melihat contoh tampilan kursus, silakan kunjungi halaman <b>Kursus TKJ Dasar</b>.</p>
  <div class="buttons">
    <a href="../list.php" class="back">Kembali</a>
    <a href="dasar/tkj.php">Kursus TKJ Dasar</a>
  </div>
</body>
</html>
