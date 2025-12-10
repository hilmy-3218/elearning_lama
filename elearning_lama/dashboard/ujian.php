<?php
// Memulai sesi agar data login pengguna bisa digunakan di seluruh halaman
session_start();

// Mengimpor koneksi database dari file db.php
require_once("../auth/db.php");

// Mengecek apakah user sudah login, jika belum arahkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit(); // Menghentikan eksekusi agar kode di bawah tidak dijalankan
}

// Menyimpan ID user dari sesi ke variabel
$user_id = $_SESSION['user_id'];

// Mengambil data nama dan role user yang sedang login
$stmt = $conn->prepare("SELECT nama, role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id); // "i" berarti tipe data integer
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc(); // Ambil hasil query sebagai array asosiatif
$stmt->close();

// Jika metode request adalah POST, ada teks ujian dikirim, dan user adalah guru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['teks_ujian']) && $user['role'] === 'guru') {
    $teks = trim($_POST['teks_ujian']); // Hapus spasi berlebih dari teks
    if ($teks !== '') { // Pastikan teks tidak kosong
        // Masukkan teks ujian ke tabel ujian
        $stmt = $conn->prepare("INSERT INTO ujian (user_id, teks_ujian) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $teks); // "i" integer untuk user_id, "s" string untuk teks
        $stmt->execute();
        $stmt->close();
    }
    // Kembali ke halaman ujian setelah proses selesai
    header("Location: ujian.php");
    exit();
}

// Jika parameter "delete" ada di URL dan user adalah guru
if (isset($_GET['delete']) && $user['role'] === 'guru') {
    $delete_id = (int)$_GET['delete']; // Ubah ke integer untuk keamanan
    // Hapus data ujian berdasarkan id
    $stmt = $conn->prepare("DELETE FROM ujian WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    // Reload halaman setelah dihapus
    header("Location: ujian.php");
    exit();
}

// Ambil semua data ujian beserta nama guru yang membuatnya
$result = $conn->query("SELECT u.id, u.teks_ujian, u.created_at, us.nama AS guru_nama 
                        FROM ujian u 
                        JOIN users us ON u.user_id = us.id
                        ORDER BY u.created_at DESC");

// Simpan hasil query dalam bentuk array asosiatif
$ujian_list = $result->fetch_all(MYSQLI_ASSOC);

// Jika metode POST digunakan dan ada file PDF diupload oleh guru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf_file']) && $user['role'] === 'guru') {
    $file = $_FILES['pdf_file']; // Ambil data file

    // Cek apakah file berhasil diupload dan berformat PDF
    if ($file['error'] === 0 && strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) === 'pdf') {
        $upload_dir = "../uploads/"; // Folder penyimpanan file
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true); // Buat folder jika belum ada

        // Buat nama file baru agar unik (timestamp_namafile)
        $new_name = time() . "_" . basename($file['name']);
        $target = $upload_dir . $new_name;

        // Pindahkan file dari folder sementara ke folder uploads
        if (move_uploaded_file($file['tmp_name'], $target)) {
            // Simpan data file ke database
            $stmt = $conn->prepare("INSERT INTO ujian_files (user_id, nama_file, path_file) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user_id, $file['name'], $new_name);
            $stmt->execute();
            $stmt->close();
        }
    }
    // Setelah upload, kembali ke halaman ujian
    header("Location: ujian.php");
    exit();
}

// Jika guru ingin menghapus file PDF
if (isset($_GET['delete_file']) && $user['role'] === 'guru') {
    $delete_id = (int)$_GET['delete_file']; // ID file yang akan dihapus

    // Ambil path file berdasarkan ID untuk dihapus dari folder
    $stmt = $conn->prepare("SELECT path_file FROM ujian_files WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->bind_result($path_file);
    if ($stmt->fetch()) { // Jika file ditemukan
        $file_path = "../uploads/" . $path_file;
        if (file_exists($file_path)) unlink($file_path); // Hapus file dari server
    }
    $stmt->close();

    // Hapus data file dari tabel ujian_files
    $stmt = $conn->prepare("DELETE FROM ujian_files WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    // Reload halaman setelah dihapus
    header("Location: ujian.php");
    exit();
}

// Ambil daftar semua file PDF yang telah diupload oleh para guru
$result_files = $conn->query("SELECT f.id, f.nama_file, f.path_file, f.created_at, u.nama AS guru_nama
                              FROM ujian_files f
                              JOIN users u ON f.user_id = u.id
                              ORDER BY f.created_at DESC");

// Simpan hasil query file dalam array asosiatif
$file_list = $result_files->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman Ujian</title>
  <link rel="shortcut icon" href="../logo.png" type="image/x-icon">
  <link rel="stylesheet" href="../assets/css/ujian.css">
</head>
<body>
  <div class="container">
    <h1>Halaman Ujian</h1>
    <a href="dashboard.php" class="back-btn">⬅ Kembali ke Dashboard</a>

    <?php if($user['role'] === 'guru'): ?>
    <div class="form-section">
      <h2>Tambah Ujian</h2>
      <form method="post" class="form-group">
        <textarea name="teks_ujian" placeholder="Tulis teks ujian..." required></textarea>
        <button type="submit">Simpan Ujian</button>
      </form>

      <form method="post" enctype="multipart/form-data" class="form-group">
        <input type="file" name="pdf_file" accept="application/pdf" required>
        <button type="submit">Upload PDF</button>
      </form>
    </div>
    <?php endif; ?>

    <div class="ujian-wrapper">
      <!-- KIRI: Teks / Link Ujian -->
      <div class="ujian-left">
        <h2>Teks / Link Ujian</h2>
        <?php foreach($ujian_list as $u): ?>
        <div class="ujian-item">
          <div class="ujian-meta">
            <span>
              Oleh: <?= htmlspecialchars($u['guru_nama']) ?> 
              <?= $user['role']==='guru' && $u['guru_nama']===$user['nama'] ? "(Guru)" : "" ?>
            </span>
            <span><?= htmlspecialchars($u['created_at']) ?></span>
          </div>
          <div class="ujian-teks">
            <?php
            $teks = htmlspecialchars($u['teks_ujian']);
            $teks = preg_replace(
              '~(https?://[^\s]+)~',
              '<a href="$1" target="_blank" style="color:#00bcd4; text-decoration:underline;">$1</a>',
              $teks
            );
            echo nl2br($teks);
            ?>
            <?php if($user['role'] === 'guru'): ?>
              <form method="get" onsubmit="return confirm('Hapus teks ujian ini?');" style="margin-top:10px;">
                <input type="hidden" name="delete" value="<?= $u['id'] ?>">
                <button type="submit" class="delete-btn">Hapus</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- KANAN: File PDF -->
      <div class="ujian-right">
        <h2>File Ujian (PDF)</h2>
        <?php foreach($file_list as $f): ?>
        <div class="ujian-item">
          <div class="ujian-meta">
            <span>
              File: <?= htmlspecialchars($f['nama_file']) ?> 
              (oleh <?= htmlspecialchars($f['guru_nama']) ?>)
            </span>
            <span><?= htmlspecialchars($f['created_at']) ?></span>
          </div>
          <div>
            <a href="../uploads/<?= htmlspecialchars($f['path_file']) ?>" 
              target="_blank" class="download-link">📥 Download</a>
            <?php if($user['role'] === 'guru'): ?>
              <form method="get" onsubmit="return confirm('Hapus file ini?');" style="display:inline;">
                <input type="hidden" name="delete_file" value="<?= $f['id'] ?>">
                <button type="submit" class="delete-btn">Hapus</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
    
</body>
</html>
