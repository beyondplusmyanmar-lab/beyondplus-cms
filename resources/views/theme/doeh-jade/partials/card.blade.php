{{-- Product card (Jade). Expects: $p ({sku,name,price_hint}), $ready (bool), $mm (bool), $pickup (bool).
     DOEH products carry no picture, so the thumb is a soft jade box mark. Price and a round add button share the last row. --}}
<article class="mt-card">
    <div class="thumb" aria-hidden="true"><i class="bi bi-box-seam"></i></div>
    <div class="body">
        <div class="pname" title="{{ $p['name'] }}">{{ $p['name'] }}</div>
        <div class="meta">{{ $p['sku'] }}@if ($pickup) · <i class="bi bi-shop"></i> {{ $mm ? 'ဆိုင်တွင် ယူ' : 'Pickup' }}@endif</div>
        <div class="buy">
            @if ($p['price_hint'])
                <span class="price mt-money">{{ $p['price_hint'] }}</span>
            @else
                <span class="small mt-muted">{{ $mm ? 'ဈေးနှုန်း checkout တွင်' : 'Price at checkout' }}</span>
            @endif
            <form method="POST" action="{{ url('/store/cart/add') }}">
                @csrf
                <input type="hidden" name="sku" value="{{ $p['sku'] }}">
                <button class="jd-add" type="submit" aria-label="{{ $mm ? 'ခြင်းထဲ ထည့်ရန်' : 'Add to cart' }}" title="{{ $mm ? 'ခြင်းထဲ ထည့်ရန်' : 'Add to cart' }}" @unless($ready) disabled @endunless>
                    <i class="bi bi-plus-lg"></i>
                </button>
            </form>
        </div>
    </div>
</article>
