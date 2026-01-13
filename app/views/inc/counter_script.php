<script>
    // Animated Counter Function
    function animateCounter(element) {
        const target = parseFloat(element.getAttribute('data-target'));
        const suffix = element.getAttribute('data-suffix') || '';
        const decimals = parseInt(element.getAttribute('data-decimals')) || 0;
        const duration = 2000;
        const startTime = performance.now();
        const easeOutQuart = (t) => 1 - Math.pow(1 - t, 4);
        function updateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const easedProgress = easeOutQuart(progress);
            let currentValue = target * easedProgress;
            let displayValue;
            if (suffix === 'M') {
                displayValue = (currentValue / 1000000).toFixed(decimals) + suffix;
            } else if (suffix === 'K') {
                displayValue = (currentValue / 1000).toFixed(decimals) + suffix;
            } else if (suffix === 'k') {
                displayValue = Math.floor(currentValue / 1000) + suffix;
            } else if (suffix === '%') {
                displayValue = currentValue.toFixed(decimals) + suffix;
            } else {
                displayValue = Math.floor(currentValue).toLocaleString();
            }
            element.textContent = displayValue;
            if (progress < 1) requestAnimationFrame(updateCounter);
        }
        requestAnimationFrame(updateCounter);
    }
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Determine if it's a card or a counter
                if (entry.target.classList.contains('stat-card') || entry.target.classList.contains('pricing-card')) {
                    entry.target.classList.add('revealed');

                    // Trigger counters inside this card
                    const counters = entry.target.querySelectorAll('.counter');
                    counters.forEach(counter => {
                        if (!counter.classList.contains('counted')) {
                            counter.classList.add('counted');
                            setTimeout(() => animateCounter(counter), 400); // Wait for card reveal
                        }
                    });

                    observer.unobserve(entry.target);
                } else if (entry.target.classList.contains('counter')) {
                    // Fallback for counters outside cards
                    if (!entry.target.classList.contains('counted')) {
                        entry.target.classList.add('counted');
                        animateCounter(entry.target);
                    }
                    observer.unobserve(entry.target);
                }
            }
        });
    }, { threshold: 0.2 });

    document.addEventListener('DOMContentLoaded', function () {
        // Observe cards for pro reveal
        const cards = document.querySelectorAll('.stat-card, .pricing-card');
        cards.forEach(card => {
            observer.observe(card);

            // Add 3D Tilt Effect
            card.addEventListener('mousemove', function (e) {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                const centerX = rect.width / 2;
                const centerY = rect.height / 2;

                const rotateX = (y - centerY) / 10;
                const rotateY = -(x - centerX) / 10;

                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px)`;

                // Parallax effect for children
                const children = card.querySelectorAll('h3, .price, .pricing-badge, .trend');
                children.forEach(child => {
                    child.style.transform = `translateZ(50px)`;
                    child.style.transition = 'transform 0.1s ease-out';
                });

                // Dynamic Glow & Shimmer
                card.style.setProperty('--mouse-x', `${(x / rect.width) * 100}%`);
                card.style.setProperty('--mouse-y', `${(y / rect.height) * 100}%`);

                const shimmer = card.querySelector('.shimmer-effect');
                if (shimmer) {
                    shimmer.style.left = `${(x / rect.width) * 100}%`;
                }
            });

            card.addEventListener('mouseleave', function () {
                card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0)`;
                // Parallax reset for children
                const children = card.querySelectorAll('h3, .price, .pricing-badge, .trend');
                children.forEach(child => {
                    child.style.transform = `translateZ(0)`;
                });
            });
        });

        // Observe any isolated counters
        document.querySelectorAll('.counter:not(.stat-card .counter)').forEach(counter => observer.observe(counter));
    });
</script>