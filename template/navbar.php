<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">
</head>

<nav class="sb-topnav navbar navbar-expand navbar-light" style="background-color: #e6e6e6;">
    <!-- Navbar Brand-->
    <div class="user-profile-box d-flex align-items-center ms-2">
        <div class="user-icon position-absolute">
            <i class="fa-solid fa-circle-user fa-2x"></i>
        </div>
        <span class="user-name"><?= $_SESSION['fullname']?></span>
    </div>
    <!-- Sidebar Toggle-->
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href=""><i
            class="fas fa-bars text-black"></i></button>

    <div class="position-absolute top-50 start-50 translate-middle">
        <img src="../assets/img/logokedua.png" alt="Logo" style="width: 90px; height: 37px;">
    </div>

    <div class="d-flex align-items-center ms-2">
        <span style="font-family: 'Poppins', sans-serif; font-size: 19px; color: black;">PT Stretchline</span>

    </div>

    <!-- Navbar-->
    <ul class="navbar-nav d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
        <li class="nav-item dropdown">
            <a class="nav-link " id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false"><i class="fa-solid fa-right-from-bracket text-danger"></i></a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="../proccess/pro-logout.php">Logout</a></li>
            </ul>
        </li>
    </ul>
</nav>
<style>
.user-profile-box {
    background-color: white;
    margin-top: 12px;
    padding: 10px 15px 10px 55px;
    width: 210px;
    height: 36px;
    border-radius: 7px;
    font-family: 'Poppins', sans-serif;
    font-size: 19px;
    font-weight: 500;
    color: black;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.4);
    transition: all 0.3s ease;
    position: relative;
    margin-left: -10px;
}



.user-icon {
    position: absolute;
    top: -8px;
    /* ini yang membuat ikon muncul keluar ke atas */
    left: 10px;
}

.user-icon i {

    color: black;
}

.user-profile-box:hover {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

.user-name {
    white-space: nowrap;
}
</style>