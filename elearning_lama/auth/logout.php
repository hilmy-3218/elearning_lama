<?php
// Mulai session (jika belum dimulai) supaya kita bisa mengakses data session
session_start();

// Kosongkan semua data session di sisi server (array $_SESSION jadi kosong)
$_SESSION = [];

// Jika session menggunakan cookie di browser, hapus cookie session tersebut
if (ini_get("session.use_cookies")) {
    // Ambil parameter cookie session (path, domain, secure, httponly)
    $params = session_get_cookie_params();

    // Set cookie session dengan nilai kosong dan waktu kadaluarsa di masa lalu
    // sehingga browser akan menghapus cookie tersebut
    setcookie(
        session_name(),    // nama cookie session (biasanya PHPSESSID)
        '',                // isi cookie menjadi kosong
        time() - 42000,    // waktu kedaluwarsa di masa lalu => hapus cookie
        $params["path"],   // path cookie (sama seperti sebelumnya)
        $params["domain"], // domain cookie (sama seperti sebelumnya)
        $params["secure"], // secure flag (sama seperti sebelumnya)
        $params["httponly"]// httponly flag (sama seperti sebelumnya)
    );
}

// Hancurkan session di sisi server (menghapus data session secara permanen)
session_destroy();

// Arahkan pengguna kembali ke halaman utama (index.php)
header('Location: ../index.php');
exit;
