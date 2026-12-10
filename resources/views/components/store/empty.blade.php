@props(['icon', 'text', 'href' => null, 'button' => null])
<div class="dn-empty"><span class="dn-empty-ic"><x-store.icon :name="$icon" :size="40" :stroke="1.6" /></span><p>{{ $text }}</p>
  @if ($href)<a href="{{ $href }}" class="dn-btn dn-btn-red">{{ $button }}</a>@endif
</div>
