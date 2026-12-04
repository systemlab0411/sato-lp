(function() {
    // 本文の描画前に実行し、動きを減らす設定では最初から通常表示にします。
    if (typeof window.matchMedia !== 'function' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const root = document.documentElement;
    const intro = {
        pending: true,
        skipped: false,
        timer: null,
        finish: function(ready) {
            if (!intro.pending) return;
            window.clearTimeout(intro.timer);
            intro.pending = false;
            intro.skipped = !ready;
            if (!ready) {
                // 初期化途中で失敗した場合も、コピーを非表示のまま残しません。
                document.querySelectorAll('.js-reveal-group--intro .js-reveal, .js-reveal-group--intro .js-reveal__char').forEach(function(target) {
                    ['opacity', 'transform', 'filter'].forEach(function(property) {
                        target.style.removeProperty(property);
                    });
                });
            }
            root.removeAttribute('data-hero-intro');
        }
    };
    window.satoHeroIntro = intro;
    root.setAttribute('data-hero-intro', 'pending');
    // CDNや専用JSが読み込めない場合の表示保証。遅れて読み込めても再度隠しません。
    intro.timer = window.setTimeout(function() { intro.finish(false); }, 3000);
})();
