import * as THREE from './three.module.js';

/**
 * Photorealistic 3D Concert Hall Doorway & Human Live-Stage Cinema Experience.
 * Uses crafted emerald-timber & antique-brass architectural hall doors that open
 * slowly in a continuous 16-second loop onto true 16:9 high-resolution photography
 * of expressive musicians and joyful concertgoers—with zero cartoon 3D shapes.
 */
(function initRaagConcertHall3D() {
    const heroSection = document.getElementById('event_hero_section');
    const canvas = document.getElementById('hero_3d_canvas');
    const fallbackBackdrop = document.getElementById('hero_hall_fallback');

    if (!heroSection || !canvas) return;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            canvas,
            antialias: true,
            alpha: false,
            powerPreference: 'high-performance',
        });
    } catch (_err) {
        return; // Keep static hero-human-gala.jpg fallback when WebGL is unavailable
    }

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 0.72;
    renderer.outputColorSpace = THREE.SRGBColorSpace;

    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x0b0d10);
    scene.fog = new THREE.FogExp2(0x0b0d10, 0.0095);

    const camera = new THREE.PerspectiveCamera(42, 16 / 9, 0.1, 140);

    function updateRendererSize() {
        const w = Math.max(heroSection.clientWidth, 320);
        const h = Math.max(heroSection.clientHeight, 440);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
    }
    updateRendererSize();

    // --- Procedural Obsidian-Walnut Timber Doors & Marble Floor Maps ---
    function createWoodDoorTexture() {
        const c = document.createElement('canvas');
        c.width = 512;
        c.height = 512;
        const g = c.getContext('2d');

        const base = g.createLinearGradient(0, 0, 512, 512);
        base.addColorStop(0, '#101319');
        base.addColorStop(0.5, '#171B23');
        base.addColorStop(1, '#0C0E12');
        g.fillStyle = base;
        g.fillRect(0, 0, 512, 512);

        for (let i = 0; i < 420; i++) {
            const x = Math.random() * 512;
            const alpha = 0.03 + Math.random() * 0.05;
            g.strokeStyle = i % 2 === 0 ? `rgba(6, 7, 10, ${alpha})` : `rgba(212, 175, 55, ${alpha * 0.35})`;
            g.lineWidth = 1 + Math.random() * 1.4;
            g.beginPath();
            g.moveTo(x, 0);
            g.lineTo(x + (Math.random() - 0.5) * 5, 512);
            g.stroke();
        }

        const tex = new THREE.CanvasTexture(c);
        tex.colorSpace = THREE.SRGBColorSpace;
        tex.wrapS = THREE.RepeatWrapping;
        tex.wrapT = THREE.RepeatWrapping;
        return tex;
    }

    function createMarbleFloorTexture() {
        const c = document.createElement('canvas');
        c.width = 512;
        c.height = 512;
        const g = c.getContext('2d');
        g.fillStyle = '#090B0E';
        g.fillRect(0, 0, 512, 512);

        for (let v = 0; v < 24; v++) {
            g.strokeStyle = v % 3 === 0 ? 'rgba(212, 175, 55, 0.10)' : 'rgba(168, 165, 158, 0.05)';
            g.lineWidth = 0.8 + Math.random() * 1.6;
            g.beginPath();
            let px = Math.random() * 512;
            let py = Math.random() * 512;
            g.moveTo(px, py);
            for (let s = 0; s < 5; s++) {
                px += (Math.random() - 0.5) * 140;
                py += (Math.random() - 0.5) * 140;
                g.lineTo(px, py);
            }
            g.stroke();
        }

        const tex = new THREE.CanvasTexture(c);
        tex.colorSpace = THREE.SRGBColorSpace;
        tex.wrapS = THREE.RepeatWrapping;
        tex.wrapT = THREE.RepeatWrapping;
        tex.repeat.set(7, 8);
        return tex;
    }

    function createSoftDustTexture() {
        const c = document.createElement('canvas');
        c.width = 64;
        c.height = 64;
        const g = c.getContext('2d');
        const grad = g.createRadialGradient(32, 32, 0, 32, 32, 32);
        grad.addColorStop(0, 'rgba(255, 244, 214, 0.9)');
        grad.addColorStop(0.35, 'rgba(235, 198, 130, 0.3)');
        grad.addColorStop(1, 'rgba(235, 198, 130, 0)');
        g.fillStyle = grad;
        g.fillRect(0, 0, 64, 64);
        const tex = new THREE.CanvasTexture(c);
        tex.colorSpace = THREE.SRGBColorSpace;
        return tex;
    }

    function createWarmHazeTexture() {
        const c = document.createElement('canvas');
        c.width = 128;
        c.height = 256;
        const g = c.getContext('2d');
        const grad = g.createRadialGradient(64, 90, 8, 64, 128, 118);
        grad.addColorStop(0, 'rgba(255, 228, 175, 0.45)');
        grad.addColorStop(0.45, 'rgba(220, 175, 100, 0.14)');
        grad.addColorStop(1, 'rgba(9, 28, 20, 0)');
        g.fillStyle = grad;
        g.fillRect(0, 0, 128, 256);
        const tex = new THREE.CanvasTexture(c);
        tex.colorSpace = THREE.SRGBColorSpace;
        return tex;
    }

    const woodMap = createWoodDoorTexture();
    const marbleMap = createMarbleFloorTexture();

    // --- Shared Materials (Obsidian Architectural Finish & Champagne Brass) ---
    const frameWoodMat = new THREE.MeshStandardMaterial({
        color: 0x101319,
        map: woodMap,
        roughness: 0.48,
        metalness: 0.22,
    });
    const doorWoodMat = new THREE.MeshStandardMaterial({
        color: 0x171b24,
        map: woodMap,
        roughness: 0.34,
        metalness: 0.28,
    });
    const brushedBrassMat = new THREE.MeshStandardMaterial({
        color: 0xd4af37,
        roughness: 0.26,
        metalness: 0.88,
        emissive: 0x3b2a08,
        emissiveIntensity: 0.28,
    });
    const foyerFloorMat = new THREE.MeshStandardMaterial({
        color: 0x0b0d10,
        map: marbleMap,
        roughness: 0.24,
        metalness: 0.4,
    });

    // --- 1. Dark Polished Marble Foyer Floor (stops at door threshold z = 12 so inner hall fills cleanly) ---
    const floor = new THREE.Mesh(new THREE.PlaneGeometry(80, 32), foyerFloorMat);
    floor.rotation.x = -Math.PI / 2;
    floor.position.set(0, 0, 28.0);
    scene.add(floor);

    const thresholdStrip = new THREE.Mesh(new THREE.BoxGeometry(9.6, 0.03, 0.28), brushedBrassMat);
    thresholdStrip.position.set(0, 0.015, 12.0);
    scene.add(thresholdStrip);

    // --- 2. Sculpted Grand Entrance Archway & Double Doors (z = 12.0) ---
    const doorPortalZ = 12.0;
    const archGroup = new THREE.Group();
    archGroup.position.set(0, 0, doorPortalZ);
    scene.add(archGroup);

    const doorFramePillarGeom = new THREE.BoxGeometry(1.15, 11.2, 1.35);
    [-4.85, 4.85].forEach((px) => {
        const pillar = new THREE.Mesh(doorFramePillarGeom, frameWoodMat);
        pillar.position.set(px, 5.6, 0);
        archGroup.add(pillar);

        const brassInlay = new THREE.Mesh(new THREE.BoxGeometry(0.12, 10.6, 1.42), brushedBrassMat);
        brassInlay.position.set(px + (px < 0 ? 0.54 : -0.54), 5.3, 0);
        archGroup.add(brassInlay);
    });

    const headerBeam = new THREE.Mesh(new THREE.BoxGeometry(28.0, 5.2, 1.4), frameWoodMat);
    headerBeam.position.set(0, 10.85, 0);
    archGroup.add(headerBeam);

    const headerBrassFillet = new THREE.Mesh(new THREE.BoxGeometry(10.6, 0.14, 1.46), brushedBrassMat);
    headerBrassFillet.position.set(0, 8.26, 0);
    archGroup.add(headerBrassFillet);

    // Broad foyer walls so left text backdrop remains deeply anchored when viewed from desktop angle
    [-21.5, 21.5].forEach((wx) => {
        const wingWall = new THREE.Mesh(new THREE.BoxGeometry(32.2, 16.0, 1.2), frameWoodMat);
        wingWall.position.set(wx, 8.0, 0);
        archGroup.add(wingWall);
    });

    function buildDoubleDoorWing(side) {
        const pivot = new THREE.Group();
        pivot.position.set(side * 4.25, 0, 0);
        const dir = -side;

        const slab = new THREE.Mesh(new THREE.BoxGeometry(4.23, 8.24, 0.34), doorWoodMat);
        slab.position.set(dir * 2.115, 4.12, 0);
        pivot.add(slab);

        [
            { y: 5.75, h: 3.4 },
            { y: 2.0, h: 2.85 },
        ].forEach(({ y, h }) => {
            [-0.19, 0.19].forEach((zOff) => {
                const topRail = new THREE.Mesh(new THREE.BoxGeometry(2.95, 0.09, 0.045), brushedBrassMat);
                topRail.position.set(dir * 2.115, y + h / 2, zOff);
                pivot.add(topRail);

                const botRail = new THREE.Mesh(new THREE.BoxGeometry(2.95, 0.09, 0.045), brushedBrassMat);
                botRail.position.set(dir * 2.115, y - h / 2, zOff);
                pivot.add(botRail);

                const leftStile = new THREE.Mesh(new THREE.BoxGeometry(0.09, h, 0.045), brushedBrassMat);
                leftStile.position.set(dir * 2.115 - 1.46, y, zOff);
                pivot.add(leftStile);

                const rightStile = new THREE.Mesh(new THREE.BoxGeometry(0.09, h, 0.045), brushedBrassMat);
                rightStile.position.set(dir * 2.115 + 1.46, y, zOff);
                pivot.add(rightStile);
            });
        });

        [-0.31, 0.31].forEach((zOff) => {
            const handle = new THREE.Mesh(new THREE.CylinderGeometry(0.065, 0.065, 2.15, 16), brushedBrassMat);
            handle.position.set(dir * 3.74, 4.1, zOff);
            pivot.add(handle);

            [-1.08, 1.08].forEach((hy) => {
                const mount = new THREE.Mesh(new THREE.SphereGeometry(0.11, 14, 14), brushedBrassMat);
                mount.position.set(dir * 3.74, 4.1 + hy, zOff);
                pivot.add(mount);
            });
        });

        return pivot;
    }

    const doorLeftPivot = buildDoubleDoorWing(-1);
    const doorRightPivot = buildDoubleDoorWing(1);
    archGroup.add(doorLeftPivot, doorRightPivot);

    // --- 3. Full-Bleed Real-Human Concert Stage Cinema Reel (Exact 16:9 Arc, Zero Stretching) ---
    const maxAniso = Math.min(8, renderer.capabilities.getMaxAnisotropy ? renderer.capabilities.getMaxAnisotropy() : 4);
    const textureLoader = new THREE.TextureLoader();

    // Order prioritizes candid, magnetic human performers & cheering guests right behind the doorway
    const photoUrls = [
        '/images/hero-human-gala.jpg',
        '/images/band-card-frontline.jpg',
        '/images/hero-band-gala.jpg',
        '/images/band-card-rhythm.jpg',
        '/images/band-card-ensemble.jpg',
        '/images/hero-grand-doors-hall.jpg',
    ];

    const stageTextures = photoUrls.map((url) => {
        const tex = textureLoader.load(url);
        tex.colorSpace = THREE.SRGBColorSpace;
        tex.minFilter = THREE.LinearFilter;
        tex.magFilter = THREE.LinearFilter;
        tex.generateMipmaps = false;
        tex.anisotropy = maxAniso;
        tex.wrapS = THREE.ClampToEdgeWrapping;
        tex.wrapT = THREE.ClampToEdgeWrapping;
        return tex;
    });

    // Preserve exact 16:9 surface aspect ratio: arc length = 30 * (23.4 * 16 / 9 / 30) = 41.6, height = 23.4 (1.778:1)
    const cylRadius = 30;
    const cylHeight = 23.4;
    const thetaLen = (cylHeight * (16 / 9)) / cylRadius;
    const stageCycloramaGeo = new THREE.CylinderGeometry(
        cylRadius,
        cylRadius,
        cylHeight,
        48,
        1,
        true,
        Math.PI - thetaLen / 2,
        thetaLen
    );

    const stageMatA = new THREE.MeshBasicMaterial({
        map: stageTextures[0],
        side: THREE.DoubleSide,
        transparent: true,
        opacity: 1.0,
        fog: false,
        toneMapped: false,
    });
    const stageMatB = new THREE.MeshBasicMaterial({
        map: stageTextures[1],
        side: THREE.DoubleSide,
        transparent: true,
        opacity: 0.0,
        fog: false,
        toneMapped: false,
        depthWrite: false,
    });

    // Center cylinder apex at z = -15.0 (15.0 - 30.0) so performers fill the doorway and full viewport edge-to-edge
    const stageScreenA = new THREE.Mesh(stageCycloramaGeo, stageMatA);
    stageScreenA.position.set(0, 6.4, 15.0);
    stageScreenA.scale.set(-1, 1, 1);

    const stageScreenB = new THREE.Mesh(stageCycloramaGeo, stageMatB);
    stageScreenB.position.set(0, 6.4, 15.08);
    stageScreenB.scale.set(-1, 1, 1);

    scene.add(stageScreenA, stageScreenB);

    function applyKenBurns(tex, slidePhase, direction) {
        if (!tex) return;
        const zoom = 1.0 - slidePhase * 0.045;
        tex.repeat.set(zoom, zoom);
        const pad = 1.0 - zoom;
        tex.offset.set(
            pad * (0.5 + direction * (slidePhase - 0.5) * 0.35),
            pad * 0.45
        );
    }

    // --- 4. Natural Warm Tungsten Hall Lighting & Subtle Air Dust Motes ---
    scene.add(new THREE.AmbientLight(0x2d4a3a, 1.35));

    const foyerSpillLight = new THREE.PointLight(0xffdfb0, 48, 36, 1.4);
    foyerSpillLight.position.set(0, 7.6, 5.5);
    scene.add(foyerSpillLight);

    const brassRimLight = new THREE.PointLight(0xf2c97d, 22, 30, 1.5);
    brassRimLight.position.set(0, 6.8, 17.5);
    scene.add(brassRimLight);

    const hazeTex = createWarmHazeTexture();
    const hazeMeshes = [-5.0, 5.0].map((hx, idx) => {
        const mat = new THREE.MeshBasicMaterial({
            map: hazeTex,
            transparent: true,
            opacity: 0.065,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
            side: THREE.DoubleSide,
        });
        const plane = new THREE.Mesh(new THREE.PlaneGeometry(16, 18), mat);
        plane.position.set(hx, 8.2, -11.0);
        plane.rotation.z = idx === 0 ? -0.15 : 0.15;
        scene.add(plane);
        return { mesh: plane, baseX: hx, phase: idx * 2.1 };
    });

    const moteCount = 170;
    const motePositions = new Float32Array(moteCount * 3);
    for (let i = 0; i < moteCount; i++) {
        motePositions[i * 3] = (Math.random() - 0.5) * 24;
        motePositions[i * 3 + 1] = 0.8 + Math.random() * 11.5;
        motePositions[i * 3 + 2] = 11.0 - Math.random() * 24;
    }
    const moteGeo = new THREE.BufferGeometry();
    moteGeo.setAttribute('position', new THREE.BufferAttribute(motePositions, 3));
    const moteMat = new THREE.PointsMaterial({
        size: 0.13,
        map: createSoftDustTexture(),
        color: 0xffebc2,
        transparent: true,
        opacity: 0.42,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
    });
    const moteSystem = new THREE.Points(moteGeo, moteMat);
    scene.add(moteSystem);

    // --- 5. Slow 16-Second Door-Opening Cinema Loop & Gentle Pointer Parallax ---
    const reducedMotionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
    let pointerX = 0;
    let pointerY = 0;
    let smoothPointerX = 0;
    let smoothPointerY = 0;
    heroSection.addEventListener('pointermove', (e) => {
        const rect = heroSection.getBoundingClientRect();
        pointerX = ((e.clientX - rect.left) / Math.max(1, rect.width) - 0.5) * 2;
        pointerY = ((e.clientY - rect.top) / Math.max(1, rect.height) - 0.5) * 2;
    }, { passive: true });

    // Start at 2.8s so visitors see parting doors opening into the live human duet right away
    let totalElapsed = 2.8;
    let lastTime = performance.now();
    let rafId = null;

    function smoothstep01(t) {
        const c = Math.min(1, Math.max(0, t));
        return c * c * (3 - 2 * c);
    }

    function updatePhotoCrossfade(t, isReducedMotion) {
        if (isReducedMotion) {
            stageMatA.map = stageTextures[0];
            stageMatA.opacity = 1.0;
            stageMatB.opacity = 0.0;
            stageTextures[0].repeat.set(1, 1);
            stageTextures[0].offset.set(0, 0);
            return;
        }

        const slideDur = 7.2;
        const idx = Math.floor(t / slideDur) % stageTextures.length;
        const nextIdx = (idx + 1) % stageTextures.length;
        const phase = (t % slideDur) / slideDur;
        const blend = phase > 0.86 ? smoothstep01((phase - 0.86) / 0.14) : 0.0;

        const texA = stageTextures[idx];
        const texB = stageTextures[nextIdx];

        if (stageMatA.map !== texA) {
            stageMatA.map = texA;
            stageMatA.needsUpdate = true;
        }
        if (stageMatB.map !== texB) {
            stageMatB.map = texB;
            stageMatB.needsUpdate = true;
        }

        stageMatA.opacity = 1.0 - blend;
        stageMatB.opacity = blend;

        applyKenBurns(texA, phase, idx % 2 === 0 ? 1 : -1);
        applyKenBurns(texB, Math.max(0, (phase - 0.86) * 0.5), nextIdx % 2 === 0 ? 1 : -1);
    }

    function updateSceneAtTime(dt, desktopShift) {
        const isReducedMotion = !!(reducedMotionQuery && reducedMotionQuery.matches);
        if (!isReducedMotion) {
            totalElapsed += dt;
        }

        updatePhotoCrossfade(totalElapsed, isReducedMotion);

        // Seamless 16s loop: slow majestic door opening -> serene glide inside -> slow exit -> repeat
        const cycleSec = 16.0;
        const tCycle = totalElapsed % cycleSec;

        let doorOpenFactor = 1.0;
        let flyDepthFactor = 1.0;

        if (!isReducedMotion) {
            if (tCycle < 0.6) {
                doorOpenFactor = 0.0;
                flyDepthFactor = 0.0;
            } else if (tCycle < 5.4) {
                const p = (tCycle - 0.6) / 4.8;
                doorOpenFactor = smoothstep01(Math.min(1, p * 1.15));
                flyDepthFactor = smoothstep01(p);
            } else if (tCycle < 11.4) {
                doorOpenFactor = 1.0;
                flyDepthFactor = 1.0;
            } else if (tCycle < 15.2) {
                const p = (tCycle - 11.4) / 3.8;
                flyDepthFactor = 1.0 - smoothstep01(Math.min(1, p * 1.08));
                doorOpenFactor = 1.0 - smoothstep01(Math.max(0, (p - 0.12) / 0.88));
            } else {
                doorOpenFactor = 0.0;
                flyDepthFactor = 0.0;
            }
        } else {
            doorOpenFactor = 0.94;
            flyDepthFactor = 0.92;
        }

        const doorAngle = 0.14 + doorOpenFactor * 1.66;
        doorLeftPivot.rotation.y = doorAngle;
        doorRightPivot.rotation.y = -doorAngle;

        const swayX = isReducedMotion ? 0 : Math.sin(totalElapsed * 0.18) * 0.65;
        const swayY = isReducedMotion ? 0 : Math.sin(totalElapsed * 0.24) * 0.24;
        // Glide from z = 25.0 outside the doors to z = 9.5 looking straight at the musicians
        const droneZ = 25.0 - flyDepthFactor * 15.5;

        smoothPointerX += (pointerX - smoothPointerX) * 0.06;
        smoothPointerY += (pointerY - smoothPointerY) * 0.06;

        // Shift camera slightly left on desktop so left-aligned Option_2_2 hero copy sits over moody dark concert ambience
        const desktopOffsetX = desktopShift ? -2.25 : 0.0;
        const lookAtX = (desktopShift ? -1.75 : 0.0) + (isReducedMotion ? 0 : Math.sin(totalElapsed * 0.14) * 0.32) + smoothPointerX * 0.35;

        camera.position.set(
            swayX + smoothPointerX * 0.55 + desktopOffsetX,
            4.85 + swayY - smoothPointerY * 0.28,
            droneZ
        );
        camera.lookAt(
            lookAtX,
            5.15 - smoothPointerY * 0.18,
            -19.5
        );

        if (!isReducedMotion) {
            hazeMeshes.forEach((h) => {
                h.mesh.position.x = h.baseX + Math.sin(totalElapsed * 0.32 + h.phase) * 0.65;
            });

            const pos = moteGeo.attributes.position.array;
            for (let i = 0; i < moteCount; i++) {
                pos[i * 3 + 1] += dt * (0.2 + (i % 4) * 0.05);
                pos[i * 3] += Math.sin(totalElapsed * 0.55 + i) * dt * 0.05;
                if (pos[i * 3 + 1] > 12.3) {
                    pos[i * 3 + 1] = 0.8;
                }
            }
            moteGeo.attributes.position.needsUpdate = true;
        }
    }

    function renderFrame(now) {
        const dt = Math.min(0.05, Math.max(0.001, (now - lastTime) / 1000));
        lastTime = now;
        updateSceneAtTime(dt, window.innerWidth >= 1024);
        renderer.render(scene, camera);
        rafId = requestAnimationFrame(renderFrame);
    }

    function startRenderLoop() {
        if (rafId) cancelAnimationFrame(rafId);
        lastTime = performance.now();
        rafId = requestAnimationFrame(renderFrame);
    }

    updateSceneAtTime(0.016, window.innerWidth >= 1024);
    renderer.render(scene, camera);
    canvas.dataset.webglActive = 'true';
    if (fallbackBackdrop) {
        fallbackBackdrop.classList.add('opacity-0');
    }

    startRenderLoop();

    window.addEventListener('resize', updateRendererSize, { passive: true });
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden' && rafId) {
            cancelAnimationFrame(rafId);
            rafId = null;
        } else if (document.visibilityState === 'visible') {
            startRenderLoop();
        }
    });
})();
