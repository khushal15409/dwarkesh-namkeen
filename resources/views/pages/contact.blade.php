@extends('layouts.app')
@section('content')
  <div id="dnHead"></div>
  <section class="dn-page dn-contact">
    <div class="container-lg">
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="dn-panel h-100">
            <span class="dn-eyebrow" data-i18n="nav.contact"></span>
            <h2 class="dn-panel-title" data-i18n="ct.title"></h2>
            <p class="text-muted" data-i18n="ct.sub"></p>
            <div id="dnContactInfo"></div>
          </div>
        </div>
        <div class="col-lg-7">
          <form id="dnContactForm" class="dn-panel dn-form h-100" novalidate>
            <h3 class="dn-panel-title" data-i18n="ct.send"></h3>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="ctName" data-i18n="co.name"></label><input id="ctName" name="name" class="form-control" required autocomplete="name"></div>
              <div class="col-md-6"><label class="form-label" for="ctEmail" data-i18n="nl.email"></label><input id="ctEmail" name="email" type="email" class="form-control" required autocomplete="email"></div>
              <div class="col-12"><label class="form-label" for="ctMsg" data-i18n="ct.msg"></label><textarea id="ctMsg" name="msg" rows="6" class="form-control" required></textarea></div>
              <div class="col-12"><button class="dn-btn dn-btn-red" type="submit" data-i18n="ct.send"></button></div>
            </div>
            <div id="dnContactMsg" role="status"></div>
          </form>
        </div>
      </div>
      <div class="dn-panel mt-4" id="faq">
        <h3 class="dn-panel-title" data-i18n="ft.faq"></h3>
        <div class="accordion dn-faq" id="dnFaq"></div>
      </div>
    </div>
  </section>
@endsection
