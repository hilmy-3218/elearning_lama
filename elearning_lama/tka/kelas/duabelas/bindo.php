<?php
session_start();
require_once("../../../auth/db.php");

// Proteksi halaman
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="../../../logo.png" type="image/x-icon">
<title>Quiz Bahasa Indonesia Kelas 12</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f4f4f9;
  margin: 0;
  padding: 0;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  min-height: 100vh;
}

.quiz-container {
  background: #fff;
  margin: 20px;
  padding: 20px 30px;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  max-width: 700px;
  width: 100%;
}

h1 { text-align: center; margin-bottom: 10px; }

.timer { text-align: center; font-size: 20px; margin-bottom: 20px; color: #333; }

.question-box { margin-bottom: 20px; }

.options { list-style: none; padding: 0; }
.options li { margin-bottom: 10px; }
.options li label {
  cursor: pointer;
  display: block;
  padding: 10px 15px;
  border: 1px solid #ccc;
  border-radius: 6px;
  transition: 0.3s;
}
.options li input[type="radio"] { margin-right: 10px; }
.options li label:hover { background: #e0f7fa; border-color: #00bcd4; }

.buttons { display: flex; justify-content: space-between; margin-bottom: 20px; }
button {
  padding: 10px 20px;
  font-size: 16px;
  border: none;
  background: #00bcd4;
  color: white;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.3s;
}
button:disabled { background: #ccc; cursor: not-allowed; }
button:hover:not(:disabled) { background: #0097a7; }

.score-box { display: none; text-align: center; }
.score-box p { font-size: 24px; margin-bottom: 20px; }

.dashboard-btn {
  display: inline-block;
  text-decoration: none;
  padding: 10px 20px;
  background-color: #00bcd4;
  color: white;
  border-radius: 5px;
  font-weight: bold;
}

@media (max-width: 768px) {
  .quiz-container { padding: 15px 20px; margin: 10px; }
  button { font-size: 14px; padding: 8px 16px; }
}

@media (max-width: 480px) {
  .quiz-container { padding: 10px 15px; }
}
</style>
</head>
<body>

<div class="quiz-container">
  <h1>Quiz Bahasa Indonesia Kelas 12</h1>
  <div class="timer" id="timer">Waktu tersisa: 25:00</div>
  <div id="quiz"></div>
  <div class="buttons">
    <button id="prevBtn" onclick="prevQuestion()" disabled>Previous</button>
    <button id="nextBtn" onclick="nextQuestion()">Next</button>
  </div>
  <div class="score-box" id="scoreBox">
    <p id="scoreText"></p>
    <a href="../kelas12.php" class="dashboard-btn">Kembali ke Dashboard</a>
  </div>
</div>

<script>
// Soal Bahasa Indonesia kelas 12
const questionsBindo12 = [
  { question: "1. Kalimat kompleks yang mengandung konjungsi temporal adalah …", options: ["Ia pergi karena hujan deras", "Setelah makan malam, dia tidur", "Mereka bersenang-senang meskipun lelah", "Aku akan datang jika kamu mengizinkan"], answer: "Setelah makan malam, dia tidur" },
  { question: "2. Teks yang berisi penalaran logis untuk mempengaruhi pembaca disebut …", options: ["Teks deskripsi", "Teks narasi", "Teks argumentasi", "Teks eksposisi"], answer: "Teks argumentasi" },
  { question: "3. Majas yang membandingkan sesuatu dengan kata 'seperti' atau 'bagai' disebut …", options: ["Metafora", "Simile", "Personifikasi", "Hiperbola"], answer: "Simile" },
  { question: "4. Cermati kalimat: 'Setiap siswa harus menyelesaikan tugasnya tepat waktu.' Fungsi kata 'harus' adalah …", options: ["Menunjukkan kewajiban", "Menunjukkan kemungkinan", "Menunjukkan pertentangan", "Menunjukkan sebab"], answer: "Menunjukkan kewajiban" },
  { question: "5. Teks yang mengulas karya sastra secara kritis disebut …", options: ["Teks deskripsi", "Teks resensi", "Teks narasi", "Teks prosedur"], answer: "Teks resensi" },
  { question: "6. Kalimat efektif yang tepat adalah …", options: ["Dia berjalan pelan-pelan di taman", "Berjalan dia pelan-pelan di taman", "Di taman pelan-pelan dia berjalan", "Pelan-pelan berjalan di taman dia"], answer: "Dia berjalan pelan-pelan di taman" },
  { question: "7. Sinonim dari kata 'kontroversial' adalah …", options: ["Biasa", "Sensasional", "Diperdebatkan", "Umum"], answer: "Diperdebatkan" },
  { question: "8. Antonim dari kata 'substansial' adalah …", options: ["Signifikan", "Sepele", "Esensial", "Pokok"], answer: "Sepele" },
  { question: "9. Majas yang menggunakan perbandingan berlebihan untuk menekankan sesuatu disebut …", options: ["Hiperbola", "Metafora", "Litotes", "Personifikasi"], answer: "Hiperbola" },
  { question: "10. Unsur intrinsik dalam teks sastra meliputi …", options: ["Tema, tokoh, alur", "Judul, penulis, penerbit", "Kata kerja, kata benda, kata sifat", "Konjungsi, preposisi, interjeksi"], answer: "Tema, tokoh, alur" },
  { question: "11. Kalimat pasif yang benar adalah …", options: ["Saya menulis buku itu", "Buku itu saya tulis", "Buku itu ditulis oleh saya", "Saya tulis buku itu"], answer: "Buku itu ditulis oleh saya" },
  { question: "12. Kata depan yang tepat untuk kalimat: 'Dia pergi … sekolah setiap hari.' adalah …", options: ["di", "ke", "dari", "pada"], answer: "ke" },
  { question: "13. Cermati kalimat: 'Meskipun hujan deras, mereka tetap berangkat.' Jenis kalimat ini adalah …", options: ["Kalimat tunggal", "Kalimat majemuk setara", "Kalimat majemuk bertingkat", "Kalimat majemuk campuran"], answer: "Kalimat majemuk bertingkat" },
  { question: "14. Teks eksposisi bertujuan untuk …", options: ["Menceritakan kejadian", "Menyajikan fakta dan opini", "Meyakinkan pembaca", "Menghibur pembaca"], answer: "Menyajikan fakta dan opini" },
  { question: "15. Peribahasa yang bermakna 'berani menghadapi risiko besar untuk mencapai tujuan' adalah …", options: ["Air beriak tanda tak dalam", "Bagai pungguk merindukan bulan", "Sekali merengkuh dayung, dua tiga pulau terlampaui", "Kancil dan buaya"], answer: "Sekali merengkuh dayung, dua tiga pulau terlampaui" },
  { question: "16. Kalimat yang menggunakan majas personifikasi adalah …", options: ["Angin menari di antara pepohonan", "Buku itu tebal sekali", "Dia adalah bunga desa", "Hujan deras membuat genangan"], answer: "Angin menari di antara pepohonan" },
  { question: "17. Kata ganti orang ketiga tunggal yang tepat dalam kalimat formal adalah …", options: ["Aku", "Dia", "Kamu", "Kami"], answer: "Dia" },
  { question: "18. Kata kerja yang menunjukkan proses berkelanjutan adalah …", options: ["Berjalan", "Menulis", "Sedang membaca", "Membaca"], answer: "Sedang membaca" },
  { question: "19. Teks yang berisi laporan hasil penelitian biasanya termasuk …", options: ["Teks narasi", "Teks eksplanasi", "Teks laporan", "Teks prosedur"], answer: "Teks laporan" },
  { question: "20. Unsur kebahasaan teks persuasi yang dominan adalah …", options: ["Kata kerja", "Kata ajakan", "Kata benda", "Kata sifat"], answer: "Kata ajakan" }
];

let currentQuestion = 0;
let userAnswers = new Array(questionsBindo12.length).fill(null);
const quizDiv = document.getElementById('quiz');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');
const scoreBox = document.getElementById('scoreBox');
const scoreText = document.getElementById('scoreText');
const timeDisplay = document.getElementById('timer');
let time = 25*60;

// Render soal
function renderQuestion() {
  const q = questionsBindo12[currentQuestion];
  let html = `<div class="question-box"><p>${q.question}</p><ul class="options">`;
  q.options.forEach(opt => {
    const checked = userAnswers[currentQuestion] === opt ? "checked" : "";
    html += `<li><label><input type="radio" name="option" value="${opt}" ${checked}> ${opt}</label></li>`;
  });
  html += `</ul></div>`;
  quizDiv.innerHTML = html;

  prevBtn.disabled = currentQuestion === 0;
  nextBtn.textContent = currentQuestion === questionsBindo12.length-1 ? "Submit" : "Next";
}

// Next
function nextQuestion() {
  const selected = document.querySelector('input[name="option"]:checked');
  if(selected) userAnswers[currentQuestion] = selected.value;

  if(currentQuestion < questionsBindo12.length-1){
    currentQuestion++;
    renderQuestion();
  } else {
    submitQuiz();
  }
}

// Previous
function prevQuestion() {
  const selected = document.querySelector('input[name="option"]:checked');
  if(selected) userAnswers[currentQuestion] = selected.value;

  if(currentQuestion > 0){
    currentQuestion--;
    renderQuestion();
  }
}

// Timer
const timer = setInterval(() => {
  const minutes = Math.floor(time/60);
  const seconds = time%60;
  timeDisplay.textContent = `Waktu tersisa: ${minutes}:${seconds.toString().padStart(2,'0')}`;
  if(time <= 0){
    clearInterval(timer);
    submitQuiz();
  }
  time--;
},1000);

// Submit quiz
function submitQuiz() {
  clearInterval(timer);
  let score = 0;
  questionsBindo12.forEach((q,i) => {
    if(userAnswers[i] === q.answer) score++;
  });
  quizDiv.style.display = 'none';
  prevBtn.style.display = 'none';
  nextBtn.style.display = 'none';
  timeDisplay.style.display = 'none';
  scoreBox.style.display = 'block';
  scoreText.textContent = `Nilai Anda: ${score} / ${questionsBindo12.length}`;
}

// Init
renderQuestion();
</script>

</body>
</html>
