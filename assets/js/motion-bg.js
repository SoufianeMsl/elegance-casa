/* ============================================================
   MOTION BACKGROUND — Particules dorées flottantes (Canvas)
   ============================================================ */
(function () {
    'use strict';

    const canvas = document.getElementById('motion-particles');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let particles = [];
    let animId = null;
    let w, h;

    /* ---------------------------------------------------------
       CONFIGURATION
       --------------------------------------------------------- */
    const CONFIG = {
        count: 40,              // nombre de particules
        colors: [
            'rgba(201, 168, 76, ',   // or
            'rgba(102, 126, 234, ',  // indigo
            'rgba(118, 75, 162, ',   // violet
        ],
        minSize: 1,
        maxSize: 3,
        speed: 0.3,              // vitesse de dérive
        mouseRadius: 120,        // rayon d'influence de la souris
        mouseForce: 0.02,        // force d'attraction/repulsion
    };

    /* ---------------------------------------------------------
       RESIZE
       --------------------------------------------------------- */
    function resize() {
        const hero = canvas.parentElement;
        w = canvas.width = hero.offsetWidth;
        h = canvas.height = hero.offsetHeight;
    }

    /* ---------------------------------------------------------
       PARTICULES
       --------------------------------------------------------- */
    function createParticle() {
        const colorBase = CONFIG.colors[Math.floor(Math.random() * CONFIG.colors.length)];
        const size = CONFIG.minSize + Math.random() * (CONFIG.maxSize - CONFIG.minSize);
        return {
            x: Math.random() * w,
            y: Math.random() * h,
            vx: (Math.random() - 0.5) * CONFIG.speed,
            vy: (Math.random() - 0.5) * CONFIG.speed,
            size: size,
            baseSize: size,
            color: colorBase,
            opacity: 0.2 + Math.random() * 0.5,
            pulse: Math.random() * Math.PI * 2,
            pulseSpeed: 0.01 + Math.random() * 0.02,
        };
    }

    function initParticles() {
        particles = [];
        const count = window.innerWidth < 768 ? Math.floor(CONFIG.count * 0.4) : CONFIG.count;
        for (let i = 0; i < count; i++) {
            particles.push(createParticle());
        }
    }

    /* ---------------------------------------------------------
       MOUSE
       --------------------------------------------------------- */
    let mouse = { x: -9999, y: -9999 };

    canvas.parentElement.addEventListener('mousemove', function (e) {
        const rect = canvas.getBoundingClientRect();
        mouse.x = e.clientX - rect.left;
        mouse.y = e.clientY - rect.top;
    }, { passive: true });

    canvas.parentElement.addEventListener('mouseleave', function () {
        mouse.x = -9999;
        mouse.y = -9999;
    }, { passive: true });

    /* ---------------------------------------------------------
       ANIMATION LOOP
       --------------------------------------------------------- */
    function draw() {
        ctx.clearRect(0, 0, w, h);

        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];

            // Pulse size
            p.pulse += p.pulseSpeed;
            p.size = p.baseSize + Math.sin(p.pulse) * 0.5;

            // Mouse interaction
            const dx = mouse.x - p.x;
            const dy = mouse.y - p.y;
            const dist = Math.sqrt(dx * dx + dy * dy);
            if (dist < CONFIG.mouseRadius && dist > 0) {
                const force = (CONFIG.mouseRadius - dist) / CONFIG.mouseRadius;
                p.vx += (dx / dist) * force * CONFIG.mouseForce;
                p.vy += (dy / dist) * force * CONFIG.mouseForce;
            }

            // Damping
            p.vx *= 0.99;
            p.vy *= 0.99;

            // Move
            p.x += p.vx;
            p.y += p.vy;

            // Wrap around
            if (p.x < -10) p.x = w + 10;
            if (p.x > w + 10) p.x = -10;
            if (p.y < -10) p.y = h + 10;
            if (p.y > h + 10) p.y = -10;

            // Draw particle with glow
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
            ctx.fillStyle = p.color + p.opacity + ')';
            ctx.fill();

            // Subtle glow
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.size * 3, 0, Math.PI * 2);
            ctx.fillStyle = p.color + (p.opacity * 0.15) + ')';
            ctx.fill();
        }

        // Draw faint connections between nearby particles
        for (let i = 0; i < particles.length; i++) {
            for (let j = i + 1; j < particles.length; j++) {
                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < 100) {
                    ctx.beginPath();
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.strokeStyle = 'rgba(201, 168, 76, ' + (0.06 * (1 - dist / 100)) + ')';
                    ctx.lineWidth = 0.5;
                    ctx.stroke();
                }
            }
        }

        animId = requestAnimationFrame(draw);
    }

    /* ---------------------------------------------------------
       INIT
       --------------------------------------------------------- */
    function init() {
        resize();
        initParticles();
        draw();
    }

    // Pause when hero not visible (performance)
    const hero = canvas.parentElement;
    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                if (!animId) draw();
            } else {
                if (animId) {
                    cancelAnimationFrame(animId);
                    animId = null;
                }
            }
        });
    }, { threshold: 0.1 });
    observer.observe(hero);

    window.addEventListener('resize', function () {
        resize();
        // Re-init particles on major resize
        if (Math.abs(particles.length - (window.innerWidth < 768 ? Math.floor(CONFIG.count * 0.4) : CONFIG.count)) > 5) {
            initParticles();
        }
    }, { passive: true });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
