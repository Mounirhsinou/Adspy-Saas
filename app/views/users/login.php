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
        top: 15%;
        right: 15%;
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
        padding: 60px 40px;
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
        margin-top: 6px;
        display: block;
        min-height: 18px;
    }

    .auth-btn {
        width: 100%;
        padding: 16px !important;
        border-radius: 14px !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        margin-top: 10px;
    }
</style>

<main
    style="min-height: calc(100vh - 80px); display: flex; align-items: center; justify-content: center; padding: 40px 20px;">
    <div class="container" style="max-width: 480px;">
        <div class="auth-card reveal">
            <div
                style="width: 64px; height: 64px; background: rgba(37, 99, 235, 0.1); border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 32px;">
                <i class="fas fa-lock" style="font-size: 24px; color: var(--primary-color);"></i>
            </div>

            <h2>Admin Login</h2>
            <p style="color: var(--text-muted); margin-bottom: 40px; font-size: 16px;">Access the powerful AdsSpy
                dashboard.</p>

            <form action="<?php echo URLROOT; ?>/users/login" method="POST">
                <div style="margin-bottom: 24px;">
                    <label class="input-label">Username</label>
                    <input type="text" name="username" class="auth-input" placeholder="Enter your username"
                        value="<?php echo $data['username']; ?>">
                    <span class="error-msg"><?php echo $data['username_err']; ?></span>
                </div>

                <div style="margin-bottom: 32px;">
                    <label class="input-label">Password</label>
                    <input type="password" name="password" class="auth-input" placeholder="••••••••"
                        value="<?php echo $data['password']; ?>">
                    <span class="error-msg"><?php echo $data['password_err']; ?></span>
                </div>

                <button type="submit" class="btn btn-primary auth-btn">Secure Sign In</button>
            </form>

            <div
                style="margin-top: 40px; padding-top: 32px; border-top: 1px solid rgba(255, 255, 255, 0.05); font-size: 14px;">
                <p style="color: var(--text-muted);">No account yet? <a href="<?php echo URLROOT; ?>/users/register"
                        style="color: var(--primary-color); font-weight: 600; text-decoration: none;">Create one
                        here</a></p>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            document.querySelector('.reveal').classList.add('revealed');
        }, 100);
    });
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>