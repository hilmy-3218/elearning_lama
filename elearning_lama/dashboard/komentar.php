<?php
// File: dashboard/komentar.php
// Deskripsi singkat: Halaman untuk menampilkan, menambah, membalas, menghapus, dan melaporkan komentar publik.

// Mulai sesi pengguna
session_start();

// Sambungkan ke database (file koneksi ada di folder auth)
require_once("../auth/db.php");
// Hapus otomatis komentar yang lebih dari 1 bulan
$conn->query("
    DELETE FROM comments 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 MONTH)
");

// Pastikan pengguna sudah login; jika belum arahkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$userLogin = $stmt->get_result()->fetch_assoc();
$stmt->close();
$login_role = $userLogin['role'] ?? 'siswa';


// Tangani pengiriman komentar (baru atau balasan)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['komentar'])) {
    $komentar = trim($_POST['komentar']);
    $parent_id = (isset($_POST['parent_id']) && $_POST['parent_id'] !== '') ? (int)$_POST['parent_id'] : null;

    // Simpan komentar jika tidak kosong
    if ($komentar !== "") {
        if ($parent_id === null) {
            $stmt = $conn->prepare("INSERT INTO comments (user_id, komentar) VALUES (?, ?)");
            $stmt->bind_param("is", $user_id, $komentar);
        } else {
            $stmt = $conn->prepare("INSERT INTO comments (user_id, komentar, parent_id) VALUES (?, ?, ?)");
            $stmt->bind_param("isi", $user_id, $komentar, $parent_id);
        }
        $stmt->execute();
        $stmt->close();
    }
    // Redirect untuk mencegah pengiriman ulang form
    header("Location: komentar.php");
    exit();
}

// Proses penghapusan komentar (oleh pemilik komentar saja)
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];

    // Cek kepemilikan komentar
    $chk = $conn->prepare("SELECT user_id FROM comments WHERE id = ?");
    $chk->bind_param("i", $delete_id);
    $chk->execute();
    $res = $chk->get_result();
    $row = $res->fetch_assoc();
    $chk->close();

    // Hapus komentar dan balasan terkait jika pemilik cocok
    if ($row && $row['user_id'] == $user_id) {
        $del = $conn->prepare("DELETE FROM comments WHERE id = ? OR parent_id = ?");
        $del->bind_param("ii", $delete_id, $delete_id);
        $del->execute();
        $del->close();
    }

    header("Location: komentar.php");
    exit();
}

// Opsi khusus untuk peran 'guru' — menghapus semua komentar dan laporan
if (isset($_GET['delete_all']) && $login_role === 'guru') {
    $conn->query("DELETE FROM comments");
    $conn->query("DELETE FROM comment_reports");
    header("Location: komentar.php");
    exit();
}

// Menangani pelaporan komentar oleh pengguna
if (isset($_GET['report'])) {
    $report_id = (int)$_GET['report'];

    $stmt = $conn->prepare("SELECT * FROM comment_reports WHERE comment_id = ? AND reporter_id = ?");
    $stmt->bind_param("ii", $report_id, $user_id);
    $stmt->execute();
    $cek = $stmt->get_result();
    $stmt->close();

    if ($cek->num_rows === 0) {
        $stmt = $conn->prepare("INSERT INTO comment_reports (comment_id, reporter_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $report_id, $user_id);
        $stmt->execute();
        $stmt->close();
    }

    $stmt = $conn->prepare("SELECT COUNT(DISTINCT reporter_id) as total FROM comment_reports WHERE comment_id = ?");
    $stmt->bind_param("i", $report_id);
    $stmt->execute();
    $hasil = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($hasil['total'] >= 3) {
        $stmt = $conn->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->bind_param("i", $report_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: komentar.php");
    exit();
}


// Ambil daftar komentar beserta informasi pengguna
$sql = "SELECT c.*, u.nama, u.foto, u.role,
    (SELECT COUNT(*) FROM comment_reports r WHERE r.comment_id = c.id AND r.reporter_id = ?) AS sudah_lapor
    FROM comments c
    JOIN users u ON c.user_id = u.id
    ORDER BY c.created_at ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();


$comments = [];
while ($row = $result->fetch_assoc()) {
    $parentKey = $row['parent_id'] === null ? null : (int)$row['parent_id'];
    $comments[$parentKey][] = $row;
}
$stmt->close();

/**
 * Memformat waktu menjadi format relatif (hari ini, kemarin, nama hari, atau tanggal penuh).
 * @param string $datetime String datetime dari database (mis: '2025-11-08 12:53:34')
 * @return string Waktu relatif atau tanggal penuh yang diformat
 */
function formatRelativeTime($datetime) {
    // Tetapkan zona waktu ke Indonesia/Asia Jakarta (WIB)
    date_default_timezone_set('Asia/Jakarta');
    
    $timestamp = strtotime($datetime);
    $today = strtotime('today');
    $yesterday = strtotime('yesterday');
    $one_week_ago = $today - (7 * 24 * 60 * 60);

    // Array nama hari dan bulan dalam Bahasa Indonesia
    $dayNames = [
        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 
        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 
        'Saturday' => 'Sabtu'
    ];
    $monthNames = [
        'Jan' => 'Januari', 'Feb' => 'Februari', 'Mar' => 'Maret', 
        'Apr' => 'April', 'May' => 'Mei', 'Jun' => 'Juni', 
        'Jul' => 'Juli', 'Aug' => 'Agustus', 'Sep' => 'September', 
        'Oct' => 'Oktober', 'Nov' => 'November', 'Dec' => 'Desember'
    ];
    
    $time_only = date('H:i', $timestamp);

    // 1. Hari Ini
    if ($timestamp >= $today) {
        return "Hari ini jam " . $time_only;
    } 
    // 2. Kemarin
    else if ($timestamp >= $yesterday) {
        return "Kemarin jam " . $time_only;
    } 
    // 3. Dalam 1 Minggu (Tampilkan Nama Hari)
    else if ($timestamp > $one_week_ago) {
        $dayName = date('l', $timestamp);
        $localDay = $dayNames[$dayName] ?? $dayName;
        return $localDay . " jam " . $time_only;
    }
    // 4. Lebih dari 1 Minggu (Tampilkan Tanggal Penuh)
    else {
        $day = date('d', $timestamp);
        $monthKey = date('M', $timestamp);
        $month = $monthNames[$monthKey] ?? $monthKey;
        $year = date('Y', $timestamp);
        
        if ($year == date('Y')) {
            return "$day $month jam $time_only";
        } else {
            return "$day $month $year jam $time_only";
        }
    }
}


// Fungsi rekursif untuk menampilkan komentar dan balasan sampai tingkat tertentu
// $comments: array berisi komentar yang telah dikelompokkan menurut parent_id
function tampilKomentar($parent_id, $comments, $user_id, $level = 0) {
    if (!isset($comments[$parent_id])) return;
    $max_level = 1; // Batasi balasan sampai 1 tingkat
    foreach ($comments[$parent_id] as $c) {
        $id = (int)$c['id'];
        $role = $c['role'] ?? 'siswa';
        $name = htmlspecialchars($c['nama']);
        if ($role === 'guru') {
            $name .= " <span style='color: #9f7701ff;'>(Guru)</span>";
        }
        $text = nl2br(htmlspecialchars($c['komentar']));
        
        // GUNAKAN FUNGSI BARU DI SINI
        $time = formatRelativeTime($c['created_at']);
        
        $foto = $c['foto'];
        $sudah_lapor = (int)($c['sudah_lapor'] ?? 0);
        ?>
        <div class="komentar" data-id="<?= $id ?>" style="margin-left: <?= max(0, $level * 28) ?>px;">
            <?php if (!empty($foto)): ?>
                <img src="../<?= htmlspecialchars($foto) ?>" class="avatar-img" alt="foto">
            <?php else: ?>
            <?php
            // Fallback avatar: inisial nama dengan warna latar
            $initial = strtoupper(substr($c['nama'], 0, 1));
            $colors = ["#FF5733","#33B5FF","#28A745","#FFC107","#6F42C1","#E83E8C"];
            $bgColor = $colors[$c['id'] % count($colors)];
            ?>

                <div class="avatar-fallback" style="background: <?= $bgColor ?>"><?= htmlspecialchars($initial) ?></div>
            <?php endif; ?>

            <div class="komentar-content">
                <div class="komentar-head">
                    <span class="komentar-header"><?= $name ?></span>
                    <span class="komentar-time"><?= $time ?></span> </div>

                <div class="komentar-text"><?= $text ?></div>

                <div class="komentar-actions">
                    <?php if ($c['user_id'] == $user_id): ?>
                        <form method="get" class="inline-form" onsubmit="return confirm('Hapus komentar ini?');">
                            <input type="hidden" name="delete" value="<?= $id ?>">
                            <button type="submit" class="action-btn delete-btn">Hapus</button>
                        </form>
                    <?php elseif ($sudah_lapor === 0): ?>
                        <form method="get" class="inline-form" onsubmit="return confirmReport(this);">
                            <input type="hidden" name="report" value="<?= $id ?>">
                            <button type="submit" class="action-btn report-btn">Laporkan</button>
                        </form>
                    <?php else: ?>
                        <span class="reported-note">✔ Sudah dilaporkan</span>
                    <?php endif; ?>

                    <?php if ($level < $max_level): ?>
                        <button type="button" class="action-btn reply-toggle">Balas</button>
                    <?php endif; ?>
                </div>

                <?php if ($level < $max_level): ?>
                    <form method="post" class="reply-form" style="display:none;">
                        <input type="hidden" name="parent_id" value="<?= $id ?>">
                        <textarea name="komentar" rows="2" placeholder="Tulis balasan..." required></textarea>
                        <div class="reply-actions">
                            <button type="submit" class="btn-send">Kirim</button>
                            <button type="button" class="btn-cancel">Batal</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <?php
        if ($level < $max_level) {
            tampilKomentar($c['id'], $comments, $user_id, $level + 1);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Diskusi</title>
    <link rel="shortcut icon" href="../logo.png" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/komentar.css">
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.komentar').forEach(function(card) {
                card.addEventListener('click', function(e) {
                    const tag = e.target.tagName;
                    if (['BUTTON','A','INPUT','TEXTAREA','SELECT','LABEL'].includes(tag) || e.target.closest('form')) {
                        return;
                    }
                    document.querySelectorAll('.reply-form').forEach(function(f){ f.style.display = 'none'; });
                    const form = card.querySelector('.reply-form');
                    if (form) {
                        form.style.display = 'block';
                        const ta = form.querySelector('textarea');
                        if (ta) ta.focus();
                    }
                });
                const form = card.querySelector('.reply-form');
                if (form) {
                    form.addEventListener('click', function(ev){ ev.stopPropagation(); });
                    const cancel = form.querySelector('.btn-cancel');
                    if (cancel) cancel.addEventListener('click', function(ev){
                        ev.preventDefault();
                        form.style.display = 'none';
                    });
                }
            });
            document.querySelectorAll('.reply-toggle').forEach(function(btn) {
                btn.addEventListener('click', function(ev) {
                    ev.stopPropagation();
                    document.querySelectorAll('.reply-form').forEach(function(f){ f.style.display = 'none'; });
                    const card = btn.closest('.komentar');
                    const form = card.querySelector('.reply-form');
                    if (form) {
                        form.style.display = 'block';
                        const ta = form.querySelector('textarea');
                        if (ta) ta.focus();
                    }
                });
            });
        });
        function confirmReport(form) {
            return confirm("Apakah kamu yakin akan melaporkan komentar ini?");
        }
        
        // Script untuk mengirim komentar dengan tombol Enter
        const commentInput = document.getElementById('commentInput');
        const newCommentForm = document.getElementById('newCommentForm');

        if (commentInput && newCommentForm) {
            commentInput.addEventListener('keydown', function(event) {
                // Periksa apakah tombol yang ditekan adalah Enter (kode 13)
                if (event.keyCode === 13) {
                    // Jika Shift ditekan, biarkan Enter berfungsi sebagai baris baru
                    if (event.shiftKey) {
                        return;
                    }
                    
                    // Mencegah default action (baris baru)
                    event.preventDefault(); 
                    
                    // Pastikan input tidak kosong sebelum dikirim
                    if (commentInput.value.trim() !== '') {
                        newCommentForm.submit();
                    }
                }
            });
        }
    </script>
</head>
<body>
    <header class="navbar">
        <a href="dashboard.php" class="back-btn">⬅ Kembali</a>
    </header>
    <div class="container">
        <?php if ($login_role === 'guru'): ?>
            <form method="get" onsubmit="return confirm('Yakin ingin menghapus semua komentar?');">
                <input type="hidden" name="delete_all" value="1">
                <button type="submit" class="action-btn delete-btn" style="background:rgb(255, 196, 0);color:#fff;margin:10px 0;">Hapus Semua Komentar</button>
            </form>
        <?php endif; ?>

        <div style="height: 120px;"></div>

        <?php tampilKomentar(null, $comments, $user_id); ?>
    </div>

    <div class="comment-fixed-footer">
        <div class="comment-footer-inner">
            <form method="post" id="newCommentForm">
                <textarea name="komentar" placeholder="Tulis komentar..." required id="commentInput"></textarea>
                <button type="submit" class="btn-primary" id="sendButton">Kirim</button>
            </form>
        </div>
    </div>
</body>
</html>