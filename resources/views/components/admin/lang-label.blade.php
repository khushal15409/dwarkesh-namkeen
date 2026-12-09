{{-- Small language chip: gu / en / hi --}}
@props(['lang'])
@php($labels = ['gu' => 'ગુજરાતી', 'en' => 'English', 'hi' => 'हिन्दी'])
<span class="inline-flex items-center rounded-md bg-olive/10 px-1.5 py-0.5 text-[0.6875rem] font-bold uppercase tracking-wide text-olive">{{ $labels[$lang] }}</span>
