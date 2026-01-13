<?php require APPROOT . '/views/inc/header.php'; ?>

<main style="padding: 120px 0 80px; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div class="container" style="max-width: 600px; text-align: center;">
        <div
            style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px; padding: 50px;">
            <div
                style="width: 80px; height: 80px; background: rgba(16, 185, 129, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
                <i class="fas fa-check" style="font-size: 40px; color: #10b981;"></i>
            </div>

            <h1 style="font-size: 32px; font-weight: 800; margin-bottom: 15px;">Payment Successful!</h1>
            <p style="color: var(--text-muted); font-size: 16px; margin-bottom: 30px;">
                Your subscription has been activated. Welcome aboard!
            </p>

            <div style="background: rgba(37, 99, 235, 0.1); border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                <p style="color: var(--text-muted); font-size: 14px; margin: 0;">
                    <i class="fas fa-info-circle" style="color: var(--primary-color);"></i>
                    A confirmation email has been sent to your registered email address.
                </p>
            </div>

            <div style="display: flex; gap: 15px; justify-content: center;">
                <a href="<?php echo URLROOT; ?>/dashboard" class="btn btn-primary">
                    Go to Dashboard
                </a>
                <a href="<?php echo URLROOT; ?>/pages/index" class="btn btn-outline">
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</main>

<?php require APPROOT . '/views/inc/footer.php'; ?>