<?php
session_start();
require_once __DIR__ . '/db.php';

$errors = [];
$nama = $email = $password = $confirm_password = $role = $guru_password = "";
$GURU_SECRET = "merdeka";

function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitasi semua input
    $nama = sanitizeInput($_POST['nama'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = sanitizeInput($_POST['role'] ?? 'siswa');
    $guru_password = sanitizeInput($_POST['guru_password'] ?? '');

    // Validasi input
    if ($nama === '' || $email === '' || $password === '' || $confirm_password === '') {
        $errors[] = "Semua field wajib diisi.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password minimal 6 karakter.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Konfirmasi password tidak sesuai.";
    }

    if (!in_array($role, ['siswa','guru'])) {
        $errors[] = "Role tidak valid.";
    }

    if ($role === 'guru' && $guru_password !== $GURU_SECRET) {
        $errors[] = "Kata sandi guru salah!";
    }

    // Cek duplikat email
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) $errors[] = "Email sudah terdaftar.";
        $stmt->close();
    }

    // Upload foto aman
    $foto_path = null;
    if (empty($errors) && isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../assets/images/avatars/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $tmp = $_FILES['foto']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        // Validasi format dan ukuran
        if (!in_array($ext, $allowed)) {
            $errors[] = "Format foto tidak didukung.";
        } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            $errors[] = "Ukuran foto maksimal 2MB.";
        } else {
            // Verifikasi MIME type untuk keamanan
            $mime = mime_content_type($tmp);
            $allowed_mime = ['image/jpeg','image/png','image/gif'];
            if (!in_array($mime, $allowed_mime)) {
                $errors[] = "File bukan gambar valid.";
            } else {
                $filename = uniqid('avatar_', true) . '.' . $ext;
                $dest = $uploadDir . $filename;
                if (move_uploaded_file($tmp, $dest)) {
                    $foto_path = 'assets/images/avatars/' . $filename;
                } else {
                    $errors[] = "Gagal mengupload foto.";
                }
            }
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $foto_db = $foto_path ?? null;

        $stmt = $conn->prepare("INSERT INTO users (nama, email, password, foto, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nama, $email, $hash, $foto_db, $role);
        if ($stmt->execute()) {
            $_SESSION['success'] = "Registrasi berhasil. Silakan login.";
            header("Location: login.php");
            exit;
        } else {
            $errors[] = "Kesalahan database: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register — HilLearn</title>
<link rel="stylesheet" href="../assets/css/auth.css">
<link rel="shortcut icon" href="../logo.png" type="image/x-icon">
<script>
function toggleGuruPassword() {
    const role = document.querySelector('select[name="role"]').value;
    document.getElementById('guru-password-div').style.display = 
      role === 'guru' ? 'block' : 'none';
}
</script>
</head>
<body>
<main class="auth-card">
    <h1>Daftar</h1>

    <?php if(!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach($errors as $e): ?>
                <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" novalidate>
        <label>Nama
            <input type="text" name="nama" required value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <label>Email
            <input type="email" name="email" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <label>Konfirmasi Password
            <input type="password" name="confirm_password" required>
        </label>

        <label>Sebagai
            <select name="role" onchange="toggleGuruPassword()" required>
                <option value="siswa" <?= $role === 'siswa' ? 'selected' : '' ?>>Siswa</option>
                <option value="guru" <?= $role === 'guru' ? 'selected' : '' ?>>Guru</option>
            </select>
        </label>

        <div id="guru-password-div" style="display: <?= $role === 'guru' ? 'block' : 'none' ?>;">
            <label>Kata sandi guru
                <input type="password" name="guru_password">
            </label>
        </div>

        <label>Foto profil (opsional)
            <input type="file" name="foto" accept="image/*">
        </label>

        <button class="btn" type="submit">Daftar</button>
    </form>

    <p class="muted">Sudah punya akun? <a href="login.php">Login</a></p>
</main>
</body>
</html>
