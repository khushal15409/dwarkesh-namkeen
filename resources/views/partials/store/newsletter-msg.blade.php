{{-- Reply under the newsletter form that was sent ($from: home | footer). --}}
@php($bag = $errors->getBag('newsletter'))
@if ($bag->any() && old('from') === $from)
  <div class="dn-news-msg small mt-2 text-danger" role="alert">{{ $bag->first() }}</div>
@elseif (session('newsletter') === $from)
  <div class="dn-news-msg small mt-2 text-success" role="status">{{ __('dn.nl.ok') }}</div>
@else
  <div class="dn-news-msg small mt-2"></div>
@endif
