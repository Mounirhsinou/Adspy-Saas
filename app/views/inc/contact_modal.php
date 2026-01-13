<!-- Contact Modal -->
<div id="contactModal"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.8); z-index: 10000; align-items: center; justify-content: center;">
    <div
        style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px; max-width: 500px; width: 90%; padding: 40px; position: relative;">
        <button onclick="closeContactModal()"
            style="position: absolute; top: 20px; right: 20px; background: none; border: none; color: var(--text-muted); font-size: 24px; cursor: pointer;">
            <i class="fas fa-times"></i>
        </button>

        <div style="text-align: center; margin-bottom: 30px;">
            <div
                style="width: 60px; height: 60px; background: rgba(37, 99, 235, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <i class="fas fa-headset" style="font-size: 28px; color: var(--primary-color);"></i>
            </div>
            <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 10px;">Talk to an Expert</h3>
            <p style="color: var(--text-muted); font-size: 14px;">Get personalized assistance for your enterprise needs
            </p>
        </div>

        <form id="contactForm">
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px;">Your Name</label>
                <input type="text" name="name" required placeholder="John Doe"
                    style="width: 100%; padding: 12px 16px; background: #09090b; border: 1px solid #27272a; border-radius: 8px; color: #fff;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px;">Email
                    Address</label>
                <input type="email" name="email" required placeholder="john@company.com"
                    style="width: 100%; padding: 12px 16px; background: #09090b; border: 1px solid #27272a; border-radius: 8px; color: #fff;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px;">Message</label>
                <textarea name="message" required rows="4" placeholder="Tell us about your requirements..."
                    style="width: 100%; padding: 12px 16px; background: #09090b; border: 1px solid #27272a; border-radius: 8px; color: #fff; resize: vertical;"></textarea>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
                <button type="button" onclick="closeContactModal()" class="btn btn-outline">Cancel</button>
            </div>
        </form>

        <div id="contactSuccess" style="display: none; text-align: center; padding: 20px;">
            <i class="fas fa-check-circle" style="font-size: 48px; color: #10b981; margin-bottom: 15px;"></i>
            <h4 style="font-size: 18px; margin-bottom: 10px;">Message Sent!</h4>
            <p style="color: var(--text-muted); font-size: 14px;">We'll get back to you within 24 hours.</p>
        </div>
    </div>
</div>

<script>
    function openContactModal() {
        document.getElementById('contactModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeContactModal() {
        document.getElementById('contactModal').style.display = 'none';
        document.body.style.overflow = 'auto';
        document.getElementById('contactForm').reset();
        document.getElementById('contactForm').style.display = 'block';
        document.getElementById('contactSuccess').style.display = 'none';
    }

    document.getElementById('contactModal').addEventListener('click', function (e) {
        if (e.target === this) closeContactModal();
    });

    document.getElementById('contactForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const form = this;
        const btn = form.querySelector('button[type="submit"]');
        const originalBtnText = btn.innerHTML;

        // Disable button and show loading
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

        const formData = new FormData(form);

        fetch('<?php echo URLROOT; ?>/pages/submit_contact', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    form.style.display = 'none';
                    document.getElementById('contactSuccess').style.display = 'block';
                    setTimeout(() => closeContactModal(), 3000);
                } else {
                    alert(data.message || 'Something went wrong');
                    btn.disabled = false;
                    btn.innerHTML = originalBtnText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again later.');
                btn.disabled = false;
                btn.innerHTML = originalBtnText;
            });
    });
</script>