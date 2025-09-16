<?php
include "../connection/configurasi.php";

if(isset($_POST['btn-update'])) {

    $username   = $_POST['username'];
    $fullname   = $_POST['nama'];
    $role       = $_POST['role'];
    $password   = $_POST['pw-user']; // Bukan md5 langsung
    $status     = $_POST['status'];

    if(empty($username) || empty($fullname) || empty($role) || empty($status)) {
        echo "
            <script>
                alert('Semua kolom wajib diisi!');
                document.location.href='../module/update-user.php?username=$username&act=edit';
            </script>
        ";
        exit();
    }

    // Siapkan bagian query dinamis
    $fields = "
        fullname = '$fullname', 
        job_title = '$role', 
        join_date = NOW(), 
        last_activity = NOW(), 
        status = '$status'
    ";

    // Tambahkan field password jika diisi
    if (!empty($password)) {
        $hashedPassword = md5($password);
        $fields .= ", password = '$hashedPassword'";
    }

    // Eksekusi query
    $query = "UPDATE users SET $fields WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if($result) {
        echo "
            <script>
                alert('Berhasil Update User!');
                document.location.href='../module/daftar-users.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Gagal Update user. Silakan coba lagi.');
                document.location.href='../module/update-user.php?username=$username&act=edit';
            </script>
        ";
    }
}
?>