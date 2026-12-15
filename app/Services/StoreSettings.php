<?php

namespace App\Services;

use App\Models\Setting;
use App\Services\Payments\Razorpay;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** Store-wide settings: config/store.php defaults, overridden by rows in `settings`. */
class StoreSettings
{
    private const CACHE_KEY = 'store.settings';

    private ?array $loaded = null;

    /** @return array<string, mixed> */
    public function all(): array
    {
        // Only saved rows are cached; defaults are merged on read so newly added settings work without a cache clear.
        return $this->loaded ??= array_replace(config('store'), array_intersect_key(
            Cache::rememberForever(self::CACHE_KEY.'.rows', fn () => Setting::query()->pluck('value', 'key')->all()),
            config('store'),
        ));
    }

    /** @param array<string, mixed> $values only keys known in config/store.php are stored */
    public function save(array $values): void
    {
        $values = array_intersect_key($values, config('store'));

        DB::transaction(function () use ($values) {
            foreach ($values as $key => $value) {
                Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
            }
        });

        Cache::forget(self::CACHE_KEY.'.rows');
        $this->loaded = null;
        app('translator')->setLoaded([]); // wording that shows the brand or city is rebuilt
    }

    public function get(string $key): mixed
    {
        return $this->all()[$key] ?? null;
    }

    public function isServiceable(string $pincode): bool
    {
        return in_array($pincode, array_map('strval', $this->get('service_pincodes')), true);
    }

    /** The area charge for this pincode, else the standard delivery charge. */
    public function deliveryChargeFor(string $pincode): int
    {
        $area = collect($this->get('area_charges'))->firstWhere('pincode', $pincode);

        return (int) ($area['charge'] ?? $this->get('delivery_charge'));
    }

    /** Online payment is switched on and the Razorpay keys are present. */
    public function onlinePaymentReady(): bool
    {
        return (bool) $this->get('online_enabled') && Razorpay::configured();
    }

    /** Payment methods offered at checkout; cash on delivery stays on if nothing else is available. */
    public function paymentMethods(): array
    {
        $methods = array_keys(array_filter(['cod' => (bool) $this->get('cod_enabled'), 'online' => $this->onlinePaymentReady()]));

        return $methods ?: ['cod'];
    }

    /** Public URL of an uploaded branding image (logo, favicon, og_image), else the bundled file. */
    public function imageUrl(string $key, string $fallback): string
    {
        $path = (string) $this->get($key);

        return $path !== '' ? asset('storage/'.$path) : asset($fallback);
    }

    /** Meta description or keywords for the current language, or '' to use the built-in text. */
    public function seo(string $field): string
    {
        return (string) ($this->get('seo')[app()->getLocale()][$field] ?? '');
    }

    /** tel: link for the shop phone, or '' when none is set. */
    public function phoneHref(): string
    {
        $phone = preg_replace('/[^+\d]/', '', (string) $this->get('phone'));

        return $phone !== '' ? 'tel:'.$phone : '';
    }

    /** wa.me chat link with an optional greeting, or '' when no WhatsApp number is set. */
    public function whatsappLink(string $text = ''): string
    {
        $number = $this->get('whatsapp');

        return $number ? 'https://wa.me/'.$number.($text !== '' ? '?text='.rawurlencode($text) : '') : '';
    }
}
