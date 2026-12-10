@props(['post'])
@php($title = $post->tr('title'))
<article class="dn-blog-card h-100">
  <a href="{{ $post->url() }}" class="dn-blog-media"><img src="{{ $post->imageUrl() }}" alt="{{ $title }}" loading="lazy" width="660" height="400"><span class="dn-blog-tag">{{ $post->tr('tag') }}</span></a>
  <div class="dn-blog-body">
    <div class="dn-blog-date"><x-store.icon name="cal" :size="15" :stroke="2" />{{ $post->dateLabel() }}</div>
    <h3 class="dn-blog-title"><a href="{{ $post->url() }}">{{ $title }}</a></h3>
    <p class="dn-blog-excerpt">{{ $post->tr('excerpt') }}</p>
    <a href="{{ $post->url() }}" class="dn-blog-more">{{ __('dn.read.more') }} <span aria-hidden="true">&rarr;</span></a>
  </div>
</article>
