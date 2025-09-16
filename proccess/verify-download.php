<?php
// session_start();
// include "../connection/configurasi.php";

// if (!isset($_POST['file_id']) || !isset($_POST['security_answer']) || !isset($_POST['question_id'])) {
//     echo "
//         <script>
//             alert('Permintaan tidak valid.');
//             window.location.href = '../module/daftar-file.php';
//         </script>
//     ";
//     exit();
// }

// $fileId = $_POST['file_id'];
// $securityAnswer = md5($_POST['security_answer']);
// $questionId = $_POST['question_id'];

// // Ambil data pengguna berdasarkan sesi login
// $username = $_SESSION['username'];
// $queryUser = mysqli_query($conn, "SELECT security_answer1, security_answer2 FROM users WHERE username='$username'");
// $userData = mysqli_fetch_assoc($queryUser);

// if (!$userData) {
//     echo "
//         <script>
//             alert('Pengguna tidak ditemukan.');
//             window.location.href = '../module/daftar-file.php';
//         </script>
//     ";
//     exit();
// }

// // Periksa jawaban keamanan
// $isAnswerCorrect = false;
// if ($questionId == 1 && $securityAnswer == $userData['security_answer1']) {
//     $isAnswerCorrect = true;
// } elseif ($questionId == 2 && $securityAnswer == $userData['security_answer2']) {
//     $isAnswerCorrect = true;
// }

// if ($isAnswerCorrect) {
//     // Kirim alert terlebih dahulu dan lakukan download
//     echo "
//         <script>
//             alert('Verifikasi berhasil! File akan segera diunduh.');
//             window.location.href = '../proccess/download.php?type=dekrip&id=$fileId'; // Proses download
//             setTimeout(function() {
//                 window.location.href = '../module/daftar-file.php'; // Redirect ke daftar-file
//             }, 1000); // Delay 1 detik untuk memastikan download dimulai
//         </script>
//     ";
//     exit();
// } else {
//     echo "
//         <script>
//             alert('Jawaban keamanan salah!');
//             window.location.href = '../module/daftar-file.php';
//         </script>
//     ";
//     exit();
// }
?>