@php
    $siteName = trim((string) bp_option('mt_name')) ?: (optional(site_information('blogname'))->option_value ?: config('app.name'));
    $mm = app()->getLocale() === 'mm';
    $logoOpt = trim((string) bp_option('mt_logo'));
    $logoUrl = $logoOpt === '' ? '' : (\Illuminate\Support\Str::startsWith($logoOpt, ['http', '/']) ? $logoOpt : bp_upload_url($logoOpt));
    $cartCount = array_sum(array_map('intval', (array) session('doeh_store_cart', [])));
    $types = function_exists('doeh_storefront_fulfillment_types') ? doeh_storefront_fulfillment_types() : ['pickup'];
    $onShop = request()->is('store') || request()->is('store/*');
@endphp
{{-- Jade: one white sticky header (brand · round search · language · round cart), then the
     menu as chips. The strip note moves into the home band (see index). --}}
<header class="jd-header sticky-top">
    <div class="container">
        <div class="d-flex align-items-center py-2" style="gap:1rem;">
            <a class="mt-brand" href="{{ url('/') }}">
                @if ($logoUrl)<img src="{{ $logoUrl }}" alt="{{ $siteName }}" style="height:36px; width:auto;">@else<span class="dot"><i class="bi bi-shop"></i></span><span class="text-truncate" style="max-width:14ch;">{{ $siteName }}</span>@endif
            </a>

            <form class="mt-search flex-grow-1 d-none d-md-block" role="search" action="{{ url('/store') }}" method="GET" style="max-width:560px; margin-inline:auto;">
                <i class="bi bi-search ico"></i>
                <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="{{ $mm ? 'ကုန်ပစ္စည်း ရှာရန်…' : 'Search products…' }}" aria-label="{{ $mm ? 'ရှာရန်' : 'Search' }}">
            </form>

            <span class="jd-lang d-flex align-items-center ms-auto ms-md-0" style="gap:.6rem;">
                <a href="{{ url('lang/en') }}" class="{{ $mm ? '' : 'on' }}">EN</a>
                <a href="{{ url('lang/mm') }}" class="{{ $mm ? 'on' : '' }}">မြန်မာ</a>
            </span>

            @if (function_exists('doeh_identity_enabled') && doeh_identity_enabled())
                {{-- DOEH account slot; the footer script fills it through window.DoehIdentity. --}}
                <div class="dropdown d-none d-sm-block" id="mt-doeh-account"></div>
            @endif

            <a href="{{ url('/store/cart') }}" class="mt-cart d-none d-md-inline-flex" aria-label="{{ $mm ? 'ခြင်း' : 'Cart' }}">
                <i class="bi bi-bag"></i>
                @if ($cartCount > 0)<span class="badge">{{ $cartCount }}</span>@endif
            </a>
        </div>

        <form class="mt-search d-md-none pb-2" role="search" action="{{ url('/store') }}" method="GET">
            <i class="bi bi-search ico"></i>
            <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="{{ $mm ? 'ကုန်ပစ္စည်း ရှာရန်…' : 'Search products…' }}" aria-label="{{ $mm ? 'ရှာရန်' : 'Search' }}">
        </form>

        <nav class="jd-chips" aria-label="{{ $mm ? 'မီနူး' : 'Menu' }}">
            <a class="jd-chip {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">{{ $mm ? 'ပင်မ' : 'Home' }}</a>
            <a class="jd-chip {{ $onShop ? 'active' : '' }}" href="{{ url('/store') }}">{{ $mm ? 'ဈေးဆိုင်' : 'Shop' }}</a>
            @foreach (bp_menu() as $menu)
                @php
                    if ($mm && isset($menu->translate) && $menu->translate->lang == 2) { $menu = $menu->translate; }
                    $menuUrl = $menu->menu_type === 'default' ? url('/'.$menu->menu_link) : $menu->menu_link;
                @endphp
                <a class="jd-chip" href="{{ $menuUrl }}">{{ $menu->menu_name }}</a>
            @endforeach
        </nav>
    </div>
</header>
