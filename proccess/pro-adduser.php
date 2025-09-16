<?php

    include "../connection/configurasi.php";

    if(isset($_POST['btn-adduser'])) {

            $username   = $_POST['username'];
            $fullname   = $_POST['nama'];
            $role       = $_POST['role'];
            $password   = $_POST['pw-user']; 
            $cfpassword = $_POST['cf-pw'];
            $security_answer1 = $_POST['security_answer1'];
            $security_answer2 = $_POST['security_answer2'];
            $security_answer3 = $_POST['security_answer3'];

            if(empty($username) || empty($fullname) || empty($role) || empty($password)) {
            
                echo "
                        <script>
                            alert('Semua kolom wajib diisi!');
                            document.location.href='../module/add-user.php';
                        </script>
                    ";
                exit();
            } 

            // var_dump($_POST);
            // exit;

            if($password != $cfpassword) {
                echo 
                "
                    <script>
                        alert('Password Tidak Sesuai !');
                        document.location.href='../module/add-user.php';
                    </script> 
                ";
                exit();
            }

            if (empty($security_answer1) || empty($security_answer2) || empty($security_answer3)) {
                echo "
                    <script>
                        alert('Jawaban pertanyaan keamanan wajib diisi!');
                        document.location.href='../module/add-user.php';
                    </script>
                ";
                exit();
            }

            $query  = "INSERT INTO users(
                username, 
                password, 
                fullname, 
                job_title, 
                join_date, 
                last_activity,
                status,
                security_answer1, 
                security_answer2,
                security_answer3
            ) 
            VALUES(
                '$username', 
                md5('$password'), 
                '$fullname', 
                '$role', 
                NOW(), 
                NOW(), 
                '1',
                md5('$security_answer1'), 
                md5('$security_answer2'),
                md5('$security_answer3')
            )";

            
            $result  = mysqli_query($conn, $query);

            if($result) {
                echo "
                    <script>
                        alert('User berhasil ditambahkan!');
                        document.location.href='../module/daftar-users.php';
                    </script>
                ";
            } 
            else {
                echo "
                    <script>
                        alert('Gagal menambahkan user. Silakan coba lagi.');
                        document.location.href='../module/add-user.php';
                    </script>
                ";

                exit();
            }
            
        
    }
    


?>