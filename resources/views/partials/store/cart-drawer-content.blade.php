{{-- Cart drawer body: also sent back to the enhancement script after each cart change. --}}
<div id="dnCartBody" class="flex-grow-1">
  @if ($cart['lines']->isEmpty())
    <p class="text-center my-5">{{ __('dn.cart.empty') }}</p><div class="text-center"><a href="{{ route('shop') }}" class="btn btn-primary">{{ __('dn.cart.shopmore') }}</a></div>
  @else
    <ul class="list-group mb-3">
      @foreach ($cart['lines'] as $i => $line)
        @php($name = $line['product']->name())
        <li class="list-group-item d-flex gap-2 lh-sm align-items-center">
          @include('partials.store.cart-line-form', ['formId' => 'dl-'.$i])
          <img src="{{ $line['product']->imageUrl() }}" alt="{{ $name }}" width="48" height="58" class="flex-shrink-0" style="object-fit:contain">
          <div class="flex-grow-1"><h6 class="my-0">{{ $name }}</h6><small class="text-body-secondary">{{ __('dn.w.'.$line['weight']) }} · {{ money($line['unit']) }}</small>
            <div class="d-flex align-items-center gap-2 mt-1"><button form="dl-{{ $i }}" name="q" value="{{ $line['qty'] - 1 }}" class="btn btn-sm btn-outline-dark py-0 px-2 dn-dec" aria-label="−">−</button><span class="px-1">{{ $line['qty'] }}</span><button form="dl-{{ $i }}" name="q" value="{{ $line['qty'] + 1 }}" class="btn btn-sm btn-outline-dark py-0 px-2 dn-inc" aria-label="+">+</button></div></div>
          <div class="text-end"><strong>{{ money($line['total']) }}</strong><br><button form="dl-{{ $i }}" name="q" value="0" class="btn btn-link btn-sm p-0 text-danger dn-del" aria-label="{{ __('dn.cart.remove') }}" title="{{ __('dn.cart.remove') }}"><x-store.use-icon id="trash" :size="18" /></button></div>
        </li>
      @endforeach
    </ul>
  @endif
</div>
<div id="dnCartFoot">
  @if ($cart['lines']->isNotEmpty())
    <ul class="list-group mb-3">
      <li class="list-group-item d-flex justify-content-between"><span>{{ __('dn.cart.sub') }}</span><strong>{{ money($cart['subtotal']) }}</strong></li>
      <li class="list-group-item d-flex justify-content-between"><span>{{ __('dn.cart.delivery') }}</span><span>{{ money($cart['delivery']) }}</span></li>
      <li class="list-group-item d-flex justify-content-between"><span>{{ __('dn.cart.total') }}</span><strong>{{ money($cart['total']) }}</strong></li>
    </ul>
    @unless ($cart['minOk'])
      <div class="alert alert-warning py-2 small" role="alert">{{ __('dn.cart.minmsg', ['min' => $cart['min'], 'rem' => $cart['remaining']]) }}</div>
    @endunless
    <a href="{{ route('checkout') }}" class="w-100 btn btn-primary btn-lg mb-2{{ $cart['minOk'] ? '' : ' disabled' }}" @unless ($cart['minOk']) aria-disabled="true" tabindex="-1" @endunless>{{ __('dn.cart.checkout') }}</a>
    <a href="{{ route('cart') }}" class="w-100 btn btn-outline-dark">{{ __('dn.cart.view') }}</a>
  @endif
</div>
