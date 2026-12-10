<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * A cart the server will not turn into an order. `reason` is a stable code the checkout
 * page translates (see co.err.* in lang/<lang>/dn.php); `details` fills it in.
 */
class CheckoutRejected extends RuntimeException
{
    public function __construct(public readonly string $reason, public readonly array $details = [])
    {
        parent::__construct("Checkout rejected: {$reason}");
    }
}
