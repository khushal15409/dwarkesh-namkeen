@extends('layouts.app')

@if ($post)
  @section('title', $post->tr('title'))
  @section('description', $post->tr('excerpt'))
@else
  @section('title', __('dn.blog.notfound'))
@endif

@section('content')
  @include('partials.store.page-head', ['title' => $post ? $post->tr('title') : __('dn.blog.notfound'), 'crumbs' => [[route('blog'), __('dn.nav.blog')]]])
  <section class="dn-page">
    <div class="container-lg">
      <div class="row justify-content-center"><div class="col-lg-9" id="dnPost">
        @if ($post)
          <article class="dn-post"><div class="dn-post-img"><img src="{{ $post->imageUrl() }}" alt="{{ $post->tr('title') }}" width="660" height="400"></div>
            <div class="dn-post-meta"><span><x-store.icon name="cal" :size="16" />{{ $post->dateLabel() }}</span><span class="dn-blog-tag">{{ $post->tr('tag') }}</span></div>
            <h1 class="dn-post-title">{{ $post->tr('title') }}</h1><p class="dn-post-lead">{{ $post->tr('excerpt') }}</p>
            @foreach ($post->paragraphs() as $paragraph)
              <p>{{ $paragraph }}</p>
            @endforeach
            <div class="d-flex flex-wrap gap-3 mt-4"><a href="{{ route('blog') }}" class="dn-btn dn-btn-outline"><x-store.icon name="back" :size="18" :stroke="2.2" />{{ __('dn.nav.blog') }}</a><a href="{{ route('shop') }}" class="dn-btn dn-btn-red">{{ __('dn.shop.now') }}</a></div>
          </article>
        @else
          <x-store.empty icon="doc" :text="__('dn.blog.notfound')" :href="route('blog')" :button="__('dn.nav.blog')" />
        @endif
      </div></div>
      @if ($more->isNotEmpty())
        <div class="section-header d-flex align-items-center justify-content-between mt-5 mb-4">
          <h2 class="section-title">{{ __('dn.sec.blog') }}</h2>
          <a href="{{ route('blog') }}" class="btn btn-primary">{{ __('dn.view.all') }}</a>
        </div>
        <div class="row" id="dnMorePosts">
          @foreach ($more as $other)
            <div class="col-md-6 col-lg-4 mb-4"><x-store.blog-card :post="$other" /></div>
          @endforeach
        </div>
      @endif
    </div>
  </section>
@endsection
