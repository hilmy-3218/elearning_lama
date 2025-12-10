      const header = document.querySelector("header");
      const menuToggler = document.querySelectorAll("#menu_toggle");
      menuToggler.forEach(toggler => {
        toggler.addEventListener("click", () => header.classList.toggle("showMenu"));
      });

// --- ELEMENT DASAR CHATBOT ---
// --- ELEMENT DASAR CHATBOT ---
const robotElement = document.querySelector('.robot');
const chatBot = document.getElementById('chatbot');
const closeChat = document.getElementById('closeChat');
const sendBtn = document.getElementById('sendBtn');
const userInput = document.getElementById('userInput');
const chatBody = document.getElementById('chatBody');
const chatHeader = document.querySelector('.chat-header');
const quickReplies = document.getElementById('quickReplies');

// --- BUKA / TUTUP CHAT ---
robotElement.addEventListener('click', () => (chatBot.style.display = 'flex'));
closeChat.addEventListener('click', () => (chatBot.style.display = 'none'));
document.addEventListener('click', (e) => {
  if (
    chatBot.style.display === 'flex' &&
    !chatBot.contains(e.target) &&
    !robotElement.contains(e.target)
  ) chatBot.style.display = 'none';
});

quickReplies.addEventListener('click', (e) => {
  if (e.target.tagName === 'BUTTON') {
    userInput.value = e.target.textContent;
    sendMessage();
  }
});

// --- DAFTAR RESPON CHATBOT ---
const responses = new Map([
  // Salam & sapaan
  [/halo|hai|hello|hei/i, "Hai juga! 👋 Apa kabar hari ini?"],
  [/apa kabar/i, "Aku baik, terima kasih sudah tanya! Kamu gimana? 😊"],
  [/baik|alhamdulillah/i, "Senang mendengarnya! 😄"],
  [/cantik|keren/i, "terima kasih 😄"],

  // Identitas chatbot
  [/nama.*(kamu|siapa)/i, "Saya chatbot buatan Hilmiy 🤖"],
  [/siapa yang buat|pembuat|developer/i, "Aku dibuat oleh Muhammad Hilmiy Dwiandi, siswa SMKN 2 Kota Kediri 👨‍💻"],
  [/umur/i, "Aku tidak punya umur"],

  // Fungsi & kemampuan
  [/fungsi|buat apa|tugas|kerja kamu/i, "Aku di sini untuk membantumu belajar, menjawab pertanyaan materi, dan memandu penggunaan fitur di E-Learning ini "],
  [/bisa apa|apa yang bisa/i, "Aku bisa menjawab pertanyaan, memberi informasi, dan bantu kamu memahami materi sekolah 📘"],
  [/bantu aku|tolong/i, "Tentu! Ceritakan dulu apa yang kamu butuh bantuin ya 🤝"],

  // Website & fitur
  [/web|website/i, "Website ini dibuat sebagai platform e-learning untuk mendukung pembelajaran digital di SMK"],
  [/login|masuk/i, "Untuk login, klik tombol 'Login' di halaman utama 🔐"],
  [/password|pass/i, "Coba hubungi admin sekolah ya!"],
  [/login guru|masuk guru/i, "Untuk login guru, klik tombol 'Register' setelah itu pilih sebagai guru"],
  [/register|daftar/i, "Fitur daftar ada di halaman utama, klik tombol 'Register' untuk membuat akun baru "],
  [/materi|pelajaran|belajar/i, "Kamu bisa akses materi pelajaran di halaman 'Materi' "],
  [/kursus|course|kelas/i, "Kamu bisa memilih kursus TKJ, Akutansi, Multimedia, Perkantoran, Pemasaran dan perhotelan."],
  [/ujian|test|exam/i, "Fitur ujian hanya dapat diatur oleh guru. Siswa bisa mengunduh soal dan mengerjakannya sesuai instruksi"],

  // Umum & hiburan
  [/cuaca/i, "Aku belum bisa prediksi cuaca, tapi semoga harimu cerah ya ☀️"],
  [/waktu|jam/i, `Sekarang pukul ${new Date().toLocaleTimeString()} 🕒`],
  [/waktu|jam/i, `Sekarang pukul ${new Date().toLocaleTimeString('id-ID', {
    hour: '2-digit',
    minute: '2-digit',
    hour12: false
  })} 🕒`],
  [/terima kasih|thanks|makasih/i, "Sama-sama! 😊"],
  [/kamu lucu|kamu baik/i, "Hehe makasih 😳, kamu juga kok!"],
  [/bosan|gabut/i, "Kalau gabut, coba buka YouTube atau belajar hal baru biar gak bosen 🎧"],
  [/siapa aku|kenal aku/i, "Kamu Hilmiy kan? Orang yang hebat dan kreatif 😎"],

  // Jawaban default (tidak cocok)
  [/^(.*)$/i, "Hmm... aku belum paham pertanyaan itu 😅, bisa kamu jelaskan lebih spesifik?"]
]);


// --- FUNGSI KIRIM PESAN ---
function sendMessage() {
  const msg = userInput.value.trim();
  if (!msg) return;

  const userMsg = document.createElement('div');
  userMsg.classList.add('user-msg');
  userMsg.textContent = msg;
  chatBody.appendChild(userMsg);
  userInput.value = '';

  chatBody.scrollTop = chatBody.scrollHeight;

  setTimeout(() => {
    const botMsg = document.createElement('div');
    botMsg.classList.add('bot-msg');

    let reply = "Maaf, saya belum paham pertanyaan itu 😅";
    for (const [pattern, res] of responses) {
      if (pattern.test(msg)) {
        reply = res;
        break;
      }
    }

    botMsg.textContent = reply;
    chatBody.appendChild(botMsg);
    chatBody.scrollTop = chatBody.scrollHeight;
  }, 600);
}

sendBtn.addEventListener('click', sendMessage);
userInput.addEventListener('keypress', (e) => e.key === 'Enter' && sendMessage());

// --- FITUR DRAG CHAT ---
let isDragging = false, offsetX, offsetY;
chatHeader.addEventListener('mousedown', (e) => {
  isDragging = true;
  const rect = chatBot.getBoundingClientRect();
  offsetX = e.clientX - rect.left;
  offsetY = e.clientY - rect.top;
  chatBot.style.transition = 'none';
});
document.addEventListener('mousemove', (e) => {
  if (!isDragging) return;
  e.preventDefault();
  chatBot.style.left = `${e.clientX - offsetX}px`;
  chatBot.style.top = `${e.clientY - offsetY}px`;
  chatBot.style.bottom = 'auto';
  chatBot.style.right = 'auto';
  chatBot.style.position = 'fixed';
});
document.addEventListener('mouseup', () => (isDragging = false));


// --- FITUR RESIZE (ubah ukuran) ---
chatBot.style.resize = 'both';
chatBot.style.overflow = 'auto';

// --- ROBOT INTERAKSI (animasi fisik) ---
const head = document.getElementById('head');
const body = document.getElementById('body');
const leftArm = document.getElementById('left-arm');
const rightArm = document.getElementById('right-arm');
const greeting = document.getElementById('greeting');
const eyeLines = document.querySelectorAll('.eye-line');
const smileLine = document.querySelector('.smile-line');

document.addEventListener('mousemove', (e) => {
  const sceneRect = document.querySelector('.scene').getBoundingClientRect();
  const relativeX = (e.clientX - sceneRect.left) / sceneRect.width;
  const relativeY = (e.clientY - sceneRect.top) / sceneRect.height;
  const x = (relativeX - 0.5) * 2;
  const y = (relativeY - 0.5) * 2;

  head.style.transform = `rotateX(${-y * 15}deg) rotateY(${x * 10}deg)`;
  body.style.transform = `rotateX(${-y * 15 / 4}deg) rotateY(${x * 10 / 4}deg)`;
  leftArm.style.transform = `rotateZ(${x * 10}deg)`;
  rightArm.style.transform = `rotateZ(${-x * 10}deg)`;

  const centerX = sceneRect.left + sceneRect.width / 2;
  const centerY = sceneRect.top + sceneRect.height / 2;
  const thresholdX = sceneRect.width * 0.2;
  const thresholdY = sceneRect.height * 0.2;

  greeting.style.opacity =
    Math.abs(e.clientX - centerX) < thresholdX &&
    Math.abs(e.clientY - centerY) < thresholdY
      ? 1
      : 0;
});

// animasi robot (mata & mulut)
function blinkEyes() {
  eyeLines.forEach((eye) => eye.classList.add('blink'));
  setTimeout(() => {
    eyeLines.forEach((eye) => eye.classList.remove('blink'));
  }, 200);
}
setInterval(blinkEyes, 5000);

function yawnMouth() {
  smileLine.classList.add('yawn');
  setTimeout(() => {
    smileLine.classList.remove('yawn');
  }, 1500);
}
setInterval(yawnMouth, 23000);

const robot = document.querySelector('.robot');
robot.addEventListener('mouseenter', () => {
  smileLine.classList.remove('yawn');
  smileLine.classList.add('talk');
  setTimeout(() => {
    smileLine.classList.remove('talk');
  }, 1200);
});
// animasi reload
  window.addEventListener("DOMContentLoaded", () => {
    const elements = document.querySelectorAll(".fade-slide");

    // Tambahkan efek muncul satu per satu
    elements.forEach((el, i) => {
      setTimeout(() => {
        el.classList.add("show");
      }, i * 200); // jeda 0.2 detik antar e lemen
    });
  });
window.addEventListener("load", () => {
  const robot = document.querySelector(".fade-out");
  setTimeout(() => {
    robot.classList.add("show");
  }, 300); // jeda 0.3 detik biar halus
});



