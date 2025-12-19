<?php include("incluide/header.php") ?>
<style>
    .about-services {
        padding: 120px 0;
        background: linear-gradient(135deg, #F8571F1a 0%, #ffffff 100%);
    }


    .about-services::before {
        top: -80px;
        left: -80px;
    }

    .about-services::after {
        bottom: -80px;
        right: -80px;
    }

    .title-design {
        color: #F8571F;
        font-weight: 800;
        font-size: 50px;
        line-height: 1.2;
        position: relative;
        padding-bottom: 15px;
    }

    .title-design::after {
        content: "";
        position: absolute;
        width: 120px;
        height: 5px;
        background: linear-gradient(90deg, #F8571F, #F8571F);
        bottom: 0;
        left: 0;
        border-radius: 5px;
    }

    .sub-title {
        font-size: 17px;
        color: #444;
        line-height: 1.8;
        padding-top: 10px;
    }

    .fancy-img {
        border-radius: 20px;
        width: 100%;
        border: 4px solid #F8571F;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        position: relative;
    }

    .fancy-img:hover {
        transform: scale(1.03) rotate(0.5deg);
        box-shadow: 0 25px 55px rgba(0, 0, 0, 0.12);
    }

    .fade-in {
        opacity: 0;
        transform: translateY(40px);
        animation: fadeInUp 1s forwards;
    }

    .fade-left {
        opacity: 0;
        transform: translateX(40px);
        animation: fadeLeft 1s forwards;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeLeft {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>
<section class="about-services">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="about-text">
                    <h2 class="title-design">
                        About Us for Mishra Safa Specialist.
                    </h2>
                    <p class="sub-title w-100">
                        Introduced to the Mishra Safa Specialist at a very young age and in the field of glamour Safa. In the past decade many Safa of wedding and Beauty queens alike have been shot by the safa who is known to capture not just the outer beauty but also captures the character of his subjects. We believe that art and the creative process in the making of art is very healing and uplifting. Our vision at Expressions And Beyond is to use turban as a form of art to create for our clients which they would love to use in their wedding for social networking or promoting their business. This is an exclusive professional Safa service that gives our clients an opportunity to be part of highly personalized photo shoots. We are looking forward to provide highest quality, creativity, originality and satisfaction in all our Safa services.
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-img">
                    <img src="gallery/about/about-2.jpg"
                        alt="Mishra Safa Specialist - Traditional Turban"
                        class="img-fluid about-img">
                </div>
            </div>
        </div>
    </div>
</section>
<?php include('incluide/footer.php') ?>