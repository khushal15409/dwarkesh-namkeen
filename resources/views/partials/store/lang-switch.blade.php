<div class="btn-group btn-group-sm dn-lang" role="group" aria-label="{{ __('dn.lang.label') }}">
  @foreach (\App\Support\Locale::LANGS as $lang)
    @php($on = $lang === app()->getLocale())
    <a href="{{ route('locale', $lang) }}" class="btn {{ $on ? 'btn-light active' : 'btn-outline-light' }}" lang="{{ $lang }}" hreflang="{{ $lang }}" @if ($on) aria-current="true" @endif>{{ __('dn.lang.'.$lang) }}</a>
  @endforeach
</div>
