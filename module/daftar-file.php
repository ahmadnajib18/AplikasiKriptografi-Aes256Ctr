<?php
    session_start();
    
    include "../connection/configurasi.php";

    if(!isset($_SESSION['username'])){
        header("location: ../index.php");
        exit();
      }
$selected_year = isset($_GET['periode']) ? $_GET['periode'] : '';

$query_years = "SELECT DISTINCT periode AS tahun FROM file ORDER BY periode DESC";
$result_years = mysqli_query($conn, $query_years);

if (!empty($selected_year)) {
    $sql = "SELECT * FROM file WHERE periode = '$selected_year' ORDER BY id_file DESC";
} else {
    $sql = "SELECT * FROM file ORDER BY id_file DESC";
}
$query = mysqli_query($conn, $sql);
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

                    <h1 class="mt-4">Daftar File</h1>
                    <div class="alert alert-info py-2 px-3 rounded-sm" role="alert"
                        style="font-size: 14px; max-width: 1400px;">
                        <div
                            style="display: inline-flex; align-items: center; font-size: 16px; color: #0d6efd; font-weight: bold;">
                            <i class="fa-solid fa-info" style="margin-right: 4px;"></i>
                            Informasi
                        </div>
                        <br>
                        <span style="color: #2471A3;">
                            Seluruh file yang telah dienkripsi ditampilkan dalam tabel daftar file. Untuk mengakses
                            detail
                            dan mengunduh file, klik button “Detail”. Fitur pemilihan periode dapat membantu Anda
                            mencari file berdasarkan periode tahun file.
                        </span>
                    </div>

                    <form method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="periode" class="form-label fw-bold">Pilih Periode File:</label>
                                <select class="form-select" id="periode" name="periode" onchange="this.form.submit()">
                                    <option value="">Semua Periode</option>
                                    <?php while ($row = mysqli_fetch_assoc($result_years)) : ?>
                                    <option value="<?= $row['tahun']; ?>"
                                        <?= ($row['tahun'] == $selected_year) ? 'selected' : ''; ?>>
                                        <?= $row['tahun']; ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                    </form>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            Daftar File
                        </div>
                        <div class="card-body">

                            <?php
                                if (!empty($selected_year)) {
                                $sql = "SELECT * FROM file WHERE periode = '$selected_year' ORDER BY id_file DESC";
                                    } else {
                                        $sql = "SELECT * FROM file ORDER BY id_file DESC";
                                    }

                                $query = mysqli_query($conn, $sql);

                                if(mysqli_num_rows($query)*1>0){
                            ?>

                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">Detail File</th>
                                        <th class="text-center">Nama File</th>
                                        <th class="text-center">Size</th>
                                        <th class="text-center">Nama File Enkrip</th>
                                        <th class="text-center">Tanggal Upload</th>
                                        <th class="text-center">User</th>
                                        <th class="text-center">Periode File</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                        $counter = 1;
                                        
                                        while ($data = mysqli_fetch_array($query,MYSQLI_ASSOC)){

                                            $status = 'Status Tidak Diketahui';
                                            $size = $data["file_size"];
                                    ?>

                                    <tr>
                                        <td class="text-center align-middle "><?= $counter; ?></td>
                                        <td class="text-center align-middle">
                                            <a class="btn btn-primary btn-sm"
                                                href="form-dekrip.php?module=dekripFile&id=<?=$data['id_file']?>"
                                                role="button">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                                <span>Detail</span></a>
                                        </td>
                                        <td><?= $data['file_name_source']; ?></td>
                                        <td><?= $size; ?> Kb</td>
                                        <td><?= $data['file_name_finish']; ?></td>
                                        <td class="text-center"><?= date('d M Y H:i',strtotime($data['tgl_upload'])); ?>
                                        </td>
                                        <td class="text-center"><?= $data['username']?></td>
                                        <td class="text-center"><?= $data['periode']; ?></td>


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
                            else{

                                $_SESSION['respon_info'] = 'failed';
                                $_SESSION['respon_message'] = 'Maaf, Tidak ada data file yang di enkrip.';

                                include '../template/alert.php';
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