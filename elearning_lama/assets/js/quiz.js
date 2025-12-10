// Jalankan kode setelah seluruh halaman (DOM) selesai dimuat
document.addEventListener("DOMContentLoaded", () => {
  const timeEl = document.getElementById("time");   // Ambil elemen dengan id "time"
  if (timeEl) {                                     // Jika elemen ditemukan
    let time = parseInt(timeEl.textContent);        // Ambil angka waktu dari teks elemen
    const interval = setInterval(() => {            // Jalankan fungsi setiap 1 detik
      time--;                                       // Kurangi waktu 1 detik
      timeEl.textContent = time;                    // Tampilkan sisa waktu ke elemen
      if (time <= 0) {                              // Jika waktu habis
        clearInterval(interval);                    // Hentikan timer
        alert("Waktu habis! Quiz otomatis dikumpulkan."); // Tampilkan peringatan
        document.querySelector("form").submit();    // Kirim form kuis otomatis
      }
    }, 1000);                                       // 1000 ms = 1 detik
  }
});
