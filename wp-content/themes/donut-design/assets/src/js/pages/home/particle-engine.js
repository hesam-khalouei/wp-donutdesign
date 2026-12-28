export function initHomeParticleEngine(root, getIsDark) {
    const canvasBack = document.getElementById('v3-cv-back');
    const canvasFront = document.getElementById('v3-cv-front');

    const hero = root.querySelector('.v3-hero');
    const heroActions = root.querySelector('.v3-hero-actions');

    const secondSection = hero ?
        hero.nextElementSibling :
        null;
    const processSection = document.getElementById('v3-proc');

    const teamSection = root.querySelector('.v3-team') ?
        root.querySelector('.v3-team').closest('.v3-sec') :
        null;

    const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
    const smooth = t => t * t * (3 - 2 * t);
    const mix = (a, b, t) => a + (b - a) * t;
    const TAU = Math.PI * 2;

    /*
     * PARTICLE ENGINE
     */

        if (!canvasBack || !canvasFront || !hero || !processSection) return;

        const ctxBack = canvasBack.getContext('2d');
        const ctxFront = canvasFront.getContext('2d');

        if (!ctxBack || !ctxFront) return;

        const N = window.innerWidth < 700 ? 850 : 1500;
        const random = Math.random;

        const spiral = new Float32Array(N * 3);
        const donut = new Float32Array(N * 3);
        const doubleDiamond = new Float32Array(N * 3);
        const position = new Float32Array(N * 3);

        const offset = new Float32Array(N * 2);
        const velocity = new Float32Array(N * 2);
        const accent = new Uint8Array(N);

        /* =====================================================
           GALAXY SPIRAL + ORIGINAL DONUT
        ===================================================== */

        for (let i = 0; i < N; i++) {

            const t = i / N;
            const arm = i % 3;

            const radius = (.14 + .96 * Math.pow(t, .78)) * 1.75;
            const angle = arm * 2.094 + t * 9.5;

            spiral[i * 3] = Math.cos(angle) * radius;
            spiral[i * 3 + 1] = (random() - .5) * .07 * (1 + radius);
            spiral[i * 3 + 2] = Math.sin(angle) * radius;

            const u = random() * TAU;
            const v = random() * TAU;

            const majorRadius = .86;
            const minorRadius = .3;
            const q = majorRadius + minorRadius * Math.cos(v);

            donut[i * 3] = q * Math.cos(u);
            donut[i * 3 + 1] = minorRadius * Math.sin(v);
            donut[i * 3 + 2] = q * Math.sin(u);

            accent[i] = random() < .075 ? 1 : 0;
        }

        position.set(spiral);

        /* =====================================================
           DOUBLE DIAMOND PARTICLE DISTRIBUTION
        ===================================================== */

        function sampleDiamondPoint() {

            const chooseLeft = random() < .5;
            const centerX = chooseLeft ? -1.05 : 1.05;

            const width = 1.05;
            const height = 1.15;

            let x;
            let y;

            const distribution = random();

            /*
             * 62% particles on the diamond edges.
             */

            if (distribution < .62) {

                const vertices = [
                    [0, -height],
                    [width, 0],
                    [0, height],
                    [-width, 0],
                ];

                const edge = Math.floor(random() * 4);
                const t = random();

                const a = vertices[edge];
                const b = vertices[(edge + 1) % 4];

                x = mix(a[0], b[0], t);
                y = mix(a[1], b[1], t);

                const edgeJitter = .035;

                x += (random() - .5) * edgeJitter;
                y += (random() - .5) * edgeJitter;

            } else if (distribution < .90) {

                /*
                 * 20% interior particles.
                 */

                const angle = random() * TAU;
                const radius = .48 + Math.pow(random(), 1.8) * .48;

                const boundaryX = Math.cos(angle) * width;
                const boundaryY = Math.sin(angle) * height;

                x = boundaryX * radius;
                y = boundaryY * radius;

            } else {

                /*
                 * Central junction cluster.
                 */

                const gaussianX =
                    random() + random() + random() + random() - 2;

                const gaussianY =
                    random() + random() + random() + random() - 2;

                x = gaussianX * .40;
                y = gaussianY * .46;

            }

            return [
                x + centerX,
                y,
                (random() - .5) * .035
            ];
        }

        for (let i = 0; i < N; i++) {
            const point = sampleDiamondPoint();

            doubleDiamond[i * 3] = point[0];
            doubleDiamond[i * 3 + 1] = point[1];
            doubleDiamond[i * 3 + 2] = point[2];
        }

        /* =====================================================
           CANVAS SIZE
        ===================================================== */

        let W = 0;
        let H = 0;
        let DPR = 1;

        /*
         * Cached document geometry.
         * Refreshed on resize and layout-size changes,
         * never measured inside the animation frame.
         */

        const sectionGeometry = {
            hero: null,
            process: null,
            team: null,
            second: null
        };

        function measureSection(section) {
            if (!section) return null;

            const rect = section.getBoundingClientRect();

            return {
                top: rect.top + window.scrollY,
                height: section.offsetHeight
            };
        }

        function updateSectionGeometry() {
            sectionGeometry.hero = measureSection(hero);
            sectionGeometry.process = measureSection(processSection);
            sectionGeometry.team = measureSection(teamSection);
            sectionGeometry.second = measureSection(secondSection);
        }

        function resizeCanvas() {
            DPR = Math.min(window.devicePixelRatio || 1, 2);

            W = window.innerWidth;
            H = window.innerHeight;

            [canvasBack, canvasFront].forEach(canvas => {
                canvas.width = Math.round(W * DPR);
                canvas.height = Math.round(H * DPR);

                canvas.style.width = W + 'px';
                canvas.style.height = H + 'px';
            });

            ctxBack.setTransform(DPR, 0, 0, DPR, 0, 0);
            ctxFront.setTransform(DPR, 0, 0, DPR, 0, 0);

            updateSectionGeometry();
        }

        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        /* =====================================================
           POINTER INTERACTION
        ===================================================== */

        let mouseX = -9999;
        let mouseY = -9999;
        let pointerInside = false;

        hero.addEventListener('pointermove', event => {
            mouseX = event.clientX;
            mouseY = event.clientY;
            pointerInside = true;
        }, {
            passive: true
        });

        hero.addEventListener('pointerleave', () => {
            pointerInside = false;
        });

        /* =====================================================
           SECTION VISIBILITY
        ===================================================== */

        let heroVisible = false;
        let processVisible = false;
        let teamVisible = false;

        let rafId = 0;
        let pageVisible = !document.hidden;

        function shouldAnimate() {
            return pageVisible && (
                heroVisible ||
                processVisible ||
                teamVisible
            );
        }

        function clearParticleCanvas() {
            ctxBack.clearRect(0, 0, W, H);
            ctxFront.clearRect(0, 0, W, H);

            canvasBack.style.opacity = '0';
            canvasFront.style.opacity = '0';

            canvasBack.classList.remove('is-visible');
            canvasFront.classList.remove('is-visible');

            if (heroActions) {
                heroActions.style.opacity = '0';
                heroActions.style.visibility = 'hidden';
                heroActions.style.pointerEvents = 'none';
            }
        }

        function syncAnimation() {
            if (shouldAnimate()) {
                if (!rafId) {
                    lastFrame = performance.now();
                    rafId = requestAnimationFrame(frame);
                }
                return;
            }

            if (rafId) {
                cancelAnimationFrame(rafId);
                rafId = 0;
            }

            clearParticleCanvas();
        }

        function handleVisibilityChange() {
            pageVisible = !document.hidden;
            syncAnimation();
        }

        const visibilityObserver = new IntersectionObserver(entries => {

            entries.forEach(entry => {

                if (entry.target === hero) {
                    heroVisible = entry.isIntersecting;
                }

                if (entry.target === processSection) {
                    processVisible = entry.isIntersecting;
                }

                if (entry.target === teamSection) {
                    teamVisible = entry.isIntersecting;
                }

            });

            syncAnimation();

        }, {
            threshold: 0
        });

        document.addEventListener(
            'visibilitychange',
            handleVisibilityChange
        );

        visibilityObserver.observe(hero);
        visibilityObserver.observe(processSection);

        if (teamSection) {
            visibilityObserver.observe(teamSection);
        }

        /*
         * Refresh cached geometry when section dimensions or
         * the overall homepage layout change.
         */

        if ('ResizeObserver' in window) {
            const geometryObserver = new ResizeObserver(
                updateSectionGeometry
            );

            [
                root,
                hero,
                processSection,
                secondSection,
                teamSection
            ].filter(Boolean).forEach(section => {
                geometryObserver.observe(section);
            });
        }

        /* =====================================================
           SECTION SCROLL PROGRESS
        ===================================================== */

        function getProgress(geometry) {
            if (!geometry) return 0;

            const distance = Math.max(
                1,
                geometry.height - H
            );

            return clamp(
                (window.scrollY - geometry.top) / distance,
                0,
                1
            );
        }

        /* =====================================================
           PROCESS UI
        ===================================================== */

        const processCards = [
            ...root.querySelectorAll('[data-process-card]')
        ];

        const processProgressFill = document.getElementById(
            'v3-process-progress-fill'
        );

        const processCurrent = document.getElementById(
            'v3-process-current'
        );

        function updateProcessInterface(progress) {

            if (processProgressFill) {
                processProgressFill.style.width =
                    (progress * 100).toFixed(2) + '%';
            }

            const activeIndex = Math.min(
                3,
                Math.max(0, Math.floor(progress * 4))
            );

            if (processCurrent) {
                processCurrent.textContent =
                    String(activeIndex + 1).padStart(2, '0');
            }

            processCards.forEach((card, index) => {

                const start = index * .25 + .025;
                const active = progress >= start;

                card.classList.toggle('active', active);

            });
        }

        /* =====================================================
           DOUBLE DIAMOND ROUTE
        ===================================================== */

        function drawRoute(progress, centerX, centerY, scale, opacity) {

            const nodes = [
                [centerX - scale * 2.1, centerY],
                [centerX - scale * 1.05, centerY - scale * 1.15],
                [centerX, centerY],
                [centerX + scale * 1.05, centerY + scale * 1.15],
                [centerX + scale * 2.1, centerY],
            ];

            const segments = [
                [0, 1],
                [1, 2],
                [2, 3],
                [3, 4],
            ];

            ctxFront.save();

            ctxFront.globalAlpha = opacity;
            ctxFront.lineWidth = Math.max(1.2, Math.min(2, W * .0015));
            ctxFront.lineCap = 'round';
            ctxFront.lineJoin = 'round';

            ctxFront.shadowColor = getIsDark() ?
                'rgba(255,90,42,.8)' :
                'rgba(224,64,26,.65)';

            ctxFront.shadowBlur = 18;

            segments.forEach((segment, index) => {

                const segmentProgress = clamp(
                    progress * 4 - index,
                    0,
                    1
                );

                if (segmentProgress <= 0) return;

                const a = nodes[segment[0]];
                const b = nodes[segment[1]];

                ctxFront.beginPath();
                ctxFront.moveTo(a[0], a[1]);

                ctxFront.lineTo(
                    mix(a[0], b[0], segmentProgress),
                    mix(a[1], b[1], segmentProgress)
                );

                ctxFront.strokeStyle = getIsDark() ?
                    'rgba(255,116,72,.98)' :
                    'rgba(224,64,26,.98)';

                ctxFront.stroke();
            });

            nodes.forEach((node, index) => {

                const nodeProgress = clamp(
                    progress * 5 - index,
                    0,
                    1
                );

                if (nodeProgress <= 0) return;

                ctxFront.beginPath();

                ctxFront.arc(
                    node[0],
                    node[1],
                    3 + nodeProgress * 2,
                    0,
                    TAU
                );

                ctxFront.fillStyle = getIsDark() ? '#ff7448' : '#e0401a';
                ctxFront.fill();

                ctxFront.beginPath();

                ctxFront.arc(
                    node[0],
                    node[1],
                    9 + nodeProgress * 4,
                    0,
                    TAU
                );

                ctxFront.strokeStyle = getIsDark() ?
                    'rgba(255,116,72,.3)' :
                    'rgba(224,64,26,.24)';

                ctxFront.lineWidth = 1;
                ctxFront.stroke();

            });

            ctxFront.restore();
        }

        /* =====================================================
           ANIMATION LOOP
        ===================================================== */

        let lastFrame = performance.now();
        let startTime = lastFrame;

        function frame(now) {

            rafId = 0;

            if (!shouldAnimate()) {
                clearParticleCanvas();
                return;
            }

            const inProcessPhase = processVisible || teamVisible;

            const delta = Math.min(40, now - lastFrame) / 1000;
            lastFrame = now;

            const heroProgress = getProgress(sectionGeometry.hero);
            const processProgress = getProgress(sectionGeometry.process);

            const mobile = W < 700;
            const time = (now - startTime) / 1000;

            /* =================================================
               TEAM TRANSITION
            ================================================= */

            let teamFade = 0;

            if (sectionGeometry.team) {

                const teamTop =
                    sectionGeometry.team.top - window.scrollY;

                teamFade = smooth(
                    clamp((H - teamTop) / H, 0, 1)
                );

            }

            const processPhase = inProcessPhase;

            /* =================================================
               HERO PHASES
            ================================================= */

            // Begin with the galaxy spiral, then morph into the signature donut
            // as the visitor scrolls through the hero section.
            const heroMorph = smooth(
                clamp(heroProgress / 0.38, 0, 1)
            );

            /*
             * Hero particles stay visible until the next section
             * enters the viewport.
             *
             * Fade starts when the next section reaches the viewport
             * bottom and completes when it reaches viewport center.
             */

            const secondSectionTop = sectionGeometry.second ?
                sectionGeometry.second.top - window.scrollY :
                H;

            const secondSectionProgress = clamp(
                (H - secondSectionTop) / (H * .5),
                0,
                1
            );

            const heroFade = 1 - smooth(secondSectionProgress);

            /* =================================================
               PROCESS PHASES
            ================================================= */

            const processFade = smooth(
                clamp(processProgress / .12, 0, 1)
            );

            const diamondMorph = smooth(
                clamp((processProgress - .04) / .39, 0, 1)
            );

            const movementProgress = smooth(
                clamp((processProgress - .31) / .29, 0, 1)
            );

            const routeProgress = smooth(
                clamp((processProgress - .48) / .48, 0, 1)
            );

            updateProcessInterface(routeProgress);

            /* =================================================
               DIAMOND -> DONUT MORPH
            ================================================= */

            const effectiveDiamondMorph =
                diamondMorph * (1 - teamFade);

            /* =================================================
               PARTICLE TARGETS
            ================================================= */

            const easing = 1 - Math.exp(-delta * 5.5);

            for (let i = 0; i < N; i++) {

                const j = i * 3;

                let targetX;
                let targetY;
                let targetZ;

                if (processPhase) {

                    targetX = mix(
                        donut[j],
                        doubleDiamond[j],
                        effectiveDiamondMorph
                    );

                    targetY = mix(
                        donut[j + 1],
                        doubleDiamond[j + 1],
                        effectiveDiamondMorph
                    );

                    targetZ = mix(
                        donut[j + 2],
                        doubleDiamond[j + 2],
                        effectiveDiamondMorph
                    );

                } else {

                    targetX = mix(
                        spiral[j],
                        donut[j],
                        heroMorph
                    );

                    targetY = mix(
                        spiral[j + 1],
                        donut[j + 1],
                        heroMorph
                    );

                    targetZ = mix(
                        spiral[j + 2],
                        donut[j + 2],
                        heroMorph
                    );

                }

                position[j] += (targetX - position[j]) * easing;
                position[j + 1] += (targetY - position[j + 1]) * easing;
                position[j + 2] += (targetZ - position[j + 2]) * easing;

            }

            /* =================================================
               CAMERA AND COMPOSITION
            ================================================= */

            let centerX = W / 2;
            let centerY = H / 2;

            const heroScale = Math.min(W, H) * (
                mobile ? .34 : .49
            );

            const diamondScale = Math.min(W, H) * (
                mobile ? .17 : .205
            );

            let scale = heroScale;

            const heroYaw = time * .13 + heroProgress * 2.1;
            const heroPitch = .44;

            let yaw = heroYaw;
            let pitch = heroPitch;

            if (
                pointerInside &&
                heroVisible &&
                !processPhase
            ) {

                yaw += (mouseX / W - .5) * .65;
                pitch += (mouseY / H - .5) * .35;

            }

            if (processPhase) {

                // Keep the mobile composition exactly centered.
                // On desktop, move the particle artwork away from
                // the heading according to the page's text direction.
                const isRTL = getComputedStyle(root).direction === 'rtl';

                const targetX = W * (
                    mobile ? 0.5 : (isRTL ? 0.28 : 0.72)
                );

                const targetY = H * (
                    mobile ? .43 : .39
                );

                const compositionProgress =
                    movementProgress * (1 - teamFade);

                centerX = mix(
                    W / 2,
                    targetX,
                    compositionProgress
                );

                centerY = mix(
                    H / 2,
                    targetY,
                    compositionProgress
                );

                scale = mix(
                    heroScale,
                    diamondScale,
                    effectiveDiamondMorph
                );

                yaw = mix(
                    heroYaw,
                    0,
                    effectiveDiamondMorph
                );

                pitch = mix(
                    heroPitch,
                    0,
                    effectiveDiamondMorph
                );

            }

            const cosYaw = Math.cos(yaw);
            const sinYaw = Math.sin(yaw);
            const cosPitch = Math.cos(pitch);
            const sinPitch = Math.sin(pitch);

            const baseColor = getIsDark() ?
                '243,239,232' :
                '7,7,10';

            const accentColor = getIsDark() ?
                '255,90,42' :
                '224,64,26';

            ctxBack.clearRect(0, 0, W, H);
            ctxFront.clearRect(0, 0, W, H);

            /* =================================================
               CANVAS OPACITY
            ================================================= */

            let canvasOpacity = 0;

            if (heroVisible && !processPhase) {
                canvasOpacity = heroFade;
            } else if (processPhase) {
                canvasOpacity = processFade * (1 - teamFade);
            }

            canvasBack.classList.toggle(
                'is-visible',
                canvasOpacity > .005
            );

            canvasFront.classList.toggle(
                'is-visible',
                canvasOpacity > .005
            );
            if (heroActions) {
                heroActions.style.opacity = heroFade.toFixed(3);

                const actionsVisible = heroFade > .005;

                heroActions.style.visibility = actionsVisible ?
                    'visible' :
                    'hidden';

                heroActions.style.pointerEvents = actionsVisible ?
                    'auto' :
                    'none';
            }
            canvasBack.style.opacity = canvasOpacity.toFixed(3);
            canvasFront.style.opacity = canvasOpacity.toFixed(3);

            /* =================================================
               PARTICLE RENDERING — DEPTH SPLIT

               About 72% of particles are rendered behind
               the headline; the remaining particles are
               rendered on the front canvas, above the text.

               The front canvas remains below Hero CTAs.
            ================================================= */

            for (let i = 0; i < N; i++) {

                const j = i * 3;

                const x = position[j];
                const y = position[j + 1];
                const z = position[j + 2];

                const rotatedX = x * cosYaw + z * sinYaw;
                const rotatedZ = -x * sinYaw + z * cosYaw;

                const rotatedY = y * cosPitch - rotatedZ * sinPitch;
                const depthZ = y * sinPitch + rotatedZ * cosPitch;

                const perspective = 1 / (1 - depthZ * .30);

                let screenX = centerX + rotatedX * scale * perspective;
                let screenY = centerY - rotatedY * scale * perspective;

                /* Mouse repulsion is only active in Hero. */

                if (
                    pointerInside &&
                    heroVisible &&
                    !processPhase
                ) {

                    const dx = screenX - mouseX;
                    const dy = screenY - mouseY;
                    const distanceSquared = dx * dx + dy * dy;

                    if (distanceSquared < 9000) {

                        const distance = Math.sqrt(distanceSquared) || 1;
                        const push = Math.pow(1 - distance / 95, 2) * 3;

                        velocity[i * 2] += dx / distance * push;
                        velocity[i * 2 + 1] += dy / distance * push;

                    }

                }

                velocity[i * 2] = (
                    velocity[i * 2] - offset[i * 2] * .05
                ) * .87;

                velocity[i * 2 + 1] = (
                    velocity[i * 2 + 1] - offset[i * 2 + 1] * .05
                ) * .87;

                offset[i * 2] += velocity[i * 2];
                offset[i * 2 + 1] += velocity[i * 2 + 1];

                screenX += offset[i * 2];
                screenY += offset[i * 2 + 1];

                const depth = clamp(
                    (depthZ + 1.1) / 2.2,
                    0,
                    1
                );

                const isDiamond =
                    processPhase && effectiveDiamondMorph > .55;

                const alpha = (
                    .16 + depth * .72
                ) * (accent[i] ? 1 : .78);

                const radius = (
                    accent[i] ?
                    (isDiamond ? 1.9 : 1.7) :
                    .85 + depth * .75
                ) * perspective;

                /*
                 * Assign particles to independent depth layers.
                 * The subset remains consistent while scrolling.
                 */

                const particleContext = (i % 7 === 0) ?
                    ctxFront :
                    ctxBack;

                if (accent[i]) {

                    particleContext.fillStyle =
                        'rgba(' + accentColor + ',' +
                        (alpha * .17).toFixed(3) + ')';

                    particleContext.beginPath();
                    particleContext.arc(
                        screenX,
                        screenY,
                        radius * 3.1,
                        0,
                        TAU
                    );
                    particleContext.fill();

                    particleContext.fillStyle =
                        'rgba(' + accentColor + ',' + alpha.toFixed(3) + ')';

                } else {

                    particleContext.fillStyle =
                        'rgba(' + baseColor + ',' + alpha.toFixed(3) + ')';

                }

                particleContext.beginPath();
                particleContext.arc(screenX, screenY, radius, 0, TAU);
                particleContext.fill();

            }

            /* =================================================
               ORANGE ROUTE
            ================================================= */

            if (
                processVisible &&
                effectiveDiamondMorph > .82
            ) {

                const routeOpacity = smooth(
                    clamp((effectiveDiamondMorph - .82) / .18, 0, 1)
                );

                drawRoute(
                    routeProgress,
                    centerX,
                    centerY,
                    scale,
                    routeOpacity
                );

            }

            if (shouldAnimate()) {
                rafId = requestAnimationFrame(frame);
            }
        }

        syncAnimation();
}
