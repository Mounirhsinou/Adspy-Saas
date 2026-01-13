<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="auth-bg">
    <div class="bg-glow"></div>
</div>

<style>
    /* Modern Background System (Synced across site) */
    .auth-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        background: radial-gradient(circle at 50% 50%, #0f172a 0%, #020617 100%);
        overflow: hidden;
    }

    .auth-bg::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: url('https://grainy-gradients.vercel.app/noise.svg');
        opacity: 0.05;
        filter: contrast(120%) brightness(120%);
        pointer-events: none;
    }

    .bg-glow {
        position: absolute;
        bottom: 15%;
        left: 15%;
        width: 800px;
        height: 800px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.1) 0%, transparent 70%);
        filter: blur(100px);
        animation: slowFloat 25s infinite alternate ease-in-out;
        will-change: transform;
    }

    @keyframes slowFloat {
        0% {
            transform: translate(-10%, -10%) scale(1);
        }

        100% {
            transform: translate(10%, 10%) scale(1.1);
        }
    }

    /* Reveal Animation */
    .reveal {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1),
            transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .reveal.revealed {
        opacity: 1;
        transform: translateY(0);
    }

    /* Premium Auth Card */
    .auth-card {
        background: rgba(255, 255, 255, 0.02);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 32px;
        padding: 50px 40px;
        box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.4);
        width: 100%;
        text-align: center;
    }

    .auth-card h2 {
        font-size: 32px;
        font-weight: 800;
        letter-spacing: -1px;
        margin-bottom: 8px;
    }

    .auth-input {
        width: 100%;
        background: rgba(255, 255, 255, 0.03) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-radius: 14px !important;
        padding: 14px 16px !important;
        color: #fff !important;
        font-size: 15px !important;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
        margin-top: 8px;
    }

    .auth-input:focus {
        background: rgba(255, 255, 255, 0.05) !important;
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15) !important;
        outline: none;
    }

    .input-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.6);
        text-align: left;
    }

    .error-msg {
        color: #ef4444;
        font-size: 12px;
        margin-top: 4px;
        display: block;
        min-height: 18px;
        text-align: left;
    }

    .auth-btn {
        width: 100%;
        padding: 16px !important;
        border-radius: 14px !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        margin-top: 10px;
    }

    /* Password Strength Indicator */
    .strength-meter {
        display: flex;
        gap: 6px;
        margin-top: 10px;
        margin-bottom: 8px;
    }

    .strength-bar {
        height: 4px;
        flex: 1;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .strength-text {
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        margin-bottom: 15px;
        transition: color 0.3s;
    }

    .strength-weak {
        background: #ef4444 !important;
        box-shadow: 0 0 10px rgba(239, 68, 68, 0.2);
    }

    .strength-medium {
        background: #f59e0b !important;
        box-shadow: 0 0 10px rgba(245, 158, 11, 0.2);
    }

    .strength-strong {
        background: #10b981 !important;
        box-shadow: 0 0 10px rgba(16, 185, 129, 0.2);
    }

    /* Custom Checkbox */
    .terms-check {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
        padding: 12px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        transition: all 0.3s ease;
        text-align: left;
    }

    .terms-check:hover {
        background: rgba(255, 255, 255, 0.04);
        border-color: rgba(37, 99, 235, 0.2);
    }

    .terms-check input {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        cursor: pointer;
    }

    .terms-text {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.6);
        line-height: 1.5;
    }

    .terms-text a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
    }

    .terms-text a:hover {
        text-decoration: underline;
    }
</style>

<main style="padding: 120px 0 80px;">
    <div class="container" style="max-width: 520px;">
        <div class="auth-card reveal">
            <div
                style="width: 64px; height: 64px; background: rgba(37, 99, 235, 0.1); border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 32px;">
                <i class="fas fa-user-plus" style="font-size: 24px; color: var(--primary-color);"></i>
            </div>

            <h2>Create Account</h2>
            <p style="color: var(--text-muted); margin-bottom: 40px; font-size: 16px;">Start your scaling journey with
                AdsSpy.</p>

            <form action="<?php echo URLROOT; ?>/users/register" method="POST">
                <input type="hidden" name="plan_id" value="<?php echo $data['plan_id']; ?>">
                <input type="hidden" name="billing_cycle" value="<?php echo $data['billing_cycle']; ?>">

                <div style="margin-bottom: 20px;">
                    <label class="input-label">Username</label>
                    <input type="text" name="username" class="auth-input" placeholder="Choose a username"
                        value="<?php echo $data['username']; ?>">
                    <span class="error-msg"><?php echo $data['username_err']; ?></span>
                </div>

                <div style="margin-bottom: 20px;">
                    <label class="input-label">Email Address</label>
                    <input type="email" name="email" class="auth-input" placeholder="you@example.com"
                        value="<?php echo $data['email']; ?>">
                    <span class="error-msg"><?php echo $data['email_err']; ?></span>
                </div>

                <div style="margin-bottom: 5px;">
                    <label class="input-label">Password</label>
                    <input type="password" name="password" id="password" class="auth-input"
                        placeholder="Min 6 characters">

                    <div class="strength-meter">
                        <div class="strength-bar"></div>
                        <div class="strength-bar"></div>
                        <div class="strength-bar"></div>
                    </div>
                    <div id="strength-text" class="strength-text" style="color: rgba(255,255,255,0.4);">Enter password
                    </div>

                    <span class="error-msg"><?php echo $data['password_err']; ?></span>
                </div>

                <div style="margin-bottom: 30px;">
                    <label class="input-label">Confirm Password</label>
                    <input type="password" name="confirm_password" class="auth-input"
                        placeholder="Repeat your password">
                    <span class="error-msg"><?php echo $data['confirm_password_err']; ?></span>
                </div>

                <div style="margin-bottom: 25px;">
                    <label class="terms-check">
                        <input type="checkbox" name="terms" value="1" <?php echo ($data['terms'] ?? false) ? 'checked' : ''; ?>>
                        <span class="terms-text">
                            By signing up, I agree to the
                            <a href="<?php echo URLROOT; ?>/pages/show/terms-of-service" target="_blank">Terms of
                                Service</a>
                            and
                            <a href="<?php echo URLROOT; ?>/pages/show/privacy-policy" target="_blank">Privacy
                                Policy</a>.
                        </span>
                    </label>
                    <span class="error-msg"><?php echo $data['terms_err'] ?? ''; ?></span>
                </div>

                <button type="submit" class="btn btn-primary auth-btn">CREATE ACCOUNT</button>
            </form>

            <div
                style="margin-top: 40px; padding-top: 32px; border-top: 1px solid rgba(255, 255, 255, 0.05); font-size: 14px;">
                <p style="color: var(--text-muted);">Already have an account? <a
                        href="<?php echo URLROOT; ?>/users/login"
                        style="color: var(--primary-color); font-weight: 600; text-decoration: none;">Login here</a></p>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            document.querySelector('.reveal').classList.add('revealed');
        }, 100);

        // Password Strength Logic
        const pwdInput = document.getElementById('password');
        const bars = document.querySelectorAll('.strength-bar');
        const text = document.getElementById('strength-text');

        pwdInput.addEventListener('input', () => {
            const val = pwdInput.value;
            let score = 0;

            if (val.length === 0) {
                resetBars();
                text.innerText = 'Enter password';
                text.style.color = 'rgba(255,255,255,0.4)';
                return;
            }

            // Length
            if (val.length >= 8) score++;
            // Caps & Lower
            if (/[a-z]/.test(val) && /[A-Z]/.test(val)) score++;
            // Numbers
            if (/[0-9]/.test(val)) score++;
            // Special
            if (/[^A-Za-z0-9]/.test(val)) score++;

            updateUI(score);
        });

        function resetBars() {
            bars.forEach(bar => bar.className = 'strength-bar');
        }

        function updateUI(score) {
            resetBars();

            if (score <= 1) {
                bars[0].classList.add('strength-weak');
                text.innerText = 'Weak password';
                text.style.color = '#ef4444';
            } else if (score <= 3) {
                bars[0].classList.add('strength-medium');
                bars[1].classList.add('strength-medium');
                text.innerText = 'Medium strength';
                text.style.color = '#f59e0b';
            } else {
                bars[0].classList.add('strength-strong');
                bars[1].classList.add('strength-strong');
                bars[2].classList.add('strength-strong');
                text.innerText = 'Strong password';
                text.style.color = '#10b981';
            }
        }
    });
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>