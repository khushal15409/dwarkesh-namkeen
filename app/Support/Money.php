<?php

namespace App\Support;

/** Rupee amounts with Indian digit grouping, e.g. ₹1,25,000. */
class Money
{
    public static function format(int|float $amount): string
    {
        $amount = (int) round($amount);
        $sign = $amount < 0 ? '-' : '';
        $digits = (string) abs($amount);
        if (strlen($digits) > 3) {
            $head = substr($digits, 0, -3);
            $digits = ltrim(strrev(chunk_split(strrev($head), 2, ',')), ',').','.substr($digits, -3);
        }

        return '₹'.$sign.$digits;
    }
}
