<?php include('incluide/header.php') ?>
<style>
    .modern-contact-section {
        padding: 120px 0;
        position: relative;
        background: linear-gradient(135deg,
                rgba(15, 10, 10, 0.97) 0%,
                rgba(30, 15, 20, 0.95) 50%,
                rgba(15, 10, 10, 0.97) 100%);
        overflow: hidden;
    }

    .contact-bg-elements {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
    }

    .bg-orbital {
        position: absolute;
        border-radius: 50%;
        filter: blur(60px);
        opacity: 0.03;
        animation: orbitalFloat 20s linear infinite;
    }

    .orb-1 {
        width: 400px;
        height: 400px;
        top: 10%;
        left: 5%;
        background: linear-gradient(135deg, #F8571F, #c80035);
        animation-delay: 0s;
    }

    .orb-2 {
        width: 300px;
        height: 300px;
        bottom: 15%;
        right: 10%;
        background: linear-gradient(135deg, #F8571F, #F8571F);
        animation-delay: -5s;
        animation-direction: reverse;
    }

    .orb-3 {
        width: 200px;
        height: 200px;
        top: 50%;
        left: 80%;
        background: linear-gradient(135deg, #F8571F, #F8571F);
        animation-delay: -10s;
    }

    .bg-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(212, 175, 55, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(212, 175, 55, 0.03) 1px, transparent 1px);
        background-size: 50px 50px;
        mask-image: radial-gradient(circle at center, black 30%, transparent 70%);
        animation: gridMove 40s linear infinite;
    }

    .contact-header {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
        z-index: 1;
    }

    .section-label {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
        opacity: 0;
        animation: fadeInUp 0.8s ease 0.2s forwards;
    }

    .label-text {
        font-size: 0.9rem;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #F8571F;
        background: rgba(212, 175, 55, 0.1);
        padding: 8px 20px;
        border-radius: 50px;
        backdrop-filter: blur(10px);
    }

    .label-line {
        width: 40px;
        height: 1px;
        background: linear-gradient(90deg, #F8571F, transparent);
    }

    .contact-heading {
        font-size: clamp(3.5rem, 6vw, 5.5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 25px;
        position: relative;
    }

    .heading-line {
        display: block;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 0.8s ease forwards;
    }

    .heading-line:nth-child(1) {
        animation-delay: 0.4s;
    }

    .heading-line:nth-child(2) {
        animation-delay: 0.6s;
    }

    .heading-line:nth-child(3) {
        animation-delay: 0.8s;
    }

    .heading-line.accent {
        background: linear-gradient(135deg,
                #FFFFFF 0%,
                #F8571F 40%,
                #F8571F 60%,
                #FFFFFF 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        background-size: 200% 200%;
        animation: gradientShift 8s ease infinite, fadeInUp 0.8s ease 0.6s forwards;
    }

    .contact-desc {
        font-size: 1.1rem;
        line-height: 1.7;
        color: rgba(255, 255, 255, 0.7);
        max-width: 600px;
        margin: 0 auto 40px;
        opacity: 0;
        animation: fadeInUp 0.8s ease 1s forwards;
    }

    .form-map-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        position: relative;
        z-index: 1;
    }

    .modern-contact-form {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        padding: 40px;
        border: 1px solid #f8551f77;
        box-shadow: #f8551f77 0 20px 60px #0000004d,
            inset 0 1px 0 #ffffff1a;
        position: relative;
        overflow: hidden;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 0.8s ease 1.2s forwards;
    }

    .modern-contact-form::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg,
                rgba(212, 175, 55, 0.1) 0%,
                rgba(200, 0, 53, 0.05) 100%);
        opacity: 0;
        transition: opacity 0.5s ease;
        z-index: -1;
    }

    .modern-contact-form:hover::before {
        opacity: 1;
    }

    .contact-field {
        border-radius: 16px !important;
        outline: none !important;
        border: 1px solid #F8571F !important;
        padding: 16px 20px !important;
        background: #ffffff0d !important;
        color: #ffffffe6 !important;
        font-size: 1rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(10px);
    }

    .contact-field::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    .contact-field:focus {
        border-color: #F8571F !important;
        background: rgba(212, 175, 55, 0.05) !important;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        transform: translateY(-2px);
    }

    .contact-field:hover:not(:focus) {
        border-color: #F8571F !important;
    }

    /* Enhanced Button */
    .gradient-btn {
        padding: 18px 50px;
        border-radius: 50px;
        background: linear-gradient(135deg,
                #F8571F 0%,
                #F8571F 100%);
        border: none;
        color: #000;
        font-size: 1.1rem;
        font-weight: 700;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        cursor: pointer;
        letter-spacing: 0.5px;
        backdrop-filter: blur(10px);
        opacity: 0;
        animation: fadeInUp 0.8s ease 1.4s forwards;
    }

    .gradient-btn::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg,
                #F8571F 0%,
                #F8571F 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: -1;
    }

    .gradient-btn::after {
        content: '';
        position: absolute;
        inset: -2px;
        border-radius: 52px;
        padding: 2px;
        background: linear-gradient(135deg,
                #F8571F,
                #F8571F,
                #F8571F);
        background-size: 200% 200%;
        -webkit-mask:
            linear-gradient(#fff 0 0) content-box,
            linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: -2;
        animation: borderRotate 3s linear infinite paused;
    }

    .gradient-btn:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow:
            0 20px 40px #f8551f88,
            0 0 0 1px #f8551fa2;
        color: #000;
        letter-spacing: 1px;
    }

    .gradient-btn:hover::before {
        opacity: 1;
    }

    .gradient-btn:hover::after {
        opacity: 1;
        animation-play-state: running;
    }

    .contact-map {
        height: 100%;
        min-height: 500px;
        border-radius: 24px;
        overflow: hidden;
        position: relative;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 0.8s ease 1.2s forwards;
        box-shadow:
            0 20px 60px hsla(0, 0%, 0%, 0.40),
            inset 0 1px 0 #ffffff1a;
        border: 1px solid #f8551f72;
    }

    .contact-map iframe {
        width: 100%;
        height: 100%;
        border: none;
        filter: grayscale(0.2) contrast(1.1);
        transition: filter 0.5s ease;
    }

    .contact-map:hover iframe {
        filter: grayscale(0) contrast(1.2);
    }

    .map-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg,
                rgba(212, 175, 55, 0.1) 0%,
                transparent 50%,
                rgba(200, 0, 53, 0.1) 100%);
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.5s ease;
    }

    .contact-map:hover .map-overlay {
        opacity: 1;
    }

    .contact-info-side {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .contact-info-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 30px;
        border: 1px solid rgba(212, 175, 55, 0.1);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .contact-info-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg,
                rgba(212, 175, 55, 0.1) 0%,
                transparent 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: 0;
    }

    .contact-info-card:hover {
        transform: translateY(-8px);
        border-color: #F8571F;
        box-shadow: 0 20px 40px #00000033;
    }

    .contact-info-card:hover::before {
        opacity: 1;
    }

    .card-icon {
        width: 60px;
        height: 60px;
        background: #f8551f96;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }

    .card-icon svg {
        width: 24px;
        height: 24px;
        fill: #F8571F;
    }




    @media (max-width: 992px) {
        .modern-contact-section {
            padding: 80px 0;
        }

        .form-map-wrapper {
            grid-template-columns: 1fr;
        }

        .contact-map {
            min-height: 400px;
            order: -1;
        }

        .modern-contact-form {
            padding: 30px;
        }
    }

    @media (max-width: 768px) {
        .contact-heading {
            font-size: clamp(2.5rem, 8vw, 3.5rem);
        }

        .contact-desc {
            font-size: 1rem;
        }

        .gradient-btn {
            padding: 16px 40px;
            font-size: 1rem;
        }

        .modern-contact-form {
            padding: 25px 20px;
        }
    }

    @media (max-width: 576px) {
        .section-label {
            flex-direction: column;
            gap: 8px;
        }

        .label-line {
            width: 60px;
        }

        .contact-info-side {
            grid-template-columns: 1fr;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>

<section class="modern-contact-section" id="contact">
    <div class="contact-bg-elements">
        <div class="bg-orbital orb-1"></div>
        <div class="bg-orbital orb-2"></div>
        <div class="bg-orbital orb-3"></div>
        <div class="bg-grid"></div>
    </div>

    <div class="container">
        <div class="contact-header">
            <div class="section-label">
                <span class="label-text fs-1">GET IN TOUCH</span>
                <div class="label-line"></div>
            </div>
        </div>

        <div class="form-map-wrapper">
            <form class="modern-contact-form" id="contactForm">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="text" class="form-control contact-field"
                                placeholder="Your Name" required>
                            <div class="field-focus-line"></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="email" class="form-control contact-field"
                                placeholder="Your Email" required>
                            <div class="field-focus-line"></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="tel" class="form-control contact-field"
                                placeholder="Phone Number">
                            <div class="field-focus-line"></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="text" class="form-control contact-field"
                                placeholder="Subject">
                            <div class="field-focus-line"></div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <textarea class="form-control contact-field" rows="5"
                                placeholder="Your Message" required></textarea>
                            <div class="field-focus-line"></div>
                        </div>
                    </div>

                    <div class="col-12 text-center pt-2">
                        <button type="submit" class="btn gradient-btn">
                            <span class="btn-text">Send Message</span>
                            <span class="btn-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                    <path d="M22 2L11 13M22 2L15 22L11 13M22 2L2 9L11 13"
                                        stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </button>
                    </div>
                </div>
            </form>

            <!-- Enhanced Contact Map -->
            <div class="contact-map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3348.0461301509504!2d81.85862899683923!3d25.44211005193952!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399acaac73542a11%3A0xb0afad1ab74f7243!2sMishra%20Safa%20and%20pagdi%20%7C%20Best%20Safa%20Pagdi%20services%20in%20Prayagraj!5e0!3m2!1sen!2sin!4v1765536091127!5m2!1sen!2sin"
                    width="600"
                    height="450"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                <div class="map-overlay"></div>
            </div>
        </div>
    </div>
</section>
<?php include('incluide/footer.php') ?>