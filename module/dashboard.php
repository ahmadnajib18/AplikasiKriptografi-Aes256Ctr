<?php

    session_start();

    include "../connection/configurasi.php";
    include "../waktu.php";
    
    if(!isset($_SESSION['username'])){
        header("location: ../index.php");
        exit();
      }


    
    $query = mysqli_query($conn,"SELECT count(*) totaluser FROM users");
    $datauser = mysqli_fetch_array($query,MYSQLI_ASSOC);

    $query = mysqli_query($conn, "SELECT count(*) AS totalfiles FROM file");
    $datafiles = mysqli_fetch_array($query, MYSQLI_ASSOC);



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
                <div class="container-fluid px-4 " style=" background-color: white; border-radius: none;">
                    <div class="card mb-4 text-white text-center" style="background-color: #000; border-radius: 16px;">
                        <div class="card-body py-5">
                            <h1 class="display-7 fw-bold">Aplikasi Pengamanan File⚡</h1>
                            <p class="lead mb-0 fs-6">Solusi aman untuk penyimpanan dan akses file dengan standar
                                keamanan
                                AES-256 CTR</p>

                            <img src="../assets/img/card2.png" alt="Lock Icon"
                                style="position: absolute; top: 38px; right: -7px; width: 150px; height: 160px;">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-3 col-md-4 col-sm-6">
                            <div class="card text-white mb-4"
                                style="background-color: #007bff; border: 1px solid black;">
                                <div class="card-body fw-bold">Total User</div>
                                <div class="card-footer d-flex align-items-center justify-content-between"
                                    style="background-color: #007bff;  border-top: 1px solid white;">
                                    <a class="small text-white">Total <?= $datauser['totaluser'] ?></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-4 col-sm-6">
                            <div class="card text-white mb-4"
                                style="background-color: #ffc107; border: 1px solid black;">
                                <div class="card-body fw-bold">Total File</div>
                                <div class="card-footer d-flex align-items-center justify-content-between"
                                    style="background-color: #ffc107; border-top: 1px solid white;">
                                    <a class="small text-white">Total <?= $datafiles['totalfiles'] ?></a>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div>
                                <h3>
                                    <strong>
                                        <?= $keteranganWaktu . ' ' . $_SESSION['fullname']; ?> 👋🏼
                                    </strong>
                                </h3>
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