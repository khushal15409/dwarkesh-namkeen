<!DOCTYPE html>
<html lang="gu">
  <head>
    @include('partials.head')
  </head>
  <body data-page="{{ $dnPage ?? View::yieldContent('page') }}"
        @if (($t = $dnTitle ?? View::yieldContent('page_title')) !== '') data-title="{{ $t }}" @endif
        @isset($dnHead) data-head="{{ $dnHead }}" @endisset
        @isset($dnPolicy) data-policy="{{ $dnPolicy }}" @endisset>
    <main>
      @yield('content')
    </main>
    @include('partials.scripts')
  </body>
</html>
