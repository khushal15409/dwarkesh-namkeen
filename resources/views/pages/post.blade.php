@extends('layouts.app')
@section('content')
  <div id="dnHead"></div>
  <section class="dn-page">
    <div class="container-lg">
      <div class="row justify-content-center"><div class="col-lg-9" id="dnPost"></div></div>
      <div class="section-header d-flex align-items-center justify-content-between mt-5 mb-4">
        <h2 class="section-title" data-i18n="sec.blog"></h2>
        <a href="blog.html" class="btn btn-primary" data-i18n="view.all"></a>
      </div>
      <div class="row" id="dnMorePosts"></div>
    </div>
  </section>
@endsection
