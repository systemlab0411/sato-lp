// headで実行し、PCメニューを初期化前に表示しないようにします。
document.documentElement.classList.add('has-header-menu');

document.addEventListener('DOMContentLoaded', function() {
    const header = document.querySelector('.header');
    if (!header) return;
    const toggle = header.querySelector('.header__toggle');
    const nav = header.querySelector('.header__nav');
    const backdrop = header.querySelector('.header__backdrop');
    if (!toggle || !nav || !backdrop) return;

    // 開閉処理は共通にし、1080pxでPC・スマホの表示だけを切り替えます。
    const mobile = window.matchMedia('(max-width: 1080px)');
    const background = Array.from(document.querySelectorAll('main, .footer'));
    let open = false;
    let previousInert = [];

    const disclosure = nav.querySelector('.header__nav-disclosure');
    const summary = disclosure && disclosure.querySelector('summary');
    let mobileDisclosureOpen = disclosure ? disclosure.open : false;

    function syncDisclosure() {
        if (!disclosure || !summary) return;
        // PCは企業一覧を常時展開。スマホでは元の開閉状態に戻します。
        disclosure.open = mobile.matches ? mobileDisclosureOpen : true;
        summary.inert = !mobile.matches;
    }
    if (disclosure) disclosure.addEventListener('toggle', function() {
        if (mobile.matches) mobileDisclosureOpen = disclosure.open;
    });

    function setOpen(next, restoreFocus) {
        const nextOpen = next;
        if (nextOpen && !open) {
            previousInert = background.map(function(element) { return element.inert; });
            background.forEach(function(element) { element.inert = true; });
        } else if (!nextOpen && open) {
            background.forEach(function(element, index) { element.inert = previousInert[index]; });
        }
        open = nextOpen;
        header.classList.toggle('header--menu-open', open);
        document.documentElement.classList.toggle('has-mobile-menu', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'メニューを閉じる' : 'メニューを開く');
        nav.inert = !open;
        backdrop.hidden = !open;
        if (!open && restoreFocus) toggle.focus();
    }

    toggle.addEventListener('click', function() { setOpen(!open, false); });
    backdrop.addEventListener('click', function() { setOpen(false, true); });
    nav.addEventListener('click', function(event) {
        if (event.target.closest('a[href]')) setOpen(false, false);
    });
    document.addEventListener('keydown', function(event) {
        if (!open) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            setOpen(false, true);
        } else if (event.key === 'Tab') {
            const focusable = Array.from(header.querySelectorAll('a[href], button, summary')).filter(function(element) {
                return !element.disabled && element.getClientRects().length > 0;
            });
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
    mobile.addEventListener('change', function() {
        syncDisclosure();
        const focusWasInNav = nav.contains(document.activeElement);
        setOpen(false, focusWasInNav);
    });
    window.addEventListener('pageshow', function() { setOpen(false, false); });
    syncDisclosure();
    header.classList.add('header--menu-ready');
    toggle.hidden = false;
    setOpen(false, false);
});
