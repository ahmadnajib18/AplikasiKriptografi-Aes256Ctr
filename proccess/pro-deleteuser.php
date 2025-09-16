<?php
session_start();
include '../connection/configurasi.php';



// Periksa apakah pengguna memiliki hak akses admin
if ($_SESSION['role'] !== 'Administrator') {
    echo "
        <script>
            alert('Akses ditolak! Hanya admin yang dapat menghapus pengguna.');
            window.location.href = '../module/daftar-users.php';
        </script>
    ";
    exit();
}

$id_user = $_GET['id'];

// var_dump($_GET);
// exit;


// Periksa apakah parameter ID tersedia
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "
        <script>
            alert('ID pengguna tidak ditemukan!');
            window.location.href = '../module/daftar-users.php';
        </script>
    ";
    exit();
}

// Tangkap ID pengguna dari URL dan lakukan sanitasi

// $id_user = intval($_GET['username']);

// Query untuk menghapus data pengguna berdasarkan ID
$query = "DELETE FROM users WHERE username = '$id_user'";
$result = mysqli_query($conn, $query);

if ($result) {
    echo "
        <script>
            alert('Pengguna berhasil dihapus!');
            window.location.href = '../module/daftar-users.php';
        </script>
    ";
} else {
    echo "
        <script>
            alert('Gagal menghapus pengguna!');
            window.location.href = '../module/daftar-users.php';
        </script>
    ";
}

// Tutup koneksi database
mysqli_close($conn);
?>