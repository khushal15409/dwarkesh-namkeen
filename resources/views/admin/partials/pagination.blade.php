@if ($paginator->hasPages())
    <nav aria-label="Pages" class="mt-6 flex items-center justify-between gap-3">
        <p class="text-sm text-ink-soft">
            <span class="font-semibold text-ink">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span> of {{ $paginator->total() }}
        </p>
        <div class="flex gap-2">
            @foreach ([['Previous', $paginator->previousPageUrl(), 'back'], ['Next', $paginator->nextPageUrl(), 'next']] as [$label, $url, $icon])
                @if ($url)
                    <a href="{{ $url }}" rel="{{ $label === 'Next' ? 'next' : 'prev' }}" class="btn border border-line bg-white px-4 text-ink hover:border-ink-soft/40">
                        @if ($icon === 'back') <x-admin.icon name="back" :size="17" /> @endif
                        <span class="hidden sm:inline">{{ $label }}</span>
                        @if ($icon === 'next') <x-admin.icon name="next" :size="17" /> @endif
                        <span class="sr-only sm:hidden">{{ $label }}</span>
                    </a>
                @else
                    <span class="btn cursor-not-allowed border border-line bg-paper px-4 text-ink-soft/50" aria-disabled="true">
                        @if ($icon === 'back') <x-admin.icon name="back" :size="17" /> @endif
                        <span class="hidden sm:inline">{{ $label }}</span>
                        @if ($icon === 'next') <x-admin.icon name="next" :size="17" /> @endif
                    </span>
                @endif
            @endforeach
        </div>
    </nav>
@endif
