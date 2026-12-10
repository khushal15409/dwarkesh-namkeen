<?php

use App\Support\Money;

if (! function_exists('money')) {
    /** ₹ amount with Indian digit grouping, for views. */
    function money(int|float $amount): string
    {
        return Money::format($amount);
    }
}
