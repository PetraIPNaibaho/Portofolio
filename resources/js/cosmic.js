/**
 * Cosmic Starfield + Shooting Stars + Electric Blue Lightning Preloader
 * Compiled via Vite and also safely callable idempotently.
 */

export function initCosmicBackground() {
    const canvas = document.getElementById('cosmic-bg');
    if (!canvas || canvas.dataset.initialized === '1') return;
    canvas.dataset.initialized = '1';

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let width = 0;
    let height = 0;
    let stars = [];
    let shootingStars = [];
    let nextShootAt = performance.now() + 1600;

    function resize() {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        const starCount = Math.min(220, Math.max(110, Math.floor((width * height) / 7200)));
        const palette = ['#FFFFFF', '#E0F2FE', '#BAE6FD', '#93C5FD', '#DBEAFE'];
        stars = Array.from({ length: starCount }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            r: Math.random() * 1.55 + 0.45,
            baseAlpha: Math.random() * 0.55 + 0.25,
            twinkleSpeed: Math.random() * 0.0022 + 0.0008,
            twinklePhase: Math.random() * Math.PI * 2,
            color: palette[Math.floor(Math.random() * palette.length)],
        }));
    }

    function spawnShootingStar() {
        const fromTop = Math.random() > 0.3;
        const startX = fromTop ? Math.random() * width * 0.85 + width * 0.1 : width * (0.65 + Math.random() * 0.35);
        const startY = fromTop ? Math.random() * height * 0.35 : Math.random() * height * 0.5;
        const angle = (Math.PI * 0.68) + (Math.random() * 0.18 - 0.09); // diagonal down-left or down-right
        const dir = Math.random() > 0.5 ? 1 : -1;
        const speed = 11 + Math.random() * 7;

        shootingStars.push({
            x: dir === 1 ? startX * 0.65 : startX,
            y: startY,
            vx: Math.cos(angle) * speed * (dir === 1 ? -1 : 1),
            vy: Math.sin(angle) * speed,
            length: 95 + Math.random() * 85,
            life: 0,
            maxLife: 44 + Math.random() * 24,
        });
    }

    function drawFrame(now) {
        // Deep space cosmic gradient (#050814 -> #0b1124)
        const bgGrad = ctx.createLinearGradient(0, 0, 0, height);
        bgGrad.addColorStop(0, '#050814');
        bgGrad.addColorStop(0.55, '#070D1D');
        bgGrad.addColorStop(1, '#0B1124');
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, width, height);

        // Subtle nebula ambient glow
        const nebula = ctx.createRadialGradient(width * 0.5, height * 0.22, 10, width * 0.5, height * 0.22, Math.max(width, height) * 0.55);
        nebula.addColorStop(0, 'rgba(37, 99, 235, 0.12)');
        nebula.addColorStop(0.5, 'rgba(14, 165, 233, 0.04)');
        nebula.addColorStop(1, 'rgba(5, 8, 20, 0)');
        ctx.fillStyle = nebula;
        ctx.fillRect(0, 0, width, height);

        // Twinkling stars
        for (let i = 0; i < stars.length; i++) {
            const s = stars[i];
            const twinkle = prefersReducedMotion
                ? s.baseAlpha
                : s.baseAlpha + Math.sin(now * s.twinkleSpeed + s.twinklePhase) * 0.35;
            const alpha = Math.max(0.08, Math.min(1, twinkle));

            ctx.beginPath();
            ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
            ctx.fillStyle = s.color;
            ctx.globalAlpha = alpha;
            ctx.fill();

            if (s.r > 1.55) {
                ctx.beginPath();
                ctx.arc(s.x, s.y, s.r * 2.4, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(147, 197, 253, 0.14)';
                ctx.fill();
            }
        }
        ctx.globalAlpha = 1;

        // Shooting stars
        if (!prefersReducedMotion) {
            if (now >= nextShootAt) {
                spawnShootingStar();
                nextShootAt = now + 2200 + Math.random() * 2800;
            }

            for (let i = shootingStars.length - 1; i >= 0; i--) {
                const st = shootingStars[i];
                st.x += st.vx;
                st.y += st.vy;
                st.life += 1;

                const progress = st.life / st.maxLife;
                const opacity = progress < 0.2 ? progress / 0.2 : Math.max(0, 1 - (progress - 0.2) / 0.8);

                const mag = Math.hypot(st.vx, st.vy) || 1;
                const tailX = st.x - (st.vx / mag) * st.length;
                const tailY = st.y - (st.vy / mag) * st.length;

                const grad = ctx.createLinearGradient(st.x, st.y, tailX, tailY);
                grad.addColorStop(0, `rgba(255, 255, 255, ${opacity})`);
                grad.addColorStop(0.28, `rgba(96, 165, 250, ${opacity * 0.72})`);
                grad.addColorStop(1, 'rgba(37, 99, 235, 0)');

                ctx.strokeStyle = grad;
                ctx.lineWidth = 2;
                ctx.lineCap = 'round';
                ctx.beginPath();
                ctx.moveTo(st.x, st.y);
                ctx.lineTo(tailX, tailY);
                ctx.stroke();

                ctx.beginPath();
                ctx.arc(st.x, st.y, 2.2, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(255, 255, 255, ${opacity})`;
                ctx.fill();

                if (st.life >= st.maxLife || st.x < -200 || st.x > width + 200 || st.y > height + 200) {
                    shootingStars.splice(i, 1);
                }
            }

            requestAnimationFrame(drawFrame);
        }
    }

    resize();
    window.addEventListener('resize', resize);
    requestAnimationFrame(drawFrame);
}

export function initLightningPreloader() {
    const overlay = document.getElementById('cosmic-preloader');
    const canvas = document.getElementById('lightning-canvas');
    const pctEl = document.getElementById('preloader-pct');
    const barEl = document.getElementById('preloader-bar');
    const skipBtn = document.getElementById('preloader-skip');

    if (!overlay || !canvas || overlay.dataset.initialized === '1') return;
    overlay.dataset.initialized = '1';

    const ctx = canvas.getContext('2d');
    let rafId = null;
    let dismissed = false;
    let width = 0;
    let height = 0;
    let particles = [];
    let currentBolt = [];
    let currentBranches = [];
    let lastBoltTime = 0;

    function resize() {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        particles = Array.from({ length: 120 }, () => ({
            x: width * 0.5 + (Math.random() - 0.5) * width * 0.72,
            y: height * 0.48 + (Math.random() - 0.5) * height * 0.28,
            vx: (Math.random() - 0.5) * 0.55,
            vy: (Math.random() - 0.5) * 0.35,
            r: Math.random() * 1.8 + 0.5,
            alpha: Math.random() * 0.7 + 0.25,
        }));
    }

    function generateBolt(x1, y1, x2, y2, displace, depth = 0) {
        if (depth >= 6 || displace < 6) {
            return [{ x: x1, y: y1 }, { x: x2, y: y2 }];
        }
        const midX = (x1 + x2) / 2 + (Math.random() - 0.5) * displace;
        const midY = (y1 + y2) / 2 + (Math.random() - 0.5) * (displace * 0.22);
        const left = generateBolt(x1, y1, midX, midY, displace * 0.56, depth + 1);
        const right = generateBolt(midX, midY, x2, y2, displace * 0.56, depth + 1);
        return left.slice(0, -1).concat(right);
    }

    function rebuildLightning() {
        const startX = width * (0.46 + Math.random() * 0.08);
        const endX = width * (0.45 + Math.random() * 0.1);
        currentBolt = generateBolt(startX, -20, endX, height + 20, Math.min(width * 0.26, 220));
        currentBranches = [];

        const branchCount = 4;
        for (let b = 0; b < branchCount; b++) {
            const idx = Math.floor(currentBolt.length * (0.18 + b * 0.19));
            const origin = currentBolt[idx];
            if (!origin) continue;
            const side = b % 2 === 0 ? -1 : 1;
            const bx2 = origin.x + side * (70 + Math.random() * 110);
            const by2 = origin.y + (90 + Math.random() * 140);
            currentBranches.push(generateBolt(origin.x, origin.y, bx2, by2, 58, 2));
        }
    }

    function strokePolyline(points, color, lineWidth, blur = 0) {
        if (points.length < 2) return;
        ctx.save();
        ctx.strokeStyle = color;
        ctx.lineWidth = lineWidth;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        if (blur > 0) {
            ctx.shadowColor = '#3B82F6';
            ctx.shadowBlur = blur;
        }
        ctx.beginPath();
        ctx.moveTo(points[0].x, points[0].y);
        for (let i = 1; i < points.length; i++) {
            ctx.lineTo(points[i].x, points[i].y);
        }
        ctx.stroke();
        ctx.restore();
    }

    const duration = 2600; // ~2.6 seconds
    const startTime = performance.now();

    function dismiss() {
        if (dismissed) return;
        dismissed = true;
        overlay.classList.add('opacity-0', 'scale-105', 'pointer-events-none');
        setTimeout(() => {
            if (rafId) cancelAnimationFrame(rafId);
            overlay.remove();
        }, 580);
    }

    if (skipBtn) {
        skipBtn.addEventListener('click', dismiss);
    }
    const onKeyDown = (e) => {
        if (e.key === 'Escape') {
            dismiss();
            window.removeEventListener('keydown', onKeyDown);
        }
    };
    window.addEventListener('keydown', onKeyDown);

    function animate(now) {
        if (dismissed) return;
        const elapsed = now - startTime;
        const rawProgress = Math.min(1, elapsed / duration);
        // Smooth easeOutCubic progress
        const eased = 1 - Math.pow(1 - rawProgress, 2.2);
        const pct = Math.round(eased * 100);

        if (pctEl) pctEl.textContent = `${pct}%`;
        if (barEl) barEl.style.width = `${pct}%`;

        ctx.clearRect(0, 0, width, height);

        // Soft electric-blue center flash
        const flashGlow = ctx.createRadialGradient(width * 0.5, height * 0.48, 20, width * 0.5, height * 0.48, Math.max(width, height) * 0.48);
        flashGlow.addColorStop(0, 'rgba(59, 130, 246, 0.24)');
        flashGlow.addColorStop(0.45, 'rgba(37, 99, 235, 0.08)');
        flashGlow.addColorStop(1, 'rgba(5, 8, 20, 0)');
        ctx.fillStyle = flashGlow;
        ctx.fillRect(0, 0, width, height);

        // Luminous drifting stardust particles across center
        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];
            p.x += p.vx;
            p.y += p.vy;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(191, 219, 254, ${p.alpha})`;
            ctx.fill();
        }

        // Refresh branching lightning bolt every ~115ms
        if (now - lastBoltTime > 115 || currentBolt.length === 0) {
            rebuildLightning();
            lastBoltTime = now;
        }

        // Outer electric aura + cyan plasma + crisp white core
        strokePolyline(currentBolt, 'rgba(37, 99, 235, 0.45)', 14, 34);
        strokePolyline(currentBolt, 'rgba(56, 189, 248, 0.85)', 5.5, 18);
        strokePolyline(currentBolt, '#FFFFFF', 2.2, 8);

        currentBranches.forEach((branch) => {
            strokePolyline(branch, 'rgba(59, 130, 246, 0.45)', 5, 16);
            strokePolyline(branch, 'rgba(186, 230, 253, 0.85)', 1.8, 6);
        });

        if (rawProgress >= 1) {
            setTimeout(dismiss, 240);
            return;
        }

        rafId = requestAnimationFrame(animate);
    }

    resize();
    window.addEventListener('resize', resize);
    rafId = requestAnimationFrame(animate);
}
