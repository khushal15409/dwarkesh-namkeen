<section class="py-5 dn-nl">
  <div class="container-lg">
    <div class="dn-nl-box" style="background-image:url('{{ asset('images/newsletter-bg.jpg') }}')">
      <div class="dn-nl-inner">
        <span class="dn-nl-eyebrow">
          <x-store.icon name="mail" :size="14" :stroke="2.2" />
          <span>{{ __('dn.nl.eyebrow') }}</span>
        </span>
        <h2 class="dn-nl-title">{{ __('dn.nl.title') }}</h2>
        <p class="dn-nl-sub">{{ __('dn.nl.sub') }}</p>

        <ul class="dn-nl-perks">
          <li>{{ __('dn.nl.p1') }}</li>
          <li>{{ __('dn.nl.p2') }}</li>
          <li>{{ __('dn.nl.p3') }}</li>
        </ul>

        <form class="dn-news-form dn-nl-form" method="POST" action="{{ route('newsletter') }}" novalidate>
          @csrf
          <input type="hidden" name="from" value="home">
          <div class="dn-nl-field">
            <x-store.icon name="user" :size="18" :stroke="2" />
            <label for="nlName" class="visually-hidden">{{ __('dn.nl.name') }}</label>
            <input type="text" name="name" id="nlName" autocomplete="name" placeholder="{{ __('dn.nl.name') }}" value="{{ old('from') === 'home' ? old('name') : '' }}">
          </div>
          <div class="dn-nl-field">
            <x-store.icon name="mail" :size="18" :stroke="2" />
            <label for="nlEmail" class="visually-hidden">{{ __('dn.nl.email') }}</label>
            <input type="email" name="email" id="nlEmail" autocomplete="email" placeholder="{{ __('dn.nl.email') }}" value="{{ old('from') === 'home' ? old('email') : '' }}" required>
          </div>
          <button type="submit" class="dn-nl-btn"><span>{{ __('dn.nl.btn') }}</span> <span aria-hidden="true">&rarr;</span></button>
        </form>
        @include('partials.store.newsletter-msg', ['from' => 'home'])
        <p class="dn-nl-note">{{ __('dn.nl.note') }}</p>
      </div>
    </div>
  </div>
</section>
