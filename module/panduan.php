<?php
    session_start();
    

    if(!isset($_SESSION['username'])){
        header("location: ../index.php");
        exit();
      }
      
    include "../connection/configurasi.php";

?>

<head>

    <style>
    .carousel-container {
        position: relative;
        width: 100%;
        max-width: 2000px;
        height: 478px;
        margin: 20px auto;
        border: 3px solid black;
        border-radius: 12px;
        overflow: hidden;
        background: #f05a1c;
        text-align: center;
        padding: 10px;
    }

    .carousel-slide {
        display: flex;
        transition: transform 0.5s ease-in-out;
        width: 100%;
    }

    .carousel-image {
        min-width: 100%;
        height: 450px;
        object-fit: contain;
        background-color: #f05a1c;
    }

    .carousel-button {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: transparent;
        border: none;
        font-size: 30px;
        cursor: pointer;
        z-index: 1;
        color: white;
    }

    .carousel-button.left {
        left: 10px;
    }

    .carousel-button.right {
        right: 10px;
    }

    .carousel-indicators {
        text-align: center;
        margin-top: 10px;
    }

    .dot {
        height: 6px;
        width: 28px;
        margin: 0 5px;
        background-color: rgba(255, 255, 255, 0.4);
        display: inline-block;
        border-radius: 5px;
        cursor: pointer;
    }

    .dot.active {
        background-color: rgba(255, 255, 255, 0.9);
    }
    </style>

</head>

<!DOCTYPE html>
<html lang="en">

<?php include "../template/head.php";?>

<script>
let slideIndex = 0;

function updateSlidePosition() {
    const slides = document.querySelector('.carousel-slide');
    const dots = document.querySelectorAll('.dot');
    slides.style.transform = `translateX(-${slideIndex * 100}%)`;

    dots.forEach(dot => dot.classList.remove('active'));
    if (dots[slideIndex]) dots[slideIndex].classList.add('active');
}

function moveSlide(direction) {
    const totalSlides = document.querySelectorAll('.carousel-image').length;
    slideIndex += direction;
    if (slideIndex < 0) slideIndex = totalSlides - 1;
    if (slideIndex >= totalSlides) slideIndex = 0;
    updateSlidePosition();
}

function currentSlide(index) {
    slideIndex = index;
    updateSlidePosition();
}

window.addEventListener('load', () => {
    // Tambah indikator dot secara dinamis sesuai jumlah gambar
    const totalSlides = document.querySelectorAll('.carousel-image').length;
    const indicatorContainer = document.querySelector('.carousel-indicators');
    indicatorContainer.innerHTML = '';

    for (let i = 0; i < totalSlides; i++) {
        const dot = document.createElement('span');
        dot.classList.add('dot');
        dot.setAttribute('onclick', `currentSlide(${i})`);
        indicatorContainer.appendChild(dot);
    }

    updateSlidePosition();
});
</script>



<body class="sb-nav-fixed">

    <?php include "../template/navbar.php";?>

    <div id="layoutSidenav">

        <?php include "../template/sidebar.php";?>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">

                    <h1 class="mt-4">Panduan Aplikasi</h1>
                    <div class="alert alert-info py-2 px-3 rounded-sm" role="alert"
                        style="font-size: 14px; max-width: 1400px;">
                        <div
                            style="display: inline-flex; align-items: center; font-size: 16px; color: #0d6efd; font-weight: bold;">
                            <i class="fa-solid fa-info" style="margin-right: 4px;"></i>
                            Informasi
                        </div>
                        <br>
                        <span style="color: #2471A3;">
                            Panduan ini menyediakan informasi terperinci mengenai penggunaan aplikasi pengamanan file
                        </span>
                    </div>

                    <div class="carousel-container">
                        <button class="carousel-button left" onclick="moveSlide(-1)">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <div class="carousel-slide">
                            <img src="../assets/img/hal6.png" class="carousel-image" alt="Panduan 1">
                            <img src="../assets/img/hal7.png" class="carousel-image" alt="Panduan 2">
                            <img src="../assets/img/hal8.png" class="carousel-image" alt="Panduan 3">
                            <img src="../assets/img/hal9.png" class="carousel-image" alt="Panduan 4">
                            <img src="../assets/img/hal10.png" class="carousel-image" alt="Panduan 5">
                            <img src="../assets/img/hal11.png" class="carousel-image" alt="Panduan 6">
                            <img src="../assets/img/hal12.png" class="carousel-image" alt="Panduan 7">
                        </div>
                        <button class="carousel-button right" onclick="moveSlide(1)">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                        <div class="carousel-indicators"></div>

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