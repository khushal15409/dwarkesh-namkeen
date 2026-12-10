@php
    $activeCat = request()->routeIs('shop') ? request()->query('cat') : null;
    $pick = fn (array $slugs) => collect($slugs)->map(fn ($s) => $categories->firstWhere('slug', $s))->filter();
    $pages = [['about', 'nav.about', 'quality'], ['shop', 'nav.shop', 'shopping-bag'], ['blog', 'nav.blog', 'calendar'], ['contact', 'nav.contact', 'link'], ['account', 'nav.account', 'user']];
@endphp
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="menuTitle">
  <div class="offcanvas-header justify-content-between"><h4 class="fw-normal text-uppercase fs-6" id="menuTitle">{{ __('dn.nav.menu') }}</h4>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="{{ __('dn.aria.close') }}"></button></div>
  <div class="offcanvas-body"><ul class="navbar-nav justify-content-end menu-list list-unstyled d-flex gap-md-3 mb-0">
    <li class="nav-item border-dashed"><a href="{{ route('home') }}" class="nav-link d-flex align-items-center gap-3 text-dark p-2"><x-store.use-icon id="category" /><span>{{ __('dn.nav.home') }}</span></a></li>
    @foreach ($pages as [$route, $label, $icon])
      <li class="nav-item border-dashed{{ request()->routeIs($route) ? ' active' : '' }}"><a href="{{ route($route) }}" class="nav-link d-flex align-items-center gap-3 text-dark p-2 fw-bold"><x-store.use-icon :id="$icon" /><span>{{ __('dn.'.$label) }}</span></a></li>
    @endforeach
    @foreach ($pick(['sev', 'gathiya', 'chevdo', 'mix', 'farsan', 'chakri']) as $c)
      @include('partials.store.nav-drawer-item')
    @endforeach
    <li class="nav-item border-dashed"><button class="btn btn-toggle dropdown-toggle position-relative w-100 d-flex justify-content-between align-items-center text-dark p-2" data-bs-toggle="collapse" data-bs-target="#more-collapse" aria-expanded="false"><span class="d-flex align-items-center gap-3"><x-store.use-icon id="dn-khakhra" /><span>{{ __('dn.nav.more') }}</span></span></button>
      <div class="collapse" id="more-collapse"><ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small ps-4">
        @foreach ($pick(['khakhra', 'papad', 'wafers']) as $c)
          <li><a href="{{ $c->url() }}" class="nav-link d-flex align-items-center gap-2 text-dark p-2"><x-store.use-icon :id="$c->iconId()" :size="20" />{{ $c->name() }}</a></li>
        @endforeach
      </ul></div></li>
    @foreach ($pick(['mithai', 'dryfruits', 'giftpack']) as $c)
      @include('partials.store.nav-drawer-item')
    @endforeach
    <li class="nav-item border-dashed"><a href="{{ route('shop', ['offers' => 1]) }}" class="nav-link d-flex align-items-center gap-3 text-dark p-2"><x-store.use-icon id="savings" /><span>{{ __('dn.nav.offers') }}</span></a></li>
  </ul><div class="mt-4 dn-lang-wrap">@include('partials.store.lang-switch')</div></div>
</div>
