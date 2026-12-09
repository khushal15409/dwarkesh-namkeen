<x-admin.card title="Display" icon="eye" description="Switches that change what shoppers see.">
    <label class="flex cursor-pointer items-start justify-between gap-5 rounded-field border border-line p-4 transition hover:border-ink-soft/40 sm:col-span-2">
        <span>
            <span class="block text-sm font-semibold">Show “demo prices” note</span>
            <span class="field-hint block">Keep on until real prices are added to every product.</span>
        </span>
        <input type="hidden" name="demo_prices" value="0">
        <input type="checkbox" name="demo_prices" value="1" class="peer sr-only" @checked(old('demo_prices', $s['demo_prices']))>
        <span aria-hidden="true"
            class="relative mt-0.5 h-7 w-12 shrink-0 rounded-full bg-line transition duration-200 peer-checked:bg-leaf peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-saffron
                   after:absolute after:top-1 after:left-1 after:size-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:duration-200 after:ease-snap peer-checked:after:translate-x-5"></span>
    </label>
</x-admin.card>
