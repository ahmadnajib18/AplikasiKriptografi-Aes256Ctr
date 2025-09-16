<?php
    session_start();
    
    include "../connection/configurasi.php";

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

                    <h1 class="mt-4">Encrypt File</h1>
                    <div class="alert alert-info py-2 px-3 rounded-sm" role="alert"
                        style="font-size: 14px; max-width: 1400px;">
                        <div
                            style="display: inline-flex; align-items: center; font-size: 16px; color: #0d6efd; font-weight: bold;">
                            <i class="fa-solid fa-info" style="margin-right: 4px;"></i>
                            Informasi
                        </div>
                        <br>
                        <span style="color: #2471A3;">
                            Sebelum mengunggah file, pastikan file yang akan dienkripsi sudah benar. Setelah proses
                            unggah berhasil, segera hapus file dari komputer Anda untuk menjaga
                            keamanan data.
                        </span>
                    </div>




                    <div class="d-flex justify-content-center">
                        <div class="card mb-4 shadow-sm w-100">
                            <div class="card-header">

                                <h5>Encrypt</h5>

                            </div>
                            <div class="card-body ">

                                <form id="uploadForm" action="../proccess/encrypt.php" method="POST"
                                    enctype="multipart/form-data" onsubmit="return validateUploadForm()">


                                    <?php include '../template/alert.php'; ?>

                                    <div class="row mb-3">
                                        <div class="">
                                            <div class="form-floating ">
                                                <input class="form-control" id="inputPassword" type="date"
                                                    style="background-color: #e6e6e6;" name="datenow" readonly
                                                    value="<?= date("Y-m-d"); ?>" />
                                                <label for="inputPassword">Tanggal</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="">
                                            <div class="form-floating ">
                                                <input class="form-control text-right" id="inputFile" type="file"
                                                    name="file" />
                                                <label for="inputFile ">File</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="">
                                            <div class="form-floating ">
                                                <input class="form-control" id="inputPassword" type="password"
                                                    placeholder="Create a password" name="pwdfile" />
                                                <label for="inputPassword">Password</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="">
                                            <div>
                                                <textarea class="form-control" id="exampleFormControlTextarea1"
                                                    name="desc" rows="3" placeholder="Deskripsi"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <select class="form-select" id="periodeSelect" name="periode_existing">
                                            <option value="" disabled selected>Pilih Periode</option>
                                            <?php
                                                 $currentYear = date("Y");
                                                for ($year = 2019; $year <= $currentYear; $year++) {
                                                echo "<option value=\"$year\">$year</option>";
                                                }
                                            ?>
                                        </select>
                                        <label for="periodeSelect">Periode</label>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="form-check ms-4">
                                            <input class="form-check-input" type="checkbox" id="confirmDeleteCheckbox">
                                            <label class="form-check-label text-danger" for="confirmDeleteCheckbox">
                                                saya setuju untuk menghapus file setelah proses enkripsi selesai
                                            </label>
                                        </div>
                                    </div>

                                    <div class="mt-4 mb-0">
                                        <div class="d-flex justify-content-end">
                                            <button class="btn btn-success w-20 me-2" type="submit" name="encrypt_now"
                                                value="Enkripsi File"><i class="fa-solid fa-lock me-2"></i>Encrypt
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

    <script>
    function validateUploadForm() {
        // Tampilkan alert saat klik upload
        alert('Setelah proses upload sukses, anda harus hapus file yang telah anda upload.');

        // Ambil checkbox
        var checkbox = document.getElementById('confirmDeleteCheckbox');

        // Kalau checkbox belum dicentang
        if (!checkbox.checked) {
            alert(
                'Anda harus mencentang checkbox bahwa anda setuju untuk menghapus file setelah proses upload selesai.'
            );
            return false; // Batal submit form
        }

        // Kalau checkbox sudah dicentang
        return true; // Lanjutkan submit form
    }
    </script>

    <script>
    document.getElementById('uploadForm').addEventListener('submit', function(event) {
        const selectedPeriode = document.getElementById('periodeSelect').value;
        const newPeriode = document.getElementById('periodeBaru').value.trim();

        if (!selectedPeriode && !newPeriode) {
            alert("Silakan pilih periode atau tambahkan periode baru.");
            event.preventDefault();
            return false;
        }

        if (selectedPeriode && newPeriode) {
            alert("Silakan hanya pilih satu opsi: pilih periode yang ada ATAU tambahkan periode baru.");
            event.preventDefault();
            return false;
        }

        return true;
    });
    </script>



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