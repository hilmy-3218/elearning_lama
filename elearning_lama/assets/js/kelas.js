// Fungsi untuk membuka tab berdasarkan nama tab yang dipilih
function openTab(tabName) {
  const tabs = document.querySelectorAll('.tab');     // Ambil semua elemen dengan class 'tab'
  tabs.forEach(t => t.classList.remove('active'));    // Hapus class 'active' dari semua tab
  event.currentTarget.classList.add('active');        // Tambahkan class 'active' ke tab yang diklik

  const contents = document.querySelectorAll('.content'); // Ambil semua elemen dengan class 'content'
  contents.forEach(c => c.classList.remove('active'));    // Sembunyikan semua konten
  document.getElementById(tabName).classList.add('active'); // Tampilkan konten tab yang sesuai
}

// Fungsi untuk menampilkan atau menyembunyikan video
function toggleVideo(id) {
  const elem = document.getElementById(id);                   // Ambil elemen berdasarkan id
  elem.style.display = elem.style.display === 'none' ? 'block' : 'none'; // Jika tersembunyi → tampilkan, jika tampil → sembunyikan
}

// Fungsi untuk memeriksa hasil kuis
function checkQuiz() {
  let score = 0;                                              // Variabel untuk menyimpan skor
  for(let i=1; i<=10; i++){                                   // Loop dari soal 1 sampai 10
    const q = document.querySelector(`input[name="q${i}"]:checked`); // Ambil jawaban yang dipilih
    if(q && q.value === "benar") score++;                     // Jika jawaban benar, tambahkan skor
  }
  document.getElementById('quiz-result').innerText = "Skor kamu: " + score + "/10"; // Tampilkan hasil skor
}
