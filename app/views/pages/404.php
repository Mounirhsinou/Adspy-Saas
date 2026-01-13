<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="search-bg">
    <div class="bg-glow"></div>
</div>

<style>
    .search-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        background: radial-gradient(circle at 50% 50%, #0f172a 0%, #020617 100%);
        overflow: hidden;
    }

    .search-bg::after {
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
        top: 30%;
        right: 25%;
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

    .reveal {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .reveal.revealed {
        opacity: 1;
        transform: translateY(0);
    }

    .error-container {
        min-height: calc(100vh - 80px);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .error-content {
        max-width: 600px;
        padding: 60px;
        background: rgba(255, 255, 255, 0.02);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 32px;
        box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.4);
    }

    .error-code {
        font-size: 120px;
        font-weight: 800;
        background: linear-gradient(to right, #3b82f6, #8b5cf6);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 20px;
        line-height: 1;
    }

    .error-title {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #fff;
    }

    .error-message {
        color: var(--text-muted);
        font-size: 18px;
        margin-bottom: 40px;
        line-height: 1.6;
    }

    .cta-group {
        display: flex;
        gap: 15px;
        justify-content: center;
    }
</style>

<main class="error-container">
    <div class="error-content reveal">
        <div class="error-code">404</div>
        <h1 class="error-title">No results found</h1>
        <p class="error-message">We couldn't find any blog posts matching your search. Try different keywords or reach
            out directly to our team.</p>

        <div class="cta-group">
            <a href="<?php echo URLROOT; ?>" class="btn btn-outline">Back Home</a>
            <a href="#" class="btn btn-primary" onclick="openContactModal(); return false;">Talk to an Expert</a>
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
<?php if (file_exists(APPROOT . '/views/inc/contact_modal.php'))
    require APPROOT . '/views/inc/contact_modal.php'; ?>