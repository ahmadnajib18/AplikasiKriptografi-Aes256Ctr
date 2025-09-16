<?php
session_start();
include '../connection/configurasi.php';

if(isset($_POST['btn-login'])) {
    
    $user = mysqli_real_escape_string($conn, $_POST['username']);
	$pass = mysqli_real_escape_string($conn, $_POST['password']);

    // var_dump($_POST);
    // exit;

    if(empty($user) || empty($pass)) {
            
        echo "
                <script>
                    alert('Wajib isi Username dan Password!');
                    document.location.href='../index.php';
                </script>
            ";
        exit();
    } 

    $query  = "SELECT * FROM users WHERE username='$user' AND password=md5('$pass') AND status = '1'";
	$sql    = mysqli_query($conn, $query);
	$rows   = mysqli_fetch_array($sql, MYSQLI_ASSOC);

    if ($rows) {
		$_SESSION['username'] = $user;
		$_SESSION['fullname'] = $rows['fullname'];
		$_SESSION['level'] = $rows['STATUS'];
		$_SESSION['role'] = $rows['job_title'];
		header("location: ../module/dashboard.php");
		exit();
	} 
	else {
			echo "<script language=\"JavaScript\">\n";
			echo "alert('Username atau Password Salah!');\n";
			echo "window.location='../index.php'";
			echo "</script>";
		}
}

mysqli_close($conn);
?>