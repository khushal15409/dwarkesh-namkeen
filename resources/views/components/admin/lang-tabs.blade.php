{{--
    Card with one tab per language. Each panel includes `view` with `with` + $code, $language and $optional.
    A tab gets a red dot when one of its fields (…_gu, …_gu.0) failed; the first such tab opens.
--}}
@props(['title', 'view', 'with' => [], 'icon' => 'language', 'description' => null, 'optional' => ['hi']])
@php
    $langs = ['gu' => ['Gujarati', 'ગુજરાતી'], 'en' => ['English', 'English'], 'hi' => ['Hindi', 'हिन्दी']];
    $uid = 'lt-'.\Illuminate\Support\Str::slug($title);
    $failed = collect($langs)->map(fn ($l, $code) => collect($errors->keys())->contains(fn ($key) => preg_match('/_'.$code.'(\.|$)/', $key)));
    $active = $failed->filter()->keys()->first() ?? 'gu';
@endphp
<section aria-labelledby="{{ $uid }}" data-tabs data-tabs-local {{ $attributes->merge(['class' => 'card overflow-hidden']) }}>
    <header class="flex flex-wrap items-center gap-x-3.5 gap-y-3 border-b border-line/70 bg-paper/60 px-4 py-4 sm:px-6">
        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-saffron/10 text-saffron"><x-admin.icon :name="$icon" :size="20" /></span>
        <div class="min-w-0 flex-1">
            <h3 id="{{ $uid }}" class="text-[0.9375rem] font-bold leading-snug text-ink">{{ $title }}</h3>
            @if ($description)
                <p class="mt-0.5 text-[0.8125rem] leading-relaxed text-ink-soft">{{ $description }}</p>
            @endif
        </div>
        <div role="tablist" aria-label="Language" class="grid w-full grid-cols-3 gap-1 rounded-xl border border-line bg-white p-1 sm:inline-flex sm:w-auto">
            @foreach ($langs as $code => [$name, $native])
                <button type="button" role="tab" id="{{ $uid }}-tab-{{ $code }}" data-tab="{{ $code }}" aria-controls="{{ $uid }}-{{ $code }}"
                    aria-selected="{{ $code === $active ? 'true' : 'false' }}" tabindex="{{ $code === $active ? 0 : -1 }}"
                    class="relative flex min-h-10 items-center justify-center gap-1.5 rounded-lg px-3 text-sm font-semibold text-ink-soft transition duration-150
                           hover:bg-paper hover:text-ink aria-selected:bg-olive aria-selected:text-white aria-selected:shadow-sm">
                    <span lang="{{ $code }}">{{ $native }}</span>
                    @if (in_array($code, $optional, true))
                        <span class="text-[0.625rem] font-bold uppercase tracking-wide opacity-60">opt.</span>
                    @endif
                    @if ($failed[$code])
                        <span class="absolute top-1 right-1 size-2 rounded-full bg-chili ring-2 ring-white"><span class="sr-only">has errors</span></span>
                    @endif
                </button>
            @endforeach
        </div>
    </header>
    @foreach ($langs as $code => [$name])
        <div role="tabpanel" id="{{ $uid }}-{{ $code }}" aria-labelledby="{{ $uid }}-tab-{{ $code }}" class="grid gap-5 p-4 sm:grid-cols-2 sm:p-6"
            @if ($code !== $active) hidden @endif>
            @include($view, $with + ['code' => $code, 'language' => $name, 'optional' => in_array($code, $optional, true)])
        </div>
    @endforeach
</section>
