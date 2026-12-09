<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** Store-wide settings: config/store.php defaults, overridden by rows in `settings`. */
class StoreSettings
{
    private const CACHE_KEY = 'store.settings';

    /** @return array<string, mixed> */
    public function all(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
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
    }

    /** The same settings in the shape public/js/data.js expects for DN.config. */
    public function forStorefront(): array
    {
        $s = $this->all();

        return [
            'brand' => $s['brand'],
            'phone' => $s['phone'],
            'whatsapp' => $s['whatsapp'],
            'email' => $s['email'],
            'address' => $s['address'],
            'social' => $s['social'],
            'minOrder' => $s['min_order'],
            'defaultDeliveryCharge' => $s['delivery_charge'],
            'areaCharges' => (object) collect($s['area_charges'])->pluck('charge', 'pincode')->all(),
            'serviceCity' => $s['service_city'],
            'servicePincodes' => array_values($s['service_pincodes']),
            'demoPrices' => (bool) $s['demo_prices'],
        ];
    }
}
