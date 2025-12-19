<?php include("incluide/header.php") ?>
<style>
    .client-section {
        background: #F8571F1d;
        padding: 120px 0;
    }

    .title-design {
        font-size: 50px;
        font-weight: 800;
        background: linear-gradient(135deg, #F8571F, #F8571F);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        position: relative;
        display: inline-block;
        margin-bottom: 50px;
    }

    .title-design::after {
        content: "";
        position: absolute;
        background: linear-gradient(135deg, #F8571F, #F8571F);
        bottom: -10px;
        left: 0;
        width: 100%;
        height: 5px;
        border-radius: 5px;
    }

    .client-card {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .client-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .client-card h5 {
        font-weight: 700;
        font-size: 18px;
        background: linear-gradient(135deg, #F8571F, #F8571F);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 8px;
    }

    .client-card p {
        font-size: 14px;
        color: #555;
    }

    @media (max-width: 992px) {
        .title-design {
            font-size: 40px;
        }

        .title-design::after {
            width: 60px;
            height: 4px;
            bottom: -8px;
        }
    }
</style>
<section class="client-section">
    <div class="container">
        <!-- Section Title -->
        <div class="text-center mb-5">
            <h2 class="title-design">Our Clients</h2>
        </div>

        <!-- Client Cards -->
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Vijay Mishra</h5>
                    <p>Bhadohi, Allahabad, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Kamlesh Gupta</h5>
                    <p>Hotel Shri Ram, Allahabad, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Jyoti</h5>
                    <p>N.C. Contirental, Allahabad, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Padum Jaiswal</h5>
                    <p>Jaiswal Samuhik, Allahabad, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Ram Daas Soni</h5>
                    <p>Ghurpur, Allahabad, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. P.K. Mishra</h5>
                    <p>Rudhrapuram, Allahabad, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Satish Kumar Keserwani</h5>
                    <p>Jasra, Allahabad, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Kamlesh Jaiswal</h5>
                    <p>Hotel U.K. Civil line, Allahabad, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Raju Keserwani</h5>
                    <p>Rambhawan, Allahabad, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Sunny Goyal</h5>
                    <p>Meena Baza, Civil line, Allahabad, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Sanjay</h5>
                    <p>Hotel Prayag, Allahabad, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Dr. A.K. Agrawal</h5>
                    <p>23 Batch, Allahabad, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Rajesh Kesari</h5>
                    <p>Maimudganj, Varansi, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Sandeep Sihna</h5>
                    <p>Varansi, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Kamlesh Gupta</h5>
                    <p>Basti, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Nomit</h5>
                    <p>Lucknow, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Rakesh</h5>
                    <p>Gorakhpur, U.P.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="client-card">
                    <h5>Mr. Ashok Mehnotra</h5>
                    <p>Gaziyabad, Delhi</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('incluide/footer.php') ?>