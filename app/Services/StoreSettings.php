<?php

namespace App\Services;

use App\Models\Setting;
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
        return $this->loaded ??= Cache::rememberForever(self::CACHE_KEY, function () {
            $saved = Setting::query()->pluck('value', 'key')->all();

            return array_replace(config('store'), array_intersect_key($saved, config('store')));
        });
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

        Cache::forget(self::CACHE_KEY);
        $this->loaded = null;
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
