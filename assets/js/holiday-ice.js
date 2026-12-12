/**
 * Q4I Holiday Ice Theme
 * - Gentle ambient snowfall
 * - Breakable ice-block navigation menus (shatter ~300ms then open modal/link)
 * - Breakable side ice formations & iced logo frost shedding
 * - Physics shards tumbling onto and settling along the footer
 */
(function () {
    'use strict';

    var canvas = document.getElementById('holiday-ice-canvas');
    if (!canvas || !canvas.getContext) return;

    var ctx = canvas.getContext('2d');
    var width = 0;
    var height = 0;
    var dpr = 1;

    var snowflakes = [];
    var shards = [];
    var MAX_SHARDS = 160;
    var brokenCount = 0;
    var refreezeBtn = document.getElementById('holiday-refreeze-btn');
    var footerEl = document.querySelector('footer');

    function rand(min, max) {
        return min + Math.random() * (max - min);
    }

    function resizeCanvas() {
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function initSnowflakes() {
        snowflakes = [];
        var count = width < 768 ? 22 : 42;
        for (var i = 0; i < count; i++) {
            snowflakes.push({
                x: rand(0, width),
                y: rand(0, height),
                r: rand(1.8, 4.2),
                vy: rand(0.45, 1.25),
                vx: rand(-0.25, 0.25),
                phase: rand(0, Math.PI * 2),
                alpha: rand(0.45, 0.85)
            });
        }
    }

    function getFooterBounds() {
        if (!footerEl) {
            return { top: height - 70, bottom: height - 8 };
        }
        var rect = footerEl.getBoundingClientRect();
        return {
            top: Math.max(height - 130, rect.top),
            bottom: Math.min(height - 6, rect.bottom - 4)
        };
    }

    function createPolygonPoints(size) {
        var sides = Math.random() < 0.5 ? 4 : 3;
        var pts = [];
        for (var i = 0; i < sides; i++) {
            var angle = (i / sides) * Math.PI * 2 + rand(-0.35, 0.35);
            var radius = size * rand(0.58, 1.15);
            pts.push({
                x: Math.cos(angle) * radius,
                y: Math.sin(angle) * radius
            });
        }
        return pts;
    }

    var SHARD_COLORS = [
        'rgba(224, 247, 255, 0.96)',
        'rgba(186, 230, 253, 0.94)',
        'rgba(125, 211, 252, 0.9)',
        'rgba(56, 189, 248, 0.82)',
        'rgba(255, 255, 255, 0.97)'
    ];

    /**
     * Spawn ice shards from a target element's bounding box and drop them onto the footer.
     */
    function spawnIceShards(rect, count, power, vxBias) {
        var footer = getFooterBounds();
        var strength = power || 1;
        var bias = vxBias || 0;

        for (var i = 0; i < count; i++) {
            if (shards.length >= MAX_SHARDS) {
                shards.shift();
            }
            var size = rand(6, 14.5) * (0.85 + strength * 0.18);
            var startX = rect.left + rand(0.15, 0.85) * rect.width;
            var startY = rect.top + rand(0.15, 0.85) * rect.height;

            // Land along the footer area so shards visibly collect at the bottom
            var landBand = Math.random() < 0.55
                ? footer.top + rand(2, 18)
                : height - rand(6, 22);

            shards.push({
                x: startX,
                y: startY,
                vx: (rand(-3.2, 3.2) + bias) * strength,
                vy: rand(-5.2, -0.8) * strength,
                gravity: rand(0.32, 0.46),
                rot: rand(0, Math.PI * 2),
                vrot: rand(-0.18, 0.18),
                size: size,
                pts: createPolygonPoints(size),
                color: SHARD_COLORS[Math.floor(Math.random() * SHARD_COLORS.length)],
                floorY: Math.min(height - 5, Math.max(footer.top, landBand)),
                bounces: 0,
                settled: false,
                life: 0,
                maxSettledLife: rand(420, 620),
                alpha: 1
            });
        }
    }

    function updateRefreezeVisibility() {
        if (!refreezeBtn) return;
        if (brokenCount > 0) {
            refreezeBtn.classList.add('is-visible');
        } else {
            refreezeBtn.classList.remove('is-visible');
        }
    }

    function drawSnowflake(flake) {
        ctx.save();
        ctx.globalAlpha = flake.alpha;
        ctx.fillStyle = '#FFFFFF';
        ctx.strokeStyle = 'rgba(56, 189, 248, 0.55)';
        ctx.lineWidth = 0.8;
        ctx.beginPath();
        ctx.arc(flake.x, flake.y, flake.r, 0, Math.PI * 2);
        ctx.fill();
        ctx.stroke();
        ctx.restore();
    }

    function drawShard(shard) {
        ctx.save();
        ctx.translate(shard.x, shard.y);
        ctx.rotate(shard.rot);
        ctx.globalAlpha = shard.alpha;

        ctx.beginPath();
        for (var i = 0; i < shard.pts.length; i++) {
            var pt = shard.pts[i];
            if (i === 0) ctx.moveTo(pt.x, pt.y);
            else ctx.lineTo(pt.x, pt.y);
        }
        ctx.closePath();

        ctx.fillStyle = shard.color;
        ctx.fill();
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.92)';
        ctx.lineWidth = 1;
        ctx.stroke();

        // Crisp icy outline so shards stand out against both #F8FAFC and the footer
        ctx.strokeStyle = 'rgba(11, 58, 117, 0.45)';
        ctx.lineWidth = 0.9;
        ctx.stroke();

        ctx.restore();
    }

    function tick() {
        var currentDpr = Math.min(window.devicePixelRatio || 1, 2);
        if (
            width !== window.innerWidth ||
            height !== window.innerHeight ||
            dpr !== currentDpr ||
            canvas.width !== Math.floor(window.innerWidth * currentDpr) ||
            canvas.height !== Math.floor(window.innerHeight * currentDpr)
        ) {
            resizeCanvas();
        }

        // Always clear the entire backing store using identity transform to avoid DPI edge traces
        ctx.setTransform(1, 0, 0, 1, 0, 0);
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        // Update & draw ambient snowflakes
        for (var i = 0; i < snowflakes.length; i++) {
            var flake = snowflakes[i];
            flake.phase += 0.018;
            flake.x += flake.vx + Math.sin(flake.phase) * 0.35;
            flake.y += flake.vy;

            if (flake.y > height + 6) {
                flake.y = -8;
                flake.x = rand(0, width);
            }
            if (flake.x > width + 8) flake.x = -8;
            else if (flake.x < -8) flake.x = width + 8;

            drawSnowflake(flake);
        }

        // Update & draw falling ice shards
        for (var j = shards.length - 1; j >= 0; j--) {
            var s = shards[j];
            if (!s.settled) {
                s.vy += s.gravity;
                s.x += s.vx;
                s.y += s.vy;
                s.rot += s.vrot;

                if (s.x < 4) {
                    s.x = 4;
                    s.vx = Math.abs(s.vx) * 0.6;
                } else if (s.x > width - 4) {
                    s.x = width - 4;
                    s.vx = -Math.abs(s.vx) * 0.6;
                }

                if (s.y >= s.floorY) {
                    s.y = s.floorY;
                    if (s.bounces < 2 && Math.abs(s.vy) > 1.8) {
                        s.vy = -Math.abs(s.vy) * rand(0.24, 0.38);
                        s.vx *= 0.62;
                        s.vrot *= 0.45;
                        s.bounces++;
                    } else {
                        s.vy = 0;
                        s.vx *= 0.7;
                        s.vrot = 0;
                        s.settled = true;
                    }
                }
            } else {
                s.x += s.vx;
                s.vx *= 0.85;
                s.life++;
                if (s.life > s.maxSettledLife * 0.65) {
                    var fadeProgress = (s.life - s.maxSettledLife * 0.65) / (s.maxSettledLife * 0.35);
                    s.alpha = Math.max(0, 1 - fadeProgress);
                }
                if (s.life >= s.maxSettledLife) {
                    shards.splice(j, 1);
                    continue;
                }
            }

            drawShard(s);
        }

        window.requestAnimationFrame(tick);
    }

    // 1. Iced Navigation Menu Handler (capture phase runs before Bootstrap modal data-api)
    document.addEventListener('click', function (e) {
        var menuLink = e.target.closest('a.ice-menu-item');
        if (!menuLink) return;

        if (menuLink.dataset.iceBroken === 'true') {
            // Already broken: spawn a tiny celebratory frost puff without delaying click
            spawnIceShards(menuLink.getBoundingClientRect(), 4, 0.6, -1.5);
            return;
        }

        e.preventDefault();
        e.stopPropagation();
        if (typeof e.stopImmediatePropagation === 'function') {
            e.stopImmediatePropagation();
        }

        menuLink.dataset.iceBroken = 'true';
        brokenCount++;
        updateRefreezeVisibility();

        menuLink.classList.add('ice-shattering');
        spawnIceShards(menuLink.getBoundingClientRect(), 18, 1.05, -1.8);

        window.setTimeout(function () {
            menuLink.classList.add('ice-broken');
        }, 70);

        window.setTimeout(function () {
            menuLink.classList.remove('ice-shattering');
        }, 300);

        var modalTarget = menuLink.getAttribute('data-target');
        var isModal = menuLink.getAttribute('data-toggle') === 'modal' && modalTarget;
        var href = menuLink.getAttribute('href');

        if (isModal) {
            window.setTimeout(function () {
                if (window.jQuery && window.jQuery.fn && window.jQuery.fn.modal) {
                    window.jQuery(modalTarget).modal('show');
                }
            }, 300);
        } else if (href && href !== '#' && href !== '') {
            window.setTimeout(function () {
                window.location.href = href;
            }, 400);
        }
    }, true);

    // 2. Breakable Side Ice Blocks (2 clicks: crack -> shatter)
    var sideChunks = document.querySelectorAll('.side-ice-chunk');
    for (var k = 0; k < sideChunks.length; k++) {
        sideChunks[k].addEventListener('click', function () {
            var chunk = this;
            if (chunk.classList.contains('is-shattered')) return;

            var rect = chunk.getBoundingClientRect();
            var inwardBias = chunk.classList.contains('side-left') ? 5.2 : -5.2;
            chunk.classList.remove('ice-shattering');
            void chunk.offsetWidth;
            chunk.classList.add('ice-shattering');

            if (!chunk.classList.contains('is-cracked')) {
                chunk.classList.add('is-cracked');
                chunk.setAttribute('data-ice-hint', 'Click to shatter!');
                spawnIceShards(rect, 9, 0.9, inwardBias);
            } else {
                chunk.classList.add('is-shattered');
                brokenCount++;
                updateRefreezeVisibility();
                spawnIceShards(rect, 24, 1.2, inwardBias);
            }
        });
    }

    // 3. Iced Logo Click (crack frost glaze & shed ice crystals while keeping Santa cap)
    var logoAnchor = document.querySelector('.brand a');
    var icedLogoWrap = document.querySelector('.q4-iced-logo-wrap');
    if (logoAnchor && icedLogoWrap) {
        logoAnchor.addEventListener('click', function (e) {
            e.preventDefault();
            var rect = icedLogoWrap.getBoundingClientRect();

            icedLogoWrap.classList.remove('ice-shattering');
            void icedLogoWrap.offsetWidth;
            icedLogoWrap.classList.add('ice-shattering');

            if (!icedLogoWrap.classList.contains('logo-frost-cracked')) {
                icedLogoWrap.classList.add('logo-frost-cracked');
                spawnIceShards(rect, 8, 0.85, 2.8);
            } else if (!icedLogoWrap.classList.contains('logo-frost-broken')) {
                icedLogoWrap.classList.add('logo-frost-broken');
                brokenCount++;
                updateRefreezeVisibility();
                spawnIceShards(rect, 16, 1.05, 2.8);
            } else {
                spawnIceShards(rect, 5, 0.7, 2.2);
            }
        });
    }

    // 4. Refreeze All Ice Button
    if (refreezeBtn) {
        refreezeBtn.addEventListener('click', function () {
            var menus = document.querySelectorAll('a.ice-menu-item');
            for (var m = 0; m < menus.length; m++) {
                menus[m].dataset.iceBroken = 'false';
                menus[m].classList.remove('ice-broken', 'ice-shattering');
            }

            for (var c = 0; c < sideChunks.length; c++) {
                sideChunks[c].classList.remove('is-cracked', 'is-shattered', 'ice-shattering');
                sideChunks[c].setAttribute('data-ice-hint', 'Click to crack');
            }

            if (icedLogoWrap) {
                icedLogoWrap.classList.remove('logo-frost-cracked', 'logo-frost-broken', 'ice-shattering');
            }

            brokenCount = 0;
            updateRefreezeVisibility();
        });
    }

    resizeCanvas();
    initSnowflakes();
    window.addEventListener('resize', function () {
        resizeCanvas();
        initSnowflakes();
    });
    window.requestAnimationFrame(tick);
})();
