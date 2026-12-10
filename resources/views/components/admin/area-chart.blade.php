{{-- Sales line chart drawn as SVG. `points`: list of [label, value, detail]; hover shows a tooltip (resources/js/admin/charts.js). --}}
@props(['points', 'money' => true])
@php
    [$w, $h, $left, $bottom, $top] = [720, 260, 48, 28, 12];
    $values = array_column($points, 1);
    $step = max(1, (int) ceil(max($values ?: [0]) / 4));
    $magnitude = 10 ** max(0, strlen((string) $step) - 1);
    $step = (int) ceil($step / $magnitude) * $magnitude;
    $max = $step * 4;
    $n = count($points);
    $x = fn ($i) => $left + ($n > 1 ? $i * ($w - $left - 8) / ($n - 1) : ($w - $left) / 2);
    $y = fn ($v) => $top + ($h - $top - $bottom) * (1 - $v / $max);
    $line = collect($points)->map(fn ($p, $i) => ($i ? 'L' : 'M').round($x($i), 1).' '.round($y($p[1]), 1))->implode(' ');
    $area = $line.' L'.round($x($n - 1), 1).' '.($h - $bottom).' L'.round($x(0), 1).' '.($h - $bottom).' Z';
    $short = fn ($v) => ($money ? '₹' : '').($v >= 100000 ? round($v / 100000, 1).'L' : ($v >= 1000 ? round($v / 1000, 1).'k' : $v));
    $every = max(1, (int) ceil($n / 7));
    $hover = collect($points)->map(fn ($p, $i) => ['x' => round($x($i) / $w * 100, 3), 'y' => round($y($p[1]) / $h * 100, 3),
        'label' => $p[0], 'value' => ($money ? '₹' : '').number_format($p[1]), 'detail' => $p[2] ?? '']);
@endphp
<div class="relative" data-chart='{{ $hover->toJson() }}'>
    <svg viewBox="0 0 {{ $w }} {{ $h }}" class="block h-auto w-full overflow-visible" role="img" aria-label="Sales chart">
        <defs>
            <linearGradient id="chart-fill" x1="0" x2="0" y1="0" y2="1">
                <stop offset="0" stop-color="var(--color-saffron)" stop-opacity="0.28" />
                <stop offset="1" stop-color="var(--color-saffron)" stop-opacity="0" />
            </linearGradient>
        </defs>
        @foreach (range(0, 4) as $g)
            @php($gy = $y($g * $step))
            <line x1="{{ $left }}" x2="{{ $w }}" y1="{{ $gy }}" y2="{{ $gy }}" class="stroke-line" stroke-dasharray="{{ $g ? '3 5' : '' }}" />
            <text x="{{ $left - 10 }}" y="{{ $gy + 4 }}" text-anchor="end" class="fill-ink-soft text-[11px] tabular-nums">{{ $short($g * $step) }}</text>
        @endforeach
        @foreach ($points as $i => $p)
            @if ($i % $every === 0 || $i === $n - 1)
                <text x="{{ $x($i) }}" y="{{ $h - 6 }}" text-anchor="middle" class="fill-ink-soft text-[11px]">{{ $p[0] }}</text>
            @endif
        @endforeach
        <path d="{{ $area }}" fill="url(#chart-fill)" />
        <path d="{{ $line }}" fill="none" class="stroke-saffron" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke" />
    </svg>
    <span data-chart-guide class="pointer-events-none absolute top-0 bottom-7 hidden w-px bg-ink/15"></span>
    <span data-chart-dot class="pointer-events-none absolute hidden size-3 -translate-1/2 rounded-full border-2 border-white bg-saffron shadow"></span>
    <div data-chart-tip class="pointer-events-none absolute z-10 hidden whitespace-nowrap rounded-xl bg-olive-2 px-3 py-2 text-xs text-white shadow-lg">
        <span data-tip-label class="block text-white/60"></span>
        <span data-tip-value class="block text-sm font-bold tabular-nums"></span>
        <span data-tip-detail class="block text-white/60"></span>
    </div>
</div>
