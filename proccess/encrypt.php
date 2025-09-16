<?php
session_start();
include '../connection/configurasi.php';
include "../proccess/aes.class.php";
include "../proccess/aesctr.class.php";

$_SESSION['respon_info'] = null;
$_SESSION['respon_message'] = null;

if (isset($_POST['encrypt_now'])) {

    $user           = $_SESSION['username'];
    $key = hash('sha256', $_POST["pwdfile"], true); // hasil = 32 byte (256-bit)
    $keytwo         = AesCtr::encrypt($key, 'encryption_master_key', 256); // Enkripsi key untuk disimpan
    $deskripsi      = trim($_POST['desc']);
    $periode        = mysqli_real_escape_string($conn, $_POST['periode_existing']);

    $file_tmpname   = $_FILES['file']['tmp_name'];

    // Nama file
    $file           = rand(1000,100000)."-".$_FILES['file']['name'];
    $new_file_name  = strtolower($file);
    $final_file     = str_replace(' ','-',$new_file_name);

    $size           = filesize($file_tmpname);
    $size2          = $size / 1024; // dalam KB
    $info           = pathinfo($final_file);
    $ext            = $info["extension"];

    if (!in_array($ext, ['docx','doc','txt','pdf','xls','xlsx','ppt','pptx'])) {
        $_SESSION['respon_info'] = 'failed';
        $_SESSION['respon_message'] = 'Maaf, file yang bisa dienkrip hanya word, excel, text, ppt ataupun pdf.';
        echo "<script type='text/javascript'>window.location.href='../module/form-enkrip.php';</script>";
        exit();
    }

    if ($size2 > 20480) {
        $_SESSION['respon_info'] = 'failed';
        $_SESSION['respon_message'] = 'Maaf, file tidak bisa lebih besar dari 20MB.';
        echo "<script type='text/javascript'>window.location.href='../module/form-enkrip.php';</script>";
        exit();
    }

    // Lokasi penyimpanan file terenkripsi
    $upload_folder = "../file_encrypt/"; 
    if (!is_dir($upload_folder)) {
        mkdir($upload_folder, 0777, true);
    }
    $target_file_path = $upload_folder . $final_file;

    // Simpan file upload
    move_uploaded_file($file_tmpname, $target_file_path);

    // Encrypt file
    $file_source = fopen($target_file_path, 'rb+');
    $file_data = fread($file_source, $size);
    rewind($file_source); // Balik ke awal file untuk overwrite
    ftruncate($file_source, 0); // Hapus isi file sebelum tulis baru

    $start_time = microtime(true) * 1000;

    $cipher = AesCtr::encrypt($file_data, $key, 256);
    fwrite($file_source, $cipher);

    $end_time = microtime(true) * 1000;

    fclose($file_source);

    // Simpan informasi ke database
    $sql1 = "INSERT INTO `file` (`username`, `file_name_source`, `file_name_finish`, `file_url`, `file_size`, `password`, `tgl_upload`, `status`, `keterangan`, `periode`)
        VALUES ('$user', '$final_file', '$final_file', '$target_file_path', '$size2', '$keytwo', now(), '1', '$deskripsi','$periode')";
    $query1 = mysqli_query($conn, $sql1);

    $encryption_time_ms = $end_time - $start_time;
    $encryption_seconds = floor($encryption_time_ms / 1000);
    $encryption_milliseconds = $encryption_time_ms % 1000;

    $_SESSION['respon_info'] = 'success';
    $_SESSION['respon_message'] = 'Enkripsi Berhasil dalam ' . $encryption_seconds . ' Detik ' . $encryption_milliseconds . ' Milidetik.';
    echo "<script type='text/javascript'>window.location.href='../module/form-enkrip.php';</script>";
    exit();
}

mysqli_close($conn);
?>