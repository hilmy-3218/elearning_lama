<?php
session_start();
require_once("../auth/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>E-Learning Matematika </title>
<link rel="shortcut icon" href="../logo.png" type="image/x-icon">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Roboto', sans-serif;
    margin: 0;
    padding: 40px 20px;
    background: #f9f9f9 url('https://www.transparenttextures.com/patterns/cubes.png') repeat;
}

h1 {
    text-align: center;
    color: #1565c0;
    font-size: 2.5em;
    margin-bottom: 50px;
}

.card-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
}

.card {
    background-color: #ffffff;
    border-radius: 20px;
    width: 280px;
    padding: 22px 20px;
    text-align: center;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 0.8s forwards;
    display: block;
    text-decoration: none;
    color: inherit;
    position: relative;

}

.card:nth-child(1){animation-delay:0.1s;}
.card:nth-child(2){animation-delay:0.3s;}
.card:nth-child(3){animation-delay:0.5s;}

@keyframes fadeInUp {
    to { opacity: 1; transform: translateY(0); }
}

.card:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

.card img {
    width: 80px;
    margin-bottom: 15px;
}

.card h2 {
    color: #0277bd;
    margin-bottom: 10px;
}

.card p {
    color: #555;
    font-size: 14.5px;
    margin-bottom: 20px;
    line-height: 1.5;
}

.card button {
    background: linear-gradient(45deg, #0288d1, #03a9f4);
    color: #fff;
    border: none;
    padding: 12px 25px;
    border-radius: 30px;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.card button:hover {
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background-color: #ff7043;
    color: white;
    padding: 5px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
}

@media(max-width:1000px){.card{width:45%;}}
@media(max-width:600px){.card{width:90%;}}
</style>
</head>
<body>
    <a href="dashboard.php" style="
    display: inline-block;
    margin-bottom: 20px;
    padding: 10px 18px;
    background-color: #0288d1;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: all 0.3s ease;
">
    ← Kembali
</a>

<h1>E-Learning Matematika</h1>

<div class="card-container">
  <a href="quiz/sd.php" class="card">
    <div class="badge">SD</div>
    <h2>Matematika Dasar</h2>
    <p>Belajar penjumlahan, pengurangan, perkalian, dan pembagian dengan cara interaktif dan menyenangkan.</p>
    <button>Mulai Belajar</button>
  </a>

  <a href="quiz/smp.php" class="card">
    <div class="badge">SMP</div>
    <h2>Matematika Menengah</h2>
    <p>Belajar aljabar, geometri, dan statistika dengan modul visual dan latihan soal interaktif.</p>
    <button>Mulai Belajar</button>
  </a>

  <a href="quiz/sma.php" class="card">
    <div class="badge">SMA</div>
    <h2>Matematika Lanjutan</h2>
    <p>Kuasai kalkulus, trigonometri, dan probabilitas dengan animasi konsep dan latihan soal berbasis online.</p>
    <button>Mulai Belajar</button>
  </a>
</div>


</body>
</html>
