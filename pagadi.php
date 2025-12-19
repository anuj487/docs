<?php include("incluide/header.php") ?>
<style>
    .pagadi-section {
        background: #fff7ef;
        padding: 150px 0;
    }

    .section-title {
        font-size: 48px;
        font-weight: 800;
        background: linear-gradient(135deg, #F8571F, #F8571F);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .section-subtitle {
        font-size: 16px;
        color: #555;
        margin-bottom: 40px;
    }

    .pagadi-card {
        background: #fff;
        max-width: 400px;
        margin: auto;
        cursor: pointer;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        transition: 0.3s ease;
    }

    .pagadi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .img-wrapper {
        width: 100%;
        height: 300px;
        overflow: hidden;
    }

    .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.3s ease;
    }

    .img-wrapper:hover img {
        transform: scale(1.1);
    }

    .pagadi-title {
        font-weight: 700;
        font-size: 18px;
        padding: 12px 0;
        background: linear-gradient(135deg, #F8571F, #F8571F);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
    }
</style>
<section id="pagadi" class="pagadi-section">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Pagadi Turban Gallery</h2>
        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="pagadi-card">
                    <a href="gallery/Photo/photo-1.jpg" class="glightbox" data-gallery="pagadi">
                        <div class="img-wrapper">
                            <img src="gallery/Photo/photo-1.jpg" alt="Pagadi 1">
                        </div>
                    </a>
                    <h5 class="pagadi-title">Designer Pagadi</h5>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pagadi-card">
                    <a href="gallery/Photo/photo-2.jpg" class="glightbox" data-gallery="pagadi">
                        <div class="img-wrapper">
                            <img src="gallery/Photo/photo-2.jpg" alt="Pagadi 2">
                        </div>
                    </a>
                    <h5 class="pagadi-title">Designer Pagadi</h5>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pagadi-card">
                    <a href="gallery/Photo/photo-3.jpg" class="glightbox" data-gallery="pagadi" width="400">
                        <div class="img-wrapper">
                            <img src="gallery/Photo/photo-3.jpg" alt="Pagadi 3">
                        </div>
                    </a>
                    <h5 class="pagadi-title">Designer Pagadi</h5>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pagadi-card">
                    <a href="gallery/Photo/photo-4.jpg" class="glightbox" data-gallery="pagadi">
                        <div class="img-wrapper">
                            <img src="gallery/Photo/photo-4.jpg" alt="Pagadi 3">
                        </div>
                    </a>
                    <h5 class="pagadi-title">Designer Pagadi</h5>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pagadi-card">
                    <a href="gallery/Photo/photo-5.jpg" class="glightbox" data-gallery="pagadi">
                        <div class="img-wrapper">
                            <img src="gallery/Photo/photo-5.jpg" alt="Pagadi 3">
                        </div>
                    </a>
                    <h5 class="pagadi-title">Designer Pagadi</h5>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pagadi-card">
                    <a href="gallery/Photo/photo-6.jpg" class="glightbox" data-gallery="pagadi">
                        <div class="img-wrapper">
                            <img src="gallery/Photo/photo-6.jpg" alt="Pagadi 3">
                        </div>
                    </a>
                    <h5 class="pagadi-title">Designer Pagadi</h5>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pagadi-card">
                    <a href="gallery/Photo/photo-7.jpg" class="glightbox" data-gallery="pagadi">
                        <div class="img-wrapper">
                            <img src="gallery/Photo/photo-7.jpg" alt="Pagadi 3">
                        </div>
                    </a>
                    <h5 class="pagadi-title">Designer Pagadi</h5>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pagadi-card">
                    <a href="gallery/Photo/photo-8.jpg" class="glightbox" data-gallery="pagadi">
                        <div class="img-wrapper">
                            <img src="gallery/Photo/photo-8.jpg" alt="Pagadi 3">
                        </div>
                    </a>
                    <h5 class="pagadi-title">Designer Pagadi</h5>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pagadi-card">
                    <a href="gallery/Photo/photo.jpg" class="glightbox" data-gallery="pagadi">
                        <div class="img-wrapper">
                            <img src="gallery/Photo/photo.jpg" alt="Pagadi 3">
                        </div>
                    </a>
                    <h5 class="pagadi-title">Designer Pagadi</h5>
                </div>
            </div>

        </div>

    </div>
</section>


<?php include('incluide/footer.php') ?>