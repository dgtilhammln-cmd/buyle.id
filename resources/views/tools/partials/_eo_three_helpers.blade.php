{{-- Shared Three.js Lazy Loader, UI Styles & Scene Helpers for 2D/3D EO Tools --}}
<style>
    .eo-mode-switch {
        display: inline-flex;
        align-items: center;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 11px;
        padding: 3px;
        gap: 3px;
    }
    .eo-mode-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border: none;
        background: transparent;
        color: #475569;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.76rem;
        font-weight: 700;
        padding: 0.42rem 0.85rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .eo-mode-btn.active {
        background: linear-gradient(135deg, #27272a, #18181b);
        color: #ffffff;
        box-shadow: 0 3px 8px rgba(15, 23, 42, 0.22);
    }
    .eo-mode-btn.active svg { color: #b4e33d; }

    .eo-3d-stage {
        position: relative;
        width: 100%;
        height: 440px;
        background: linear-gradient(180deg, #f8fafc 0%, #eef2f7 100%);
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        overflow: hidden;
        touch-action: none;
    }
    .eo-3d-stage canvas {
        display: block;
        width: 100% !important;
        height: 100% !important;
        outline: none;
    }
    .eo-3d-hud {
        position: absolute;
        top: 0.7rem;
        left: 0.7rem;
        right: 0.7rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        pointer-events: none;
        gap: 0.5rem;
        flex-wrap: wrap;
        z-index: 5;
    }
    .eo-3d-tip {
        background: rgba(24, 24, 27, 0.84);
        color: #ffffff;
        font-size: 0.71rem;
        font-weight: 600;
        padding: 0.32rem 0.68rem;
        border-radius: 999px;
        backdrop-filter: blur(6px);
    }
    .eo-3d-reset-btn {
        pointer-events: auto;
        background: rgba(255, 255, 255, 0.94);
        color: #0f172a;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        padding: 0.32rem 0.75rem;
        font-size: 0.72rem;
        font-weight: 700;
        font-family: 'Montserrat', sans-serif;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }
    .eo-3d-reset-btn:hover { border-color: #18181b; background: #ffffff; }
    .eo-3d-reset-btn.is-active {
        background: #18181b;
        color: #b4e33d;
        border-color: #18181b;
    }
    .eo-3d-reset-btn.is-active-eye {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #93c5fd;
    }
    .eo-3d-stage:fullscreen,
    .eo-3d-stage:-webkit-full-screen,
    .eo-3d-stage.is-fs-fallback {
        position: fixed !important;
        inset: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 99999 !important;
        border-radius: 0 !important;
        border: none !important;
    }
    .eo-3d-fs-close {
        display: none;
        pointer-events: auto;
        background: #dc2626;
        color: #ffffff;
        border: none;
        border-radius: 999px;
        padding: 0.34rem 0.85rem;
        font-size: 0.74rem;
        font-weight: 700;
        font-family: 'Montserrat', sans-serif;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(220, 38, 38, 0.35);
    }
    .eo-3d-stage:fullscreen .eo-3d-fs-close,
    .eo-3d-stage:-webkit-full-screen .eo-3d-fs-close,
    .eo-3d-stage.is-fs-fallback .eo-3d-fs-close {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .eo-3d-stage:fullscreen .eo-3d-fs-open,
    .eo-3d-stage:-webkit-full-screen .eo-3d-fs-open,
    .eo-3d-stage.is-fs-fallback .eo-3d-fs-open {
        display: none;
    }
    .eo-3d-loading {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.84rem;
        font-weight: 700;
        color: #475569;
        background: rgba(248, 250, 252, 0.88);
        z-index: 6;
    }
    @media (max-width: 640px) {
        .eo-3d-stage { height: 340px; }
    }
</style>

<script>
window.loadBuyleThree = function (cb) {
    if (window.THREE && window.THREE.OrbitControls) {
        cb();
        return;
    }
    function loadScript(src, done) {
        var existing = document.querySelector('script[data-buyle-src="' + src + '"]');
        if (existing) {
            if (existing.dataset.loaded === '1') { done(); return; }
            existing.addEventListener('load', done);
            return;
        }
        var s = document.createElement('script');
        s.src = src;
        s.dataset.buyleSrc = src;
        s.onload = function () { s.dataset.loaded = '1'; done(); };
        document.head.appendChild(s);
    }
    loadScript('{{ asset('vendor/three/three.min.js') }}', function () {
        loadScript('{{ asset('vendor/three/OrbitControls.js') }}', cb);
    });
};

window.buyleCreateThreeStage = function (containerEl, camPos, opts) {
    var THREE = window.THREE;
    var w = Math.max(280, containerEl.clientWidth || 640);
    var h = Math.max(260, containerEl.clientHeight || 420);
    var isHd = !!(opts && opts.hd);

    var scene = new THREE.Scene();
    scene.background = new THREE.Color(0xf4f7fb);

    var camera = new THREE.PerspectiveCamera(48, w / h, 0.35, 900);
    var initPos = camPos || [24, 22, 28];
    camera.position.set(initPos[0], initPos[1], initPos[2]);

    var renderer = new THREE.WebGLRenderer({ antialias: true, preserveDrawingBuffer: true, powerPreference: 'high-performance' });
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    if (THREE.SRGBColorSpace) renderer.outputColorSpace = THREE.SRGBColorSpace;

    // Clear previous canvas only (keep HUD)
    Array.from(containerEl.querySelectorAll('canvas')).forEach(function (c) { c.remove(); });
    containerEl.appendChild(renderer.domElement);

    var controls = new THREE.OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.08;
    controls.maxPolarAngle = Math.PI / 2 - 0.04;
    controls.minDistance = 6;
    controls.maxDistance = 140;

    var hemi = new THREE.HemisphereLight(0xffffff, 0xcbd5e1, 0.85);
    scene.add(hemi);

    var dir = new THREE.DirectionalLight(0xffffff, 0.78);
    dir.position.set(20, 35, 22);
    dir.castShadow = true;
    dir.shadow.bias = -0.0005;
    dir.shadow.camera.near = 2;
    dir.shadow.camera.far = 160;
    var sc = 45;
    dir.shadow.camera.left = -sc;
    dir.shadow.camera.right = sc;
    dir.shadow.camera.top = sc;
    dir.shadow.camera.bottom = -sc;
    scene.add(dir);

    function applyHdQuality(hdFlag) {
        isHd = !!hdFlag;
        var dpr = window.devicePixelRatio || 1;
        var cw = Math.max(280, containerEl.clientWidth || w);
        var ch = Math.max(260, containerEl.clientHeight || h);
        if (isHd) {
            renderer.setPixelRatio(Math.min(Math.max(dpr * 2, 2), 3.0));
            var maxS = Math.min(2048, (renderer.capabilities && renderer.capabilities.maxTextureSize) ? renderer.capabilities.maxTextureSize : 2048);
            dir.shadow.mapSize.set(maxS, maxS);
        } else {
            renderer.setPixelRatio(Math.min(dpr, 1.5));
            dir.shadow.mapSize.set(1024, 1024);
        }
        if (dir.shadow.map) {
            dir.shadow.map.dispose();
            dir.shadow.map = null;
        }
        renderer.shadowMap.needsUpdate = true;
        renderer.setSize(cw, ch);
        renderer.render(scene, camera);
    }

    applyHdQuality(isHd);

    var group = new THREE.Group();
    scene.add(group);

    var alive = true;
    function animate() {
        if (!alive) return;
        requestAnimationFrame(animate);
        controls.update();
        renderer.render(scene, camera);
    }
    animate();

    var ro = new ResizeObserver(function () {
        if (!containerEl.clientWidth || !containerEl.clientHeight) return;
        camera.aspect = containerEl.clientWidth / containerEl.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(containerEl.clientWidth, containerEl.clientHeight);
    });
    ro.observe(containerEl);

    return {
        scene: scene,
        camera: camera,
        renderer: renderer,
        controls: controls,
        group: group,
        isHd: function () { return isHd; },
        getMaxAnisotropy: function () {
            var cap = (renderer.capabilities && renderer.capabilities.getMaxAnisotropy) ? renderer.capabilities.getMaxAnisotropy() : 2;
            return isHd ? Math.min(8, cap) : Math.min(2, cap);
        },
        setHdMode: function (hdFlag) {
            applyHdQuality(hdFlag);
        },
        resetCamera: function (pos, target) {
            var p = pos || initPos;
            camera.position.set(p[0], p[1], p[2]);
            controls.target.set(target ? target[0] : 0, target ? target[1] : 0, target ? target[2] : 0);
            controls.update();
        },
        clearGroup: function () {
            while (group.children.length) {
                var child = group.children.pop();
                if (child.geometry) child.geometry.dispose();
                if (child.material) {
                    if (Array.isArray(child.material)) child.material.forEach(function (m) { m.dispose(); });
                    else child.material.dispose();
                }
            }
        },
        renderOnce: function () {
            renderer.render(scene, camera);
        },
        destroy: function () {
            alive = false;
            ro.disconnect();
            renderer.dispose();
        }
    };
};

window.buyleMakeTextSprite = function (line1, line2, bgHex, txtHex, scaleX, scaleY) {
    var THREE = window.THREE;
    var canvas = document.createElement('canvas');
    canvas.width = 1024;
    canvas.height = 320;
    var ctx = canvas.getContext('2d');
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';

    ctx.fillStyle = bgHex || '#18181b';
    ctx.beginPath();
    if (ctx.roundRect) ctx.roundRect(18, 18, 988, 284, 42);
    else ctx.rect(18, 18, 988, 284);
    ctx.fill();

    ctx.strokeStyle = 'rgba(255,255,255,0.38)';
    ctx.lineWidth = 6;
    ctx.stroke();

    ctx.fillStyle = txtHex || '#ffffff';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.font = 'bold 62px Montserrat, sans-serif';
    ctx.fillText(String(line1 || '').slice(0, 26), 512, line2 ? 120 : 160, 910);

    if (line2) {
        ctx.font = '600 42px Montserrat, sans-serif';
        ctx.globalAlpha = 0.9;
        ctx.fillText(String(line2 || '').slice(0, 34), 512, 212, 910);
    }

    var tex = new THREE.CanvasTexture(canvas);
    tex.generateMipmaps = false;
    tex.minFilter = THREE.LinearFilter;
    tex.magFilter = THREE.LinearFilter;
    tex.needsUpdate = true;
    var mat = new THREE.SpriteMaterial({ map: tex, transparent: true });
    var sp = new THREE.Sprite(mat);
    sp.scale.set(scaleX || 5.0, scaleY || 1.56, 1);
    return sp;
};
</script>
