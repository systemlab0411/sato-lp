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
        duration: 1,
        opacityDuration: 0.7,
        imageDuration: 1.8,
        characterStagger: 0.05,
        paragraphStagger: 0.003,
        stagger: 0.12,
        ease: 'power3.out',
        start: 88
    };

    media.add({
        desktop: '(min-width: 1081px)',
        mobile: '(max-width: 1080px)',
        conceptMobile: '(max-width: 768px)',
        reduceMotion: '(prefers-reduced-motion: reduce)'
    }, function(context) {
        if (context.conditions.reduceMotion) {
            if (heroIntro) heroIntro.finish(false);
            return;
        }
        const animations = [];
        const conceptCleanups = [];
        const controlledConcepts = new Set();
        const splitCleanups = new Set();
        const segmenter = typeof Intl.Segmenter === 'function'
            ? new Intl.Segmenter('ja', { granularity: 'grapheme' }) : null;

        function splitText(target) {
            const characters = [];
            const replacements = [];
            const walker = document.createTreeWalker(target, NodeFilter.SHOW_TEXT, {
                acceptNode: function(node) {
                    const parent = node.parentElement;
                    return !node.textContent.trim() || !parent || parent.closest('[aria-hidden="true"], svg, script, style')
                        ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT;
                }
            });
            const nodes = [];
            while (walker.nextNode()) nodes.push(walker.currentNode);
            nodes.forEach(function(node) {
                // 元の文章は読み上げ用に残し、表示文字だけを分割します。br・wbrも維持します。
                const reader = document.createElement('span');
                reader.className = 'js-reveal__reader';
                reader.textContent = node.textContent;
                const visual = document.createElement('span');
                visual.className = 'js-reveal__text';
                visual.setAttribute('aria-hidden', 'true');
                node.textContent.split(/([A-Za-z0-9][A-Za-z0-9'’.,&-]*)/).forEach(function(part) {
                    if (!part) return;
                    const latinWord = /^[A-Za-z0-9]/.test(part);
                    const container = latinWord ? document.createElement('span') : visual;
                    if (latinWord) {
                        container.className = 'js-reveal__word';
                        visual.appendChild(container);
                    }
                    const letters = segmenter
                        ? Array.from(segmenter.segment(part), function(item) { return item.segment; }) : Array.from(part);
                    letters.forEach(function(letter) {
                        if (/^\s+$/.test(letter)) {
                            container.appendChild(document.createTextNode(letter));
                            return;
                        }
                        const character = document.createElement('span');
                        character.className = 'js-reveal__char';
                        character.textContent = letter;
                        container.appendChild(character);
                        characters.push(character);
                    });
                });
                node.replaceWith(reader, visual);
                replacements.push({ node: node, reader: reader, visual: visual });
            });
            let restored = false;
            function restore() {
                if (restored) return;
                restored = true;
                replacements.forEach(function(item) {
                    item.reader.remove();
                    item.visual.replaceWith(item.node);
                });
                splitCleanups.delete(restore);
            }
            splitCleanups.add(restore);
            return { characters: characters, restore: restore };
        }

        function animateCharacters(tween, split, position, options) {
            const scale = options.scale || 1;
            const interval = options.paragraph ? settings.paragraphStagger : settings.characterStagger;
            const stagger = Math.min(interval, 1.2 / Math.max(1, split.characters.length - 1)) * scale;
            if (options.persistent) gsap.set(split.characters, { opacity: 0, yPercent: 100 });
            tween.fromTo(split.characters, { opacity: 0 }, {
                opacity: 1,
                duration: settings.opacityDuration * scale,
                stagger: stagger,
                ease: 'power1.in',
                immediateRender: true,
                ...(options.persistent ? {} : { clearProps: 'opacity' })
            }, position);
            tween.fromTo(split.characters, { yPercent: 100 }, {
                yPercent: 0,
                duration: settings.duration * scale,
                stagger: stagger,
                ease: settings.ease,
                immediateRender: true,
                ...(options.persistent ? {} : { clearProps: 'transform', onComplete: split.restore })
            }, position);
        }

        if (context.conditions.conceptMobile) {
            document.querySelectorAll('.js-concept').forEach(function(root) {
                const stage = root.querySelector('.js-concept-stage');
                const statement = root.querySelector('.js-concept-panel[data-concept-step="statement"]');
                const closing = root.querySelector('.js-concept-panel[data-concept-step="closing"]');
                const title = root.querySelector('.js-concept-panel[data-concept-step="title"]');
                if (!stage || !statement || !closing || !title) return;
                const panels = [statement, closing, title];
                root.classList.add('home-concept--scroll');
                // 横向きや文字拡大で収まらない場合は、全文を通常の並びで表示します。
                if (panels.some(function(panel) { return panel.scrollHeight + 40 > stage.clientHeight; })) {
                    root.classList.remove('home-concept--scroll');
                    return;
                }
                controlledConcepts.add(root);
                gsap.set(panels, { opacity: 0 });
                const entrances = panels.map(function(panel) {
                    const split = splitText(panel);
                    const entrance = gsap.timeline({ paused: true });
                    entrance.fromTo(panel, { opacity: 0 }, { opacity: 1, duration: 0.15 }, 0);
                    animateCharacters(entrance, split, 0, { persistent: true });
                    return entrance;
                });
                let currentPanel = -1;
                const transition = gsap.timeline({ paused: true });
                function selectPanel(trigger) {
                    // スクロールは文章の選択だけに使い、文字の出現は時間で自動再生します。
                    const index = trigger.scroll() < trigger.start ? -1
                        : trigger.progress < 1.02 / 2.82 ? 0
                        : trigger.progress < 2.02 / 2.82 ? 1 : 2;
                    if (index === currentPanel) return;
                    const previous = currentPanel;
                    currentPanel = index;
                    transition.pause().clear();
                    entrances.forEach(function(entrance) { entrance.pause(); });
                    transition.to(panels, { opacity: 0, duration: previous < 0 ? 0 : 0.2 });
                    if (index >= 0) {
                        transition.call(function() { entrances[index].restart(); });
                    }
                    transition.restart();
                }
                const trigger = ScrollTrigger.create({
                    trigger: root,
                    start: function() { return 'top ' + window.getComputedStyle(stage).top; },
                    end: function() { return '+=' + (root.offsetHeight - stage.offsetHeight); },
                    onUpdate: selectPanel,
                    onRefresh: selectPanel,
                    invalidateOnRefresh: true
                });
                selectPanel(trigger);
                conceptCleanups.push(function() {
                    trigger.kill();
                    transition.kill();
                    entrances.forEach(function(entrance) { entrance.kill(); });
                    root.classList.remove('home-concept--scroll');
                });
            });
        }
        // js-revealは文字、js-reveal--imageは写真、js-reveal-groupは時間差のまとまり。
        // data-motion-delay（開始の遅延）とdata-motion-stagger（間隔）は秒数で指定します。
        function seconds(value, fallback) {
            const number = Number(value);
            return value !== undefined && Number.isFinite(number) && number >= 0 ? number : fallback;
        }

        function reveal(root, candidates) {
            // SPの固定演出と、通常の文字出現を同じ文章へ二重に設定しません。
            if (controlledConcepts.has(root.closest('.js-concept'))) return;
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
            const start = Math.min(100, seconds(root.dataset.motionStart, settings.start));
            const options = {
                delay: seconds(root.dataset.motionDelay, 0),
                onStart: function() {
                    targets.forEach(function(target) { revealed.add(target); });
                }
            };
            // 初期画面内はスクロール位置0でも再生し、画面外は到達時に再生します。
            if (root.getBoundingClientRect().top > window.innerHeight * start / 100) {
                options.scrollTrigger = {
                    trigger: root,
                    start: 'clamp(top ' + start + '%)',
                    once: true
                };
            }
            const tween = gsap.timeline(options);
            const stagger = seconds(root.dataset.motionStagger, settings.stagger);
            targets.forEach(function(target, index) {
                const delay = grouped ? seconds(target.dataset.motionDelay, 0) : 0;
                const position = index * stagger + delay;
                // 写真・アイコンを含む図は、既存のまとまりを保って動かします。
                const block = target.classList.contains('js-reveal--image')
                    || target.classList.contains('js-reveal--block') || target.querySelector('img, svg');
                const split = block ? null : splitText(target);
                if (split && split.characters.length) {
                    animateCharacters(tween, split, position, {
                        paragraph: target.matches('p:not([lang="en"])')
                    });
                } else {
                    if (split) split.restore();
                    tween.fromTo(target, { opacity: 0, yPercent: 13 }, {
                        opacity: 1,
                        yPercent: 0,
                        duration: settings.imageDuration,
                        ease: settings.ease,
                        immediateRender: true,
                        clearProps: 'opacity,transform'
                    }, position);
                }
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
            conceptCleanups.forEach(function(cleanup) { cleanup(); });
            splitCleanups.forEach(function(restore) { restore(); });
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
