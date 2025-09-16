<?php
    session_start();

    // if ($_SESSION['role'] !== 'Administrator') {
    //     echo "
    //         <script>
    //             alert('Akses ditolak! Hanya admin yang dapat mengakses fitur ini.');
    //             window.location.href = 'daftar-file.php';
    //         </script>
    //     ";
    //     exit();
    // }
    
    include "../connection/configurasi.php";

    if(!isset($_GET['id']) || $_GET['id']=='') {
        echo "
            <script type='text/javascript'>
                window.location.href='daftar-file.php';
            </script>
        ";
        exit();
    } else {
        $id = $_GET['id'];
        $query = mysqli_query($conn, "SELECT * FROM file WHERE id_file='$id'");
        $data = mysqli_fetch_array($query, MYSQLI_ASSOC);

        $status = '<span class="badge bg-info text-white text-right">Status Tidak Diketahui</span>';
        if($data['status']=='1'){
            $status = '<span class="badge bg-warning text-white text-right">Enkrip</span>';
        } else if($data['status']=='2'){
            $status = '<span class="badge bg-success text-white text-right">Dekrip</span>';
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<?php include "../template/head.php"; ?>

<body class="sb-nav-fixed">
    <?php include "../template/navbar.php"; ?>
    <div id="layoutSidenav">
        <?php include "../template/sidebar.php"; ?>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Detail File</h1>
                    <div class="alert alert-info py-2 px-3 rounded-sm" role="alert"
                        style="font-size: 14px; max-width: 1400px;">
                        <div
                            style="display: inline-flex; align-items: center; font-size: 16px; color: #0d6efd; font-weight: bold;">
                            <i class="fa-solid fa-info" style="margin-right: 4px;"></i>
                            Informasi
                        </div>
                        <br>
                        <span style="color: #2471A3;">
                            Untuk mengunduh file, Anda harus mendekripsi file terlebih dahulu (dengan melakukan klik
                            button
                            "decrypt"). Proses dekripsi file dapat dilakukan jika jawaban verifikasi keamanan
                            Anda valid, dan pengunduhan file hanya dapat dilakukan 1x saja.
                        </span>
                    </div>


                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold">Download</h6>
                        </div>

                        <?php include '../template/alert.php'; ?>

                        <div class="container mt-3">
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-right font-weight-bold">Nama File
                                    Sumber</label>
                                <div class="col-sm-9">
                                    <input type="text" readonly class="form-control-plaintext"
                                        value="<?= $data['file_name_source'] ?>">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-right font-weight-bold">Nama File
                                    Enkripsi</label>
                                <div class="col-sm-9">
                                    <input type="text" readonly class="form-control-plaintext"
                                        value="<?= $data['file_name_finish'] ?>">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-right font-weight-bold">Ukuran File</label>
                                <div class="col-sm-9">
                                    <input type="text" readonly class="form-control-plaintext"
                                        value="<?= $data['file_size'] ?> KB">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-right font-weight-bold">Tanggal
                                    Upload</label>
                                <div class="col-sm-9">
                                    <input type="text" readonly class="form-control-plaintext"
                                        value="<?= date('d M Y H:i', strtotime($data['tgl_upload'])); ?>">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-right font-weight-bold">Keterangan</label>
                                <div class="col-sm-9">
                                    <input type="text" readonly class="form-control-plaintext"
                                        value="<?= $data['keterangan'] ?>">
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-right">&nbsp;</label>
                                <div class="col-sm-9">
                                    <a type="button" class="btn btn-danger mr-1" href="daftar-file.php">Kembali</a>

                                    <?php if (
                                        empty($decrypted_files) &&
                                        (!isset($_SESSION['decrypted_id']) || $_SESSION['decrypted_id'] != $data['id_file'])
                                    ) : ?>
                                    <button type="button" class="btn btn-success"
                                        onclick="showVerificationPopup(<?= $data['id_file']; ?>)">
                                        Decrypt
                                    </button>
                                    <?php endif; ?>

                                    <?php if (isset($_SESSION['decrypted_id']) && $_SESSION['decrypted_id'] == $data['id_file']) : ?>
                                    <a class="btn btn-primary"
                                        href="../proccess/download.php?id=<?= $data['id_file'] ?>&type=dekrip">
                                        <i class="fa-solid fa-download"></i> Download File Dekripsi
                                    </a>

                                    <?php unset($_SESSION['decrypted_id']); ?>
                                    <?php endif; ?>

                                    <?php if (!empty($decrypted_files)) : ?>
                                    <a class="btn btn-primary" href="<?= $decrypted_files[0] ?>" download>
                                        <i class="fa-solid fa-download"></i> Download File
                                    </a>
                                    <?php endif; ?>

                                </div>
                            </div>





                        </div>
                    </div>
                </div>
            </main>

            <?php include "../template/footer.php"; ?>
        </div>
    </div>

    <script>
    function showVerificationPopup(fileId) {
        const verificationPopup = `
        <div id="verificationPopup" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center;">
            <div style="background: white; padding: 20px; border-radius: 10px; max-width: 400px; width: 100%;">
                <h5>Verifikasi Keamanan</h5>
                <p id="securityQuestion"></p>
                <form id="verificationForm" method="POST" action="../proccess/decrypt.php" enctype="multipart/form-data">
                    <input type="hidden" name="file_id" value="${fileId}">
                    <input type="hidden" id="securityQuestionId" name="question_id">
                    <div class="form-group">
                         <div style="position: relative;">
                            <!-- Tipe input default: password -->
                            <input type="password" name="security_answer" id="securityAnswer" class="form-control" placeholder="Jawaban Anda" required>
                            <button type="button" onclick="togglePasswordVisibility()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer;">
                                <i id="toggleIcon" class="fa-regular fa-eye" style="font-size: 14px;"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mt-3 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-danger" onclick="closeVerificationPopup()">Batal</button>
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </form>
            </div>
        </div>`;
        document.body.insertAdjacentHTML('beforeend', verificationPopup);

        const questions = [{
                id: 1,
                text: 'Apa nama sekolah dasar anda?'
            },
            {
                id: 2,
                text: 'Di kota mana anda lahir?'
            },
            {
                id: 3,
                text: 'apa makanan favorit sahabat anda?'
            }
        ];
        const randomQuestion = questions[Math.floor(Math.random() * questions.length)];
        document.getElementById('securityQuestion').innerText = randomQuestion.text;
        document.getElementById('securityQuestionId').value = randomQuestion.id;


        document.getElementById('verificationForm').addEventListener('submit', function(event) {
            setTimeout(function() {
                window.location.href = `../module/form-dekrip.php?id=${fileId}`;
            }, 500);
        });
    }

    function closeVerificationPopup() {
        document.getElementById('verificationPopup').remove();
    }


    function togglePasswordVisibility() {
        const inputField = document.getElementById('securityAnswer');
        const toggleIcon = document.getElementById('toggleIcon');

        if (inputField.type === 'password') {
            inputField.type = 'text';
            toggleIcon.classList.remove('fa-eye'); // Hapus ikon "eye"
            toggleIcon.classList.add('fa-eye-slash'); // Tambahkan ikon "eye-slash"
        } else {
            inputField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash'); // Hapus ikon "eye-slash"
            toggleIcon.classList.add('fa-eye'); // Tambahkan ikon "eye"
        }
    }
    </script>
</body>

</html>