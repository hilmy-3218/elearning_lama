<?php
session_start();
require_once("../../../auth/db.php");

// 🔹 Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>E-Learning - Kursus TKJ</title>
  <link rel="shortcut icon" href="../../../logo.png" type="image/x-icon">
  <link rel="stylesheet" href="../../../assets/css/dasar.css">
</head>
<body>

  <nav>
    <button onclick="location.href='../tkj.php'">⬅ Kembali</button>
    <button id="themeToggle" class="theme-btn">
      <span class="icon">🌙</span>
      <span class="text">Dark Mode</span>
    </button>

  </nav>

  <div class="container">
    <select id="materiSelect" onchange="tampilkanMateri()" class="glass-select">
      <option value="materi1">1. Pengertian, Fungsi, dan Siklus Komputer</option>
      <option value="materi2">2. Dasar Dasar Jaringan Komputer</option>
      <option value="materi3">3. Konfigurasi Jaringan Dasar</option>
      <option value="materi4">4. Sistem Operasi Jaringan Dasar</option>
      <option value="materi5">5. Keselamatan dan Kesehatan Kerja</option>
    </select>


    <div id="materi1" class="materi">
      <h2>Pengenalan Komputer & Komponen Dasar</h2>
        <h3>Pengertian dan Fungsi Komputer</h3>
        <p>
            Komputer (dari bahasa Inggris <i>to compute</i>, yang berarti menghitung) adalah sebuah perangkat elektronik serbaguna 
            yang dirancang untuk menerima data mentah (<b>input</b>), memprosesnya berdasarkan serangkaian instruksi (<b>process</b>), 
            dan menghasilkan hasil yang bermakna (<b>output</b>), yang kemudian dapat disimpan (<b>storage</b>) 
            untuk penggunaan di masa mendatang.
        </p>
        <p><b>Fungsi utama komputer mencakup:</b></p>
        <ul>
            <li><b>Pengolahan Data (Processing):</b> Melakukan perhitungan, perbandingan logis, dan manipulasi data. 
            <i>Central Processing Unit (CPU)</i> adalah inti dari fungsi ini.</li>
            <li><b>Penyimpanan Data (Storage):</b> Menyimpan data dan program, baik sementara (RAM) maupun permanen (HDD/SSD).</li>
            <li><b>Pemindahan Data (Moving):</b> Mengirimkan data dari satu komponen ke komponen lain, atau dari komputer ke perangkat eksternal.</li>
            <li><b>Pengendalian (Controlling):</b> Mengatur dan mengelola semua komponen lain dalam sistem komputer.</li>
        </ul>
        <p>
            Secara sederhana, komputer mengubah <b>data</b> (fakta mentah) menjadi <b>informasi</b> 
            (data yang telah diolah dan memiliki makna) yang berguna bagi pengguna.
        </p>
        <hr>
        <h3>📋 Jenis-Jenis Komputer Berdasarkan Skala dan Fungsi</h3>
        <h4>1. Komputer Pribadi (Personal Computer / PC)</h4>
        <p>
        Komputer pribadi dirancang untuk penggunaan oleh satu orang pada satu waktu. Mereka adalah jenis komputer yang paling umum dan dikenal masyarakat.
        </p>
        <p><b>Tujuan:</b> Untuk komputasi umum seperti browsing internet, pengolahan kata, gaming, dan multimedia.</p>
        <p><b>Varian:</b></p>
        <ul style="padding-left: 25px; list-style-type: disc;">
        <li style="padding: 6px 0;">
            <b>Desktop:</b> Komputer stasioner dengan komponen terpisah (CPU case, monitor, keyboard). Menawarkan kinerja tinggi dan kemudahan upgrade.
        </li>
        <li style="padding: 6px 0;">
            <b>Laptop/Notebook:</b> Komputer portabel yang mengintegrasikan CPU, monitor, keyboard, dan baterai dalam satu unit ringkas.
        </li>
        <li style="padding: 6px 0;">
            <b>Tablet:</b> Komputer touchscreen nirkabel yang sangat portabel, seringkali tanpa keyboard fisik.
        </li>
        <li style="padding: 6px 0;">
            <b>Smartphone:</b> Meskipun sering dianggap sebagai perangkat komunikasi, smartphone modern adalah PC saku yang sangat canggih.
        </li>
        </ul>

        <h4>2. Server</h4>
        <p>
        Server adalah komputer berkinerja tinggi yang didedikasikan untuk mengelola sumber daya jaringan dan menyediakan layanan kepada komputer lain (klien) dalam jaringan.
        </p>
        <p><b>Tujuan:</b> Menyimpan data, mengelola website, menjalankan aplikasi bisnis, memproses email, dan mengontrol akses pengguna.</p>
        <img src="../../../assets/images/server.png" alt="">
        <p><b>Karakteristik:</b></p>
        <ul style="padding-left: 25px; list-style-type: disc;">
        <li style="padding: 6px 0;">Dirancang untuk beroperasi 24/7 (24 jam sehari, 7 hari seminggu).</li>
        <li style="padding: 6px 0;">Memiliki memori (RAM) dan penyimpanan besar.</li>
        <li style="padding: 6px 0;">Memiliki kemampuan <i>redundancy</i> (cadangan) untuk menjaga ketersediaan.</li>
        </ul>
        <p><b>Contoh Fungsi:</b></p>
        <ul style="padding-left: 25px; list-style-type: disc;">
        <li style="padding: 6px 0;">Web Server (menyimpan halaman web)</li>
        <li style="padding: 6px 0;">Database Server (menyimpan basis data)</li>
        <li style="padding: 6px 0;">File Server (menyimpan file bersama)</li>
        </ul>
        <hr>
        <h3>🧠 Komponen Utama Sistem Komputer (Hardware)</h3>
        <h3>I. Komponen Pemrosesan Inti</h3>
        <p>Ini adalah komponen yang esensial untuk menjalankan instruksi dan mengelola daya sistem.</p>

        <ul style="list-style-type: none; padding-left: 0;">
            <li style="padding: 12px 0;">
            <b>1. CPU (Central Processing Unit) / Prosesor</b><br>
            <em>Fungsi:</em> Sering disebut sebagai “otak” komputer. Bertanggung jawab untuk mengeksekusi semua instruksi program, melakukan perhitungan aritmatika dan logika, serta mengontrol operasi input/output.<br>
            <em>Karakteristik Kunci:</em> Kinerja diukur dalam GHz (Gigahertz) dan jumlah Core (inti pemrosesan).<br>
            <em>Lokasi:</em> Diletakkan di socket khusus pada motherboard.
            </li>

            <li style="padding: 12px 0;">
            <b>2. Motherboard (Papan Induk)</b><br>
            <em>Fungsi:</em> Papan sirkuit utama yang berfungsi sebagai tulang punggung sistem. Semua komponen penting, termasuk CPU, RAM, dan kartu grafis, terhubung dan berkomunikasi melalui motherboard.<br>
            <em>Karakteristik Kunci:</em> Menyediakan jalur komunikasi (Bus) dan tempat penghubung (Port dan Slot) untuk semua komponen.
            </li>
            <img src="../../../assets/images/motherboard.jpg" alt="">

            <li style="padding: 12px 0;">
            <b>3. PSU (Power Supply Unit)</b><br>
            <em>Fungsi:</em> Mengubah arus listrik bolak-balik (AC) menjadi arus searah (DC) dengan voltase yang tepat dan stabil bagi komponen komputer.<br>
            <em>Penting:</em> Kestabilan PSU sangat vital untuk menjaga umur dan kinerja komponen lain.
            </li>
        </ul>

        <h3>II. Komponen Penyimpanan dan Grafis</h3>

        <ul style="list-style-type: none; padding-left: 0;">
            <li style="padding: 12px 0;">
            <b>4. RAM (Random Access Memory)</b><br>
            <em>Fungsi:</em> Memori kerja sementara yang sangat cepat untuk menyimpan data program yang sedang berjalan.<br>
            <em>Karakteristik Kunci:</em> Bersifat volatil; semua data hilang saat komputer dimatikan. Kapasitas RAM berpengaruh besar terhadap kemampuan multitasking.
            </li>

            <li style="padding: 12px 0;">
            <b>5. HDD/SSD (Hard Disk Drive / Solid State Drive)</b><br>
            <em>Fungsi:</em> Media penyimpanan permanen untuk sistem operasi, software, dan file pengguna.<br>
            <em>Perbedaan:</em><br>
            - <b>HDD:</b> Menggunakan piringan magnetik, lebih lambat, dan rentan guncangan.<br>
            - <b>SSD:</b> Menggunakan chip memori flash, lebih cepat dan tahan guncangan.
            </li>

            <li style="padding: 12px 0;">
            <b>6. VGA (Video Graphics Array) / GPU (Graphics Processing Unit)</b><br>
            <em>Fungsi:</em> Memproses data grafis dan visual lalu mengirimkannya ke monitor.<br>
            <em>Penting:</em> GPU khusus diperlukan untuk kebutuhan grafis tinggi seperti gaming, rendering, dan AI.
            </li>
            <img src="../../../assets/images/gpu.webp" alt="">
        </ul>

        <h3>III. Komponen Periferal (Input/Output)</h3>
        <p>Ini adalah perangkat yang memungkinkan interaksi antara pengguna dan komputer.</p>

        <ul style="list-style-type: none; padding-left: 0;">
            <li style="padding: 12px 0;">
            <b>7. Monitor (Perangkat Output)</b><br>
            <em>Fungsi:</em> Menampilkan informasi visual (teks dan grafis) hasil pemrosesan komputer.
            </li>

            <li style="padding: 12px 0;">
            <b>8. Keyboard (Perangkat Input)</b><br>
            <em>Fungsi:</em> Alat utama untuk memasukkan karakter, angka, dan perintah teks ke komputer.
            </li>

            <li style="padding: 12px 0;">
            <b>9. Mouse (Perangkat Input)</b><br>
            <em>Fungsi:</em> Perangkat penunjuk untuk menggerakkan kursor dan berinteraksi dengan antarmuka grafis (GUI).
            </li>
        </ul>
        <hr>
        <h3>🤝 Perbedaan Hardware, Software, dan Brainware</h3>
        <p>Sistem komputer tidak dapat beroperasi hanya dengan satu komponen; ia memerlukan interaksi dan kerja sama dari ketiga elemen ini:</p>

        <ul style="list-style-type: none; padding-left: 0;">

            <li style="padding: 15px 0;">
            <b>1. Hardware (Perangkat Keras) 🧱</b><br>
            <em>Definisi:</em> Hardware adalah semua komponen fisik dan elektronik dari sistem komputer yang dapat disentuh dan dilihat secara nyata. Ini adalah fondasi material di mana sistem dibangun.<br>
            <em>Sifat:</em> Berwujud (Tangible). Ia memerlukan energi listrik untuk beroperasi.<br>
            <em>Fungsi:</em> Melaksanakan semua tugas pemrosesan, input, output, dan penyimpanan data sesuai instruksi yang diberikan.<br>
            <em>Contoh:</em> CPU (prosesor), RAM (memori fisik), Motherboard, Monitor, Keyboard, Printer, dan Mouse.  
            Kerusakan hardware memerlukan perbaikan atau penggantian fisik.
            </li>

            <li style="padding: 15px 0;">
            <b>2. Software (Perangkat Lunak) ⚙️</b><br>
            <em>Definisi:</em> Software adalah sekumpulan instruksi, data, atau program yang digunakan untuk mengoperasikan komputer dan menjalankan tugas-tugas tertentu. Ini adalah aspek tidak berwujud (non-fisik) dari sistem.<br>
            <em>Sifat:</em> Tidak Berwujud (Intangible). Ia adalah instruksi yang disimpan secara digital.<br>
            <em>Fungsi:</em> Memberi tahu hardware apa yang harus dilakukan, mengelola sumber daya hardware, dan menyediakan antarmuka bagi brainware.<br>
            <em>Jenis Utama:</em><br>
            - <strong>Sistem Operasi (OS):</strong> Perangkat lunak utama yang mengelola semua sumber daya hardware dan software lain (Contoh: Windows, macOS, Android).<br>
            - <strong>Perangkat Lunak Aplikasi:</strong> Program yang digunakan pengguna untuk melakukan tugas spesifik (Contoh: Microsoft Word, Photoshop, Google Chrome, game).
            </li>

            <li style="padding: 15px 0;">
            <b>3. Brainware (Pengguna) 👤</b><br>
            <em>Definisi:</em> Brainware merujuk pada manusia yang terlibat dalam interaksi, penggunaan, pengoperasian, dan pemeliharaan sistem komputer. Mereka adalah elemen intelektual dalam sistem.<br>
            <em>Sifat:</em> Manusia/Intelektual. Mereka memberikan tujuan dan instruksi akhir pada sistem.<br>
            <em>Fungsi:</em> Merancang sistem, menulis software, memberikan input data, menganalisis output informasi, dan mengelola operasi sistem secara keseluruhan. Tanpa brainware, hardware dan software tidak memiliki tujuan operasional.<br>
            <em>Contoh:</em><br>
            - Pengguna Akhir (End User): Orang yang menggunakan aplikasi komputer sehari-hari.<br>
            - Programmer: Orang yang menulis kode software.<br>
            - Administrator Jaringan: Orang yang mengelola dan memelihara infrastruktur jaringan dan server.
            </li>

        </ul>
        <hr>
        <h3>🔄 Cara Kerja Komputer: Siklus Pemrosesan Informasi</h3>
        <p>
            Cara kerja komputer diatur dalam sebuah siklus yang berkelanjutan dan berulang, yang memastikan data mentah diubah menjadi informasi yang berguna.
            Siklus ini dikenal sebagai <strong>Siklus Pemrosesan Informasi</strong> dan terdiri dari empat tahapan utama:
        </p>

        <ul style="list-style-type: none; padding-left: 0;">

            <li style="padding: 15px 0;">
            <h3>1. Input (Masukan) 📥</h3>
            <p>
                Tahap ini adalah awal dari siklus, di mana data mentah dan instruksi dimasukkan ke dalam sistem komputer.
            </p>
            <p>
                <b>Fungsi:</b> Mengubah data atau instruksi dari format yang dapat dipahami manusia menjadi sinyal digital yang dapat diproses oleh komputer (kode biner 0 dan 1).
            </p>
            <p><b>Perangkat Input:</b> Perangkat yang digunakan untuk tahap ini disebut perangkat periferal input.</p>
            <ul style="padding-left: 20px;">
                <li>Keyboard: Memasukkan karakter dan perintah.</li>
                <li>Mouse: Memasukkan perintah klik dan navigasi.</li>
                <li>Scanner: Memasukkan gambar atau teks dari dokumen fisik.</li>
                <li>Mikrofon: Memasukkan data suara.</li>
            </ul>
            </li>

            <li style="padding: 15px 0;">
            <h3>2. Process (Pemrosesan) 🧠</h3>
            <p>
                Setelah data diterima, ia akan melalui tahap pemrosesan. Ini adalah inti dari komputasi, di mana perhitungan dan manipulasi data terjadi.
            </p>
            <p>
                <b>Fungsi:</b> Data diolah, dihitung, dibandingkan secara logis, dan dimanipulasi berdasarkan serangkaian instruksi yang tersimpan dalam perangkat lunak.
            </p>
            <p><b>Komponen Inti:</b></p>
            <ul style="padding-left: 20px;">
                <li>CPU (Central Processing Unit): Melaksanakan instruksi utama.</li>
                <li>RAM (Random Access Memory): Bertindak sebagai "meja kerja" sementara bagi CPU untuk menyimpan data yang sedang diproses.</li>
            </ul>
            <p>
                <b>Proses:</b> CPU mengambil instruksi dari RAM, mengeksekusinya, dan hasilnya sementara disimpan kembali di RAM sambil menunggu tahap selanjutnya.
            </p>
            </li>

            <li style="padding: 15px 0;">
            <h3>3. Output (Keluaran) 📢</h3>
            <p>
                Tahap ini mengubah hasil pemrosesan digital kembali menjadi format yang dapat dipahami oleh pengguna.
            </p>
            <p><b>Fungsi:</b> Menyajikan informasi yang telah diproses (output) kepada pengguna.</p>
            <p><b>Perangkat Output:</b> Perangkat yang digunakan untuk tahap ini disebut perangkat periferal output.</p>
            <ul style="padding-left: 20px;">
                <li>Monitor: Menampilkan informasi secara visual (grafis dan teks).</li>
                <li>Speaker/Headphone: Menampilkan informasi dalam bentuk suara (audio).</li>
                <li>Printer: Menghasilkan salinan informasi dalam bentuk fisik (hard copy).</li>
            </ul>
            <p>
                <b>Hasil:</b> Informasi yang dihasilkan di tahap ini adalah tujuan utama dari komputasi — seperti dokumen, hasil perhitungan, atau gambar yang telah diedit.
            </p>
            </li>

            <li style="padding: 15px 0;">
            <h3>4. Storage (Penyimpanan) 💾</h3>
            <p>
                Tahap ini sering berjalan sejajar dengan tahap output dan merupakan langkah penting untuk ketersediaan data di masa depan.
            </p>
            <p><b>Fungsi:</b> Menyimpan data dan informasi secara permanen agar dapat diakses kembali setelah komputer dimatikan atau digunakan sebagai input pada siklus berikutnya.</p>
            <p><b>Perangkat Storage:</b></p>
            <ul style="padding-left: 20px;">
                <li>HDD/SSD (Hard Disk Drive / Solid State Drive): Media penyimpanan internal utama.</li>
                <li>Flash Drive (USB), Cloud Storage: Media penyimpanan eksternal atau jarak jauh.</li>
            </ul>
            <p>
                <b>Penting:</b> Komputer modern menyimpan sistem operasi dan aplikasi di media penyimpanan ini, yang kemudian dimuat ke RAM saat booting atau saat aplikasi dijalankan.
            </p>
            </li>

        </ul>
      <div id="quiz1" class="quiz-section">
          <h3>Mini Quiz - Section 1</h3>
          <button onclick="mulaiQuiz(1)">Mulai Quiz</button>
          <div class="quiz-container"></div>
          <div class="result-container"></div>
      </div>
    </div>
    <div id="materi2" class="materi">
      <h2>2. Dasar Dasar jaringan Komputer</h2>
      <h3>Pengertian Jaringan Komputer</h3>
      <p>
        Jaringan Komputer adalah sebuah sistem yang terdiri dari dua atau lebih perangkat komputasi
        (seperti komputer, server, smartphone, atau printer) yang saling terhubung satu sama lain.
        Koneksi ini dapat terjalin melalui media transmisi berkabel (seperti kabel UTP atau Fiber Optic)
        maupun nirkabel (wireless seperti Wi-Fi atau Bluetooth).
      </p>
      <p>
        Tujuan utama dari jaringan komputer adalah untuk memungkinkan perangkat-perangkat tersebut
        berkomunikasi, berbagi data, dan berbagi sumber daya secara efisien dan aman.
        Mereka diatur oleh seperangkat aturan komunikasi yang disebut <b>protokol</b>.
      </p>

      <h3>✅ Manfaat Jaringan Komputer</h3>
      <p>
        Jaringan komputer menawarkan berbagai manfaat yang sangat penting dalam lingkungan rumah tangga,
        bisnis, hingga skala global:
      </p>

      <h4>1. Berbagi Sumber Daya (Resource Sharing)</h4>
      <p>
        Ini adalah salah satu manfaat paling mendasar dan penting dari jaringan komputer.
      </p>
      <ul>
        <li><b>Berbagi Perangkat Keras (Hardware):</b> Beberapa pengguna dapat menggunakan satu perangkat keras secara bersamaan, misalnya satu printer atau scanner yang terhubung ke jaringan (<i>network printer</i>), sehingga menghemat biaya.</li>
        <li><b>Berbagi Akses Internet:</b> Semua perangkat dalam jaringan dapat menggunakan satu koneksi internet yang sama melalui router.</li>
      </ul>
      <h4>2. Komunikasi dan Kolaborasi yang Efisien</h4>
      <ul>
        <li><b>Media Komunikasi:</b> Memungkinkan penggunaan email, chatting, panggilan suara (VoIP), dan video conference secara cepat dan real-time.</li>
        <li><b>Kolaborasi:</b> Tim kerja dapat mengerjakan proyek yang sama secara simultan, berbagi dokumen, dan mengakses informasi terbaru dari mana pun.</li>
      </ul>
      <hr>
      <h3>🌐 Jenis-Jenis Jaringan Komputer Berdasarkan Cakupan Geografis</h3>
      <h4>1. LAN (Local Area Network)</h4>
      <p>
        LAN adalah jenis jaringan komputer yang memiliki cakupan geografis paling kecil.
      </p>
      <p>
        <b>Definisi:</b> Sebuah jaringan yang menghubungkan perangkat dalam area fisik yang terbatas,
        seperti kantor tunggal, rumah, gedung sekolah, atau kelompok beberapa bangunan yang berdekatan.
      </p>
      <p><b>Cakupan:</b> Lokal (beberapa meter hingga beberapa kilometer).</p>
      <img src="../../../assets/images/lan.webp" alt="">
      <p><b>Karakteristik:</b></p>
      <ul>
        <li><b>Kecepatan Tinggi:</b> Menawarkan kecepatan transfer data yang sangat tinggi karena jarak yang pendek.</li>
        <li><b>Biaya Rendah:</b> Biaya instalasi relatif lebih murah.</li>
        <li><b>Kepemilikan Pribadi:</b> Biasanya dimiliki, dikelola, dan dikontrol oleh satu organisasi atau individu.</li>
      </ul>
      <p><b>Contoh:</b> Jaringan Wi-Fi di rumah Anda, atau jaringan komputer di dalam satu gedung perkantoran.</p>
      <h4>2. MAN (Metropolitan Area Network)</h4>
      <p>
        MAN adalah jaringan yang cakupannya lebih besar daripada LAN tetapi lebih kecil dari WAN.
      </p>
      <p>
        <b>Definisi:</b> Jaringan yang menghubungkan LAN yang tersebar di wilayah geografis yang lebih luas,
        seperti kota atau kampus besar.
      </p>
      <p><b>Cakupan:</b> Metropolitan (sekitar 5 hingga 50 kilometer).</p>
      <p><b>Karakteristik:</b></p>
      <ul>
        <li><b>Kecepatan Menengah:</b> Kecepatan transfer data cenderung sedang.</li>
        <li><b>Kompleksitas:</b> Lebih kompleks daripada LAN dan sering menggunakan media transmisi berkecepatan tinggi seperti kabel serat optik.</li>
        <li><b>Kepemilikan:</b> Dapat dimiliki oleh entitas tunggal seperti universitas besar, ISP, atau pemerintah kota.</li>
      </ul>
      <p><b>Contoh:</b> Jaringan yang menghubungkan semua cabang bank yang berbeda di dalam satu kota.</p>
      <h4>3. WAN (Wide Area Network)</h4>
      <p>
        WAN adalah jaringan dengan cakupan geografis terluas.
      </p>
      <p>
        <b>Definisi:</b> Jaringan yang membentang di area yang sangat luas, seperti antar kota, antar negara bagian,
        atau bahkan antar benua. WAN menghubungkan LAN dan MAN yang berbeda.
      </p>
      <p><b>Cakupan:</b> Luas (dari puluhan hingga ribuan kilometer).</p>
      <p><b>Karakteristik:</b></p>
      <ul>
        <li><b>Kecepatan Rendah hingga Menengah:</b> Kecepatan dapat bervariasi karena melibatkan banyak teknologi dan infrastruktur pihak ketiga.</li>
        <li><b>Media Transmisi:</b> Menggunakan saluran komunikasi publik dan privat, seperti jalur telepon, satelit, dan kabel serat optik bawah laut.</li>
      </ul>
      <p><b>Contoh Utama:</b> Internet adalah contoh WAN terbesar dan paling terkenal di dunia.</p>
      <p><b>Contoh:</b> Jaringan kantor pusat perusahaan multinasional yang terhubung dengan semua kantor cabangnya di seluruh dunia.</p>
      <hr>
        <h3>🕸️ Pengertian Topologi Jaringan</h3>
      <p>
        <b>Topologi Jaringan</b> adalah tata letak (layout) fisik maupun logis dari perangkat-perangkat yang terhubung dalam suatu jaringan komputer.
        Istilah ini menjelaskan bagaimana setiap perangkat (node) seperti komputer, server, dan printer saling berhubungan satu sama lain untuk membentuk sistem komunikasi data yang teratur.
      </p>
      <p>
        Ada dua jenis utama topologi jaringan:
      </p>
      <ul>
        <li><b>Topologi Fisik (Physical Topology):</b> Menggambarkan bagaimana perangkat dan kabel benar-benar terhubung secara fisik.</li>
        <li><b>Topologi Logis (Logical Topology):</b> Menggambarkan bagaimana data bergerak di dalam jaringan tanpa memandang tata letak fisik sebenarnya.</li>
      </ul>
      <p>
        Pemilihan topologi yang tepat berpengaruh besar terhadap <i>kecepatan, keandalan, biaya instalasi</i>, dan <i>kemudahan pemeliharaan</i> jaringan.
      </p>
      <hr>
      <h3>🔗 Jenis-Jenis Topologi Jaringan</h3>
      <p>
        Berikut adalah beberapa topologi jaringan utama yang umum digunakan:
      </p>

      <h4>1. Topologi Star (Bintang) ⭐</h4>
      <p>
        Semua perangkat terhubung ke satu titik pusat, biasanya berupa <b>Hub</b> atau <b>Switch</b>. Setiap komunikasi antar perangkat harus melewati titik pusat ini.
      </p>
      <img src="../../../assets/images/star.webp" alt="">
      <p><b>Keunggulan:</b></p>
      <ul>
        <li>Kerusakan satu kabel tidak memengaruhi seluruh jaringan.</li>
        <li>Mudah ditambah atau dikurangi perangkat.</li>
      </ul>
      <p><b>Kelemahan:</b></p>
      <ul>
        <li>Jika perangkat pusat rusak, seluruh jaringan akan terputus.</li>
      </ul>
      <h4>2. Topologi Bus 🚌</h4>
      <p>
        Semua perangkat terhubung pada satu kabel utama (<b>Backbone</b>) yang berfungsi sebagai jalur komunikasi bersama. Kedua ujung kabel ditutup dengan <b>Terminator</b>.
      </p>
      <img src="../../../assets/images/bus.webp" alt="">
      <p><b>Keunggulan:</b></p>
      <ul>
        <li>Instalasi mudah dan hemat kabel.</li>
      </ul>
      <p><b>Kelemahan:</b></p>
      <ul>
        <li>Jika backbone rusak, seluruh jaringan terganggu.</li>
        <li>Sulit melacak kerusakan.</li>
      </ul>
      <h4>3. Topologi Ring (Cincin) 💍</h4>
      <p>
        Setiap perangkat terhubung ke dua perangkat lainnya, membentuk lingkaran tertutup. Data mengalir dalam satu arah seperti estafet.
      </p>
      <img src="../../../assets/images/ring.jpg" alt="">
      <p><b>Keunggulan:</b></p>
      <ul>
        <li>Aliran data stabil dan tidak mudah terjadi tabrakan data.</li>
      </ul>
      <p><b>Kelemahan:</b></p>
      <ul>
        <li>Jika satu perangkat rusak, seluruh jaringan dapat terputus.</li>
        <li>Menambah perangkat baru cukup sulit.</li>
      </ul>
      <h4>4. Topologi Mesh (Jala) 🔗</h4>
      <p>
        Setiap perangkat terhubung langsung ke semua perangkat lain di jaringan. Biasanya digunakan untuk sistem yang membutuhkan keandalan tinggi.
      </p>
      <img src="../../../assets/images/mesh.webp" alt="">
      <p><b>Keunggulan:</b></p>
      <ul>
        <li>Sangat andal, karena ada banyak jalur alternatif jika satu jalur gagal.</li>
        <li>Keamanan tinggi, karena komunikasi berjalan langsung antar perangkat.</li>
      </ul>
      <p><b>Kelemahan:</b></p>
      <ul>
        <li>Biaya instalasi mahal karena memerlukan banyak kabel.</li>
        <li>Konfigurasi dan pemeliharaannya cukup rumit.</li>
      </ul>
      <hr>
      <h3>🔗 Perangkat Jaringan Komputer Utama</h3>
      <p>
        Dalam jaringan komputer, berbagai perangkat keras digunakan untuk menghubungkan, mengatur, dan mengelola aliran data antar komputer. 
        Berikut adalah beberapa perangkat jaringan utama beserta fungsi dan cara kerjanya:
      </p>
      <h4>1. Hub</h4>
      <p>
        <b>Hub</b> adalah perangkat sentral dalam topologi Star yang memiliki fungsi paling dasar. 
        Ia berperan sebagai titik koneksi utama untuk beberapa perangkat dalam jaringan LAN.
      </p>
      <p><b>Fungsi:</b> Menerima data dari satu port dan menyebarkannya ke semua port lainnya tanpa memeriksa alamat tujuan.</p>
      <p><b>Cara Kerja:</b> Hub bekerja pada <i>Layer Fisik (Layer 1)</i> model OSI dan tidak memiliki kemampuan untuk menentukan arah data, sehingga disebut perangkat "bodoh" (dumb device).</p>
      <p><b>Kekurangan:</b> Karena menyebarkan sinyal ke semua perangkat, Hub dapat menyebabkan tabrakan data dan memperlambat kinerja jaringan.</p>
      <h4>2. Switch</h4>
      <p>
        <b>Switch</b> adalah pengembangan dari Hub yang lebih cerdas dan efisien. 
        Ia mengatur lalu lintas data di dalam jaringan lokal (LAN) secara selektif.
      </p>
      <img src="../../../assets/images/switch.webp" alt="">
      <p><b>Fungsi:</b> Menghubungkan beberapa perangkat dalam LAN dan mengarahkan data hanya ke perangkat tujuan.</p>
      <p><b>Cara Kerja:</b> Switch bekerja pada <i>Layer Data-Link (Layer 2)</i> model OSI dan menggunakan tabel MAC Address untuk mengenali perangkat yang terhubung pada setiap port.</p>
      <p><b>Keunggulan:</b> Mengurangi lalu lintas tidak perlu, mencegah tabrakan data, dan meningkatkan kecepatan jaringan.</p>
      <h4>3. Router</h4>
      <p>
        <b>Router</b> adalah perangkat penting yang menghubungkan dua atau lebih jaringan yang berbeda, misalnya jaringan rumah dengan Internet.
      </p>
      <p><b>Fungsi:</b> Mengarahkan paket data antar jaringan (inter-network) menggunakan alamat logis (<i>IP Address</i>).</p>
      <p><b>Cara Kerja:</b> Router beroperasi di <i>Layer Jaringan (Layer 3)</i> model OSI. Ia membaca alamat IP tujuan dari setiap paket data dan menentukan rute terbaik menggunakan tabel routing.</p>
      <p><b>Penerapan:</b> Router memungkinkan jaringan lokal (LAN) terhubung ke jaringan luas (WAN) atau Internet.</p>
      <h4>4. Access Point (AP)</h4>
      <p>
        <b>Access Point</b> (AP) adalah perangkat yang menciptakan jaringan area lokal nirkabel (<i>Wireless Local Area Network</i> atau WLAN).
      </p>
      <img src="../../../assets/images/ap.webp" alt="">
      <p><b>Fungsi:</b> Menghubungkan perangkat nirkabel seperti laptop, smartphone, dan tablet ke jaringan berkabel (LAN).</p>
      <p><b>Penerapan:</b> Access Point sering digunakan di gedung perkantoran, sekolah, atau kampus untuk memperluas jangkauan sinyal Wi-Fi.</p>
      <h4>5. Kabel Jaringan</h4>
      <p>
        <b>Kabel Jaringan</b> adalah media fisik yang digunakan untuk mentransmisikan data antar perangkat dalam jaringan.
      </p>
      <p><b>Fungsi:</b> Menyediakan jalur komunikasi antar perangkat agar data dapat ditransfer secara cepat dan stabil.</p>
      <p><b>Jenis Utama:</b></p>
      <ul>
        <li><b>Twisted Pair (UTP/STP):</b> Kabel tembaga yang paling umum digunakan dalam jaringan LAN.</li>
        <li><b>Fiber Optic:</b> Menggunakan sinyal cahaya untuk mengirimkan data dengan kecepatan tinggi dan jarak yang lebih jauh. Umumnya digunakan pada backbone dan WAN.</li>
      </ul>
      <h4>6. Konektor</h4>
      <p>
        <b>Konektor</b> adalah antarmuka fisik yang digunakan untuk menghubungkan kabel ke perangkat keras jaringan seperti switch atau router.
      </p>
      <p><b>Fungsi:</b> Menjamin koneksi listrik atau optik yang aman antara kabel dan port perangkat.</p>
      <p><b>Jenis Utama:</b></p>
      <ul>
        <li><b>RJ-45:</b> Konektor standar untuk kabel Twisted Pair (UTP/STP) yang digunakan pada port Ethernet.</li>
        <li><b>SC / LC / ST:</b> Jenis konektor yang digunakan pada kabel Fiber Optic.</li>
      </ul>
      <hr>
        <h3>📡 Media Transmisi</h3>
      <p>
        <b>Media Transmisi</b> adalah saluran fisik atau nirkabel yang digunakan untuk membawa informasi (data) 
        dari satu perangkat jaringan ke perangkat lainnya. Media ini berperan penting dalam menentukan kecepatan, 
        keandalan, serta jangkauan transmisi data.
      </p>
      <h4>🔌 1. Kabel UTP (Unshielded Twisted Pair)</h4>
      <p>
        <b>Kabel UTP</b> adalah jenis media transmisi berkabel yang paling umum digunakan dalam jaringan 
        <i>Local Area Network (LAN)</i>.
      </p>
      <img src="../../../assets/images/utp.webp" alt="">
      <p><b>Deskripsi:</b> Terdiri dari empat pasang kawat tembaga terisolasi yang dipilin (twisted) untuk 
      mengurangi gangguan elektromagnetik (<i>crosstalk</i>).</p>
      <p><b>Konektor:</b> Menggunakan konektor standar RJ-45.</p>
      <p><b>Karakteristik Utama:</b></p>
      <ul>
        <li><b>Kecepatan:</b> Hingga 1 Gbps (Gigabit Ethernet) dan 10 Gbps untuk kategori tinggi seperti Cat 6a atau Cat 7.</li>
        <li><b>Jarak:</b> Efektif hingga 100 meter; setelah itu sinyal melemah (<i>attenuation</i>).</li>
        <li><b>Biaya:</b> Relatif murah dan mudah dipasang.</li>
        <li><b>Kategori:</b> Cat 5e, Cat 6, Cat 6a — semakin tinggi kategorinya, semakin baik kecepatan dan perlindungan terhadap noise.</li>
      </ul>
      <h4>💡 2. Fiber Optic (Serat Optik)</h4>
      <p>
        <b>Fiber Optic</b> adalah media transmisi canggih yang menggunakan <i>cahaya</i> untuk membawa data, 
        bukan sinyal listrik.
      </p>
      <img src="../../../assets/images/fo.jpg" alt="">
      <p><b>Deskripsi:</b> Terdiri dari inti kaca atau plastik tipis (<i>core</i>) yang dikelilingi oleh lapisan pemantul (<i>cladding</i>). 
      Data dikirim dalam bentuk pulsa cahaya.</p>
      <p><b>Karakteristik Utama:</b></p>
      <ul>
        <li><b>Kecepatan:</b> Dapat mencapai ratusan Gbps hingga Tbps.</li>
        <li><b>Jarak:</b> Mampu mentransmisikan data hingga puluhan kilometer tanpa penguat sinyal.</li>
        <li><b>Kekebalan Noise:</b> Tidak terpengaruh interferensi elektromagnetik karena menggunakan sinyal cahaya.</li>
      </ul>
      <p><b>Jenis Utama:</b></p>
      <ul>
        <li><b>Single-Mode:</b> Inti sangat tipis, menggunakan laser untuk transmisi jarak jauh.</li>
        <li><b>Multi-Mode:</b> Inti lebih besar, menggunakan LED untuk transmisi jarak pendek.</li>
      </ul>
      <p><b>Penerapan:</b> Umumnya digunakan untuk backbone jaringan, koneksi antar gedung, dan jaringan penyedia layanan internet (ISP).</p>
      <h4>📶 3. Wireless (Nirkabel)</h4>
      <p>
        <b>Wireless</b> adalah media transmisi tanpa kabel yang menggunakan gelombang elektromagnetik 
        untuk membawa data melalui udara.
      </p>
      <p><b>Fungsi:</b> Menyediakan konektivitas dan mobilitas, memungkinkan perangkat bergerak tetap terhubung ke jaringan.</p>
      <p><b>Karakteristik Utama:</b></p>
      <ul>
        <li><b>Media:</b> Menggunakan gelombang radio, gelombang mikro, atau inframerah.</li>
        <li><b>Mobilitas:</b> Sangat tinggi, memungkinkan koneksi dari mana saja dalam jangkauan sinyal.</li>
        <li><b>Jangkauan:</b> Bergantung pada kekuatan sinyal, standar teknologi (Wi-Fi), dan hambatan fisik seperti dinding.</li>
        <li><b>Keamanan:</b> Lebih rentan terhadap penyadapan sehingga memerlukan enkripsi kuat seperti WPA3.</li>
      </ul>
      <p><b>Teknologi Umum:</b></p>
      <ul>
        <li><b>Wi-Fi (Wireless Fidelity):</b> Standar paling umum untuk jaringan lokal nirkabel (WLAN).</li>
        <li><b>Bluetooth:</b> Digunakan untuk koneksi jarak pendek (<i>Personal Area Network</i>).</li>
        <li><b>Seluler (4G/5G):</b> Digunakan untuk jaringan nirkabel berskala luas (WAN).</li>
      </ul>
      <div id="quiz2" class="quiz-section">
          <h3>Mini Quiz - Section 2</h3>
          <button onclick="mulaiQuiz(2)">Mulai Quiz</button>
          <div class="quiz-container"></div>
          <div class="result-container"></div>
      </div>
    </div>
    <div id="materi3" class="materi">
      <h2>3. Konfigurasi Jaringan Dasar</h2>

      <h3>📍 IP Address (Internet Protocol Address)</h3>
      <p>
        IP Address adalah alamat numerik unik yang diberikan kepada setiap perangkat (seperti komputer, router, atau server) 
        yang terhubung ke jaringan komputer yang menggunakan protokol Internet. 
        Fungsi utamanya adalah untuk mengidentifikasi dan menentukan lokasi perangkat dalam sebuah jaringan, 
        sehingga data dapat dikirimkan ke tujuan yang tepat.
      </p>

      <h3>Struktur IP Address</h3>
      <p>
        Saat ini, ada dua versi utama dari IP Address:
      </p>

      <h4>1. IPv4 (Internet Protocol version 4)</h4>
      <p><b>Format:</b> Terdiri dari 32 bit dan ditulis sebagai empat angka desimal, dipisahkan oleh titik (disebut octet), misalnya: <code>192.168.1.10</code>.</p>
      <p><b>Jangkauan:</b> Setiap octet dapat bernilai dari 0 hingga 255.</p>
      <p><b>Fungsi:</b> Alamat IPv4 dibagi menjadi dua bagian penting:</p>
      <ul>
        <li><b>Network ID (ID Jaringan):</b> Bagian dari alamat yang mengidentifikasi jaringan tempat perangkat berada.</li>
        <li><b>Host ID (ID Host):</b> Bagian dari alamat yang mengidentifikasi perangkat tertentu di dalam jaringan tersebut.</li>
      </ul>
      <h4>2. IPv6 (Internet Protocol version 6)</h4>
      <p>
        <b>Format:</b> Terdiri dari 128 bit dan ditulis dalam bentuk heksadesimal, dipisahkan oleh titik dua. 
        IPv6 dibuat karena ketersediaan alamat IPv4 hampir habis.
      </p>
      <h3>🎭 Subnet Mask</h3>
      <p>
        Subnet Mask adalah alamat 32-bit yang digunakan untuk memisahkan IP Address menjadi dua bagian tadi: 
        <b>Network ID</b> dan <b>Host ID</b>. 
        Ini penting bagi router untuk menentukan apakah paket data yang masuk ditujukan untuk jaringan lokal 
        atau harus diteruskan ke jaringan lain.
      </p>
      <h4>Cara Kerja Subnet Mask</h4>
      <p>
        Subnet Mask digunakan bersamaan dengan IP Address melalui operasi <i>AND logis</i> 
        untuk mengungkapkan bagian Network ID.
      </p>
      <p>
        Subnet Mask standar ditulis dalam serangkaian angka <b>255</b> dan <b>0</b>.
      </p>
      <ul>
        <li><b>Angka 255</b> dalam Subnet Mask menandakan bagian tersebut adalah <b>Network ID</b>.</li>
        <li><b>Angka 0</b> dalam Subnet Mask menandakan bagian tersebut adalah <b>Host ID</b> 
            (alamat yang dapat dialokasikan ke perangkat).</li>
      </ul>
      <hr>
      <h3>⚙️ Konfigurasi IP Statis & Dinamis</h3>
      <!-- IP STATIS -->
      <h4>1. IP Statis (Static IP Address)</h4>
      <p>
        <b>IP Statis</b> adalah alamat IP yang ditetapkan secara manual oleh administrator jaringan pada perangkat. 
        Alamat ini bersifat permanen dan tidak akan berubah, kecuali diubah lagi secara manual.
      </p>

      <b>Karakteristik Utama:</b>
      <ul>
        <li><b>Penetapan:</b> Dilakukan secara manual (menggunakan keyboard dan mouse) pada pengaturan jaringan perangkat.</li>
        <li><b>Permanensi:</b> Alamat IP, Subnet Mask, Gateway, dan DNS Server selalu sama dan tidak akan berubah setiap kali perangkat terhubung ke jaringan.</li>
        <li><b>Contoh:</b> Anda memasukkan <code>192.168.1.10</code>, Subnet Mask <code>255.255.255.0</code>, dan Gateway <code>192.168.1.1</code> secara manual.</li>
      </ul>

      <b>Kapan Digunakan?</b>
      <p>IP Statis ideal untuk perangkat yang memerlukan alamat yang konsisten agar mudah ditemukan oleh perangkat lain dalam jaringan.</p>
      <ul>
        <li><b>Server:</b> Server Web, Server Email, atau Server File.</li>
        <li><b>Perangkat Jaringan:</b> Printer Jaringan, Router, atau Access Point.</li>
        <li><b>Keamanan:</b> Untuk membatasi akses ke sumber daya tertentu hanya dari alamat IP yang sudah dikenal.</li>
      </ul>
      <!-- IP DINAMIS -->
      <h4>2. IP Dinamis (Dynamic IP Address)</h4>
      <p>
        <b>IP Dinamis</b> adalah alamat IP yang ditetapkan secara otomatis oleh sebuah server ketika perangkat terhubung ke jaringan. 
        Proses penetapan otomatis ini diatur oleh protokol 
        <b>DHCP (Dynamic Host Configuration Protocol)</b>.
      </p>

      <b>Karakteristik Utama:</b>
      <ul>
        <li><b>Penetapan:</b> Dilakukan secara otomatis oleh DHCP Server (biasanya router rumah Anda bertindak sebagai DHCP Server).</li>
        <li><b>Sewa (Lease):</b> Alamat IP hanya dipinjamkan kepada perangkat untuk jangka waktu tertentu (masa sewa). 
            Setelah masa sewa habis, perangkat harus meminta IP baru atau memperbarui sewa IP yang sama.</li>
        <li><b>Contoh:</b> Perangkat hanya diatur ke opsi <i>"Dapatkan Alamat IP Secara Otomatis"</i> 
            (<i>Obtain an IP address automatically</i>).</li>
      </ul>
      <b>Cara Kerja (Protokol DHCP):</b>
      <ol>
        <li><b>Discovery:</b> Perangkat (client) meminta alamat IP.</li>
        <li><b>Offer:</b> DHCP Server menawarkan alamat IP yang tersedia.</li>
        <li><b>Request:</b> Client meminta IP yang ditawarkan.</li>
        <li><b>Acknowledge:</b> DHCP Server secara resmi memberikan (lease) alamat IP kepada client.</li>
      </ol>

      <b>Kapan Digunakan?</b>
      <p>
        IP Dinamis ideal untuk sebagian besar perangkat pengguna akhir yang sering berpindah jaringan 
        atau tidak memerlukan alamat yang tetap.
      </p>
      <ul>
        <li><b>Laptop dan Komputer Desktop:</b> Di lingkungan kantor atau rumah.</li>
        <li><b>Smartphone dan Tablet:</b> Perangkat yang sering terhubung dan terputus dari Wi-Fi.</li>
        <li><b>Jaringan Besar:</b> Untuk mengelola ratusan atau ribuan perangkat dengan mudah.</li>
      </ul>
      <hr>
      <h3>📘 Cara Menghitung Subnet</h3>
      <b>🔢 Langkah 1: Tentukan Prefix (Notasi CIDR)</b>
      <p>
        Langkah pertama adalah menentukan alamat IP dan notasi prefix CIDR yang ingin Anda subnetting.  
        Notasi CIDR (misalnya, /24, /26) menunjukkan jumlah bit yang didedikasikan untuk Network ID.
      </p>
      <p><b>Contoh Soal:</b><br>
        Anda memiliki alamat jaringan dasar: <code>192.168.1.0/24</code><br>
        Alamat Jaringan: 192.168.1.0<br>
        Prefix Awal: /24 (artinya 24 bit pertama adalah Network ID, dan 8 bit terakhir adalah Host ID).<br>
        <b>Target:</b> Anda ingin membagi jaringan ini menjadi subnet yang lebih kecil, misalnya dengan menggunakan prefix /26.
      </p>
      <b>📐 Langkah 2: Hitung Subnet Mask Baru</b>
      <p>
        Dengan prefix target <code>/26</code>, Anda dapat menghitung Subnet Mask yang baru.
      </p>
      <p>
        Jumlah bit yang disetel ke 1 (untuk Network ID) adalah 26.<br>
        Subnet Mask selalu terdiri dari 32 bit:
      </p>
      <p>Subnet Mask Baru = 11111111.11111111.11111111.11000000</p>
      <p>
        Nilai Desimalnya: <code>255.255.255.192</code><br>
        Karena:
        <br>11111111 = 255
        <br>11000000 = 192 (hasil dari 2⁷ + 2⁶ = 128 + 64 = 192)
      </p>
      <p>
        Jadi, Subnet Mask baru untuk <b>/26</b> adalah <b>255.255.255.192</b>.
      </p>
      <b>🧮 Langkah 3: Hitung Jumlah Subnet dan Jumlah Host</b>
      <p>
        Untuk mengetahui potensi subnetting Anda, hitung dua nilai utama:
      </p>
      <p><b>A. Jumlah Subnet</b><br>
        Hitung berapa banyak subnet baru yang dapat Anda buat dengan bit tambahan yang Anda ambil.
      </p>
      <p>
        Bit Tambahan yang Dipinjam (Borrowed Bits): Perbedaan antara prefix baru (/26) dan prefix lama (/24) adalah 
        <code>26 - 24 = 2</code> bit.
      </p>
      <p>
        Rumus: <code>2^(jumlah bit yang dipinjam)</code><br>
        Perhitungan: <code>2^2 = 4</code><br>
        Anda akan mendapatkan <b>4 subnet baru</b>.
      </p>
      <p><b>B. Jumlah Host per Subnet</b><br>
        Hitung berapa banyak alamat Host unik yang bisa dialokasikan di setiap subnet.
      </p>
      <p>
        Bit Host yang Tersisa: Sisa bit setelah prefix baru = <code>32 - 26 = 6</code> bit.
      </p>
      <p>
        Rumus: <code>2^(jumlah bit Host) - 2</code>  
        (Dikurangi 2 karena satu alamat digunakan untuk Network Address dan satu lagi untuk Broadcast Address.)
      </p>
      <p>
        Perhitungan: <code>2^6 - 2 = 64 - 2 = 62</code><br>
        Setiap subnet dapat menampung maksimum <b>62 host</b> (perangkat).
      </p>
      <b>📈 Langkah 4: Hitung Alamat Subnet dan Rentang Host</b>
      <p>
        Langkah terakhir adalah mendaftarkan semua subnet baru, menentukan Network Address dan Broadcast Address untuk setiap subnet.
      </p>
      <p>
        <b>Blok Size (Block Size)/Increment:</b> Nilai yang digunakan untuk melompat dari satu Network Address ke Network Address berikutnya.  
        Ini dihitung dari nilai desimal Subnet Mask terakhir:
      </p>
      <p>
        <code>256 - 192 = 64</code><br>
        Blok Size adalah <b>64</b>.
      </p>
      <hr>
      <h3>🖧 Test Koneksi dengan Perintah ping</h3>
      <h4>📡 Pengertian & Fungsi Perintah ping</h4>
      <p>
        Perintah <b>ping</b> (Packet Internet Groper) adalah alat diagnostik jaringan yang digunakan untuk:
      </p>
      <ul>
        <li><b>Menguji Konektivitas:</b> Memastikan apakah sebuah host (misalnya komputer atau server) yang dituju dapat dijangkau dari perangkat Anda melalui jaringan.</li>
        <li><b>Mengukur Waktu Tempuh (Latency):</b> Mengukur waktu yang dibutuhkan paket data untuk dikirim ke host tujuan dan kembali (<i>Round Trip Time</i> - RTT). Waktu ini sering disebut <i>latency</i> dan diukur dalam milidetik (ms).</li>
      </ul>

      <h4>Cara Kerja ping</h4>
      <p><b>ping</b> bekerja menggunakan protokol <b>ICMP</b> (Internet Control Message Protocol).</p>
      <ol>
        <li><b>Pengiriman:</b> Komputer Anda mengirimkan paket data kecil yang disebut <i>ICMP Echo Request</i> ke alamat IP atau nama host tujuan.</li>
        <li><b>Penerimaan:</b> Jika host tujuan aktif dan dapat dijangkau, ia akan merespons dengan mengirimkan paket <i>ICMP Echo Reply</i> kembali ke komputer Anda.</li>
        <li><b>Hasil:</b> Komputer Anda mengukur waktu yang dibutuhkan untuk menerima <i>Echo Reply</i> tersebut dan menampilkan hasilnya.</li>
      </ol>

      <h4>💻 Cara Menggunakan Perintah ping</h4>
      <p>Perintah ini dieksekusi melalui <b>Command Prompt (Windows)</b> atau <b>Terminal (Linux/macOS)</b>.</p>

      <h5>Langkah-Langkah:</h5>
      <ol>
        <li><b>Buka Terminal/CMD:</b><br>
          Windows: Tekan <code>Win + R</code>, ketik <code>cmd</code>, lalu tekan Enter.<br>
          Linux/macOS: Buka aplikasi Terminal.</li>
        <li><b>Masukkan Perintah:</b> Ketik <code>ping</code> diikuti oleh alamat IP atau nama domain tujuan.</li>
      </ol>

      <h5>Sintaks Dasar:</h5>
      <pre><code>ping [alamat IP atau nama host]</code></pre>

      <h5>Contoh Penggunaan:</h5>
      <ol>
        <li><b>Menguji Koneksi ke Router Lokal (Gateway)</b><br>
        Ini penting untuk memastikan koneksi Anda ke jaringan lokal berfungsi.<br>
        <code>ping 192.168.1.1</code></li>
        <li><b>Menguji Koneksi ke Website</b><br>
        Ini menguji koneksi Anda ke Internet dan kemampuan router Anda untuk menerjemahkan nama domain (DNS Resolution).<br>
        <code>ping google.com</code></li>
      </ol>

      <div id="quiz3" class="quiz-section">
          <h3>Mini Quiz - Section 3</h3>
          <button onclick="mulaiQuiz(3)">Mulai Quiz</button>
          <div class="quiz-container"></div>
          <div class="result-container"></div>
      </div>
    </div>
    <div id="materi4" class="materi">
      <h2>4. Sistem Operasi Jaringan Dasar</h2>
      <h3>💻 Sistem Operasi Client (OS Desktop)</h3>
      <p>
        Sistem Operasi Client dirancang khusus untuk digunakan pada perangkat komputasi pribadi seperti PC Desktop, laptop, dan perangkat seluler. 
        Tujuan utamanya adalah untuk memberikan pengalaman yang lancar dan intuitif bagi satu pengguna tunggal dalam melakukan tugas-tugas sehari-hari.
      </p>
      <h4>Fokus Desain</h4>
      <p>
        Fokus utama OS Client adalah Antarmuka Grafis (GUI) yang ramah pengguna, mudah dinavigasi, dan responsif. 
        OS ini dioptimalkan untuk menjalankan aplikasi pengguna akhir (<i>end-user applications</i>) seperti browser web, word processor, aplikasi multimedia, dan game.
      </p>
      <h4>Karakteristik Kinerja</h4>
      <p>
        Meskipun dapat mendukung beberapa koneksi jaringan, OS Client tidak dirancang untuk menangani ratusan permintaan layanan secara bersamaan. 
        Kinerjanya dioptimalkan untuk kecepatan respons bagi pengguna yang berinteraksi langsung dengan desktop atau layar sentuh. 
        Jumlah koneksi inbound (layanan yang datang dari luar) sangat dibatasi, dan fitur-fitur jaringan tingkat lanjut seringkali dinonaktifkan secara default. 
        Contoh paling umum dari OS Client adalah <b>Microsoft Windows (10/11)</b>, <b>macOS</b>, dan <b>Linux Desktop</b> (seperti Ubuntu).
      </p>
      <h3>🖥️ Sistem Operasi Server</h3>
      <p>
        Sistem Operasi Server dirancang untuk berjalan pada server berkinerja tinggi. 
        Tujuannya adalah untuk menyediakan layanan dan sumber daya jaringan kepada banyak client secara simultan dan berkelanjutan 
        (operasi 24 jam sehari, 7 hari seminggu).
      </p>
      <h4>Fokus Desain</h4>
      <p>
        Fokus utama OS Server adalah <b>Stabilitas</b>, <b>Keandalan (Uptime)</b>, dan <b>Keamanan Jaringan</b>. 
        OS Server biasanya memiliki antarmuka grafis yang minimalis atau bahkan hanya berbasis <b>CLI (Command Line Interface)</b>. 
        Ini dilakukan untuk mengurangi overhead dan membebaskan sumber daya (CPU dan RAM) agar sepenuhnya didedikasikan untuk menjalankan layanan penting, 
        seperti <i>Web Server, Database Server, DHCP/DNS,</i> atau <i>Virtualisasi</i>.
      </p>
      <h4>Karakteristik Kinerja</h4>
      <p>
        OS Server memiliki kemampuan manajemen memori dan multitasking yang jauh lebih unggul. 
        Mereka dioptimalkan untuk memproses volume lalu lintas dan permintaan jaringan yang tinggi dari ribuan client secara efisien. 
        OS ini juga menyediakan alat keamanan tingkat lanjut untuk mengelola otentikasi pengguna, hak akses (<i>permissions</i>), 
        dan menyediakan mekanisme redundansi (cadangan) agar sistem tidak mudah down. 
        Contoh dari OS Server adalah <b>Microsoft Windows Server</b> dan berbagai distribusi <b>Linux Server</b> 
        (seperti Red Hat atau Debian).
      </p>
      <h4>Inti Perbedaan</h4>
      <ul>
        <li><b>OS Client</b> adalah untuk interaksi dan pengalaman pengguna tunggal.</li>
        <li><b>OS Server</b> adalah untuk pelayanan dan manajemen sumber daya jaringan secara massal dan tanpa henti.</li>
      </ul>
      <hr>
      <div id="quiz4" class="quiz-section">
          <h3>Mini Quiz - Section 4</h3>
          <button onclick="mulaiQuiz(4)">Mulai Quiz</button>
          <div class="quiz-container"></div>
          <div class="result-container"></div>
      </div>
    </div>
    <div id="materi5" class="materi">
      <h2>5. Keselamatan dan Kesehatan Kerja</h2>
      <h3>🧑‍💻 Aturan Kerja di Laboratorium TKJ</h3>

      <h4>I. Aturan Umum dan Ketertiban</h4>
      <b>Kehadiran dan Izin:</b>
      <ul>
        <li>Wajib hadir tepat waktu sesuai jadwal yang ditentukan.</li>
        <li>Tidak diperbolehkan masuk atau menggunakan lab tanpa izin dari guru atau teknisi yang bertugas.</li>
      </ul>
      <b>Makanan dan Minuman:</b>
      <ul>
        <li>Dilarang keras membawa makanan dan minuman ke dalam area lab. Cairan dapat merusak komponen elektronik dan keyboard.</li>
      </ul>
      <b>Kebersihan dan Kerapian:</b>
      <ul>
        <li>Wajib menjaga kebersihan meja, kursi, dan lantai lab.</li>
        <li>Setelah selesai, rapikan kembali kursi, keyboard, dan perangkat lain ke posisi semula.</li>
      </ul>
      <b>Penggunaan Ponsel:</b>
      <ul>
        <li>Gunakan ponsel dengan bijak. Hindari penggunaan ponsel untuk kegiatan yang tidak berhubungan dengan materi pelajaran saat jam praktikum.</li>
      </ul>
      <b>Akses Internet:</b>
      <ul>
        <li>Gunakan koneksi internet hanya untuk keperluan praktikum dan pembelajaran yang relevan. Dilarang mengakses konten terlarang atau mengunduh file ilegal.</li>
      </ul>
      <h4>II. Aturan Keselamatan Peralatan (Hardware)</h4>
      <b>Perlakuan Hardware:</b>
      <ul>
        <li>Jangan menyentuh, membongkar, atau memindahkan perangkat keras (hardware) seperti CPU, RAM, atau kabel internal tanpa instruksi atau pengawasan guru.</li>
      </ul>
      <b>Kabel dan Koneksi:</b>
      <ul>
        <li>Pastikan semua kabel (listrik, jaringan, monitor) terpasang dengan benar dan tidak longgar. Tarik atau cabut kabel hanya pada bagian konektornya, bukan pada kabelnya.</li>
        <li>Hindari menjerat atau melilitkan kabel pada kaki kursi atau meja.</li>
      </ul>
      <b>Matikan Komputer:</b>
      <ul>
        <li>Lakukan prosedur Shutdown yang benar pada sistem operasi sebelum mematikan aliran listrik (melalui tombol power atau steker). Dilarang mematikan komputer dengan mencabut kabel secara langsung.</li>
      </ul>
      <b>Pelaporan Kerusakan:</b>
      <ul>
        <li>Segera laporkan kepada guru atau teknisi jika menemukan ada perangkat yang rusak, mengeluarkan asap, atau berbau menyengat.</li>
      </ul>
      <h4>III. Aturan Keselamatan Sistem (Software)</h4>
      <b>Instalasi Program:</b>
      <ul>
        <li>Dilarang menginstal, mengubah, menghapus, atau memodifikasi perangkat lunak (software) atau pengaturan sistem operasi tanpa izin.</li>
      </ul>
      <b>USB dan Media Eksternal:</b>
      <ul>
        <li>Berhati-hatilah saat menggunakan USB flash drive atau media eksternal lainnya. Pindai terlebih dahulu menggunakan antivirus untuk menghindari penyebaran virus atau malware.</li>
      </ul>
      <b>Akses Sistem:</b>
      <ul>
        <li>Dilarang mencoba mengakses berkas atau folder milik pengguna lain atau berkas sistem tanpa otorisasi.</li>
        <li>Log Out atau kunci sesi komputer Anda saat meninggalkan lab, meskipun hanya sebentar.</li>
      </ul>
      <h4>IV. Aturan Khusus Praktikum Jaringan</h4>
      <b>Perangkat Jaringan:</b>
      <ul>
        <li>Berhati-hatilah saat menangani perangkat aktif jaringan seperti Switch, Router, dan Access Point. Letakkan di tempat yang aman dan stabil.</li>
      </ul>
      <b>Konfigurasi Jaringan:</b>
      <ul>
        <li>Dilarang mengubah konfigurasi IP Address atau pengaturan jaringan lainnya di luar dari tugas praktikum yang diberikan.</li>
      </ul>
      <b>Keselamatan Penggunaan Listrik:</b>
      <ul>
        <li>Perhatikan penggunaan kabel power dan stop kontak. Hindari pembebanan berlebih (overload) pada satu stop kontak.</li>
      </ul>
      <p>
        Dengan mengikuti aturan-aturan ini, lingkungan belajar di lab TKJ akan menjadi aman, nyaman, dan semua peralatan akan terjaga dengan baik.
      </p>
      <hr>
      <h3>🧰 Cara Menggunakan Alat Kerja</h3>
      <h4>1. Multimeter (Multitester)</h4>
      <p>
        Multimeter adalah alat ukur elektronik serbaguna yang digunakan untuk mengukur berbagai besaran listrik, 
        paling umum adalah Tegangan (Volt), Arus (Ampere), dan Resistansi (Ohm).
      </p>
      <img src="../../../assets/images/multimeter.webp" alt="">
      <b>A. Mengukur Tegangan DC (Direct Current, seperti Baterai)</b>
      <ul>
        <li><b>Pilih Mode:</b> Putar saklar selektor ke mode DCV (DC Voltage).</li>
        <li><b>Pilih Skala:</b> Pilih skala yang lebih tinggi dari perkiraan tegangan yang akan diukur 
        (misalnya, jika mengukur baterai 9V, pilih skala 12V atau 20V jika menggunakan Multimeter Digital). 
        Jika tidak yakin, selalu mulai dari skala tertinggi untuk menghindari kerusakan alat.</li>
        <li><b>Hubungkan Probe:</b> Hubungkan probe Merah ke terminal positif (+) dan probe Hitam ke terminal negatif (−) sumber tegangan. 
        Polaritas tidak boleh terbalik pada pengukuran DC.</li>
        <li><b>Baca Hasil:</b> Baca nilai tegangan yang muncul di layar display.</li>
      </ul>
      <b>B. Mengukur Resistansi (Ohm / Ω)</b>
      <ul>
        <li><b>Pilih Mode:</b> Putar saklar selektor ke mode Ohm (Ω) atau Resistance.</li>
        <li><b>Siapkan Komponen:</b> Pastikan komponen yang diukur tidak terhubung dengan sumber tegangan (listrik mati).</li>
        <li><b>Hubungkan Probe:</b> Hubungkan kedua probe (Merah dan Hitam) ke kedua ujung komponen yang akan diukur (misalnya, Resistor). 
        Pengukuran resistansi tidak memiliki polaritas, jadi probe boleh terbalik.</li>
        <li><b>Baca Hasil:</b> Baca nilai resistansi. Multimeter juga sering digunakan untuk menguji Kontinuitas 
        (kabel putus atau tidak) di mode ini, di mana suara beeper menandakan sambungan utuh.</li>
      </ul>
      <h4>2. LAN Tester (Pengecek Kabel Jaringan)</h4>
      <p>
        LAN Tester adalah alat penting yang digunakan untuk memeriksa dan memverifikasi konektivitas dan susunan kabel jaringan UTP/STP, 
        terutama setelah dipasang konektor RJ-45.
      </p>
      <img src="../../../assets/images/lantester.webp" alt="">
      <b>Fungsi Utama</b>
      <ul>
        <li><b>Mendeteksi Kerusakan:</b> Mengidentifikasi masalah fisik pada kabel, seperti kabel putus (open), korsleting (short), atau kabel terbalik (crossed).</li>
        <li><b>Memverifikasi Susunan:</b> Memastikan urutan kabel (pin 1 hingga pin 8) yang telah di-crimping sesuai dengan standar yang benar 
        (Straight-Through atau Crossover).</li>
      </ul>
      <b>Cara Penggunaan</b>
      <ul>
        <li><b>Siapkan Alat:</b> Pastikan kabel UTP/STP sudah terpasang konektor RJ-45 di kedua ujungnya.</li>
        <li><b>Hubungkan:</b> Hubungkan satu ujung kabel ke unit utama (Main Unit) LAN Tester, dan ujung kabel lainnya ke unit jarak jauh (Remote Unit).</li>
        <li><b>Nyalakan:</b> Nyalakan LAN Tester. Alat akan memulai siklus pengujian.</li>
        <li><b>Baca Indikator LED:</b> Amati lampu indikator LED yang biasanya bernomor 1 hingga 8:</li>
        <ul>
          <li><b>Normal:</b> Jika kabel di-crimping dengan benar (misalnya Straight-Through), semua lampu LED pada Main Unit dan Remote Unit 
          akan menyala secara berurutan dari 1 hingga 8.</li>
          <li><b>Kerusakan:</b> Jika ada kesalahan (misalnya kabel putus), lampu pada nomor pin yang rusak akan tidak menyala atau menyala dengan urutan yang salah.</li>
        </ul>
      </ul>
      <h4>3. Crimping Tool (Tang Crimping)</h4>
      <p>
        Crimping Tool adalah alat yang digunakan untuk menjepit konektor RJ-45 atau RJ-11 ke ujung kabel jaringan (UTP/STP) agar koneksi pin terbentuk secara permanen.
      </p>
      <img src="../../../assets/images/crimping.webp" alt="">
      <b>Langkah-Langkah Crimping Kabel UTP ke RJ-45</b>
      <ul>
        <li><b>Kupas Kulit Kabel:</b> Gunakan pisau yang ada pada Crimping Tool untuk mengupas kulit luar kabel UTP sepanjang sekitar 1,5 hingga 2 cm.</li>
        <li><b>Urai dan Susun:</b> Uraikan delapan kawat kecil yang dipilin di dalamnya. Susun kawat-kawat tersebut sesuai dengan standar warna yang dibutuhkan 
        (misalnya, Straight-Through atau Crossover).</li>
        <li><b>Ratakan Ujung:</b> Luruskan dan ratakan ujung delapan kawat tersebut dengan memotongnya menggunakan pemotong agar semua ujung rata.</li>
        <li><b>Masukkan Konektor:</b> Masukkan delapan kawat yang sudah tersusun rapi ke dalam konektor RJ-45. Pastikan ujung kawat menyentuh bagian ujung konektor 
        dan pembungkus kabel terpegang erat di dalam konektor.</li>
        <li><b>Jepit (Crimp):</b> Masukkan konektor RJ-45 yang sudah terisi kabel ke dalam slot yang sesuai pada Crimping Tool. Tekan dengan kuat hingga berbunyi "klik."</li>
        <li><b>Uji:</b> Gunakan LAN Tester untuk memverifikasi bahwa proses crimping berhasil.</li>
      </ul>
      <h4>4. Cleaver (Fiber Cleaver)</h4>
      <p>
        Cleaver, atau Pemotong Serat Optik, adalah alat presisi yang digunakan untuk memotong ujung helai serat optik agar siap untuk disambungkan. 
        Ini adalah langkah pertama yang paling penting sebelum splicing.
      </p>
      <img src="../../../assets/images/cleaver.webp" alt="">
      <b>Fungsi Utama</b>
      <p>
        Fungsi Cleaver bukan hanya memotong, melainkan untuk menciptakan permukaan ujung serat optik yang sangat rata (flat) dan tegak lurus (perpendicular) sempurna 
        terhadap sumbu serat. Kualitas potongan ini sangat menentukan seberapa baik sambungan yang akan dihasilkan oleh Fusion Splicer.
      </p>
      <b>Cara Kerja</b>
      <p>
        Cleaver menggunakan pisau berlian atau karbida yang sangat keras. Pisau ini hanya menggores permukaan serat optik. 
        Goresan ini kemudian diimbangi dengan tekanan mekanis atau tarikan sehingga serat terbelah (cleave) dengan permukaan yang mulus dan bebas retakan.
      </p>
      <p><b>Penting:</b> Potongan yang buruk akan menyebabkan kehilangan sinyal (attenuation) yang tinggi pada sambungan, 
      sehingga mengurangi kualitas transmisi data.</p>
      <h4>5. Fusion Splicer (Alat Penyambung Fusi)</h4>
      <p>
        Fusion Splicer adalah perangkat elektomekanik berteknologi tinggi yang digunakan untuk menyambung dua ujung serat optik secara permanen 
        dengan cara meleburkan (fusi) kedua ujung tersebut menggunakan busur listrik.
      </p>
      <img src="../../../assets/images/fusion.webp" alt="">
      <b>Fungsi Utama</b>
      <p>
        Tujuan dari Fusion Splicer adalah untuk menciptakan sambungan yang sehalus mungkin antara dua helai serat optik agar cahaya (sinyal data) 
        dapat melintas dengan hambatan minimal.
      </p>
      <b>Cara Kerja</b>
      <ul>
        <li><b>Persiapan:</b> Kedua ujung serat yang sudah di-cleave ditempatkan dan disejajarkan secara presisi di dalam splicer.</li>
        <li><b>Penyelarasan:</b> Splicer menggunakan kamera dan motor mikro untuk menyelaraskan inti (core) dari kedua serat secara otomatis 
        (proses yang dikenal sebagai Core Alignment).</li>
        <li><b>Fusi (Peleburan):</b> Setelah sejajar, perangkat akan mengeluarkan busur listrik (electric arc) singkat yang sangat panas untuk 
        melelehkan dan menggabungkan kedua ujung kaca menjadi satu helai tunggal.</li>
        <li><b>Pengujian:</b> Setelah fusi, Splicer akan memberikan hasil estimasi kerugian sambungan (splice loss) yang diukur dalam dB (Decibel). 
        Sambungan yang baik memiliki kerugian sangat rendah (misalnya, 0.02 dB).</li>
        <li><b>Perlindungan:</b> Sambungan yang telah dilebur kemudian dilindungi menggunakan selongsong pelindung (splice protector sleeve) 
        yang dipanaskan di dalam Splicer agar mengencang dan melindungi area sambungan dari kelembaban dan kerusakan fisik.</li>
      </ul>
      <hr>
      <h3>🛡️ Prinsip Keamanan dan Kerapian Kabel</h3>
      <h4>I. Pemilihan dan Perencanaan</h4>
      <b>Gunakan Kabel yang Tepat:</b>
      <ul>
        <li>Selalu gunakan kabel dengan panjang yang sesuai kebutuhan. Kabel yang terlalu panjang akan menyebabkan kekacauan, sementara kabel yang terlalu pendek akan tegang dan cepat rusak.</li>
      </ul>
      <b>Identifikasi:</b>
      <ul>
        <li>Beri label (labeling) pada kedua ujung kabel (di perangkat dan di switch/stop kontak). Ini krusial untuk pemeliharaan dan pemecahan masalah (troubleshooting).</li>
      </ul>
      <b>Pemisahan Kabel:</b>
      <ul>
        <li>Lakukan pemisahan jalur antara kabel data (misalnya kabel UTP, serat optik) dan kabel listrik (power). Hal ini dilakukan untuk mencegah interferensi elektromagnetik (EMI) yang dapat menurunkan kualitas sinyal data.</li>
      </ul>
      <b>Jalur Aman:</b>
      <ul>
        <li>Rencanakan jalur kabel di area yang tidak terinjak atau terlalui oleh kaki, kursi, atau pintu, untuk mencegah kerusakan fisik dan risiko tersandung.</li>
      </ul>

      <h4>II. Alat dan Teknik Kerapian</h4>
      <b>Pengikat Kabel (Cable Ties):</b>
      <ul>
        <li>Gunakan Velcro/Strap Kabel sebagai pengganti cable tie plastik di sebagian besar kasus. Velcro lebih mudah dibuka tutup untuk pemeliharaan dan tidak menekan kabel terlalu keras.</li>
        <li>Jika menggunakan cable tie plastik, jangan mengikatnya terlalu kencang, karena dapat merusak isolasi atau inti tembaga kabel, terutama pada kabel data.</li>
      </ul>
      <b>Jalur (Raceway) dan Pelindung (Conduit):</b>
      <ul>
        <li>Gunakan Jalur Kabel atau Kanal plastik yang dipasang di bawah meja atau di sepanjang dinding untuk menyembunyikan dan melindungi kabel.</li>
        <li>Gunakan Pelindung Lantai (Floor Cable Cover) yang tebal jika kabel harus melintasi area lalu lintas.</li>
      </ul>
      <b>Manajemen Vertikal dan Horizontal:</b>
      <ul>
        <li>Di rak server atau kabinet jaringan, gunakan Panel Manajemen Kabel (horizontal) dan D-Rings atau velcro (vertikal) untuk menjaga kerapian kabel yang masuk dan keluar dari switch.</li>
      </ul>
      <b>Sembunyikan dan Kumpulkan:</b>
      <ul>
        <li>Gunakan Kotak Manajemen Kabel di bawah meja untuk menampung kelebihan panjang kabel dan menempatkan power strip (stop kontak ekstensi) agar tidak terlihat berantakan di lantai.</li>
      </ul>

      <h4>III. Aspek Keamanan Penting</h4>
      <b>Hindari Tekukan Tajam:</b>
      <ul>
        <li>Jangan pernah menekuk kabel, terutama kabel serat optik, dengan sudut yang terlalu tajam (kurang dari jari kelingking Anda). Tekukan tajam pada kabel tembaga dapat merusak konduktor, sementara pada serat optik dapat menyebabkan kerugian sinyal (signal loss) parah.</li>
      </ul>
      <b>Amankan Stop Kontak:</b>
      <ul>
        <li>Pastikan semua kabel power terhubung ke power strip atau stop kontak yang terpasang erat dan tidak menggantung. Stop kontak yang menggantung dapat menyebabkan korsleting atau kebakaran.</li>
      </ul>
      <b>Kabel Jaringan yang Diuji:</b>
      <ul>
        <li>Pastikan semua kabel UTP/STP yang digunakan di jaringan sudah diuji menggunakan LAN Tester untuk memastikan tidak ada short atau open circuit yang dapat menyebabkan masalah konektivitas atau merusak port perangkat.</li>
      </ul>
      <b>Aliran Udara:</b>
      <ul>
        <li>Di rak server, kelola kabel sedemikian rupa sehingga tidak menghalangi aliran udara panas keluar dan udara dingin masuk, untuk mencegah overheating pada perangkat.</li>
      </ul>
      <b>Grounding:</b>
      <ul>
        <li>Pastikan semua perangkat jaringan dan kabinet terhubung ke sistem grounding yang baik untuk melindungi peralatan dari lonjakan listrik.</li>
      </ul>


      <div id="quiz5" class="quiz-section">
          <h3>Mini Quiz - Section 5</h3>
          <button onclick="mulaiQuiz(5)">Mulai Quiz</button>
          <div class="quiz-container"></div>
          <div class="result-container"></div>
      </div>
    </div>


  </div>

  <script>
// ======== QUIZ DATA DIORGANISIR PER SECTION =========
    const soalQuiz = {
        // Section 1: Pengertian, Fungsi, dan Siklus Komputer
          1: [
            { q: "1. Apa pengertian komputer secara umum?", a: ["Perangkat elektronik untuk mengolah data menjadi informasi", "Perangkat komunikasi saja", "Mesin cetak otomatis", "Alat mekanik untuk menggambar"], c: 0 },
            { q: "2. Fungsi utama komputer yang benar adalah?", a: ["Mengolah, menyimpan, memindahkan, dan mengendalikan data", "Menangkap sinyal radio", "Menerima sinyal televisi", "Mengatur aliran listrik"], c: 0 },
            { q: "3. Komponen utama komputer yang disebut sebagai 'otak komputer' adalah?", a: ["VGA", "RAM", "CPU", "PSU"], c: 2 },
            { q: "4. Perangkat yang berfungsi menampilkan informasi hasil pemrosesan komputer adalah?", a: ["Keyboard", "Monitor", "Scanner", "Mouse"], c: 1 },
            { q: "5. Fungsi utama RAM adalah?", a: ["Menghasilkan tampilan visual", "Menjalankan instruksi input", "Mengubah arus AC ke DC", "Menyimpan data sementara saat proses berlangsung"], c: 3 },
            { q: "6. Komponen komputer yang menghubungkan seluruh perangkat adalah?", a: ["Printer", "Keyboard", "Motherboard", "Monitor"], c: 2 },
            { q: "7. Komponen komputer yang mengubah arus AC menjadi DC disebut?", a: ["RAM", "PSU", "SSD", "CPU"], c: 1 },
            { q: "8. Jenis penyimpanan yang lebih cepat dan tahan guncangan adalah?", a: ["HDD", "Floppy Disk", "CD-ROM", "SSD"], c: 3 },
            { q: "9. Perangkat input yang digunakan untuk memasukkan data berupa teks adalah?", a: ["Printer", "Speaker", "Keyboard", "Monitor"], c: 2 },
            { q: "10. Siklus pemrosesan informasi dimulai dari tahap?", a: ["Storage", "Process", "Output", "Input"], c: 3 },
            { q: "11. Komputer pribadi (PC) dirancang untuk?", a: ["Menjalankan sistem server", "Mengelola jaringan besar", "Melayani ratusan klien", "Digunakan oleh satu orang dalam satu waktu"], c: 3 },
            { q: "12. Server berfungsi untuk?", a: ["Menyediakan layanan dan sumber daya bagi komputer lain", "Mengetik dokumen pribadi", "Mengedit gambar", "Menjalankan game offline"], c: 0 },
            { q: "13. GPU berfungsi untuk?", a: ["Menyalurkan daya listrik", "Mengolah tampilan grafis dan visual", "Menyimpan data sementara", "Mengendalikan perangkat input"], c: 1 },
            { q: "14. Brainware dalam sistem komputer adalah?", a: ["Jaringan internet", "Manusia yang mengoperasikan komputer", "Perangkat keras", "Perangkat lunak"], c: 1 },
            { q: "15. Software adalah?", a: ["Sekumpulan instruksi digital yang mengatur kerja komputer", "Jaringan antar komputer", "Bagian fisik komputer", "Perangkat komunikasi"], c: 0 },
            { q: "16. Contoh perangkat lunak sistem operasi adalah?", a: ["Monitor", "CPU", "Motherboard", "Windows"], c: 3 },
            { q: "17. Output dari komputer dapat berupa?", a: ["Gerakan mouse", "Arus listrik", "Perintah dari keyboard", "Tampilan visual di monitor"], c: 3 },
            { q: "18. Media penyimpanan yang bersifat permanen adalah?", a: ["Cache", "HDD/SSD", "RAM", "Register"], c: 1 },
            { q: "19. Fungsi utama motherboard adalah?", a: ["Menghubungkan seluruh komponen komputer agar bisa berkomunikasi", "Mengubah data menjadi sinyal listrik", "Menjalankan instruksi program", "Menyimpan data secara permanen"], c: 0 },
            { q: "20. Tanpa brainware, sistem komputer tidak dapat?", a: ["Menyimpan file otomatis", "Beroperasi karena tidak ada yang memberi instruksi", "Menampilkan warna di layar", "Menghasilkan suara"], c: 1 }
          ],
        // Section 2: Jenis-Jenis Komputer (PC & Server)
          2: [
            { q: "1. Apa pengertian jaringan komputer secara umum?", a: ["Perangkat keras untuk menyimpan data", "Sistem yang menghubungkan dua atau lebih perangkat untuk berkomunikasi dan berbagi data", "Sistem operasi pada komputer", "Perangkat lunak pengolah kata"], c: 1 },
            { q: "2. Apa tujuan utama dari jaringan komputer?", a: ["Berbagi data dan sumber daya antar perangkat", "Menjalankan sistem operasi", "Menghapus file duplikat", "Menjalankan aplikasi offline"], c: 0 },
            { q: "3. Media yang digunakan untuk menghubungkan perangkat dalam jaringan komputer adalah?", a: ["Flashdisk dan CD", "Printer dan Scanner", "Kabel UTP dan Wi-Fi", "Monitor dan Keyboard"], c: 2 },
            { q: "4. Apa manfaat utama jaringan komputer dalam berbagi sumber daya?", a: ["Menghemat biaya karena perangkat keras dapat digunakan bersama", "Menambah beban listrik", "Meningkatkan resolusi layar", "Mempercepat booting komputer"], c: 0 },
            { q: "5. Contoh berbagi sumber daya dalam jaringan adalah?", a: ["Menyalakan komputer bersamaan", "Beberapa komputer menggunakan satu printer bersama", "Mengetik dokumen di Word", "Menginstal antivirus"], c: 1 },
            { q: "6. Fungsi utama LAN adalah?", a: ["Menghubungkan perangkat Bluetooth", "Menghubungkan jaringan antar benua", "Mengatur aliran listrik", "Menghubungkan perangkat dalam area lokal seperti rumah atau kantor"], c: 3 },
            { q: "7. LAN memiliki karakteristik utama yaitu?", a: ["Kecepatan tinggi dan biaya rendah", "Menggunakan satelit", "Tidak memiliki batas area", "Jarak sangat jauh dan biaya mahal"], c: 0 },
            { q: "8. MAN digunakan untuk menghubungkan jaringan di area?", a: ["Antar negara", "Antar gedung sekolah", "Kota atau kampus besar", "Dalam satu ruangan"], c: 2 },
            { q: "9. WAN memiliki cakupan geografis?", a: ["Sangat luas, antar kota atau negara", "Dalam satu ruangan", "Hanya di rumah", "Sangat kecil"], c: 0 },
            { q: "10. Contoh WAN yang paling terkenal adalah?", a: ["Hotspot pribadi", "Internet", "Bluetooth", "LAN sekolah"], c: 1 },
            { q: "11. Apa yang dimaksud dengan topologi jaringan?", a: ["Kecepatan internet", "Tata letak fisik dan logis perangkat dalam jaringan", "Protokol jaringan", "Jenis kabel yang digunakan"], c: 1 },
            { q: "12. Dalam topologi star, semua perangkat terhubung ke?", a: ["Router langsung", "Satu titik pusat seperti Hub atau Switch", "Perangkat acak", "Kabel utama tanpa pusat"], c: 1 },
            { q: "13. Kelebihan topologi star adalah?", a: ["Kerusakan satu kabel tidak memengaruhi seluruh jaringan", "Tidak bisa menambah perangkat", "Mudah rusak dan sulit diperbaiki", "Memerlukan kabel sangat sedikit"], c: 0 },
            { q: "14. Topologi bus menggunakan apa sebagai jalur utama komunikasi?", a: ["Kabel serat optik", "Satu kabel backbone", "Beberapa router", "Sinyal radio"], c: 1 },
            { q: "15. Kelemahan utama topologi bus adalah?", a: ["Jika backbone rusak, seluruh jaringan terganggu", "Membutuhkan banyak switch", "Tidak stabil pada jarak pendek", "Biaya instalasi mahal"], c: 0 },
            { q: "16. Dalam topologi ring, data mengalir ke arah?", a: ["Langsung ke router", "Dua arah sekaligus", "Satu arah membentuk lingkaran", "Tidak beraturan"], c: 2 },
            { q: "17. Topologi mesh memiliki keunggulan utama yaitu?", a: ["Sangat andal karena ada banyak jalur alternatif", "Murah dan sederhana", "Tidak butuh konfigurasi", "Menggunakan kabel sangat sedikit"], c: 0 },
            { q: "18. Fungsi utama perangkat Hub adalah?", a: ["Menyebarkan data ke semua port tanpa memeriksa tujuan", "Menghubungkan internet", "Mengatur alamat IP perangkat", "Mengirim data langsung ke tujuan"], c: 0 },
            { q: "19. Perangkat jaringan yang dapat mengenali alamat MAC dan mengarahkan data ke tujuan adalah?", a: ["Hub", "Modem", "Switch", "Printer"], c: 2 },
            { q: "20. Router berfungsi untuk?", a: ["Menghubungkan dua atau lebih jaringan berbeda dan menentukan rute data", "Menghubungkan kabel ke CPU", "Mengatur IP lokal saja", "Mengatur tampilan layar komputer"], c: 0 },
            { q: "21. Access Point digunakan untuk?", a: ["Menghubungkan perangkat nirkabel ke jaringan LAN", "Mengirim data ke printer", "Mengatur alamat MAC", "Meningkatkan sinyal kabel"], c: 0 },
            { q: "22. Kabel UTP menggunakan konektor jenis?", a: ["RJ-45", "USB", "HDMI", "VGA"], c: 0 },
            { q: "23. Kelebihan utama Fiber Optic dibandingkan kabel tembaga adalah?", a: ["Kecepatan sangat tinggi dan tahan interferensi", "Menggunakan arus listrik", "Biaya murah dan mudah rusak", "Hanya untuk jarak pendek"], c: 0 },
            { q: "24. Teknologi wireless menggunakan media apa untuk mentransmisikan data?", a: ["Gelombang elektromagnetik", "Air", "Kabel serat optik", "Cahaya laser langsung"], c: 0 },
            { q: "25. Standar teknologi nirkabel yang umum digunakan untuk jaringan lokal adalah?", a: ["Fiber Optic", "Bluetooth", "Wi-Fi", "Infrared"], c: 2 }
          ],
        // Section 3: Komponen Utama Sistem Komputer (Hardware)
          3: [
            { q: "1. Apa fungsi utama dari IP Address?", a: ["Menyimpan data pengguna", "Mengatur kecepatan internet", "Menentukan ukuran RAM komputer", "Mengidentifikasi dan menentukan lokasi perangkat dalam jaringan"], c: 3 },
            { q: "2. IP Address digunakan pada perangkat yang terhubung ke?", a: ["Printer offline", "Jaringan komputer", "Sistem operasi", "Penyimpanan eksternal"], c: 1 },
            { q: "3. IPv4 terdiri dari berapa bit?", a: ["128 bit", "16 bit", "64 bit", "32 bit"], c: 3 },
            { q: "4. Contoh penulisan IPv4 yang benar adalah?", a: ["192.168.1.10", "192-168-1-10", "300.500.1.0", "192:168:1:10"], c: 0 },
            { q: "5. IPv6 dibuat karena?", a: ["Ketersediaan alamat IPv4 hampir habis", "IPv4 tidak bisa digunakan di router", "IPv4 tidak mendukung Wi-Fi", "IPv4 tidak memiliki Subnet Mask"], c: 0 },
            { q: "6. Subnet Mask berfungsi untuk?", a: ["Menentukan DNS Server", "Menyimpan data konfigurasi", "Memisahkan bagian Network ID dan Host ID pada IP Address", "Meningkatkan kecepatan jaringan"], c: 2 },
            { q: "7. Angka 255 pada Subnet Mask menunjukkan bagian?", a: ["Broadcast", "Network ID", "Gateway", "Host ID"], c: 1 },
            { q: "8. IP Statis adalah alamat IP yang?", a: ["Hanya digunakan oleh DHCP Server", "Ditetapkan secara manual dan bersifat permanen", "Berubah setiap kali perangkat hidup", "Ditetapkan otomatis oleh DHCP"], c: 1 },
            { q: "9. Contoh perangkat yang biasanya menggunakan IP Statis adalah?", a: ["Smartphone", "Smart TV", "Laptop pribadi", "Server dan Printer jaringan"], c: 3 },
            { q: "10. IP Dinamis ditetapkan oleh?", a: ["DHCP Server", "DNS Server", "Proxy Server", "Firewall"], c: 0 },
            { q: "11. Dalam proses DHCP, tahap di mana perangkat meminta alamat IP disebut?", a: ["Release", "Discovery", "Acknowledge", "Assign"], c: 1 },
            { q: "12. Notasi /24 pada IP Address menunjukkan bahwa?", a: ["24 subnet tersedia", "24 bit digunakan untuk Network ID", "Subnet Mask-nya 255.255.255.192", "24 bit digunakan untuk Host ID"], c: 1 },
            { q: "13. Jumlah host maksimum dalam subnet /26 adalah?", a: ["126", "62", "32", "64"], c: 1 },
            { q: "14. Perintah ping digunakan untuk?", a: ["Menguji konektivitas jaringan dan waktu tempuh data", "Menutup koneksi jaringan", "Menyalakan server", "Menampilkan konfigurasi IP"], c: 0 },
            { q: "15. Protokol yang digunakan oleh perintah ping adalah?", a: ["UDP", "ICMP", "FTP", "TCP"], c: 1 }
          ],

        // Section 4: Interaksi Komponen (Hardware, Software, Brainware)
          4: [
            { q: "1. Apa tujuan utama dari Sistem Operasi Client (OS Client)?", a: ["Memberikan pengalaman yang lancar dan intuitif bagi satu pengguna tunggal", "Menyediakan layanan untuk ribuan client secara bersamaan", "Menjalankan server web dan database", "Mengelola virtualisasi untuk pusat data"], c: 0 },
            { q: "2. Fokus desain utama OS Client adalah?", a: ["Antarmuka Grafis (GUI) yang ramah pengguna dan mudah dinavigasi", "Stabilitas dan uptime 24/7", "Minimalisasi fitur untuk server", "Manajemen hak akses tingkat lanjut"], c: 0 },
            { q: "3. Contoh Sistem Operasi yang termasuk OS Client adalah?", a: ["Microsoft Windows 10/11", "Microsoft Windows Server", "Red Hat Enterprise Linux (Server)", "Debian Server"], c: 0 },
            { q: "4. Apa tujuan utama dari Sistem Operasi Server (OS Server)?", a: ["Menyediakan layanan dan sumber daya jaringan kepada banyak client secara simultan", "Memberikan pengalaman multimedia untuk satu pengguna", "Mengoptimalkan penggunaan baterai pada laptop", "Menjalankan aplikasi game berat untuk pengguna tunggal"], c: 0 },
            { q: "5. Salah satu karakteristik OS Server adalah?", a: ["Memiliki antarmuka grafis penuh dan banyak animasi", "Biasanya berbasis Command Line Interface (CLI) atau GUI minimalis untuk mengurangi overhead", "Dirancang khusus untuk perangkat seluler", "Tidak mendukung protokol jaringan"], c: 1 },
            { q: "6. Mana yang BUKAN karakteristik OS Client?", a: ["Dioptimalkan untuk interaksi pengguna tunggal", "Memiliki antarmuka grafis yang responsif", "Dioptimalkan untuk melayani ribuan permintaan simultan dari banyak client", "Sering digunakan pada PC desktop dan laptop"], c: 2 },
            { q: "7. OS Server dioptimalkan untuk?", a: ["Menangani lalu lintas jaringan dan permintaan layanan dari banyak client", "Menjalankan aplikasi multimedia ringan", "Menampilkan animasi grafis yang halus", "Meningkatkan pengalaman pengguna tunggal"], c: 0 },
            { q: "8. Mengapa banyak OS Server memilih antarmuka minimalis atau berbasis CLI?", a: ["Untuk mengurangi overhead sistem dan membebaskan sumber daya (CPU/RAM) agar fokus pada layanan", "Karena CLI lebih menarik bagi pengguna biasa", "Karena GUI tidak kompatibel dengan jaringan", "Agar server tidak bisa diakses dari jarak jauh"], c: 0 },
            { q: "9. Fitur apa yang biasanya disediakan OS Server untuk kebutuhan jaringan?", a: ["Alat keamanan tingkat lanjut, manajemen hak akses, dan mekanisme redundansi", "Fitur editing video dan game", "Aplikasi multimedia untuk pengguna tunggal", "Pengaturan tampilan layar sentuh untuk tablet"], c: 0 },
            { q: "10. Kapan sebaiknya sebuah organisasi memilih menggunakan OS Server daripada OS Client?", a: ["Saat perlu menyediakan layanan jaringan yang andal untuk banyak client 24/7", "Saat hanya membutuhkan komputer untuk mengetik dokumen sederhana", "Saat ingin bermain game dengan grafis tinggi", "Saat perangkat akan dibawa-bawa setiap hari oleh satu pengguna"], c: 0 }
          ],
                  // Section 5 Interaksi Komponen (Hardware, Software, Brainware)
          5: [
            { q: "1. Tujuan utama dari Sistem Operasi Client adalah?", a: ["Menangani lalu lintas data antar server", "Memberikan pengalaman yang lancar dan intuitif bagi pengguna tunggal", "Menjalankan layanan jaringan untuk ribuan pengguna", "Mengatur hak akses pengguna pada server"], c: 1 },
            { q: "2. Contoh dari Sistem Operasi Client adalah?", a: ["Microsoft Windows 10/11, macOS, Linux Desktop", "Windows Server dan Red Hat", "Debian Server dan Ubuntu Server", "Cisco IOS dan Mikrotik"], c: 0 },
            { q: "3. Sistem Operasi Client dioptimalkan untuk menjalankan?", a: ["Aplikasi pengguna akhir seperti browser, editor teks, dan multimedia", "Layanan server seperti DHCP dan DNS", "Proses virtualisasi dan container", "Manajemen database besar"], c: 0 },
            { q: "4. OS Client biasanya digunakan oleh?", a: ["Administrator server", "Pengguna individu di komputer pribadi", "Teknisi jaringan perusahaan", "Tim pengelola data center"], c: 1 },
            { q: "5. Fokus utama dari Sistem Operasi Client adalah?", a: ["Stabilitas dan uptime server", "Antarmuka grafis (GUI) yang ramah pengguna", "Keamanan jaringan dan enkripsi", "Manajemen pengguna dan otentikasi"], c: 1 },
            { q: "6. OS Server dirancang untuk?", a: ["Melayani banyak client sekaligus", "Menjalankan aplikasi hiburan", "Meningkatkan performa grafis", "Menjalankan game online"], c: 0 },
            { q: "7. Contoh dari Sistem Operasi Server adalah?", a: ["Windows Server, Red Hat, Debian Server", "Windows 11, macOS Ventura", "Android dan iOS", "ChromeOS dan Ubuntu Desktop"], c: 0 },
            { q: "8. Sistem Operasi Server biasanya dijalankan selama?", a: ["Beberapa jam saja", "24 jam sehari, 7 hari seminggu", "Saat jam kerja kantor saja", "Ketika client memintanya"], c: 1 },
            { q: "9. Antarmuka OS Server biasanya?", a: ["Lebih fokus pada Command Line Interface (CLI)", "Berbasis GUI penuh seperti Windows 11", "Didominasi ikon dan grafis", "Menggunakan antarmuka suara"], c: 0 },
            { q: "10. OS Client tidak cocok digunakan untuk server karena?", a: ["Tidak stabil untuk multitasking berat dan banyak koneksi", "Tidak mendukung jaringan LAN", "Tidak memiliki GUI", "Tidak bisa diinstal aplikasi"], c: 0 },
            { q: "11. Tujuan utama dari OS Server adalah?", a: ["Menyediakan layanan jaringan kepada banyak client", "Menjalankan game dengan performa tinggi", "Mengatur GUI agar menarik", "Membatasi akses internet"], c: 0 },
            { q: "12. OS Server biasanya dilengkapi dengan fitur?", a: ["Otentikasi pengguna, hak akses, dan keamanan jaringan", "Wallpaper dinamis", "Virtual desktop environment", "Aplikasi hiburan bawaan"], c: 0 },
            { q: "13. OS Client biasanya memiliki batasan dalam?", a: ["Jumlah koneksi jaringan yang bisa diterima", "Kapasitas penyimpanan", "Koneksi ke internet", "Jumlah aplikasi yang bisa diinstal"], c: 0 },
            { q: "14. Apa alasan utama OS Server jarang menggunakan GUI?", a: ["Untuk menghemat sumber daya CPU dan RAM", "Karena GUI berbahaya", "Karena tidak mendukung monitor", "Supaya tampil lebih sederhana"], c: 0 },
            { q: "15. Sistem Operasi Server cocok digunakan untuk?", a: ["Web server, database server, atau DNS server", "Menonton film dan browsing", "Desain grafis dan editing video", "Menjalankan aplikasi offline"], c: 0 },
            { q: "16. OS Client mengutamakan?", a: ["Pengalaman pengguna tunggal (user experience)", "Manajemen ribuan koneksi", "Keamanan tingkat tinggi", "Pemrosesan data besar"], c: 0 },
            { q: "17. OS Server membutuhkan hardware dengan?", a: ["Spesifikasi tinggi dan performa stabil", "Grafis terbaik", "RAM kecil dan efisien", "Monitor beresolusi tinggi"], c: 0 },
            { q: "18. Apa kelebihan utama OS Server dibanding OS Client?", a: ["Stabil untuk operasi jangka panjang dan multi-client", "Memiliki GUI yang indah", "Mendukung semua jenis aplikasi desktop", "Bisa digunakan tanpa jaringan"], c: 0 },
            { q: "19. OS Client sering digunakan di lingkungan?", a: ["Kantor pribadi, sekolah, dan rumah", "Pusat data besar", "Server cloud", "Virtual machine host"], c: 0 },
            { q: "20. Inti perbedaan OS Client dan OS Server adalah?", a: ["Client untuk pengguna tunggal, Server untuk melayani banyak pengguna", "Server digunakan untuk bermain game", "Client lebih lambat dari server", "Server tidak memiliki sistem keamanan"], c: 0 }
          ]
    };

    function tampilkanMateri() {
        const select = document.getElementById('materiSelect');
        // Sembunyikan semua materi
        document.querySelectorAll('.materi').forEach(el => el.style.display = 'none');
        
        const materiId = select.value;
        const materiDiv = document.getElementById(materiId);

        if (materiDiv) {
            materiDiv.style.display = 'block';
            materiDiv.scrollIntoView({ behavior: "smooth" });
        }
    }

    function mulaiQuiz(sectionNumber) {
        const sectionId = `quiz${sectionNumber}`;
        const quizData = soalQuiz[sectionNumber];
        const quizSection = document.getElementById(sectionId);
        const quizContainer = quizSection.querySelector('.quiz-container');
        const resultContainer = quizSection.querySelector('.result-container');
        
        // Kosongkan dan tampilkan quiz section
        quizContainer.innerHTML = '';
        resultContainer.innerHTML = '';
        
        quizData.forEach((soal, i) => {
            const div = document.createElement("div");
            div.classList.add("question");
            div.innerHTML = `<h4>${soal.q}</h4>` + 
                soal.a.map((opt, j) => `
                    <label><input type="radio" name="q${sectionNumber}-${i}" value="${j}"> ${opt}</label>
                `).join("");
            quizContainer.appendChild(div);
        });

        // Tambahkan tombol kirim
        const submitBtn = document.createElement("button");
        submitBtn.textContent = "Kirim Jawaban & Cek Nilai";
        submitBtn.onclick = () => cekNilai(sectionNumber);
        quizContainer.appendChild(submitBtn);
    }

    function cekNilai(sectionNumber) {
        const quizData = soalQuiz[sectionNumber];
        const resultContainer = document.getElementById(`quiz${sectionNumber}`).querySelector('.result-container');
        let benar = 0;
        
        quizData.forEach((soal, i) => {
            // Dapatkan jawaban yang dipilih berdasarkan nama radio button yang unik
            const jawaban = document.querySelector(`input[name="q${sectionNumber}-${i}"]:checked`);
            if (jawaban && parseInt(jawaban.value) === soal.c) {
                benar++;
            }
        });
        
        const skor = Math.round((benar / quizData.length) * 100);
        
        resultContainer.classList.add('result');
        resultContainer.textContent = `🎉 Skor Kamu: ${skor}% (${benar} benar dari ${quizData.length} soal)`;
    }

    // Panggil tampilkanMateri saat halaman dimuat jika ada materi yang sudah dipilih
    window.onload = function() {
        if (document.getElementById('materiSelect').value) {
            tampilkanMateri();
        }
    };

    // dark mode
const themeToggle = document.getElementById("themeToggle");
const iconSpan = themeToggle.querySelector(".icon");
const textSpan = themeToggle.querySelector(".text");

themeToggle.addEventListener("click", () => {
  document.body.classList.toggle("light-mode");

  if (document.body.classList.contains("light-mode")) {
    iconSpan.textContent = "☀️";
    textSpan.textContent = "Light Mode";
  } else {
    iconSpan.textContent = "🌙";
    textSpan.textContent = "Dark Mode";
  }
});

  </script>
</body>
</html>
