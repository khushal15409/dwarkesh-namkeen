<x-admin.card title="Payment methods" icon="wallet" description="What shoppers can choose at checkout. At least one must stay on.">
    <x-admin.toggle name="cod_enabled" label="Cash on delivery" hint="Customer pays in cash when the order arrives." :checked="$s['cod_enabled']" class="sm:col-span-2" />
    <x-admin.toggle name="online_enabled" label="Online payment (UPI, cards, netbanking)" :disabled="! $razorpayReady"
        hint="Paid through Razorpay. The order counts as new once the payment is received." :checked="$s['online_enabled'] && $razorpayReady" class="sm:col-span-2" />
    <x-admin.error :message="$errors->first('cod_enabled') ?: $errors->first('online_enabled')" class="sm:col-span-2" />
</x-admin.card>

<x-admin.card title="Razorpay connection" icon="lock" description="API keys are kept in the server's .env file, never in the database.">
    @if ($razorpayReady)
        <div class="flex items-start gap-3 rounded-field border border-leaf/40 bg-leaf/10 p-4 text-sm sm:col-span-2">
            <span class="grid size-6 shrink-0 place-items-center rounded-full bg-leaf text-white"><x-admin.icon name="check" :size="14" /></span>
            <div>
                <p class="font-semibold text-olive">Connected · {{ str_starts_with((string) config('services.razorpay.key_id'), 'rzp_live_') ? 'Live mode' : 'Test mode' }}</p>
                <p class="mt-0.5 text-ink-soft">Key {{ \Illuminate\Support\Str::mask((string) config('services.razorpay.key_id'), '•', 12) }}.
                    {{ config('services.razorpay.webhook_secret') ? 'Webhook secret set.' : 'Add RAZORPAY_WEBHOOK_SECRET so payments are confirmed even if the shopper closes the page.' }}</p>
            </div>
        </div>
    @else
        <div class="flex items-start gap-3 rounded-field border border-saffron/40 bg-saffron/5 p-4 text-sm sm:col-span-2">
            <span class="grid size-6 shrink-0 place-items-center rounded-full bg-saffron text-white"><x-admin.icon name="alert" :size="14" /></span>
            <div class="min-w-0">
                <p class="font-semibold text-ink">Not connected — online payment is hidden on the website</p>
                <p class="mt-1 text-ink-soft">In the Razorpay Dashboard switch to Test mode, open Account &amp; Settings → API keys, generate a key, and add to <code class="font-mono">.env</code>:</p>
                <pre class="mt-2 overflow-x-auto rounded-lg bg-olive-2 px-3 py-2 font-mono text-xs leading-relaxed text-white">RAZORPAY_KEY_ID=rzp_test_…
RAZORPAY_KEY_SECRET=…
RAZORPAY_WEBHOOK_SECRET=…</pre>
                <p class="mt-2 text-ink-soft">Webhook URL: <code class="break-all font-mono">{{ route('webhooks.razorpay') }}</code> (events payment.captured, payment.failed, refund.processed).</p>
            </div>
        </div>
    @endif
</x-admin.card>
