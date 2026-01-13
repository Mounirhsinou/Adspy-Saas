<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="login-container">
    <div class="login-box">
        <div class="login-header">
            <div class="icon-circle">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h2>Two-Factor Authentication</h2>
            <p>Please enter the verification code from your authenticator app.</p>
        </div>

        <?php flash('2fa_error'); ?>

        <form action="<?php echo URLROOT; ?>/users/verify_2fa" method="post" class="login-form">
            <div class="form-group">
                <label for="otp_code">Verification Code</label>
                <div class="input-with-icon">
                    <i class="fas fa-key"></i>
                    <input type="text" name="otp_code" id="otp_code"
                        class="<?php echo (!empty($data['otp_err'])) ? 'is-invalid' : ''; ?>" placeholder="000000"
                        maxlength="6" autofocus required autocomplete="one-time-code">
                </div>
                <span class="invalid-feedback">
                    <?php echo $data['otp_err']; ?>
                </span>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Verify & Login</button>
            <p class="text-center mt-3" style="color: var(--text-muted); font-size: 13px;">
                Lost access? Use one of your recovery codes.
            </p>
            <div class="text-center mt-4">
                <a href="<?php echo URLROOT; ?>/users/login" class="back-to-login">
                    <i class="fas fa-arrow-left"></i> Back to Login
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    .login-container {
        min-height: calc(100vh - 80px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .login-box {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        width: 100%;
        max-width: 450px;
        padding: 40px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    .login-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .icon-circle {
        width: 60px;
        height: 60px;
        background: rgba(37, 99, 235, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .icon-circle i {
        font-size: 24px;
        color: var(--primary-color);
    }

    .login-header h2 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .login-header p {
        color: var(--text-muted);
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #fff;
    }

    .input-with-icon {
        position: relative;
    }

    .input-with-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 16px;
    }

    .input-with-icon input {
        width: 100%;
        padding: 12px 15px 12px 45px;
        background: #09090b;
        border: 1px solid #27272a;
        border-radius: 10px;
        color: #fff;
        font-size: 15px;
        transition: all 0.3s ease;
        letter-spacing: 5px;
        text-align: center;
        font-weight: 700;
    }

    .input-with-icon input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1);
        outline: none;
    }

    .input-with-icon input.is-invalid {
        border-color: #ef4444;
    }

    .invalid-feedback {
        color: #ef4444;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    .btn-block {
        width: 100%;
        padding: 12px;
        font-weight: 600;
    }

    .back-to-login {
        color: var(--text-muted);
        text-decoration: none;
        font-size: 14px;
        transition: color 0.3s ease;
    }

    .back-to-login:hover {
        color: #fff;
    }

    .back-to-login i {
        margin-right: 5px;
        font-size: 12px;
    }
</style>

<?php require APPROOT . '/views/inc/footer.php'; ?>