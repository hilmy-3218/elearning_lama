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
<title>Quiz Bahasa Inggris Kelas 12</title>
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
  <h1>Quiz Bahasa Inggris Kelas 12</h1>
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
// Soal Bahasa Inggris kelas 12
const questionsEng12 = [
  { question: "1. Choose the correct sentence:", options: ["He don't like apples.", "He doesn't likes apples.", "He doesn't like apples.", "He not likes apples."], answer: "He doesn't like apples." },
  { question: "2. Identify the synonym of 'rapid':", options: ["Slow", "Quick", "Lazy", "Weak"], answer: "Quick" },
  { question: "3. Choose the correct past tense form: 'I ___ to the market yesterday.'", options: ["go", "went", "gone", "going"], answer: "went" },
  { question: "4. Which sentence is in passive voice?", options: ["The teacher explains the lesson.", "The lesson is explained by the teacher.", "The teacher will explain the lesson.", "The teacher explained the lesson."], answer: "The lesson is explained by the teacher." },
  { question: "5. Fill in the blank: 'She has been working here ___ five years.'", options: ["since", "for", "from", "during"], answer: "for" },
  { question: "6. Choose the correct conditional sentence:", options: ["If I will study, I pass the exam.", "If I studied, I will pass the exam.", "If I study, I will pass the exam.", "If I study, I would pass the exam."], answer: "If I study, I will pass the exam." },
  { question: "7. Select the correct article: 'I saw ___ eagle flying over the hill.'", options: ["a", "an", "the", "no article"], answer: "an" },
  { question: "8. Which word is an adjective in the sentence: 'The beautiful garden is full of flowers.'?", options: ["beautiful", "garden", "is", "flowers"], answer: "beautiful" },
  { question: "9. Choose the correct form of verb: 'Neither of them ___ available today.'", options: ["are", "is", "be", "were"], answer: "is" },
  { question: "10. Identify the correct question form: '___ you ever visited Japan?'", options: ["Do", "Did", "Have", "Has"], answer: "Have" },
  { question: "11. Select the synonym of 'angry':", options: ["Happy", "Furious", "Calm", "Excited"], answer: "Furious" },
  { question: "12. Choose the correct preposition: 'He is interested ___ learning languages.'", options: ["on", "in", "at", "for"], answer: "in" },
  { question: "13. Which sentence is in future perfect tense?", options: ["I will finish my homework by 8 PM.", "I have finished my homework.", "I will have finished my homework by 8 PM.", "I finish my homework."], answer: "I will have finished my homework by 8 PM." },
  { question: "14. Fill in the blank: 'She speaks English ___ than her brother.'", options: ["more fluently", "fluenter", "most fluent", "fluentlyest"], answer: "more fluently" },
  { question: "15. Choose the correct passive form: 'They will build a new school next year.'", options: ["A new school will be built next year.", "A new school is built next year.", "A new school will built next year.", "A new school built next year."], answer: "A new school will be built next year." },
  { question: "16. Select the correct phrasal verb meaning 'postpone':", options: ["call off", "put off", "set up", "take off"], answer: "put off" },
  { question: "17. Which word is a noun in the sentence: 'Honesty is the best policy.'?", options: ["Honesty", "is", "best", "policy"], answer: "Honesty" },
  { question: "18. Choose the correct sentence using reported speech:", options: ["He said he is tired.", "He said he was tired.", "He says he was tired.", "He said he tired."], answer: "He said he was tired." },
  { question: "19. Fill in the blank: 'If I ___ you, I would apologize.'", options: ["am", "were", "was", "be"], answer: "were" },
  { question: "20. Identify the correct word to complete the sentence: 'I am looking forward ___ seeing you.'", options: ["to", "for", "at", "in"], answer: "to" }
];

let currentQuestion = 0;
let userAnswers = new Array(questionsEng12.length).fill(null);
const quizDiv = document.getElementById('quiz');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');
const scoreBox = document.getElementById('scoreBox');
const scoreText = document.getElementById('scoreText');
const timeDisplay = document.getElementById('timer');
let time = 25*60;

// Render soal
function renderQuestion() {
  const q = questionsEng12[currentQuestion];
  let html = `<div class="question-box"><p>${q.question}</p><ul class="options">`;
  q.options.forEach(opt => {
    const checked = userAnswers[currentQuestion] === opt ? "checked" : "";
    html += `<li><label><input type="radio" name="option" value="${opt}" ${checked}> ${opt}</label></li>`;
  });
  html += `</ul></div>`;
  quizDiv.innerHTML = html;

  prevBtn.disabled = currentQuestion === 0;
  nextBtn.textContent = currentQuestion === questionsEng12.length-1 ? "Submit" : "Next";
}

// Next
function nextQuestion() {
  const selected = document.querySelector('input[name="option"]:checked');
  if(selected) userAnswers[currentQuestion] = selected.value;

  if(currentQuestion < questionsEng12.length-1){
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
  questionsEng12.forEach((q,i) => {
    if(userAnswers[i] === q.answer) score++;
  });
  quizDiv.style.display = 'none';
  prevBtn.style.display = 'none';
  nextBtn.style.display = 'none';
  timeDisplay.style.display = 'none';
  scoreBox.style.display = 'block';
  scoreText.textContent = `Nilai Anda: ${score} / ${questionsEng12.length}`;
}

// Init
renderQuestion();
</script>

</body>
</html>
