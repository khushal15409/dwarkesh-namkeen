@php
    $socials = ['whatsapp' => $store->whatsappLink(), 'facebook' => $store->get('social')['facebook'] ?? '', 'instagram' => $store->get('social')['instagram'] ?? '', 'youtube' => $store->get('social')['youtube'] ?? ''];
    $quick = [[route('home'), 'nav.home', 'home'], [route('about'), 'nav.about', 'info'], [route('blog'), 'nav.blog', 'box'], [route('contact'), 'ft.contactUs', 'store']];
    $support = [[route('contact'), 'ft.help', 'headset'], [route('policy', 'shipping-policy'), 'ft.delivery', 'truck'], [route('policy', 'refund-policy'), 'ft.refund', 'refund'],
        [route('policy', 'privacy-policy'), 'ft.privacy', 'shield'], [route('policy', 'terms-conditions'), 'pol.terms', 'doc'], [route('contact').'#faq', 'ft.faq', 'bookmark']];
    $feats = [['truck', 'ben.1'], ['cart', 'ben.2'], ['leaf', 'ft.f3'], ['shield', 'ben.5'], ['wallet', 'ben.4']];
@endphp
<footer class="dn-footer">
  <img class="dn-ft-mandala" src="{{ asset('images/footer/mandala.png') }}" alt="" aria-hidden="true">
  <img class="dn-ft-bowl dn-ft-bowl-l" src="{{ asset('images/footer/bowl-left.png') }}" alt="" aria-hidden="true" loading="lazy">
  <img class="dn-ft-bowl dn-ft-bowl-r" src="{{ asset('images/footer/bowl-right.png') }}" alt="" aria-hidden="true" loading="lazy">
  <div class="dn-ft-in">
    <div class="dn-ft-grid">
      <div class="dn-ft-col dn-ft-brand"><a href="{{ route('home') }}" class="dn-ft-logo" aria-label="{{ __('dn.brand') }}"><img src="{{ asset('images/logo.png') }}" alt="{{ $store->get('brand') }}" width="150" height="120" loading="lazy"></a>
        <p class="dn-ft-about">{{ __('dn.ft.aboutText') }}</p><span class="dn-ft-swash" aria-hidden="true"></span>
        <div class="dn-ft-socials"><span class="visually-hidden">{{ __('dn.ft.follow') }}</span>
          @foreach ($socials as $name => $href)
            @if ($href)
              <a href="{{ $href }}" class="dn-ft-soc" target="_blank" rel="noopener" aria-label="{{ $name }}"><x-store.icon :name="$name" /></a>
            @else
              <span class="dn-ft-soc is-soon" title="{{ __('dn.soon') }}" aria-label="{{ $name }} – {{ __('dn.soon') }}"><x-store.icon :name="$name" /></span>
            @endif
          @endforeach
        </div>
      </div>
      <div class="dn-ft-col"><h5 class="dn-ft-title">{{ __('dn.ft.quick') }}</h5><ul class="dn-ft-list">
        @foreach ($quick as [$href, $label, $icon])
          <li><a href="{{ $href }}"><x-store.icon :name="$icon" :size="22" :stroke="1.7" /><span>{{ __('dn.'.$label) }}</span></a></li>
        @endforeach
      </ul></div>
      <div class="dn-ft-col"><h5 class="dn-ft-title">{{ __('dn.ft.cats') }}</h5><ul class="dn-ft-list dn-ft-cats">
        @foreach ($categories->take(8) as $c)
          <li><a href="{{ $c->url() }}"><x-store.use-icon :id="$c->iconId()" :size="22" /><span>{{ $c->name() }}</span></a></li>
        @endforeach
      </ul></div>
      <div class="dn-ft-col"><h5 class="dn-ft-title">{{ __('dn.ft.support') }}</h5><ul class="dn-ft-list">
        @foreach ($support as [$href, $label, $icon])
          <li><a href="{{ $href }}"><x-store.icon :name="$icon" :size="22" :stroke="1.7" /><span>{{ __('dn.'.$label) }}</span></a></li>
        @endforeach
      </ul></div>
      <div class="dn-ft-col dn-ft-nl"><h5 class="dn-ft-nl-title">{{ __('dn.ft.nlTitle') }}</h5><p>{{ __('dn.ft.nlSub') }}</p>
        <form class="dn-news-form dn-ft-form" method="POST" action="{{ route('newsletter') }}" novalidate>
          @csrf
          <input type="hidden" name="from" value="footer">
          <span class="dn-ft-form-ic"><x-store.icon name="mail" :size="20" :stroke="1.7" /></span><input type="email" name="email" placeholder="{{ __('dn.ft.nlPh') }}" aria-label="{{ __('dn.nl.email') }}" value="{{ old('from') === 'footer' ? old('email') : '' }}"><button type="submit">{{ __('dn.nl.btn') }}<x-store.icon name="next" :size="16" :stroke="2.4" /></button>
        </form>
        @include('partials.store.newsletter-msg', ['from' => 'footer'])
      </div>
    </div>
    <div class="dn-ft-feats">
      @foreach ($feats as [$icon, $label])
        <div class="dn-ft-feat"><x-store.icon :name="$icon" :size="30" :stroke="1.6" /><span>{{ __('dn.'.$label, ['min' => $store->get('min_order')]) }}</span></div>
      @endforeach
    </div>
    <div class="dn-ft-bottom"><p class="dn-ft-copy">{{ __('dn.ft.copy') }}</p>
      <div class="dn-ft-pay"><span>{{ __('dn.ft.pay') }}</span>
        <span class="dn-pay dn-pay-upi">UPI<i>&#9656;</i></span>
        <span class="dn-pay dn-pay-visa">VISA</span>
        <span class="dn-pay dn-pay-mc"><i></i><i></i></span>
        <span class="dn-pay dn-pay-rupay">RuPay<i>&#9656;</i></span>
        <span class="dn-pay dn-pay-nb"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M3 9.5 12 4l9 5.5zM5 10v7M9.5 10v7M14.5 10v7M19 10v7M3 20h18"/></svg><b>Net<br>Banking</b></span>
      </div>
    </div>
  </div>
</footer>
