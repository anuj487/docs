<?php include("incluide/header.php"); ?>

<style>
    .login-service {
        min-height: 100vh;
        background:
            linear-gradient(rgba(0, 0, 0, .7), rgba(0, 0, 0, .7)),
            url('sliders/crousel.jpg') center/cover no-repeat;
        display: flex;
        align-items: center;
    }

    .login-card {
        width: 420px;
        margin: auto;
        padding: 40px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, .25);
        box-shadow: 0 30px 70px rgba(0, 0, 0, .6);
        color: #fff;
    }

    .login-card h2 {
        text-align: center;
        font-weight: 800;
        margin-bottom: 30px;
    }

    .form-group {
        position: relative;
        margin-bottom: 25px;
    }

    .form-group input {
        width: 100%;
        padding: 14px 45px 14px 15px;
        background: transparent;
        border: 1px solid rgba(255, 255, 255, .4);
        border-radius: 12px;
        color: #fff;
        outline: none;
    }

    .form-group label {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        font-size: 14px;
        color: rgba(255, 255, 255, .7);
        transition: .3s;
    }

    .form-group input:focus+label,
    .form-group input:valid+label {
        top: -8px;
        background: #F8571F;
        border-radius: 3px;
        padding: 10px 6px;
        font-size: 16px;
        color: #fff;
    }

    .toggle-pass {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 14px;
        color: #F8571F;
    }

    .login-btn {
        width: 100%;
        padding: 14px;
        border-radius: 14px;
        border: none;
        background: linear-gradient(135deg, #F8571F, #F8571F);
        font-weight: 700;
        color: #fff;
        cursor: pointer;
        transition: .3s all ease;
    }

    .login-btn:hover {
        transform: translateY(-2px);
    }

    .msg {
        margin-top: 15px;
        font-size: 14px;
        display: none;
    }

    .msg.error {
        color: #F8571F;
    }

    .msg.success {
        color: #F8571F;
    }

    .loading {
        pointer-events: none;
        opacity: .7;
    }
</style>

<section class="login-service">
    <div class="login-card">
        <h2>Secure Login</h2>

        <form id="loginForm">
            <div class="form-group">
                <input type="text" id="username" required>
                <label>Username</label>
            </div>

            <div class="form-group">
                <input type="password" id="password" required>
                <label>Password</label>
            </div>

            <button class="login-btn" type="submit">Login</button>
            <div class="msg" id="msg"></div>
        </form>
    </div>
</section>


<?php include("incluide/footer.php"); ?>