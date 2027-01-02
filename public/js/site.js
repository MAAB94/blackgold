(() => {
    // Mobile navigation
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.getElementById('main-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!open));
            const hdr = document.querySelector('.header');
            if (hdr) nav.style.top = hdr.getBoundingClientRect().bottom + 'px';
            nav.classList.toggle('is-open', !open);
            document.body.classList.toggle('nav-open', !open);
        });
        nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
            toggle.setAttribute('aria-expanded', 'false');
            nav.classList.remove('is-open');
            document.body.classList.remove('nav-open');
        }));
    }

    // Header shadow on scroll
    const header = document.querySelector('.header');
    const onScroll = () => header && header.classList.toggle('is-scrolled', window.scrollY > 10);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Tabs (employer / candidate)
    const tabs = document.querySelector('[data-tabs]');
    const showTab = (panelId) => {
        if (!tabs) return;
        tabs.querySelectorAll('[role="tab"]').forEach(t => {
            const active = t.getAttribute('aria-controls') === panelId;
            t.setAttribute('aria-selected', String(active));
            document.getElementById(t.getAttribute('aria-controls')).hidden = !active;
        });
    };
    if (tabs) {
        tabs.querySelectorAll('[role="tab"]').forEach(t =>
            t.addEventListener('click', () => showTab(t.getAttribute('aria-controls'))));
        if (window.BG_OPEN_TAB === 'cv' || location.hash === '#submit-cv') showTab('submit-cv');
    }

    // Any link to a form opens the right tab
    document.querySelectorAll('a[href="#submit-cv"], a[href="#request-manpower"]').forEach(a => {
        a.addEventListener('click', () => showTab(a.getAttribute('href').slice(1)));
    });

    // "Apply Now" pre-fills the CV form with the job
    document.querySelectorAll('[data-apply]').forEach(btn => {
        btn.addEventListener('click', () => {
            const jobId = document.querySelector('[data-job-id]');
            const trade = document.getElementById('cv_trade');
            if (jobId) jobId.value = btn.dataset.apply;
            if (trade) trade.value = btn.dataset.trade;
        });
    });

    // Market cards pre-select the project country
    document.querySelectorAll('[data-country]').forEach(link => {
        link.addEventListener('click', () => {
            const select = document.getElementById('manpower_country');
            if (select) select.value = link.dataset.country;
        });
    });

    // WhatsApp floating menu
    const wa = document.querySelector('[data-wa]');
    if (wa) {
        const btn = wa.querySelector('.wa__btn');
        const menu = wa.querySelector('.wa__menu');
        btn.addEventListener('click', () => {
            const open = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!open));
            menu.hidden = open;
        });
        document.addEventListener('click', e => {
            if (!wa.contains(e.target)) { btn.setAttribute('aria-expanded', 'false'); menu.hidden = true; }
        });
    }

    // Reveal on scroll
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(entries => entries.forEach(en => {
            if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
        }), { threshold: 0.12 });
        document.querySelectorAll('.card, .steps li, .job, .why, .alliance, .ally__partner, .ally__result, .role, .section__head, .facts > div, .chips li, .svc, .svc-pillar, .journey__step, .mp-role, .mp-facility, .mp-chain li').forEach(el => {
            // Stagger siblings so cards appear one after another
            const i = Array.prototype.indexOf.call(el.parentElement.children, el);
            el.style.transitionDelay = Math.min(i, 6) * 90 + 'ms';
            el.classList.add('reveal'); io.observe(el);
            el.addEventListener('transitionend', () => { el.style.transitionDelay = ''; }, { once: true });
        });
    }
})();

// Hero slider
(() => {
    const root = document.querySelector('[data-slider]');
    if (!root) return;
    const bgs = root.querySelectorAll('.slide-bg');
    const caps = root.querySelectorAll('.slide-caption');
    const dots = root.querySelectorAll('[data-dot]');
    const DELAY = 6000;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let i = 0, timer = null;
    root.style.setProperty('--slide-ms', DELAY + 'ms');

    const go = (n) => {
        i = (n + bgs.length) % bgs.length;
        bgs.forEach((el, k) => el.classList.toggle('is-active', k === i));
        caps.forEach((el, k) => { el.classList.toggle('is-active', k === i); el.setAttribute('aria-hidden', k === i ? 'false' : 'true'); });
        const set = (caps[i] && caps[i].dataset.actions) || 'default';
        root.querySelectorAll('[data-actions]').forEach(g => { g.hidden = g.dataset.actions !== set; });
        dots.forEach((el, k) => {
            el.classList.remove('is-active');
            el.classList.toggle('is-done', k < i);
            if (k === i) { void el.offsetWidth; el.classList.add('is-active'); }
        });
    };
    const start = () => { if (reduce) return; stop(); timer = setInterval(() => go(i + 1), DELAY); };
    const stop = () => { clearInterval(timer); timer = null; };
    const restart = () => { start(); };

    root.querySelector('[data-next]').addEventListener('click', () => { go(i + 1); restart(); });
    root.querySelector('[data-prev]').addEventListener('click', () => { go(i - 1); restart(); });
    dots.forEach(d => d.addEventListener('click', () => { go(+d.dataset.dot); restart(); }));

    root.addEventListener('mouseenter', () => { stop(); root.classList.add('is-paused'); });
    root.addEventListener('mouseleave', () => { root.classList.remove('is-paused'); start(); });
    document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());

    // Swipe on touch screens
    let x0 = null;
    root.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, { passive: true });
    root.addEventListener('touchend', e => {
        if (x0 === null) return;
        const dx = e.changedTouches[0].clientX - x0;
        if (Math.abs(dx) > 50) { go(i + (dx < 0 ? 1 : -1)); restart(); }
        x0 = null;
    });
    // Keyboard arrows when the slider has focus
    root.addEventListener('keydown', e => {
        if (e.key === 'ArrowRight') { go(i + 1); restart(); }
        if (e.key === 'ArrowLeft') { go(i - 1); restart(); }
    });

    go(0); start();
})();

// Services page: highlight the jump-bar pill for the pillar in view
(function () {
    const bar = document.querySelector('[data-svc-jump]');
    if (!bar || !('IntersectionObserver' in window)) return;
    const links = bar.querySelectorAll('[data-pillar]');
    const io = new IntersectionObserver(entries => entries.forEach(en => {
        if (!en.isIntersecting) return;
        const key = en.target.dataset.pillarSection;
        links.forEach(a => a.classList.toggle('is-active', a.dataset.pillar === key));
    }), { rootMargin: '-45% 0px -50% 0px' });
    document.querySelectorAll('[data-pillar-section]').forEach(s => io.observe(s));
})();

// Services page: draw the journey line when it scrolls into view
(function () {
    const j = document.querySelector('.journey');
    if (!j) return;
    if (!('IntersectionObserver' in window)) { j.classList.add('is-drawn'); return; }
    const io = new IntersectionObserver(es => es.forEach(e => {
        if (e.isIntersecting) { j.classList.add('is-drawn'); io.disconnect(); }
    }), { threshold: 0.4 });
    io.observe(j);
})();

// Services page: tabs inside a service's detail panel
document.querySelectorAll('[data-svc-tabs]').forEach(box => {
    const tabs = box.querySelectorAll('[role="tab"]');
    tabs.forEach(t => t.addEventListener('click', () => {
        tabs.forEach(o => {
            const on = o === t;
            o.setAttribute('aria-selected', on ? 'true' : 'false');
            document.getElementById(o.getAttribute('aria-controls')).hidden = !on;
        });
    }));
});

// Manpower page: live role search across role cards and sector tabs
(function () {
    const input = document.querySelector('[data-role-search]');
    if (!input) return;
    const hits = document.querySelector('[data-role-hits]');
    const items = document.querySelectorAll('[data-role-item]');
    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        let n = 0;
        items.forEach(li => {
            const match = q && li.textContent.toLowerCase().includes(q);
            if (match) n++;
            li.classList.toggle('is-match', !!match);
            li.classList.toggle('is-dim', !!q && !match);
        });
        // Show the matching count on each sector tab, and open the first one with a hit
        let opened = false;
        document.querySelectorAll('.mp-explorer [role="tab"]').forEach(tab => {
            const panel = document.getElementById(tab.getAttribute('aria-controls'));
            const c = panel.querySelectorAll('.is-match').length;
            const badge = tab.querySelector('.mp-explorer__count');
            badge.textContent = q ? c + ' ' + (document.getElementById('i18n-found') || {}).textContent : panel.querySelectorAll('[data-role-item]').length;
            if (q && c && !opened && !document.querySelector('.mp-roles .is-match')) { tab.click(); opened = true; }
        });
        hits.textContent = q ? (n ? n + ' ' + (document.getElementById('i18n-found') || {}).textContent : (document.getElementById('i18n-nomatch') || {}).textContent) : '';
    });
})();

// Language switcher dropdown
(function () {
    const box = document.querySelector('[data-lang]');
    if (!box) return;
    const btn = box.querySelector('button');
    btn.addEventListener('click', e => {
        e.stopPropagation();
        const open = box.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', () => { box.classList.remove('is-open'); btn.setAttribute('aria-expanded', 'false'); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') box.classList.remove('is-open'); });
})();

// Global presence map: entrance animation, hover/focus/click highlighting, mobile crop.
document.querySelectorAll('[data-geo]').forEach(function (geo) {
    var svg = geo.querySelector('[data-geo-svg]');
    var fullBox = svg.getAttribute('viewBox');
    var fit = function () { svg.setAttribute('viewBox', geo.clientWidth < 640 ? '-105 -66 187 52' : fullBox); };
    fit();
    window.addEventListener('resize', fit);

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
        geo.classList.add('is-armed');
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) { if (e.isIntersecting) { geo.classList.add('is-live'); io.disconnect(); } });
        }, { threshold: 0.25 });
        io.observe(geo);
    }

    var keyed = geo.querySelectorAll('[data-geo-key]');
    var pinned = null;
    var show = function (key) {
        if (key) { geo.setAttribute('data-active', key); } else { geo.removeAttribute('data-active'); }
        keyed.forEach(function (el) { el.classList.toggle('is-active', el.getAttribute('data-geo-key') === key); });
    };
    geo.querySelectorAll('.geo__pin, .geo__item').forEach(function (el) {
        var key = el.getAttribute('data-geo-key');
        el.addEventListener('mouseenter', function () { show(key); });
        el.addEventListener('mouseleave', function () { show(pinned); });
        el.addEventListener('focus', function () { show(key); });
        el.addEventListener('blur', function () { show(pinned); });
        el.addEventListener('click', function () { pinned = pinned === key ? null : key; show(pinned || key); });
        if (el.matches('.geo__pin')) {
            el.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); el.dispatchEvent(new MouseEvent('click')); }
            });
        }
    });
});

// Rig Hub: filters, country table, rig cards and the two inquiry forms
(() => {
    const hub = document.querySelector('[data-rig-hub]');
    const tabsBox = document.querySelector('[data-rig-tabs]');
    if (!hub && !tabsBox) return;

    const selects = [...document.querySelectorAll('[data-filter]')];
    const cards = [...document.querySelectorAll('[data-rig]')];
    const rows = [...document.querySelectorAll('[data-country-row]')];
    const count = document.querySelector('[data-rig-count]');
    const empty = document.querySelector('[data-rig-empty]');

    const apply = () => {
        const f = Object.fromEntries(selects.map(s => [s.dataset.filter, s.value]));
        let shown = 0;
        cards.forEach(c => {
            const ok = Object.entries(f).every(([k, v]) => !v || c.dataset[k] === v);
            c.hidden = !ok;
            if (ok) shown++;
        });
        selects.forEach(s => s.classList.toggle('is-set', !!s.value));
        rows.forEach(r => {
            r.classList.toggle('is-picked', !!f.country && r.dataset.countryRow === f.country);
            r.classList.toggle('is-dim', !!f.country && r.dataset.countryRow !== f.country);
        });
        if (count) count.textContent = shown;
        if (empty) empty.hidden = shown > 0;
    };
    selects.forEach(s => s.addEventListener('change', apply));
    document.querySelector('[data-filter-reset]')?.addEventListener('click', () => { selects.forEach(s => s.value = ''); apply(); });

    // Clicking a country row (or its button) filters the rigs and scrolls to them
    rows.forEach(r => r.addEventListener('click', () => {
        const sel = selects.find(s => s.dataset.filter === 'country');
        if (!sel) return;
        sel.value = sel.value === r.dataset.countryRow ? '' : r.dataset.countryRow;
        apply();
        if (sel.value) document.getElementById('rigs')?.scrollIntoView({ behavior: 'smooth' });
    }));
    rows.forEach(r => { r.style.cursor = 'pointer'; });

    // Inquiry tabs
    const showTab = id => {
        if (!tabsBox) return;
        tabsBox.querySelectorAll('[role="tab"]').forEach(t => {
            const on = t.getAttribute('aria-controls') === id;
            t.setAttribute('aria-selected', String(on));
            document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
        });
    };
    if (tabsBox) {
        tabsBox.querySelectorAll('[role="tab"]').forEach(t => t.addEventListener('click', () => showTab(t.getAttribute('aria-controls'))));
        const start = ['#list-rig', '#charter-rig'].includes(location.hash) ? location.hash.slice(1) : tabsBox.dataset.open;
        showTab(start);
    }
    document.querySelectorAll('[data-rig-tab]').forEach(a => a.addEventListener('click', () => {
        showTab(a.dataset.rigTab);
        const ref = document.getElementById('charter_rig_ref');
        if (a.dataset.rigRef && ref) ref.value = a.dataset.rigRef;
    }));
})();

// File inputs with a size limit: warn before upload
document.querySelectorAll('input[type="file"][data-max-mb]').forEach(input => {
    const err = input.parentElement.querySelector('[data-size-error]');
    input.addEventListener('change', () => {
        const tooBig = input.files[0] && input.files[0].size > input.dataset.maxMb * 1024 * 1024;
        input.setCustomValidity(tooBig ? 'too-big' : '');
        if (err) err.hidden = !tooBig;
        input.closest('.field')?.classList.toggle('is-invalid', tooBig);
        if (tooBig) input.value = '';
    });
});

// Header CTAs show which form tab is open
(() => {
    const ctas = document.querySelectorAll('.nav__cta');
    const sync = () => ctas.forEach(a => {
        const id = (a.getAttribute('href') || '').split('#')[1];
        const tab = id && document.querySelector(`[role="tab"][aria-controls="${id}"]`);
        a.classList.toggle('is-current', !!tab && tab.getAttribute('aria-selected') === 'true');
    });
    document.querySelectorAll('[data-tabs] [role="tab"]').forEach(t => new MutationObserver(sync).observe(t, { attributes: true, attributeFilter: ['aria-selected'] }));
    sync();
})();

// Manpower page: highlight one value-chain stage at a time (hover picks one)
(() => {
    const items = [...document.querySelectorAll('.mp-chain li')];
    if (!items.length) return;
    let i = 0, paused = false;
    const set = n => items.forEach((li, k) => li.classList.toggle('is-active', k === n));
    set(0);
    items.forEach((li, k) => {
        li.addEventListener('mouseenter', () => { paused = true; i = k; set(k); });
        li.addEventListener('mouseleave', () => { paused = false; });
    });
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
        setInterval(() => { if (!paused) { i = (i + 1) % items.length; set(i); } }, 2600);
    }
})();
