<section class="py-5 dn-nl">
  <div class="container-lg">
    <div class="dn-nl-box" style="background-image:url('{{ asset('images/newsletter-bg.jpg') }}')">
      <div class="dn-nl-inner">
        <span class="dn-nl-eyebrow">
          <svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
          <span data-i18n="nl.eyebrow"></span>
        </span>
        <h2 class="dn-nl-title" data-i18n="nl.title"></h2>
        <p class="dn-nl-sub" data-i18n="nl.sub"></p>

        <ul class="dn-nl-perks">
          <li data-i18n="nl.p1"></li>
          <li data-i18n="nl.p2"></li>
          <li data-i18n="nl.p3"></li>
        </ul>

        <form class="dn-news-form dn-nl-form" novalidate>
          <div class="dn-nl-field">
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
            <label for="nlName" class="visually-hidden" data-i18n="nl.name"></label>
            <input type="text" name="name" id="nlName" autocomplete="name" data-i18n-ph="nl.name">
          </div>
          <div class="dn-nl-field">
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <label for="nlEmail" class="visually-hidden" data-i18n="nl.email"></label>
            <input type="email" name="email" id="nlEmail" autocomplete="email" data-i18n-ph="nl.email">
          </div>
          <button type="submit" class="dn-nl-btn"><span data-i18n="nl.btn"></span> <span aria-hidden="true">&rarr;</span></button>
        </form>
        <div class="dn-news-msg small mt-2"></div>
        <p class="dn-nl-note" data-i18n="nl.note"></p>
      </div>
    </div>
  </div>
</section>
