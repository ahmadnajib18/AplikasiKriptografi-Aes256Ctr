<?php
    session_start();
    include "../connection/configurasi.php";

    if ($_SESSION['role'] !== 'Administrator') {
        echo "
            <script>
                alert('Akses ditolak! Hanya admin yang dapat mengakses Tambah Users.');
                window.location.href = 'daftar-users.php';
            </script>
        ";
        exit();
    }
    
    if(!isset($_SESSION['username'])){
        header("location: ../index.php");
        exit();
      }
?>
<!DOCTYPE html>
<html lang="en">

<?php include "../template/head.php";?>

<body class="sb-nav-fixed">

    <?php include "../template/navbar.php";?>

    <div id="layoutSidenav">

        <?php include "../template/sidebar.php";?>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">

                    <h1 class="mt-4">Add User</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">User Manage</li>
                    </ol>


                    <div class="d-flex justify-content-center">
                        <div class="card mb-4 shadow-sm w-100">
                            <div class="card-header">

                                <h5>Add User</h5>

                            </div>
                            <div class="card-body ">

                                <form action="../proccess/pro-adduser.php" method="POST">

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3 mb-md-0">
                                                <input class="form-control" id="inputFirstName" type="text"
                                                    placeholder="Masukkan username" name="username" />
                                                <label for="inputFirstName">Username</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input class="form-control" id="inputLastName" type="text"
                                                    placeholder="Masukkan nama lengkap" name="nama" />
                                                <label for="inputLastName">Nama lengkap</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <select class="form-select" name="role" id="">
                                            <option disabled">Pilih</option>
                                            <option value="Administrator">Admin</option>
                                            <option value="User">User</option>
                                        </select>
                                        <label for="inputEmail">Role</label>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3 mb-md-0">
                                                <input class="form-control" id="inputPassword" type="password"
                                                    placeholder="Create a password" name="pw-user" />
                                                <label for="inputPassword">Password</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-floating mb-3 mb-md-0">
                                                <input class="form-control" id="inputPasswordConfirm" type="password"
                                                    placeholder="Confirm password" name="cf-pw" />
                                                <label for="inputPasswordConfirm">Confirm Password</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3 mb-md-0">
                                                <input class="form-control" id="inputSecurityAnswer1" type="text"
                                                    placeholder="Jawaban Pertanyaan 1" name="security_answer1" />
                                                <label for="inputSecurityAnswer1">Apa nama sekolah dasar anda?</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input class="form-control" id="inputSecurityAnswer2" type="text"
                                                    placeholder="Jawaban Pertanyaan 2" name="security_answer2" />
                                                <label for="inputSecurityAnswer2">Di kota mana anda lahir?</label>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3 mb-md-0">
                                                <input class="form-control" id="inputSecurityAnswer3" type="text"
                                                    placeholder="Jawaban Pertanyaan 3" name="security_answer3" />
                                                <label for="inputSecurityAnswer3">Apa makanan favorit sahabat
                                                    anda?</label>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="mb-3 row">
                                        <div class="col-sm-9">
                                            <a type="button" class="btn btn-warning mr-1"
                                                href="daftar-users.php">Kembali</a>
                                            <button type="submit" name="btn-adduser" value="adduser"
                                                class="btn btn-success">
                                                Submit
                                            </button>
                                        </div>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <!-- footer awal -->
            <?php include "../template/footer.php";?>
            <!-- footer akhir  -->
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="../js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="../assets/demo/chart-area-demo.js"></script>
    <script src="../assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="../js/datatables-simple-demo.js"></script>

</body>

</html>