<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteName = trim((string) bp_option('mt_name')) ?: (optional(site_information('blogname'))->option_value ?: config('app.name'));
        $siteDesc = optional(site_information('blogdescription'))->option_value ?: '';
        $primary = bp_option('jd_color_primary', '#0f766e') ?: '#0f766e';
        $primaryDark = bp_option('jd_color_primary_dark', '#0b5a52') ?: '#0b5a52';
        $soft = bp_option('jd_color_soft', '#e3f1ef') ?: '#e3f1ef';
    @endphp
    <title>@hasSection('title')@yield('title') — {{ $siteName }}@else{{ $siteName }}@endif</title>
    @if ($siteDesc !== '')<meta name="description" content="{{ $siteDesc }}">@endif
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Noto+Sans+Myanmar:wght@400;500;600;700&display=swap">

    <style>
        /* DOEH Jade — the storefront twin of the Jade look in the DOEH apps: white header, round
           search, a jade band, round category icons, soft rounded cards, a bottom bar on phones.
           Class names follow DOEH Mart (mt-*) so the shared shop / cart / order pages fit both. */
        :root {
            --mt-primary: {{ $primary }};
            --mt-primary-dark: {{ $primaryDark }};
            --mt-wash: {{ $soft }};
            --mt-bg: #f4f8f7;
            --mt-surface: #fff;
            --mt-text: #16302c;
            --mt-muted: #5f726f;
            --mt-border: #dfe9e7;
            --mt-ok: #0b7f5a;
            --jd-r: 18px;
            --mt-lift-1: 0 1px 2px rgba(15,60,55,.05), 0 6px 18px -10px rgba(15,60,55,.18);
            --mt-lift-2: 0 4px 10px rgba(15,60,55,.08), 0 16px 32px -16px rgba(15,60,55,.30);
            --bs-primary: var(--mt-primary);
            --bs-link-color: var(--mt-primary);
            --bs-link-hover-color: var(--mt-primary-dark);
            --bs-border-radius: 12px;
        }
        body { font-family: 'Manrope', 'Noto Sans Myanmar', system-ui, sans-serif; line-height: 1.6;
               color: var(--mt-text); background: var(--mt-bg); }
        a { text-decoration: none; }
        main a:not(.btn):not(.mt-cat):not(.jd-chip) { color: var(--mt-primary); }
        main a:not(.btn):not(.mt-cat):not(.jd-chip):hover { color: var(--mt-primary-dark); }
        .mt-muted { color: var(--mt-muted) !important; }
        .btn { font-weight: 700; border-radius: 999px; }
        .btn-primary { --bs-btn-bg: var(--mt-primary); --bs-btn-border-color: var(--mt-primary);
                       --bs-btn-hover-bg: var(--mt-primary-dark); --bs-btn-hover-border-color: var(--mt-primary-dark);
                       --bs-btn-active-bg: var(--mt-primary-dark); --bs-btn-active-border-color: var(--mt-primary-dark);
                       --bs-btn-disabled-bg: var(--mt-primary); --bs-btn-disabled-border-color: var(--mt-primary); }
        .btn-outline-primary { --bs-btn-color: var(--mt-primary); --bs-btn-border-color: var(--mt-primary);
                               --bs-btn-hover-bg: var(--mt-primary); --bs-btn-hover-border-color: var(--mt-primary);
                               --bs-btn-active-bg: var(--mt-primary-dark); }
        .form-control, .form-select { border-radius: 12px; border-color: var(--mt-border); }
        .form-control:focus, .form-select:focus { border-color: var(--mt-primary); box-shadow: 0 0 0 .2rem var(--mt-wash); }
        .alert { border-radius: 14px; }
        .mt-money { font-variant-numeric: tabular-nums; font-feature-settings: "tnum" 1; font-weight: 800; }

        /* ── White header: brand, round search, round cart ── */
        .jd-header { background: rgba(255,255,255,.94); backdrop-filter: saturate(1.4) blur(10px);
                     border-bottom: 1px solid var(--mt-border); }
        .mt-brand { color: var(--mt-primary) !important; font-weight: 800; font-size: 1.3rem; white-space: nowrap;
                    display: inline-flex; align-items: center; gap: .5rem; }
        .mt-brand .dot { width: 34px; height: 34px; border-radius: 50%; background: var(--mt-primary); color: #fff;
                         display: inline-grid; place-items: center; font-size: 1rem; }
        .mt-search { position: relative; }
        .mt-search .form-control { border-radius: 999px; background: var(--mt-bg); border: 1px solid transparent;
                                   padding: .6rem 1rem .6rem 2.6rem; }
        .mt-search .form-control:focus { background: #fff; border-color: var(--mt-primary); }
        .mt-search .ico { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--mt-muted); pointer-events: none; }
        .mt-cart { position: relative; width: 44px; height: 44px; border-radius: 50%; align-items: center; justify-content: center;
                   background: var(--mt-wash); color: var(--mt-primary); font-size: 1.25rem; }
        .mt-cart:hover { color: var(--mt-primary-dark); }
        .mt-cart .badge { position: absolute; top: -3px; right: -3px; background: var(--mt-primary); color: #fff;
                          font-size: .62rem; border-radius: 999px; border: 2px solid #fff; }
        .jd-lang a { color: var(--mt-muted); font-size: .8rem; font-weight: 600; }
        .jd-lang a.on { color: var(--mt-primary); }
        .jd-chips { display: flex; gap: .45rem; overflow-x: auto; scrollbar-width: none; padding-bottom: .65rem; }
        .jd-chips::-webkit-scrollbar { display: none; }
        .jd-chip { white-space: nowrap; padding: .32rem .95rem; border-radius: 999px; font-size: .85rem; font-weight: 600;
                   background: var(--mt-bg); color: var(--mt-text); border: 1px solid var(--mt-border); }
        .jd-chip:hover { border-color: var(--mt-primary); color: var(--mt-primary); }
        .jd-chip.active { background: var(--mt-primary); border-color: var(--mt-primary); color: #fff; }
        .mt-navlink { color: var(--mt-text); font-weight: 600; font-size: .9rem; }
        .mt-navlink:hover { color: var(--mt-primary); }

        /* ── Jade band (home banner): full width, rounded bottom, centred ── */
        .jd-band { background: linear-gradient(160deg, var(--mt-primary) 0%, var(--mt-primary-dark) 100%); color: #fff;
                   border-radius: 0 0 32px 32px; position: relative; overflow: hidden; text-align: center; }
        .jd-band::before { content: ""; position: absolute; width: 340px; height: 340px; border-radius: 50%;
                           right: -120px; top: -170px; background: rgba(255,255,255,.08); }
        .jd-band::after { content: ""; position: absolute; width: 220px; height: 220px; border-radius: 50%;
                          left: -80px; bottom: -130px; background: rgba(255,255,255,.06); }
        .jd-band .inner { position: relative; z-index: 1; padding: clamp(2.2rem, 6vw, 4.2rem) 1rem clamp(2.6rem, 6vw, 4.6rem); }
        .jd-band h1 { font-weight: 800; font-size: clamp(1.8rem, 4.4vw, 3.1rem); line-height: 1.1; margin: 0 0 .6rem; }
        .jd-band p { opacity: .92; max-width: 46ch; margin: 0 auto 1.4rem; font-size: clamp(1rem, 1.6vw, 1.12rem); }
        .jd-band .btn-light { color: var(--mt-primary); padding: .7rem 1.6rem; }
        .jd-band .btn-ghost { border: 1.5px solid rgba(255,255,255,.75); color: #fff; padding: .7rem 1.4rem; }
        .jd-band .btn-ghost:hover { background: rgba(255,255,255,.12); color: #fff; }
        .jd-pill { display: inline-flex; align-items: center; gap: .4rem; padding: .3rem .85rem; border-radius: 999px;
                   background: rgba(255,255,255,.16); font-size: .8rem; font-weight: 600; margin-bottom: 1rem; }

        /* ── Sheet: the white panel that overlaps the band ── */
        .mt-section { padding: 1.1rem 0; }
        .jd-sheet { margin-top: -1.6rem; position: relative; z-index: 2; }
        .mt-panel { background: var(--mt-surface); border-radius: var(--jd-r); padding: 1.25rem 1.3rem; box-shadow: var(--mt-lift-1); }
        .mt-panel-title { font-size: 1.05rem; color: var(--mt-text); font-weight: 800; margin: 0; }
        .mt-panel-title.hot { color: var(--mt-text); }
        .mt-panel-title.hot i { color: var(--mt-primary); }

        /* round category icons in a row that scrolls on phones */
        .jd-cats { display: flex; gap: 1rem; overflow-x: auto; scrollbar-width: none; padding: .2rem .1rem .4rem; }
        .jd-cats::-webkit-scrollbar { display: none; }
        @media (min-width: 768px) { .jd-cats { justify-content: space-around; } }
        .mt-cat { display: flex; flex-direction: column; align-items: center; gap: .45rem; min-width: 74px;
                  color: var(--mt-text); text-align: center; }
        .mt-cat .disc { width: 62px; height: 62px; border-radius: 50%; background: var(--mt-wash); display: grid; place-items: center;
                        transition: background .14s ease, transform .14s ease; }
        .mt-cat i { font-size: 1.5rem; color: var(--mt-primary); line-height: 1; transition: color .14s ease; }
        .mt-cat span { font-size: .8rem; font-weight: 600; }
        .mt-cat:hover { color: var(--mt-primary); }
        .mt-cat:hover .disc { background: var(--mt-primary); transform: translateY(-2px); }
        .mt-cat:hover i { color: #fff; }

        /* service facts as soft chips */
        .mt-services { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .6rem; }
        @media (min-width: 768px) { .mt-services { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        .mt-service { display: flex; align-items: center; gap: .6rem; font-size: .85rem; font-weight: 600;
                      background: var(--mt-wash); border-radius: 14px; padding: .7rem .85rem; }
        .mt-service i { color: var(--mt-primary); font-size: 1.25rem; }

        /* ── Product cards: rounded, soft, a round + button ── */
        .mt-card { background: #fff; border-radius: var(--jd-r); overflow: hidden; height: 100%; box-shadow: var(--mt-lift-1);
                   display: flex; flex-direction: column; transition: box-shadow .16s ease, transform .16s ease; }
        .mt-card:hover, .mt-card:focus-within { box-shadow: var(--mt-lift-2); transform: translateY(-2px); }
        .mt-card .thumb { aspect-ratio: 1 / 1; margin: .5rem .5rem 0; border-radius: 14px; background: var(--mt-wash);
                          display: grid; place-items: center; color: var(--mt-primary); }
        .mt-card .thumb i { font-size: 2.4rem; opacity: .75; }
        .mt-card .body { padding: .6rem .8rem .8rem; display: flex; flex-direction: column; gap: .35rem; flex: 1; }
        .mt-card .pname { font-size: .9rem; font-weight: 600; line-height: 1.3; min-height: 2.3em; display: -webkit-box;
                          -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .mt-card .meta { font-size: .72rem; color: var(--mt-muted); }
        .mt-card .buy { margin-top: auto; display: flex; align-items: center; justify-content: space-between; gap: .4rem; }
        .mt-card .price { color: var(--mt-text); font-size: 1.02rem; }
        .mt-card form { margin: 0; }
        .jd-add { width: 38px; height: 38px; border-radius: 50%; border: 0; background: var(--mt-primary); color: #fff;
                  display: grid; place-items: center; font-size: 1.15rem; flex: 0 0 auto; }
        .jd-add:hover:not(:disabled) { background: var(--mt-primary-dark); }
        .jd-add:disabled { background: #b9c9c6; }

        /* ── Forms (cart) ── */
        .mt-choice { display: flex; gap: .6rem; align-items: baseline; padding: .7rem .9rem; border: 1.5px solid var(--mt-border);
                     border-radius: 14px; cursor: pointer; background: #fff; }
        .mt-choice:has(input:checked) { border-color: var(--mt-primary); background: var(--mt-wash); }
        .mt-thumb-sm { width: 56px; height: 56px; flex: 0 0 auto; border-radius: 14px; background: var(--mt-wash);
                       display: grid; place-items: center; color: var(--mt-primary); font-size: 1.4rem; }
        .mt-qty { display: inline-flex; align-items: center; gap: .2rem; background: var(--mt-bg); border-radius: 999px; padding: 2px; flex: 0 0 auto; }
        .mt-qty form { margin: 0; }
        .mt-qty button { width: 32px; height: 32px; border: 0; border-radius: 50%; background: #fff; color: var(--mt-primary); font-size: 1.05rem;
                         box-shadow: 0 1px 2px rgba(15,60,55,.12); }
        .mt-qty button:hover:not(:disabled) { background: var(--mt-primary); color: #fff; }
        .mt-qty button:disabled { color: #b9c9c6; box-shadow: none; }
        .mt-qty span { min-width: 2rem; text-align: center; line-height: 32px; font-weight: 700; }

        footer.mt-footer { background: var(--mt-primary-dark); color: rgba(255,255,255,.78); border-radius: 32px 32px 0 0; }
        footer.mt-footer h6 { color: #fff; font-size: .85rem; letter-spacing: .03em; }
        footer.mt-footer a { color: rgba(255,255,255,.85); }
        footer.mt-footer a:hover { color: #fff; }
        footer.mt-footer i { color: #fff !important; }
        footer.mt-footer .border-top { border-color: rgba(255,255,255,.14) !important; }
        .mt-social a { width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;
                       border-radius: 50%; background: rgba(255,255,255,.12); }

        /* ── Phones: a floating bottom bar (Home · Shop · Cart), like the Jade apps ── */
        .jd-tabbar { position: fixed; left: 12px; right: 12px; bottom: 12px; z-index: 1070; display: flex;
                     justify-content: space-around; padding: 6px; border-radius: 999px; background: #fff;
                     box-shadow: 0 8px 28px -8px rgba(15,60,55,.35), 0 1px 3px rgba(15,60,55,.08); }
        .jd-tabbar a { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 1px; padding: 6px 0;
                       border-radius: 999px; color: var(--mt-muted); font-size: .7rem; font-weight: 700; position: relative; }
        .jd-tabbar a i { font-size: 1.2rem; line-height: 1; }
        .jd-tabbar a.active { background: var(--mt-wash); color: var(--mt-primary); }
        .jd-tabbar .badge { position: absolute; top: 2px; left: calc(50% + 6px); background: var(--mt-primary); color: #fff;
                            font-size: .58rem; border-radius: 999px; }
        @media (max-width: 767.98px) {
            body { padding-bottom: 84px; }
            .toast-container { bottom: 76px !important; }
        }

        :focus-visible { outline: 2.5px solid var(--mt-primary); outline-offset: 2px; border-radius: 6px; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    @include('theme.doeh-jade.layouts.header')
    <main class="flex-grow-1 pb-4">
        @if ($errors->any())
            <div class="container pt-3"><div class="alert alert-danger mb-0">{{ $errors->first() }}</div></div>
        @endif
        @yield('content')
    </main>
    @include('theme.doeh-jade.layouts.footer')

    @php
        $tabMm = app()->getLocale() === 'mm';
        $tabCount = array_sum(array_map('intval', (array) session('doeh_store_cart', [])));
        $tabShop = request()->is('store') || (request()->is('store/*') && ! request()->is('store/cart*'));
    @endphp
    <nav class="jd-tabbar d-md-none" aria-label="{{ $tabMm ? 'ပင်မ ခလုတ်များ' : 'Main' }}">
        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}"><i class="bi bi-house-door"></i>{{ $tabMm ? 'ပင်မ' : 'Home' }}</a>
        <a href="{{ url('/store') }}" class="{{ $tabShop ? 'active' : '' }}"><i class="bi bi-grid"></i>{{ $tabMm ? 'ဈေးဆိုင်' : 'Shop' }}</a>
        <a href="{{ url('/store/cart') }}" class="jd-tabcart {{ request()->is('store/cart*') ? 'active' : '' }}"><i class="bi bi-bag"></i>{{ $tabMm ? 'ခြင်း' : 'Cart' }}@if ($tabCount > 0)<span class="badge">{{ $tabCount }}</span>@endif</a>
    </nav>

    @php $mmLayout = app()->getLocale() === 'mm'; @endphp
    {{-- "Added to cart" toast for the in-page add below. --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:1080;">
        <div id="mt-cart-toast" class="toast align-items-center border-0 text-white" role="status" aria-live="polite" aria-atomic="true"
             style="background:var(--mt-text);">
            <div class="d-flex align-items-center">
                <div class="toast-body"><i class="bi bi-check-circle-fill me-1" style="color:#5fd39a;"></i> <span data-msg></span></div>
                <a href="{{ url('/store/cart') }}" class="btn btn-sm btn-light fw-bold me-2 text-nowrap">{{ $mmLayout ? 'ခြင်း ကြည့်ရန်' : 'View cart' }}</a>
                <button type="button" class="btn-close btn-close-white me-2" data-bs-dismiss="toast" aria-label="{{ $mmLayout ? 'ပိတ်ရန်' : 'Close' }}"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
    // Add to cart without leaving the page: the form posts in the background (the storefront
    // answers JSON when asked), the header badge takes the new count and a toast confirms.
    // Any failure falls back to the plain form post, which lands on the cart as before.
    (function () {
        var added = @json($mmLayout ? 'ခြင်းထဲ ထည့်ပြီး' : 'Added to cart');
        var toastEl = document.getElementById('mt-cart-toast');
        function setBadge(count) {
            document.querySelectorAll('.mt-cart, .jd-tabcart').forEach(function (cart) {
                var badge = cart.querySelector('.badge');
                if (count > 0) {
                    if (!badge) { badge = document.createElement('span'); badge.className = 'badge'; cart.appendChild(badge); }
                    badge.textContent = count;
                } else if (badge) { badge.remove(); }
            });
        }
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form.matches('form[action$="/store/cart/add"]') || !window.fetch || form.dataset.plain) return;
            e.preventDefault();
            var btn = form.querySelector('button[type=submit]');
            if (btn) btn.disabled = true;
            fetch(form.action, {
                method: 'POST', body: new FormData(form), credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            }).then(function (r) {
                return r.json().then(function (d) { return { ok: r.ok && d && d.ok, d: d }; });
            }).then(function (res) {
                if (!res.ok) throw new Error('not added');
                setBadge(res.d.count);
                if (toastEl && window.bootstrap) {
                    var name = (form.closest('.mt-card') || document).querySelector('.pname');
                    toastEl.querySelector('[data-msg]').textContent = added + (name ? ' — ' + name.textContent.trim() : '');
                    bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2600 }).show();
                }
                if (btn) btn.disabled = false;
            }).catch(function () {
                form.dataset.plain = '1';
                form.submit();
            });
        });
    })();
    </script>
    @stack('scripts')
</body>
</html>
