{{-- Contact and delivery address. Pre-filled from the customer's account when logged in. --}}
<section class="dn-co-card">
  <header class="dn-co-head"><span class="dn-co-ic"><x-store.icon name="user" :size="20" /></span><h2>{{ __('dn.co.contact') }}</h2></header>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label" for="coName">{{ __('dn.co.name') }}</label><input class="{{ $field('name') }}" id="coName" name="name" value="{{ old('name', $user?->name) }}" autocomplete="name" required><div class="invalid-feedback">{{ $feedback('name', 'dn.co.err.name') }}</div></div>
    <div class="col-md-6"><label class="form-label" for="coPhone">{{ __('dn.co.phone') }}</label><div class="dn-co-phone"><span>+91</span><input class="{{ $field('phone') }}" id="coPhone" name="phone" value="{{ old('phone', $user?->phone) }}" inputmode="numeric" maxlength="10" autocomplete="tel-national" required></div><div class="invalid-feedback d-block">@error('phone'){{ $feedback('phone', 'dn.co.err.phone') }}@enderror</div></div>
    <div class="col-12"><label class="form-label" for="coEmail">{{ __('dn.co.email') }}</label><input class="{{ $field('email') }}" id="coEmail" name="email" type="email" value="{{ old('email', $user?->email) }}" autocomplete="email"><div class="invalid-feedback">{{ $feedback('email', 'dn.co.err.email') }}</div></div>
  </div>
</section>

<section class="dn-co-card">
  <header class="dn-co-head"><span class="dn-co-ic"><x-store.icon name="pin" :size="20" /></span><h2>{{ __('dn.co.shipto') }}</h2></header>
  <div class="row g-3">
    <div class="col-12"><label class="form-label" for="coAddr">{{ __('dn.co.address') }}</label><textarea class="{{ $field('address') }}" id="coAddr" name="address" rows="3" autocomplete="street-address" required>{{ old('address', $user?->address) }}</textarea><div class="invalid-feedback">{{ $feedback('address', 'dn.co.err.addr') }}</div></div>
    <div class="col-md-7" id="coPin">@include('partials.store.pin-field', ['id' => 'coPin', 'inForm' => true])</div>
    <div class="col-md-5"><label class="form-label" for="coCity">{{ __('dn.co.city') }}</label><input class="form-control" id="coCity" value="{{ $store->get('service_city') === 'Surat' ? __('dn.co.surat') : $store->get('service_city') }}" readonly></div>
    <div class="col-12"><label class="form-label" for="coNote">{{ __('dn.co.note') }}</label><textarea class="{{ $field('notes') }}" id="coNote" name="notes" rows="2" maxlength="500">{{ old('notes') }}</textarea></div>
  </div>
</section>
