<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion" style="background-color:#e6e6e6;">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <!-- <hr class="hr-profil"> -->
                <!-- Card Wrapper untuk semua menu -->
                <div class="sidebar-card">

                    <!-- Garis khusus atas -->
                    <!-- Dashboard -->
                    <a class="nav-link" href="dashboard.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>



                    <!-- Data Monitoring (Dropdown) -->
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts"
                        aria-expanded="false" aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-folder-tree"></i></div>
                        Data Monitoring
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>

                    <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne"
                        data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="form-enkrip.php">
                                <i class="fa-solid fa-file-arrow-up"
                                    style="color: #b3b3b3; margin-right: 8px;"></i>Encrypt
                            </a>
                            <a class="nav-link" href="daftar-file.php">
                                <i class="fa-solid fa-file-shield" style="color: #b3b3b3; margin-right: 8px;"></i>
                                View
                            </a>
                        </nav>
                    </div>



                    <!-- Kelola User -->
                    <a class="nav-link" href="daftar-users.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-users"></i></div>
                        Kelola User
                    </a>



                    <!-- Kelola Kunci -->
                    <a class="nav-link" href="panduan.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-circle-info"></i></div>
                        Panduan Aplikasi
                    </a>


                </div>

                <!-- Style -->
                <style>
                /* Garis tebal di atas */
                .hr-profil {
                    border: none;
                    border-top: 5px solid #000;
                    margin: 2rem 1rem 1rem 1rem;
                }

                /* Garis pemisah menu */
                .sb-sidenav hr {
                    margin: 0.2rem 0.7rem;
                    border: none;
                    border-top: 2px solid #000;
                }

                /* Card pembungkus menu */
                .sidebar-card {
                    background-color: #fff;
                    border-radius: 11px;
                    padding: 0.5rem 0;
                    margin: 0.5rem;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
                    height: 615px;
                }

                /* Menu utama */
                .sidebar-card .nav-link {
                    border-radius: 0;
                    margin: 0;
                    padding: 5px 10px;
                    color: #333;
                    font-weight: 420;
                    display: flex;
                    align-items: center;
                    transition: all 0.2s ease-in-out;
                }

                .sidebar-card .nav-link:hover {
                    background-color: #f5f5f5;
                    color: #000;
                }

                .sb-nav-link-icon {
                    margin-right: 10px;
                    width: 20px;
                    display: flex;
                    justify-content: center;
                }

                /* Nested menu (Dropdown) */
                .sb-sidenav-menu-nested .nav-link {
                    background: none !important;
                    box-shadow: none !important;
                    margin: 0;
                    padding-left: 2.5rem;
                    font-size: 0.95rem;
                    color: #666;
                }

                .sb-sidenav-menu-nested .nav-link:hover {
                    color: #000;
                    background-color: #f1f1f1;
                }
                </style>

            </div>
        </div>
    </nav>
</div>