document.addEventListener('DOMContentLoaded', function() {
    const gsap = window.gsap;
    const ScrollTrigger = window.ScrollTrigger;
    const heroIntro = window.satoHeroIntro;
    // CDNの読み込みに失敗しても、通常の表示と操作を維持します。
    if (!gsap || !ScrollTrigger || !document.querySelector('.main')) {
        if (heroIntro) heroIntro.finish(false);
        return;
    }

    gsap.registerPlugin(ScrollTrigger);
    // タッチ端末のアドレスバー伸縮による小さな高さ変更では、全体を再計算しません。
    // 横幅変更・画面回転など、通常のリサイズ判定はScrollTriggerに任せます。
    ScrollTrigger.config({ ignoreMobileResize: true });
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
        if (context.conditions.reduceMotion) {
            if (heroIntro) heroIntro.finish(false);
            return;
        }
        const distance = context.conditions.mobile ? 12 : 24;
        const animations = [];

        // js-revealは文字、js-reveal--imageは写真、js-reveal-groupは時間差のまとまり。
        // data-motion-delay（開始の遅延）とdata-motion-stagger（間隔）は秒数で指定します。
        function seconds(value, fallback) {
            const number = Number(value);
            return value !== undefined && Number.isFinite(number) && number >= 0 ? number : fallback;
        }

        function reveal(root, candidates) {
            const introGroup = root.classList.contains('js-reveal-group--intro');
            // 事前処理の読み込み失敗時やフォールバック表示後は、コピーを再び消しません。
            if (introGroup && (!heroIntro || heroIntro.skipped)) {
                candidates.forEach(function(target) { revealed.add(target); });
                return;
            }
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
            if (introGroup && heroIntro && heroIntro.pending) {
                gsap.set(targets, { opacity: 0 });
            }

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
        // コピーの初期opacityを設定し終えてから、描画前の非表示を解除します。
        if (heroIntro) heroIntro.finish(true);

        // 出現アニメーションと分け、背景の縦移動だけをスクロールへ連動させます。
        document.querySelectorAll('.js-parallax').forEach(function(target) {
            const section = target.closest('section');
            const travel = parseFloat(window.getComputedStyle(target).getPropertyValue('--parallax-distance'));
            if (!section || !Number.isFinite(travel) || travel <= 0) return;
            gsap.fromTo(target, {
                '--parallax-offset': -travel + 'px'
            }, {
                '--parallax-offset': travel + 'px',
                ease: 'none',
                scrollTrigger: {
                    trigger: section,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: true
                }
            });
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

        let active = true;
        let refreshTimer = null;
        let refreshPending = false;

        function flushRefresh() {
            if (refreshTimer !== null) window.clearTimeout(refreshTimer);
            refreshTimer = null;
            if (!active || !refreshPending || ScrollTrigger.isScrolling()) return;
            refreshPending = false;
            ScrollTrigger.refresh();
        }

        function refresh() {
            if (!active) return;
            refreshPending = true;
            if (refreshTimer !== null) window.clearTimeout(refreshTimer);
            // load・pageshow・フォント確定が続いても、まとめて1回だけ再計算します。
            refreshTimer = window.setTimeout(flushRefresh, 150);
        }

        window.addEventListener('load', refresh);
        window.addEventListener('pageshow', refresh);
        // 画像枠はwidth・heightやaspect-ratioで確保済みのため、画像ごとのrefreshは不要です。
        // 慣性スクロール中の再計算を避け、停止後に保留分を実行します。
        ScrollTrigger.addEventListener('scrollEnd', flushRefresh);
        if (document.fonts) {
            document.fonts.ready.then(function() { if (active) refresh(); });
        }
        refresh();

        return function() {
            active = false;
            refreshPending = false;
            if (refreshTimer !== null) window.clearTimeout(refreshTimer);
            document.removeEventListener('focusin', revealFocused);
            ScrollTrigger.removeEventListener('scrollEnd', flushRefresh);
            window.removeEventListener('load', refresh);
            window.removeEventListener('pageshow', refresh);
        };
    });
});
