<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
  <head>
    @include('partials.head')
  </head>
  <body @hasSection('reload') data-dn-reload @endif>
    @include('partials.store.sprite')
    <div class="preloader-wrapper"><div class="preloader"></div></div>
    @include('partials.store.cart-drawer')
    @include('partials.store.nav-drawer')
    @include('partials.store.topbar')
    @include('partials.store.header')
    @include('partials.store.catnav')
    @include('partials.store.toasts')
    <main>
      @yield('content')
    </main>
    @include('partials.store.footer')
    @include('partials.scripts')
  </body>
</html>
