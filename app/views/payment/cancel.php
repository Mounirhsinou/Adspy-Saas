<?php require APPROOT . '/views/inc/header.php'; ?>

<main style="padding: 120px 0 80px; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div class="container" style="max-width: 600px; text-align: center;">
        <div
            style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px; padding: 50px;">
            <div
                style="width: 80px; height: 80px; background: rgba(239, 68, 68, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
                <i class="fas fa-times" style="font-size: 40px; color: #ef4444;"></i>
            </div>

            <h1 style="font-size: 32px; font-weight: 800; margin-bottom: 15px;">Payment Cancelled</h1>
            <p style="color: var(--text-muted); font-size: 16px; margin-bottom: 30px;">
                Your payment was cancelled. No charges have been made to your account.
            </p>

            <div style="background: rgba(251, 191, 36, 0.1); border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                <p style="color: var(--text-muted); font-size: 14px; margin: 0;">
                    <i class="fas fa-info-circle" style="color: #fbbf24;"></i>
                    If you encountered any issues, please contact our support team.
                </p>
            </div>

            <div style="display: flex; gap: 15px; justify-content: center;">
                <a href="<?php echo URLROOT; ?>/pages/pricing" class="btn btn-primary">
                    View Pricing Again
                </a>
                <a href="<?php echo URLROOT; ?>/pages/index" class="btn btn-outline">
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</main>

<?php require APPROOT . '/views/inc/footer.php'; ?>