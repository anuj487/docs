<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MishraSafaSpecialist | Bhairana, Allahabad</title>
    <link rel="shortcut icon" href="logo/Mishra-safa-logo.png" type="image/x-icon">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <!-- Fontawesome -->
    <link rel="stylesheet" href="Fontawesome/css/all.min.css">
    <!-- Glightbox -->
    <link rel="stylesheet" href="Glight-Box/Glight-box-min.css">
    <!-- Swiper -->
    <link rel="stylesheet" href="Swipper/Swipper-bundle.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Geom:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet"> 
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Topbar -->
    <section class="topbar py-3">
        <div class="overlays"></div>
        <div class="container d-flex align-items-center justify-content-between">
            <div class="logo-wrapper">
                <div class="logo-bg">
                    <img src="logo/logo.png" alt="Logo" class="img-fluid" width="200">
                </div>
            </div>
            <div class="topbar-info d-flex align-items-center justify-content-center gap-2">
                <div class="info-item">
                    <div class="icon-circle">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <p>+91-8896841283</p>
                </div>
                <div class="info-item">
                    <div class="icon-circle">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <p>info@mishrasafa.com</p>
                </div>
            </div>
            <div class="social-link">
                <div class="links">
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                </div>
                 <div class="links">
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                </div>
                 <div class="links">
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
                 <div class="links">
                <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Navbar -->
    <header class="navbar-header">
        <nav class="navbar navbar-expand-lg main-nav">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarNavDropdown">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <!-- menu-bar -->
                    <div class="icon">
                        <i class="fa-solid fa-bars"></i>
                    </div>
                    <ul class="navbar-nav mx-auto gap-2">
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about.php">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="our-service.php">Our Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="our-client.php">Our Client</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="#" id="galleryDropdown" role="button"
                               data-bs-toggle="dropdown" aria-expanded="false">
                                Gallery <i class="fa-solid fa-chevron-down"></i>
                            </a>
                            <ul class="dropdown-menu gallery-dropdown" aria-labelledby="galleryDropdown">
                                <li>
                                    <a class="dropdown-item" href="pagadi.php">Pagadi Turban</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#">Punjabi Turban</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">Contact Us</a>
                        </li>
                    </ul>
                </div>

                <div class="btn-wrapper">
                        <a href="login.php" class="quote-btn">
                            <i class="fas fa-sign-in-alt"></i></a>
                        <div class="btn-shape"></div>
                </div>
            </div>
        </nav>
    </header>


    <!---------Slider--------->
    <div id="heroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3500">
    <div class="carousel-inner">

        <!-- Slide 1 -->
        <div class="carousel-item active">
            <img src="sliders/crousel-4.jpg" class="d-block w-100" alt="img">
            <div class="slider-overlay"></div>

            <div class="carousel-caption d-flex flex-column justify-content-center align-items-start">
                <h1 class="animate-text">Welcome to Mishra Safa Specialist.</h1>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
            <img src="sliders/crousel.jpg" class="d-block w-100" alt="img">
            <div class="slider-overlay"></div>

            <div class="carousel-caption d-flex flex-column justify-content-center align-items-start">
                <h1 class="animate-text">Welcome to Mishra Safa Specialist.</h1>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
            <img src="sliders/crousel-2.jpg" class="d-block w-100" alt="img">
            <div class="slider-overlay"></div>

            <div class="carousel-caption d-flex flex-column justify-content-center align-items-start">
                <h1 class="animate-text">Welcome to Mishra Safa Specialist.</h1>
            </div>
        </div>

        <!-- Slide 4 -->
        <div class="carousel-item">
            <img src="sliders/crousel-3.jpg" class="d-block w-100" alt="img">
            <div class="slider-overlay"></div>

            <div class="carousel-caption d-flex flex-column justify-content-center align-items-start">
                <h1 class="animate-text">Welcome to Mishra Safa Specialist.</h1>
            </div>
        </div>

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon slider-control">
            <i class="fa-solid fa-chevron-left"></i>
        </span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon slider-control">
            <i class="fa-solid fa-chevron-right"></i>
        </span>
    </button>

    </div>



    <!--------About-------->
    <section class="about">
            <div class="floating-elements">
                <div class="element element-1"></div>
                <div class="element element-2"></div>
                <div class="element element-3"></div>
            </div>
            
            <div class="container about-container">
                <div class="row align-items-center">
                    <div class="col-lg-6 order-lg-1 order-2">
                        <div class="about-text">
                            <h2 class="title">About Us</h2>
                            <p class="sub-title">
                                Mishra Safa Specialist in Allahabad. We have 11+ years of experience in traditional safas & wedding turbans. Safa is not just a cloth but the pride of Indian culture, especially in Rajasthan & Uttar Pradesh. Turban tying is an art requiring expertise and elegance – and we proudly deliver premium quality, creativity & 100% customer satisfaction in every safa service.
                            </p>
                            
                            <button class="about-btn mt-4">
                            Read more <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-lg-6 order-lg-2 order-1 mb-4 mb-lg-0">
                        <div class="about-img-wrapper">
                            <img src="gallery/about/about-2.jpg" 
                                alt="Mishra Safa Specialist - Traditional Turban" 
                                class="img-fluid about-img">
                        </div>
                    </div>
                </div>
            </div>
    </section>

    <!---------Our Services---------->
    <section class="our-service">
        <div class="overlaysss"></div>
    <div class="container">

            <!-- Section Heading -->
            <div class="our-services-header text-center">
                <h2 class="client-title">Our <span>Services</span></h2>
                <p class="sub-heading">Various Types Of Services</p>
            </div>

            <div class="row justify-content-center mt-4 align-items-start">

                <!-- Left Services List -->
                <div class="col-lg-6">
                    <div class="row">

                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="service-card">
                                <p>Aatishbazi</p>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="service-card">
                                <p>Ghodi</p>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="service-card">
                                <p>D.J. Band Light</p>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="service-card">
                                <p>Photographer</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="service-card">
                                <p>D.J. Rd Light</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="service-card">
                                <p>Paan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Caption Description -->
            <div class="caption-services">
                <p>
                    पगड़ी , आतिशबाज़ी , घोड़ , बघ्घी , छात्र , भंगड़ा , डी.ज , रोड लाइट , 
                    फोटोग्राफर , कार्टून कर्रेंट , पान , फ्रूट्स , मैजिक शो , फ्लावर-लाइट , 
                    बलून डेकोरेशन का भी आर्डर लिया जाता है |
                </p>
            </div>
            </div>
    </section>


    <!-- Our clients -->
    <section class="our-client">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-header">
                        <h2 class="client-title">Our <span>Clients</span></h2>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="client-card">
                        <div class="client-image-wrapper">
                            <img src="gallery\client\clientss.jpg" alt="Mr. Kamlesh Gupta">
                        </div>
                        <div class="client-info">
                            <h4>Mr. Kamlesh Gupta</h4>
                            <p>Hotel Shri Ram, Allahabad, U.P.</p>
                        </div>
                        <span class="quote-icon"><i class="fas fa-quote-right"></i></span>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="client-card">
                        <div class="client-image-wrapper">
                            <img src="gallery\client\clientss.jpg" alt="Mr. Ram Daas Soni">
                        </div>
                        <div class="client-info">
                            <h4>Mr. Ram Daas Soni</h4>
                            <p>Ghurpur, Allahabad, U.P.</p>
                        </div>
                        <span class="quote-icon"><i class="fas fa-quote-right"></i></span>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="client-card">
                        <div class="client-image-wrapper">
                            <img src="gallery\client\clientss.jpg" alt="Mr. Jyoti">
                        </div>
                        <div class="client-info">
                            <h4>Mr. Jyoti</h4>
                            <p>N.C. Continental, Allahabad, U.P.</p>
                        </div>
                        <span class="quote-icon"><i class="fas fa-quote-right"></i></span>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="client-card">
                        <div class="client-image-wrapper">
                            <img src="gallery\client\clientss.jpg" alt="Mr. Vijay Mishra">
                        </div>
                        <div class="client-info">
                            <h4>Mr. Vijay Mishra</h4>
                            <p>Bhadohi, Allahabad, U.P.</p>
                        </div>
                        <span class="quote-icon"><i class="fas fa-quote-right"></i></span>
                    </div>
                </div>
                <div class="w-100 text-center py-2">
                    <a href="our-client.php" class="client-btn">
                            View More
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!----our turban gallery----->
    <section class="hero-swiper">
            <div class="turban-gallery">
                <h2>Turban Gallery</h2>
            </div>

            <div class="container">
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="gallery\Photo\turban-gallery\photo-1.jpg" alt="Traditional turban style 1">
                        </div>
                        <div class="swiper-slide">
                            <img src="gallery\Photo\turban-gallery\photo-2.jpg" alt="Traditional turban style 2">
                        </div>
                        <div class="swiper-slide">
                            <img src="gallery\Photo\turban-gallery\photo-3.jpg" alt="Traditional turban style 3">
                        </div>
                        <div class="swiper-slide">
                            <img src="gallery\Photo\turban-gallery\photo-4.jpg" alt="Traditional turban style 4">
                        </div>
                        <div class="swiper-slide">
                            <img src="gallery\Photo\turban-gallery\photo-5.jpg" alt="Traditional turban style 5">
                        </div>
                        <div class="swiper-slide">
                            <img src="gallery\Photo\turban-gallery\photo-6.jpg" alt="Traditional turban style 5">
                        </div>
                        <div class="swiper-slide">
                            <img src="gallery\Photo\turban-gallery\photo-7.jpg" alt="Traditional turban style 5">
                        </div>
                        <div class="swiper-slide">
                            <img src="gallery\Photo\turban-gallery\photo-8.jpg" alt="Traditional turban style 5">
                        </div>
                        <div class="swiper-slide">
                            <img src="gallery\Photo\turban-gallery\photo-9.jpg" alt="Traditional turban style 5">
                        </div>
                    </div>

                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
    </section>

    <!-------Footer-------->
    <section class="footer pt-5">
        <div class="container">
            <div class="row g-4 aling-items-center">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-about">
                        <img src="gallery\logo\Mishra-safa-logo-1.png" width="150" class="mb-3" alt="Mishra Safa Logo">
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem ratione maiores repudiandae eligendi velit error enim.</p>
                        <div class="social-icons mt-3">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-whatsapp"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About us</a></li>
                        <li><a href="#">Our Clients</a></li>
                        <li><a href="#">Gallery</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Contact Info</h5>
                    <ul class="footer-contact">
                        <li><i class="fas fa-phone-alt"></i> +91 9876543210</li>
                        <li><i class="fas fa-envelope"></i> info@example.com</li>
                        <li><i class="fas fa-map-marker-alt"></i> Lucknow, Uttar Pradesh</li>
                    </ul>
                </div>

               <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Enquiry Form</h5>
                    <form class="footer-form">
                        <div class="form-row">
                            <input type="text" placeholder="Your Name" required>
                            <input type="tel" placeholder="Phone Number" required>
                        </div>
                        <textarea placeholder="Your Message" rows="3" required></textarea>
                        <button type="submit">Send Enquiry</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Bottom -->
    <div class="footer-bottom">
            <div class="container">
                <p><a href="index.php">Mishra Safa</a>. All Rights Reserved.</p>
            </div>
        </div>
    </section>





    <!-- Scripts -->
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="Swipper/Swipper-bundle.min.js"></script>
    <script src="Glight-Box/Glight-box-min.js"></script>
    <script src="Fontawesome/js/all.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
