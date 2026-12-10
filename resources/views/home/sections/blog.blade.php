<section id="latest-blog" class="pb-4">
  <div class="container-lg">
    <div class="row"><div class="section-header d-flex align-items-center justify-content-between my-4">
      <h2 class="section-title">{{ __('dn.sec.blog') }}</h2><a href="{{ route('blog') }}" class="btn btn-primary">{{ __('dn.view.all') }}</a>
    </div></div>
    <div class="row" id="dnBlog">
      @foreach ($posts as $post)
        <div class="col-md-6 col-lg-4 mb-4"><x-store.blog-card :post="$post" /></div>
      @endforeach
    </div>
  </div>
</section>
