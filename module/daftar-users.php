<?php
    session_start();
    
    if ($_SESSION['role'] !== 'Administrator') {
        echo "
            <script>
                alert('Akses ditolak! Hanya admin yang dapat mengakses halaman kelola user.');
                window.location.href = 'dashboard.php';
            </script>
        ";
        exit();
    }

    if(!isset($_SESSION['username'])){
        header("location: ../index.php");
        exit();
      }
      
    include "../connection/configurasi.php";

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

                    <h1 class="mt-4">Kelola User</h1>
                    <div class="alert alert-info py-2 px-3 rounded-sm" role="alert"
                        style="font-size: 14px; max-width: 1400px;">
                        <div
                            style="display: inline-flex; align-items: center; font-size: 16px; color: #0d6efd; font-weight: bold;">
                            <i class="fa-solid fa-info" style="margin-right: 4px;"></i>
                            Informasi
                        </div>
                        <br>
                        <span style="color: #2471A3;">
                            Fitur kelola user ini dirancang khusus untuk pengguna dengan status administrator. Dengan
                            hak akses ini, Anda dapat mengelola seluruh akun pengguna, mulai dari pembuatan akun,
                            pembaruan data, penonaktifan sementara, hingga penghapusan permanen akun.
                        </span>
                    </div>


                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="">
                                <a class="btn btn-success btn-small" style="float:right;" href="add-user.php"><i
                                        class="fa-solid fa-user-plus me-2"></i>Add User</a>
                            </div>
                        </div>
                        <div class="card-body">

                            <?php

                                $sql = "SELECT * FROM users Order By username DESC";
                                $query = mysqli_query($conn, $sql);

                                if(mysqli_num_rows($query)*1>0){
                                    
                            ?>

                            <table class="table table-striped" id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th class="text-center align-middle">No</th>
                                        <th class="text-center align-middle">Name</th>
                                        <th class="text-center align-middle">Role</th>
                                        <th class="text-center align-middle">Status</th>
                                        <th class="text-center align-middle">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $counter = 1;
                                        
                                        while ($data = mysqli_fetch_array($query,MYSQLI_ASSOC)){

                                            $status = 'Status Tidak Diketahui'; // Default jika status tidak dikenali atau kosong
                                            if (isset($data['STATUS'])) {
                                                if ($data['STATUS'] == '1') {
                                                    $status = '<span class="badge bg-success text-white">Active</span>';
                                                } elseif ($data['STATUS'] == '2') {
                                                    $status = '<span class="badge bg-warning text-white">InActive</span>';
                                                }
                                            }
                                    ?>
                                    <tr>
                                        <td><?= $counter; ?></td>
                                        <td class="text-center"><?= $data['fullname']; ?></td>
                                        <td class="text-center"><?= $data['job_title']; ?></td>
                                        <td class="text-center"><?= $status; ?></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center">

                                                <a class="btn btn-primary mx-2"
                                                    href="update-user.php?module=userForm&act=edit&username=<?=$data['username'];?>"><i
                                                        class="fa-solid fa-user-pen"></i></a>

                                                <a class="btn btn-danger mx-2"
                                                    href="../proccess/pro-deleteuser.php?username=<?= $data['username']; ?>"
                                                    onclick="return confirm('Apakah Anda Ingin Menghapus? <?=$data['username'];?>');">
                                                    <i class="fa-solid fa-user-xmark"></i></a>

                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                        $counter++;
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <?php
                             } 
                        ?>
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