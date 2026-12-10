@extends('layouts.app')

@section('title', __('dn.blog.title'))

@section('content')
  @include('partials.store.page-head', ['title' => __('dn.blog.title')])
  <section class="dn-page"><div class="container-lg"><div class="row" id="dnBlogList">
    @forelse ($posts as $post)
      <div class="col-md-6 col-lg-4 mb-4"><x-store.blog-card :post="$post" /></div>
    @empty
      <div class="col-12"><x-store.empty icon="doc" :text="__('dn.blog.notfound')" :href="route('shop')" :button="__('dn.shop.now')" /></div>
    @endforelse
  </div></div></section>
@endsection
