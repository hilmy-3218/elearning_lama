<?php
// Memulai sesi untuk menyimpan data login user
session_start();

// Menghubungkan ke file koneksi database
require_once("../auth/db.php");

// Mengecek apakah user sudah login, jika belum arahkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Mengambil ID user yang sedang login dari session
$user_id = $_SESSION['user_id'];

// Mengambil semua data user dari tabel users berdasarkan ID
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Mengambil huruf pertama dari nama user untuk inisial profil (avatar)
$initial = strtoupper(substr($user['nama'], 0, 1));

// Warna latar belakang acak untuk avatar jika user belum punya foto
$colors = ["#FF5733","#33B5FF","#28A745","#FFC107","#6F42C1","#E83E8C"];
$bgColor = $colors[crc32($user['nama']) % count($colors)];

// Mengecek apakah peran user adalah 'guru'
$isGuru = ($user['role'] === 'guru');

// Menyiapkan logika pembatasan penggantian nama/foto hanya setiap 7 hari
$canChange = true;
$lastChangeMsg = "";
if (!empty($user['last_name_change'])) {
    $lastChange = new DateTime($user['last_name_change']);
    $now = new DateTime();
    $diff = $lastChange->diff($now);
    // Jika belum 7 hari sejak perubahan terakhir, tidak boleh ubah profil
    if ($diff->days < 7) {
        $canChange = false;
        $remaining = 7 - $diff->days;
        $lastChangeMsg = "Anda bisa mengganti nama/foto lagi setelah $remaining hari.";
    }
}

// Menyimpan pesan keberhasilan dan daftar error (jika ada)
$success = '';
$errors = [];

// Mengecek jika form dikirim dan user masih bisa melakukan perubahan profil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $canChange) {
    // Mengambil input nama baru dan foto dari form
    $newName = trim($_POST['nama']);
    $fotoPath = $user['foto'];

    // Validasi: nama tidak boleh kosong
    if ($newName === '') $errors[] = "Nama tidak boleh kosong.";

    // Jika user mengunggah foto baru
    if (!empty($_FILES['foto']['name'])) {
        $uploadDir = "../uploads/";
        // Membuat folder uploads jika belum ada
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        // Membuat nama file unik berdasarkan waktu upload
        $fileName = time() . "_" . basename($_FILES['foto']['name']);
        $targetFile = $uploadDir . $fileName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Jenis file gambar yang diizinkan
        $allowedTypes = ['jpg','jpeg','png','gif'];

        // Mengecek apakah file termasuk dalam tipe yang diizinkan
        if (in_array($fileType, $allowedTypes)) {
            // Memindahkan file upload ke folder tujuan
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile)) {
                // Jika user sudah punya foto lama, hapus dari server
                if (!empty($user['foto']) && file_exists("../".$user['foto'])) unlink("../".$user['foto']);
                // Simpan path foto baru
                $fotoPath = "uploads/" . $fileName;
            } else {
                $errors[] = "Gagal mengunggah foto.";
            }
        } else {
            $errors[] = "Hanya file JPG, JPEG, PNG, GIF yang diperbolehkan.";
        }
    }

    // Jika tidak ada error, perbarui data user di database
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE users SET nama = ?, foto = ?, last_name_change = NOW() WHERE id = ?");
        $stmt->bind_param("ssi", $newName, $fotoPath, $user_id);
        if ($stmt->execute()) {
            // Jika berhasil disimpan, tampilkan pesan sukses
            $success = "Profil berhasil diperbarui. Anda dapat mengganti lagi setelah 7 hari.";
            // Perbarui data variabel lokal user
            $user['nama'] = $newName;
            $user['foto'] = $fotoPath;
            $initial = strtoupper(substr($newName, 0, 1));
            $user['last_name_change'] = date("Y-m-d H:i:s");
            $canChange = false;
        } else {
            // Jika gagal menyimpan ke database
            $errors[] = "Terjadi kesalahan saat menyimpan: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profil - HilLearn</title>
  <link rel="shortcut icon" href="../logo.png" type="image/x-icon" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="../assets/css/profil.css" />
</head>
<body>
  <div class="wrapper">
    <!-- ===== Sidebar ===== -->
    <aside class="sidebar">
      <div class="profile">
        <?php if (!empty($user['foto'])): ?>
          <img src="../<?= htmlspecialchars($user['foto']) ?>" alt="Foto Profil" class="profile-img" />
        <?php else: ?>
          <div class="avatar" style="background:<?= $bgColor ?>">
            <?= htmlspecialchars($initial) ?>
          </div>
        <?php endif; ?>

        <h3 class="profile-name"><?= htmlspecialchars($user['nama']) ?></h3>
        <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
      </div>

      <ul class="menu">
        <li><a href="dashboard.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a></li>
        <li><a href="../courses/list.php"><i class="fa-solid fa-book"></i><span>Kursus</span></a></li>
        <li><a href="../tka/list.php"><i class="fa-solid fa-pencil"></i><span>Tes TKA</span></a></li>
        <li><a href="profile.php" class="active"><i class="fa-solid fa-user"></i><span>Profil</span></a></li>
        <li><a href="../auth/logout.php"><i class="fa-solid fa-door-open"></i><span>Logout</span></a></li>
      </ul>
    </aside>

    <!-- ===== Main Content ===== -->
    <main class="content">
      <h1>Profil Saya</h1>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
      <?php endif; ?>

      <?php if ($errors): ?>
        <div class="alert alert-error">
          <ul>
            <?php foreach ($errors as $err) { echo "<li>" . htmlspecialchars($err) . "</li>"; } ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if (!$canChange && $lastChangeMsg): ?>
        <div class="alert alert-error"><?= htmlspecialchars($lastChangeMsg) ?></div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <label>
          <p class="user">Nama</p>
          <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required <?= !$canChange ? 'disabled' : '' ?> />
        </label>

        <label>
          <p class="user">Email</p>
          <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled />
        </label>

        <label>
          <p class="user">Foto Profil</p>
          <input type="file" name="foto" accept="image/*" <?= !$canChange ? 'disabled' : '' ?> />
        </label>

        <button type="submit" <?= !$canChange ? 'disabled' : '' ?>>Simpan Perubahan</button>
      </form>
    </main>
  </div>
</body>
</html>
