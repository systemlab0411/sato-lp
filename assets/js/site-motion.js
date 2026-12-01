document.addEventListener('DOMContentLoaded', function() {
    const gsap = window.gsap;
    const ScrollTrigger = window.ScrollTrigger;
    // CDNの読み込みに失敗しても、通常の表示と操作を維持します。
    if (!gsap || !ScrollTrigger || !document.querySelector('.main')) return;

    gsap.registerPlugin(ScrollTrigger);
    const media = gsap.matchMedia();
    const revealed = new WeakSet();
    const settings = {
        duration: 0.85,
        imageDuration: 1.2,
        stagger: 0.12,
        ease: 'power2.out',
        start: 'clamp(top 88%)'
    };

    media.add({
        desktop: '(min-width: 1081px)',
        mobile: '(max-width: 1080px)',
        reduceMotion: '(prefers-reduced-motion: reduce)'
    }, function(context) {
        if (context.conditions.reduceMotion) return;
        const distance = context.conditions.mobile ? 12 : 24;
        const animations = [];

        // js-revealは文字、js-reveal--imageは写真、js-reveal-groupは時間差のまとまり。
        // data-motion-delay（開始の遅延）とdata-motion-stagger（間隔）は秒数で指定します。
        function seconds(value, fallback) {
            const number = Number(value);
            return value !== undefined && Number.isFinite(number) && number >= 0 ? number : fallback;
        }

        function reveal(root, candidates) {
            const targets = candidates.filter(function(target) {
                // PCで非表示の元画像は、SPに切り替えたときに設定します。
                if (revealed.has(target) || !target.getClientRects().length) return false;
                if (target.getBoundingClientRect().bottom < 0) {
                    revealed.add(target);
                    return false;
                }
                return true;
            });
            if (!targets.length) return;

            // DOM順と表示順が異なる文章は、PCでは右から、SPでは上から並べます。
            if (root.classList.contains('js-reveal-group--reading-order')) {
                const positions = new Map(targets.map(function(target) {
                    return [target, target.getBoundingClientRect()];
                }));
                targets.sort(function(a, b) {
                    const first = positions.get(a);
                    const second = positions.get(b);
                    if (context.conditions.mobile && Math.abs(first.top - second.top) > 1) {
                        return first.top - second.top;
                    }
                    return second.right - first.right || first.top - second.top;
                });
            }

            const grouped = root.classList.contains('js-reveal-group');
            const options = {
                delay: seconds(root.dataset.motionDelay, 0),
                onStart: function() {
                    targets.forEach(function(target) { revealed.add(target); });
                }
            };
            // 初期画面内はスクロール位置0でも再生し、画面外は到達時に再生します。
            if (root.getBoundingClientRect().top > window.innerHeight * 0.88) {
                options.scrollTrigger = {
                    trigger: root,
                    start: settings.start,
                    once: true
                };
            }
            const tween = gsap.timeline(options);
            const stagger = seconds(root.dataset.motionStagger, settings.stagger);
            targets.forEach(function(target, index) {
                const image = target.classList.contains('js-reveal--image');
                const delay = grouped ? seconds(target.dataset.motionDelay, 0) : 0;
                tween.fromTo(target, {
                    opacity: 0,
                    y: image ? 0 : distance,
                    filter: image ? 'blur(6px)' : 'blur(3px)'
                }, {
                    opacity: 1,
                    y: 0,
                    filter: 'blur(0px)',
                    duration: image ? settings.imageDuration : settings.duration,
                    ease: settings.ease,
                    clearProps: 'opacity,transform,filter'
                }, index * stagger + delay);
            });
            animations.push({ targets: targets, tween: tween });
        }

        document.querySelectorAll('.js-reveal-group').forEach(function(root) {
            // 入れ子のグループは自分の開始位置で再生し、二重に設定しません。
            const targets = Array.from(root.querySelectorAll('.js-reveal')).filter(function(target) {
                return target.closest('.js-reveal-group') === root;
            });
            reveal(root, targets);
        });
        document.querySelectorAll('.js-reveal').forEach(function(target) {
            if (!target.closest('.js-reveal-group')) reveal(target, [target]);
        });

        // キーボードで移動したリンクを、非表示のままにしません。
        function revealFocused(event) {
            animations.forEach(function(animation) {
                if (animation.targets.some(function(target) { return target.contains(event.target); })) {
                    animation.tween.progress(1);
                    if (animation.tween.scrollTrigger) animation.tween.scrollTrigger.kill();
                }
            });
        }
        document.addEventListener('focusin', revealFocused);

        let refreshFrame = null;
        function refresh() {
            if (refreshFrame !== null) return;
            refreshFrame = window.requestAnimationFrame(function() {
                refreshFrame = null;
                ScrollTrigger.refresh();
            });
        }
        window.addEventListener('load', refresh);
        window.addEventListener('pageshow', refresh);
        // 遅延画像とWebフォントによる高さの変化に追従します。
        document.addEventListener('load', refreshImage, true);
        function refreshImage(event) {
            if (event.target.tagName === 'IMG') refresh();
        }
        let active = true;
        if (document.fonts) {
            document.fonts.ready.then(function() { if (active) refresh(); });
        }
        refresh();

        return function() {
            active = false;
            if (refreshFrame !== null) window.cancelAnimationFrame(refreshFrame);
            document.removeEventListener('focusin', revealFocused);
            document.removeEventListener('load', refreshImage, true);
            window.removeEventListener('load', refresh);
            window.removeEventListener('pageshow', refresh);
        };
    });
});
