<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

/** Saved products (slugs): in the session for guests, on the customer's account once logged in. */
class Wishlist
{
    public const SESSION_KEY = 'wishlist';

    public function __construct(private Catalogue $catalogue) {}

    public function has(string $slug): bool
    {
        return in_array($slug, $this->read(), true);
    }

    /** Add or remove a product. Returns true when it is now saved. */
    public function toggle(string $slug): bool
    {
        $slugs = $this->read();
        $saved = ! in_array($slug, $slugs, true);
        $this->write($saved ? [...$slugs, $slug] : array_values(array_diff($slugs, [$slug])));

        return $saved;
    }

    /** Saved products that are still sold, in the order they were saved. @return Collection<int, \App\Models\Product> */
    public function products(): Collection
    {
        return Collection::make($this->read())->map(fn (string $slug) => $this->catalogue->product($slug))->filter()->values();
    }

    public function count(): int
    {
        return $this->products()->count();
    }

    /** On login: keep the account's list and add what the guest saved. */
    public function mergeGuestInto(User $user): void
    {
        $guest = session()->pull(self::SESSION_KEY, []);
        $user->forceFill(['wishlist' => array_values(array_unique([...($user->wishlist ?? []), ...$guest]))])->save();
    }

    private function read(): array
    {
        $user = Auth::guard('web')->user();

        return $user ? ($user->wishlist ?? []) : session(self::SESSION_KEY, []);
    }

    private function write(array $slugs): void
    {
        if ($user = Auth::guard('web')->user()) {
            $user->forceFill(['wishlist' => $slugs])->save();
        } else {
            session([self::SESSION_KEY => $slugs]);
        }
    }
}
