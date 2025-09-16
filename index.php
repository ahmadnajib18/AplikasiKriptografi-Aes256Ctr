<?php
session_start();
if (isset($_SESSION['username'])) {
    header("location: module/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Kriptografi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <link href="css/style-login.css" rel="stylesheet" />
</head>

<body>
    <div class="login-container d-flex">
        <!-- Left (Image) -->
        <div class="login-left">
            <img src="assets/img/newwbg.png" alt="Illustration" />
        </div>

        <!-- Right (Form) -->
        <div class="login-right d-flex align-items-center justify-content-center">
            <div class="form text-center">
                <img src="assets/img/logokedua.png" alt="Logo" class="logo-img mb-3" />
                <h3 class="mb-4">Login</h3>
                <form action="proccess/pro-login.php" method="POST">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="username" placeholder="Username" name="username"
                            required />
                        <label for="username">Username</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control" id="password" placeholder="Password" name="password"
                            required />
                        <label for="password">Password</label>
                    </div>
                    <div class="form-button mt-3 d-flex justify-content-center">
                        <button type="submit" class="btn-icon" name="btn-login">
                            <i class="fa-solid fa-right-to-bracket"></i>
                        </button>
                    </div>


                </form>
                <!-- <small class="d-block mt-3">Aplikasi Enkripsi Kriptografi</small> -->
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>