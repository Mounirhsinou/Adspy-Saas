<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="page-bg">
    <div class="bg-glow"></div>
</div>

<main class="page-content py-5" style="position: relative; z-index: 1; padding-top: 120px !important;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <article class="cms-page p-4 p-md-5"
                    style="background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(24px); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 28px; box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.5);">
                    <header class="mb-5 pb-3" style="border-bottom: 1px solid rgba(255, 255, 255, 0.08);">
                        <h1 class="display-4 font-weight-bold mb-3" style="color: #fff; letter-spacing: -1.5px;">
                            <?php echo $data['page']->title; ?>
                        </h1>
                        <div class="text-muted small" style="display: flex; align-items: center; gap: 8px;">
                            <i class="far fa-clock"></i>
                            Last updated:
                            <?php echo date('M j, Y', strtotime($data['page']->updated_at)); ?>
                        </div>
                    </header>

                    <div class="cms-body" style="color: rgba(255, 255, 255, 0.7); line-height: 1.8; font-size: 17px;">
                        <?php echo $data['page']->content; ?>
                    </div>
                </article>
            </div>
        </div>
    </div>
</main>

<style>
    /* Modern Background System */
    .page-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        background: radial-gradient(circle at 50% 50%, #0f172a 0%, #020617 100%);
        overflow: hidden;
    }

    .page-bg::after {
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
        top: 20%;
        left: 30%;
        width: 800px;
        height: 800px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.1) 0%, transparent 70%);
        filter: blur(100px);
        opacity: 0.5;
        pointer-events: none;
    }

    .cms-body h2 {
        color: #fff;
        margin-top: 2.5rem;
        margin-bottom: 1.2rem;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .cms-body h3 {
        color: #fff;
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .cms-body p {
        margin-bottom: 1.5rem;
    }

    .cms-body ul,
    .cms-body ol {
        margin-bottom: 1.5rem;
        padding-left: 20px;
    }

    .cms-body li {
        margin-bottom: 0.8rem;
    }

    .cms-body a {
        color: var(--primary-color);
        text-decoration: none;
        transition: opacity 0.3s;
    }

    .cms-body a:hover {
        opacity: 0.8;
        text-decoration: underline;
    }
</style>

<?php require APPROOT . '/views/inc/footer.php'; ?>