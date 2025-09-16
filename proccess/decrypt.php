<?php
error_reporting(0);
session_start();

include "../connection/configurasi.php";
include "../proccess/aes.class.php";
include "../proccess/aesctr.class.php";

$idfile = trim($_POST['file_id']);
$question_id = trim($_POST['question_id']);
$security_answer = trim($_POST['security_answer']);

$hashed_answer = md5($security_answer);

$username = $_SESSION['username'];
$query_user = "SELECT * FROM `users` WHERE `username` = '$username'";
$result_user = mysqli_query($conn, $query_user);

if (mysqli_num_rows($result_user) > 0) {
    $user_data = mysqli_fetch_array($result_user, MYSQLI_ASSOC);
    $expected_answer = ($question_id == 1) ? $user_data['security_answer1'] : (($question_id == 2) ? $user_data['security_answer2'] : $user_data['security_answer3']);

    if ($hashed_answer !== $expected_answer) {
        $_SESSION['respon_info'] = 'failed';
        $_SESSION['respon_message'] = 'Jawaban keamanan tidak sesuai.';
        echo "<script>alert('Verifikasi Gagal, Jawaban anda salah.'); window.location.href='../module/form-dekrip.php?id=".$idfile."';</script>";
        exit();
    }
} else {
    $_SESSION['respon_info'] = 'failed';
    $_SESSION['respon_message'] = 'Pengguna tidak ditemukan.';
    echo "<script>alert('Pengguna tidak ditemukan.'); window.location.href='../module/form-dekrip.php?id=".$idfile."';</script>";
    exit();
}

$query = "SELECT * FROM `file` WHERE id_file='$idfile'";
$sql = mysqli_query($conn, $query);

if (mysqli_num_rows($sql) > 0) {
    $data = mysqli_fetch_array($sql, MYSQLI_ASSOC);

    $file_path = $data["file_url"];
    $keytwo = $data["password"];
    $key = AesCtr::decrypt($keytwo, 'encryption_master_key', 256);
    $file_name = $data["file_name_source"];

    if (!file_exists($file_path)) {
        $_SESSION['respon_info'] = 'failed';
        $_SESSION['respon_message'] = 'File tidak ditemukan.';
        echo "<script>window.location.href='../module/daftar-file.php';</script>";
        exit();
    }

    ini_set('max_execution_time', -1);
    ini_set('memory_limit', -1);

    $start_time = microtime(true) * 1000;

    $fopen1 = fopen($file_path, "rb");
    $encrypted_data = fread($fopen1, filesize($file_path));
    fclose($fopen1);

    $plain = AesCtr::decrypt($encrypted_data, $key, 256);

    $end_time = microtime(true) * 1000;

    // Simpan hasil dekripsi ke folder file_decrypt
    $folder_decrypt = "../file_decrypt/";
    if (!is_dir($folder_decrypt)) {
        mkdir($folder_decrypt, 0777, true);
    }

    $save_path = $folder_decrypt . $file_name;
    file_put_contents($save_path, $plain);

    // Update status file
    $query2 = "UPDATE file SET status='2' WHERE id_file='$idfile'";
    mysqli_query($conn, $query2);

    $decryption_time = $end_time - $start_time;
    $decryption_seconds = floor($decryption_time / 1000);
    $decryption_milliseconds = round($decryption_time % 1000);

    $_SESSION['respon_info'] = 'success';
    $_SESSION['respon_message'] = 'Dekripsi Berhasil dalam ' . $decryption_seconds . ' Detik ' . $decryption_milliseconds . ' Milidetik.';
    $_SESSION['decrypted_id'] = $idfile;


    echo "<script>window.location.href='../module/form-dekrip.php?id=".$idfile."';</script>";
    exit();
} else {
    $_SESSION['respon_info'] = 'failed';
    $_SESSION['respon_message'] = 'File tidak ditemukan atau ID file tidak valid.';
    echo "<script>window.location.href='../module/form-dekrip.php';</script>";
    exit();
}

mysqli_close($conn);
?>