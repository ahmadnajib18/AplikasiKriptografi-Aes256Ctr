<?php
error_reporting(0);
session_start();
include '../connection/configurasi.php';

$_SESSION['respon_info'] = null;
$_SESSION['respon_message'] = null;

$idfile    = trim($_GET['id']);
$type       = trim($_GET['type']);
$query     = "SELECT * FROM `file` WHERE id_file='$idfile'";
$sql       = mysqli_query($conn,$query);

if(mysqli_num_rows($sql)>0){

    $data = mysqli_fetch_array($sql,MYSQLI_ASSOC);

     if ($type == 'dekrip') {
        $cache = "../file_decrypt/" . $data['file_name_source']; 
    } else {
        $cache = $data['file_url'];
    }

    header("Content-Disposition: attachment; filename=\"" . basename($cache) . "\"");
    header("Content-Type: application/force-download");
    header("Content-Length: " . filesize($cache));
    header("Connection: close");
    readfile($cache);
    
    if ($type == 'dekrip') {
            unlink($cache);
        }

        exit();
        
}
else{
    $_SESSION['respon_info'] = 'failed';
    $_SESSION['respon_message'] = 'Maaf, File tidak ditemukan..';

    echo "
        <script type='text/javascript'>
            window.location.href='../module/form-dekrip.php".$idfile."';
        </script>
    ";
    exit();
}
?>