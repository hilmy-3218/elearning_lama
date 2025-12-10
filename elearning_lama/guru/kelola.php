<?php
// Memulai sesi PHP untuk mengakses data login user
session_start();

// Memanggil file koneksi database
require_once("../auth/db.php");

// Mengecek apakah user sudah login atau belum
if (!isset($_SESSION['user_id'])) {
    // Jika belum login, arahkan ke halaman login
    header("Location: ../auth/login.php");
    exit();
}

// Menyimpan ID user dari session ke variabel
$user_id = $_SESSION['user_id'];

// Mengambil semua data user yang sedang login
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id); // Bind parameter id (integer)
$stmt->execute(); // Jalankan query
$user = $stmt->get_result()->fetch_assoc(); // Ambil hasil dalam bentuk array asosiatif
$stmt->close(); // Tutup statement

// Cek apakah role user bukan "guru"
if($user['role'] !== 'guru'){
    // Jika bukan guru, hentikan akses dan tampilkan pesan
    die("Hanya guru yang bisa melihat daftar user.");
}

// Mengecek apakah request datang dari AJAX (melalui parameter GET ?ajax=1)
if(isset($_GET['ajax']) && $_GET['ajax'] == 1){
    
    // Ambil kata kunci pencarian dari input user (jika ada)
    $search = isset($_GET['search']) ? trim($_GET['search']) : "";

    // Jika ada teks pencarian
    if($search){
        // Siapkan query untuk mencari user berdasarkan nama atau email
        $stmt = $conn->prepare("SELECT id, nama, email, role, foto FROM users 
                                WHERE nama LIKE ? OR email LIKE ? 
                                ORDER BY nama ASC");
        // Tambahkan wildcard % agar bisa mencari sebagian teks
        $param = "%".$search."%";
        $stmt->bind_param("ss", $param, $param); // Bind dua parameter string
        $stmt->execute();
        $result = $stmt->get_result(); // Ambil hasil query
        $users_list = $result->fetch_all(MYSQLI_ASSOC); // Ubah jadi array asosiatif
        $stmt->close();
    } 
    // Jika tidak ada pencarian
    else {
        // Ambil semua data user dari database
        $result = $conn->query("SELECT id, nama, email, role, foto FROM users ORDER BY nama ASC");
        $users_list = $result->fetch_all(MYSQLI_ASSOC);
    }

    // Loop untuk menampilkan daftar user dalam bentuk <tr> (baris tabel)
    foreach($users_list as $i => $u){
        echo "<tr>";
        // Kolom nomor urut
        echo "<td data-label='No'>".($i+1)."</td>";

        // Kolom avatar (foto profil atau inisial)
        echo "<td data-label='Avatar'>";
        if($u['foto']){
            // Jika user punya foto, tampilkan gambar
            echo '<img src="../'.htmlspecialchars($u['foto']).'" class="avatar">';
        } else {
            // Jika tidak punya foto, tampilkan avatar inisial dengan warna acak
            $initial = strtoupper(substr($u['nama'], 0, 1)); // Huruf pertama nama
            $colors = ["#FF5733","#33B5FF","#28A745","#FFC107","#6F42C1","#E83E8C"]; // Pilihan warna background
            $bgColor = $colors[$u['id'] % count($colors)]; // Pilih warna berdasarkan ID user
            echo '<div class="avatar" style="background:'.$bgColor.'">'.$initial.'</div>';
        }
        echo "</td>";

        // Kolom nama
        echo "<td data-label='Nama'>".htmlspecialchars($u['nama'])."</td>";
        // Kolom email
        echo "<td data-label='Email'>".htmlspecialchars($u['email'])."</td>";
        // Kolom role (dengan class berbeda sesuai role)
        echo "<td data-label='Role' class='role-".$u['role']."'>".ucfirst($u['role'])."</td>";
        echo "</tr>";
    }

    // Jika tidak ada data user ditemukan
    if(count($users_list) == 0){
        echo "<tr><td colspan='5' style='text-align:center;'>Data tidak ditemukan</td></tr>";
    }

    // Hentikan eksekusi script agar tidak memproses bagian lain
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="../logo.png" type="image/x-icon">
<title>Daftar User</title>
<style>
body { font-family:'Segoe UI', sans-serif; background:#2c3e50; margin:0; padding:0; }
/* -------------------- CONTAINER -------------------- */
.container {
  max-width: 900px;
  margin: 30px auto;
  padding: 20px;

  /* Efek glass modern */
  backdrop-filter: blur(20px) saturate(180%);
  -webkit-backdrop-filter: blur(20px) saturate(180%);
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.15);
  border-radius: 12px;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);
}

/* -------------------- JUDUL -------------------- */
h1 {
  text-align: center;
  color: #00bcd4;
  margin-bottom: 20px;
  text-shadow: 0 0 8px rgba(0, 188, 212, 0.4);
}

/* -------------------- TOMBOL KEMBALI -------------------- */
.back-btn {
  display: inline-block;
  margin-bottom: 15px;
  text-decoration: none;
  color: #fff;
  background: linear-gradient(90deg, #00bcd4, #4a90e2);
  padding: 8px 14px;
  border-radius: 6px;
  transition: 0.3s;
}
.back-btn:hover {
  background: linear-gradient(90deg, #4a90e2, #00bcd4);
  transform: translateY(-2px);
}

/* -------------------- FORM PENCARIAN -------------------- */
.search-form {
  margin-bottom: 15px;
  text-align: right;
}
.search-input {
  padding: 7px 10px;
  border: 1px solid rgba(255, 255, 255, 0.25);
  border-radius: 6px;
  width: 200px;
  background: rgba(255, 255, 255, 0.1);
  color: #fff;
  transition: 0.3s;
}
.search-input:focus {
  border-color: #00bcd4;
  box-shadow: 0 0 8px rgba(0, 188, 212, 0.5);
  outline: none;
}

/* -------------------- TABEL -------------------- */
.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  color: #fff;
}

.table th,
.table td {
  padding: 10px;
  border: 1px solid rgba(255, 255, 255, 0.2);
  text-align: left;
}

.table th {
  background: linear-gradient(90deg, #00bcd4, #4a90e2);
  color: #fff;
  font-weight: 600;
  text-shadow: 0 1px 6px rgba(0, 0, 0, 0.4);
}

.table tr:nth-child(even) {
  background: rgba(255, 255, 255, 0.05);
}

.table tr:hover {
  background: rgba(255, 255, 255, 0.15);
  transition: 0.3s;
}

/* -------------------- AVATAR -------------------- */
.avatar {
  width: 35px;
  height: 35px;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-weight: bold;
  margin-right: 5px;
  background: linear-gradient(135deg, #7b61ff, #00bcd4);
  border: 2px solid rgba(255, 255, 255, 0.3);
  box-shadow: 0 0 10px rgba(123, 97, 255, 0.3);
}

/* -------------------- ROLE -------------------- */
.role-guru {
  color: #ffd700;
  font-weight: bold;
  text-shadow: 0 0 6px rgba(255, 215, 0, 0.5);
}
.role-siswa {
  color: #00e676;
  font-weight: bold;
  text-shadow: 0 0 6px rgba(0, 230, 118, 0.4);
}


@media screen and (max-width: 768px) {
    .table, .table thead, .table tbody, .table th, .table td, .table tr {
        display: block;
        width: 100%;
    }
    .table thead tr { display: none; }
    .table tr { margin-bottom:15px; border-bottom:2px solid #eee; }
    .table td { 
        padding:10px; 
        text-align:right; 
        position: relative; 
    }
    .table td::before {
        content: attr(data-label);
        position: absolute;
        left:10px;
        width:50%;
        text-align:left;
        font-weight:bold;
    }
    .avatar { margin-right:10px; }
}
</style>
</head>
<body>
<!-- Bagian utama container halaman -->
<div class="container">
    <!-- Judul halaman -->
    <h1>Daftar User Hillearn</h1>

    <!-- Tombol untuk kembali ke halaman dashboard -->
    <a href="../dashboard/dashboard.php" class="back-btn">⬅ Kembali ke Dashboard</a>

    <!-- Form pencarian user berdasarkan nama atau email -->
    <div class="search-form">
        <input type="text" id="searchInput" class="search-input" placeholder="Cari nama atau email...">
    </div>

    <!-- Tabel daftar user -->
    <table class="table">
        <thead>
        <tr>
            <th>No</th>
            <th>Avatar</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
        </thead>

        <!-- Bagian isi tabel -->
        <tbody id="userTable">
        <?php
        // Ambil semua data user dari database, urut berdasarkan nama
        $result = $conn->query("SELECT id, nama, email, role, foto FROM users ORDER BY nama ASC");
        // Simpan hasil query ke dalam array asosiatif
        $users_list = $result->fetch_all(MYSQLI_ASSOC);

        // Looping setiap user untuk ditampilkan ke tabel
        foreach($users_list as $i => $u): ?>
            <tr>
                <!-- Kolom nomor urut -->
                <td data-label="No"><?= $i+1 ?></td>

                <!-- Kolom avatar -->
                <td data-label="Avatar">
                    <?php 
                    // Jika user memiliki foto profil, tampilkan gambarnya
                    if($u['foto']){
                        echo '<img src="../'.htmlspecialchars($u['foto']).'" class="avatar">';
                    } else {
                        // Jika tidak ada foto, tampilkan huruf awal nama sebagai avatar dengan warna acak
                        $initial = strtoupper(substr($u['nama'],0,1)); // Ambil huruf pertama nama
                        $colors = ["#FF5733","#33B5FF","#28A745","#FFC107","#6F42C1","#E83E8C"]; // Warna acak
                        $bgColor = $colors[$u['id'] % count($colors)]; // Pilih warna berdasarkan ID user

                        // Tampilkan huruf awal sebagai avatar dengan background warna
                        echo '<div class="avatar" style="background:'.$bgColor.'">'.$initial.'</div>';
                    }
                    ?>
                </td>

                <!-- Kolom nama -->
                <td data-label="Nama"><?= htmlspecialchars($u['nama']) ?></td>

                <!-- Kolom email -->
                <td data-label="Email"><?= htmlspecialchars($u['email']) ?></td>

                <!-- Kolom role (guru/siswa/admin) -->
                <td data-label="Role" class="role-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Bagian JavaScript untuk fitur pencarian AJAX -->
<script>
// Ambil elemen input dan tabel
const searchInput = document.getElementById("searchInput");
const userTable = document.getElementById("userTable");

// Tambahkan event listener ketika pengguna mengetik di input pencarian
searchInput.addEventListener("keyup", function(){
    let keyword = this.value; // Ambil teks yang diketik

    // Kirim permintaan ke server menggunakan fetch (AJAX)
    fetch("?ajax=1&search=" + encodeURIComponent(keyword))
        .then(res => res.text()) // Ubah hasil response menjadi teks (HTML)
        .then(data => {
            // Ganti isi tabel dengan data hasil pencarian dari PHP
            userTable.innerHTML = data;
        });
});
</script>

</body>
</html>
