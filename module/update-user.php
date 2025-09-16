<?php

    session_start();

    include "../connection/configurasi.php";

    if ($_SESSION['role'] !== 'Administrator') {
        echo "
            <script>
                alert('Akses ditolak! Hanya admin yang dapat mengakses Hapus Users.');
                window.location.href = 'daftar-users.php';
            </script>
        ";
        exit();
    }

    
    if(!isset($_SESSION['username'])){
        header("location: ../index.php");
        exit();
      }


    if(!isset($_GET['username']) || $_GET['username']=='' AND $_GET['act']=='edit'){

    echo "
    <script type='text/javascript'>
    window.location.href = 'media.php?module=user';
    </script>
    ";
    exit();
    }

    $username = $_GET['username'];

    // var_dump($_GET);
    // exit();

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $data = mysqli_fetch_array($query,MYSQLI_ASSOC);


    $status = '<span class="badge bg-info text-white text-right">Status Tidak Diketahui</span>';
    if($data['STATUS']=='1'){
    $status = '<span class="badge bg-success text-white text-right small">Active</span>';
    }
    else if($data['STATUS']=='2'){
    $status = '<span class="badge bg-warning text-white text-right small">InActive</span>';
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

                    <h1 class="mt-4">Update User</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">User Manage</li>
                    </ol>


                    <div class="d-flex justify-content-center">
                        <div class="card mb-4 shadow-sm w-100">
                            <div class="card-header">

                                <h5>Update User <?= $status;?></h5>

                            </div>
                            <div class="card-body ">

                                <form action="../proccess/pro-updateuser.php" method="post">

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3 mb-md-0">
                                                <input class="form-control" id="inputFirstName" type="text"
                                                    placeholder="Masukkan username" name="username"
                                                    value="<?= $data['username']?>" readonly
                                                    style="background-color: #e6e6e6;" />
                                                <label for="inputFirstName">Username</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input class="form-control" id="inputLastName" type="text"
                                                    placeholder="Masukkan nama lengkap" name="nama"
                                                    value="<?= $data['fullname'];?>" />
                                                <label for="inputLastName">Nama lengkap</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <select class="form-select" name="role" id="">
                                            <option disabled">Pilih</option>
                                            <option value="Administrator"
                                                <?php if($data['job_title']=='Administrator'){ echo "selected"; }?>>
                                                Admin
                                            </option>
                                            <option value="User"
                                                <?php if($data['job_title']=='User'){ echo "selected"; }?>>User
                                            </option>
                                        </select>
                                        </select>
                                        <label for="inputEmail">Role</label>
                                    </div>

                                    <div class="form-floating mb-3 ">
                                        <input class="form-control" id="inputPassword" type="password"
                                            placeholder="Create a password" name="pw-user" />
                                        <label for="inputPassword">Password</label>
                                    </div>


                                    <div class="mb-3 row">
                                        <label for="Status"
                                            class="col-sm-3 col-form-label text-right font-weight-bold">Status</label>
                                        <div class="col-sm-5 mt-3">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="status"
                                                    id="inlineRadio1" value="1"
                                                    <?php if($data['STATUS']== 1) { echo "checked"; }?>>
                                                <label class="form-check-label" for="inlineRadio1">Aktif</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="status"
                                                    id="inlineRadio2" value="2"
                                                    <?php if($data['STATUS']== 2) { echo "checked"; }?>>
                                                <label class="form-check-label" for="inlineRadio2">NonAktif</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <div class="col-sm-9">
                                            <a type="button" class="btn btn-warning mr-1"
                                                href="daftar-users.php">Kembali</a>
                                            <button type="submit" name="btn-update" value="" class="btn btn-success">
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