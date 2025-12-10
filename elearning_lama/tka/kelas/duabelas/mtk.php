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
<title>Quiz Matematika Kelas 12</title>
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
  <h1>Quiz Matematika Kelas 12</h1>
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
// Soal Matematika kelas 12
const questionsMtk12 = [
  { question: "1. Hasil dari (2x^3)(3x^2) adalah …", options: ["6x^5", "5x^6", "6x^6", "6x^1"], answer: "6x^5" },
  { question: "2. Jika f(x) = 2x + 3, maka f(5) = …", options: ["10", "13", "8", "15"], answer: "13" },
  { question: "3. Persamaan kuadrat yang memiliki akar x = 2 dan x = 3 adalah …", options: ["x^2 - 5x + 6 = 0", "x^2 + 5x + 6 = 0", "x^2 - 6x + 5 = 0", "x^2 + 6x + 5 = 0"], answer: "x^2 - 5x + 6 = 0" },
  { question: "4. Nilai maksimum fungsi f(x) = -x^2 + 4x + 1 adalah …", options: ["5", "6", "4", "3"], answer: "5" },
  { question: "5. Luas segitiga dengan alas 8 cm dan tinggi 5 cm adalah …", options: ["20 cm²", "40 cm²", "13 cm²", "10 cm²"], answer: "20 cm²" },
  { question: "6. Jika sin θ = 1/2 dan 0° < θ < 90°, maka cos θ = …", options: ["√3/2", "1/2", "1", "√2/2"], answer: "√3/2" },
  { question: "7. Nilai limit lim(x→2) (x^2 - 4)/(x-2) adalah …", options: ["2", "4", "0", "∞"], answer: "4" },
  { question: "8. Integral dari ∫ 2x dx adalah …", options: ["x^2 + C", "2x^2 + C", "x + C", "x^2/2 + C"], answer: "x^2 + C" },
  { question: "9. Hasil dari (x^2 - 9)/(x - 3) adalah …", options: ["x + 3", "x - 3", "x^2 + 3", "x^2 - 3"], answer: "x + 3" },
  { question: "10. Jika peluang muncul angka genap pada pelemparan dadu adalah …", options: ["1/2", "1/3", "1/6", "2/3"], answer: "1/2" },
  { question: "11. Hasil dari 3^(x+1) = 81, maka x = …", options: ["3", "4", "2", "5"], answer: "3" },
  { question: "12. Gradien garis yang melalui titik (1,2) dan (3,6) adalah …", options: ["2", "1", "3", "4"], answer: "2" },
  { question: "13. Hasil dari ∑ (i=1 to 5) i adalah …", options: ["15", "10", "5", "20"], answer: "15" },
  { question: "14. Persamaan garis yang melalui titik (0,-1) dan memiliki gradien 3 adalah …", options: ["y = 3x - 1", "y = -3x + 1", "y = 3x + 1", "y = x + 3"], answer: "y = 3x - 1" },
  { question: "15. Luas lingkaran dengan jari-jari 7 cm (π=22/7) adalah …", options: ["154 cm²", "49 cm²", "44 cm²", "77 cm²"], answer: "154 cm²" },
  { question: "16. Hasil dari log2 16 adalah …", options: ["4", "2", "8", "16"], answer: "4" },
  { question: "17. Jika f(x) = x^2 - 4x + 3, maka f(2) = …", options: ["-1", "1", "0", "2"], answer: "-1" },
  { question: "18. Nilai x yang memenuhi 2x + 5 = 13 adalah …", options: ["4", "5", "3", "2"], answer: "4" },
  { question: "19. Hasil dari (x^3 - 27)/(x - 3) adalah …", options: ["x^2 + 3x + 9", "x^2 - 3x + 9", "x^2 + 9x + 27", "x^2 - 9x + 27"], answer: "x^2 + 3x + 9" },
  { question: "20. Jika rata-rata dari 5, 8, 12, x adalah 10, maka nilai x = …", options: ["15", "14", "13", "12"], answer: "15" }
];

let currentQuestion = 0;
let userAnswers = new Array(questionsMtk12.length).fill(null);
const quizDiv = document.getElementById('quiz');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');
const scoreBox = document.getElementById('scoreBox');
const scoreText = document.getElementById('scoreText');
const timeDisplay = document.getElementById('timer');
let time = 25*60;

// Render soal
function renderQuestion() {
  const q = questionsMtk12[currentQuestion];
  let html = `<div class="question-box"><p>${q.question}</p><ul class="options">`;
  q.options.forEach(opt => {
    const checked = userAnswers[currentQuestion] === opt ? "checked" : "";
    html += `<li><label><input type="radio" name="option" value="${opt}" ${checked}> ${opt}</label></li>`;
  });
  html += `</ul></div>`;
  quizDiv.innerHTML = html;

  prevBtn.disabled = currentQuestion === 0;
  nextBtn.textContent = currentQuestion === questionsMtk12.length-1 ? "Submit" : "Next";
}

// Next
function nextQuestion() {
  const selected = document.querySelector('input[name="option"]:checked');
  if(selected) userAnswers[currentQuestion] = selected.value;

  if(currentQuestion < questionsMtk12.length-1){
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
  questionsMtk12.forEach((q,i) => {
    if(userAnswers[i] === q.answer) score++;
  });
  quizDiv.style.display = 'none';
  prevBtn.style.display = 'none';
  nextBtn.style.display = 'none';
  timeDisplay.style.display = 'none';
  scoreBox.style.display = 'block';
  scoreText.textContent = `Nilai Anda: ${score} / ${questionsMtk12.length}`;
}

// Init
renderQuestion();
</script>

</body>
</html>
