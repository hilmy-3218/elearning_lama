<?php
session_start();
require_once("../auth/db.php");

// Proteksi halaman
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
<link rel="shortcut icon" href="../logo.png" type="image/x-icon">
<title>Kalender Hari Penting Nasional</title>
<style>
  body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    background: #2c3e50;
    color: #fff;
  }

  header {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem 2rem;
    background: #4e73df;
    color: #fff;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    position: relative;
  }

  header h1 {
    margin: 0;
    font-size: 1.8rem;
    text-align: center;
  }

  .back-btn {
    position: relative;
    left: 1rem;
    top: 20px;
    transform: translateY(-50%);
    font-size: 1rem;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 10px;
    cursor: pointer;
    color: #4e73df;
    font-weight: bold;
    transition: all 0.3s ease;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
  backdrop-filter: blur(20px) saturate(180%); /* blur + saturasi lebih hidup */
  -webkit-backdrop-filter: blur(20px) saturate(180%);
  border: 1px solid rgba(255, 255, 255, 0.2); /* border tipis untuk efek glass */
  }

  .back-btn:hover {
    background: #e2e6f0;
  }

  main {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1rem;
    padding: 2rem;
  }

  .day-card {
    border-radius: 15px;
    padding: 1.5rem;
    position: relative;
    cursor: pointer;
    transition: all 0.3s ease, transform 0.2s;
    text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
  backdrop-filter: blur(20px) saturate(180%); /* blur + saturasi lebih hidup */
  -webkit-backdrop-filter: blur(20px) saturate(180%);
  border: 1px solid rgba(255, 255, 255, 0.2); /* border tipis untuk efek glass */
  }

  .day-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
  }

  .day-card.active {
    background: #4e73df;
    color: #fff;
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  }

  .date {
    font-size: 1.2rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
  }

  .event {
    font-size: 1rem;
  }

  .tooltip {
    visibility: hidden;
    width: 200px;
    background-color: #4e73df;
    color: #fff;
    text-align: center;
    border-radius: 8px;
    padding: 0.5rem;
    position: absolute;
    z-index: 1;
    bottom: 110%;
    left: 50%;
    margin-left: -100px;
    opacity: 0;
    transition: opacity 0.3s;
    font-size: 0.9rem;
  }


  .day-card:hover .tooltip {
    visibility: visible;
    opacity: 1;
  }
  /* Animasi Fade-in */
@keyframes fadeInUp {
  0% {
    opacity: 0;
    transform: translateY(30px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}



.back-btn {
  animation: fadeInUp 0.8s ease forwards;
  animation-delay: 0.5s;
  opacity: 0;
}

.day-card {
  opacity: 0;
  animation: fadeInUp 0.8s ease forwards;
}

/* Biar kartu muncul berurutan */
.day-card:nth-child(1) { animation-delay: 0.7s; }
.day-card:nth-child(2) { animation-delay: 0.9s; }
.day-card:nth-child(3) { animation-delay: 1.1s; }
.day-card:nth-child(4) { animation-delay: 1.3s; }
.day-card:nth-child(5) { animation-delay: 1.5s; }
.day-card:nth-child(6) { animation-delay: 1.7s; }
.day-card:nth-child(7) { animation-delay: 1.9s; }
.day-card:nth-child(8) { animation-delay: 2.1s; }
.day-card:nth-child(9) { animation-delay: 2.3s; }
.day-card:nth-child(10) { animation-delay: 2.5s; }


  @media(max-width: 600px){
    main {
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      padding: 1rem;
    }
    .day-card {
      padding: 1rem;
    }
  }
</style>

</head>
<body>
<header>
  <h1>Kalender Hari Penting Nasional</h1>
</header>

<button class="back-btn" onclick="location.href='../dashboard/dashboard.php'">← Kembali</button>
<main id="calendar"></main>

<script>
// Hari penting nasional Indonesia
const hariPenting = [
  {day:1, month:1, name:"Tahun Baru Masehi"}, // 1 Januari
  {day:22, month:2, name:"Hari Peduli Sampah Nasional"}, // 22 Februari
  {day:21, month:4, name:"Hari Kartini"}, // 21 April
  {day:1, month:5, name:"Hari Buruh Internasional"}, // 1 Mei
  {day:20, month:5, name:"Hari Kebangkitan Nasional"}, // 20 Mei
  {day:1, month:6, name:"Hari Lahir Pancasila"}, // 1 Juni
  {day:17, month:8, name:"Hari Kemerdekaan Indonesia"}, // 17 Agustus
  {day:28, month:10, name:"Hari Sumpah Pemuda"}, // 28 Oktober
  {day:10, month:11, name:"Hari Pahlawan"}, // 10 November
  {day:25, month:12, name:"Hari Natal"} // 25 Desember
];

// Mendapatkan tanggal hari ini
const today = new Date(); // Objek tanggal hari ini
const todayDay = today.getDate(); // Ambil hari (1-31)
const todayMonth = today.getMonth() + 1; // Ambil bulan (0-11), tambah 1 agar 1-12

// Membuat kartu hari penting
function generateCalendar() {
  const calendar = document.getElementById('calendar'); // Ambil elemen calendar

  // Loop setiap hari penting untuk membuat kartu
  hariPenting.forEach(hari => {
    const card = document.createElement('div'); // Buat elemen div baru untuk kartu
    card.className = 'day-card'; // Set kelas CSS
    if(hari.day === todayDay && hari.month === todayMonth){
      card.classList.add('active'); // Tambahkan kelas active jika hari ini sama dengan tanggal penting
    }
    card.innerHTML = `
      <div class="date">${hari.day} ${getMonthName(hari.month)}</div> <!-- Tampilkan tanggal dan bulan -->
      <div class="event">${hari.name}</div> <!-- Tampilkan nama hari penting -->
      <div class="tooltip">${hari.name}</div> <!-- Tooltip saat hover -->
    `;
    calendar.appendChild(card); // Tambahkan kartu ke elemen calendar
  });
}

// Fungsi untuk menampilkan nama bulan
function getMonthName(month) {
  const months = ["Januari","Februari","Maret","April","Mei","Juni",
                  "Juli","Agustus","September","Oktober","November","Desember"];
  return months[month-1]; // Ambil nama bulan sesuai index
}

// Jalankan fungsi generateCalendar untuk menampilkan kalender
generateCalendar();
</script>
</body>
</html>
