<?php

namespace App\Support;

class Money
{
    /** Format rupees with Indian digit grouping, e.g. ₹1,25,000 or ₹499.50. */
    public static function inr(float|string|null $amount): string
    {
        $amount = round((float) $amount, 2);
        $negative = $amount < 0;
        $amount = abs($amount);

        $whole = (string) (int) floor($amount);
        $paise = (int) round(($amount - floor($amount)) * 100);

        if (strlen($whole) > 3) {
            $last3 = substr($whole, -3);
            $rest = substr($whole, 0, -3);
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $whole = $rest . ',' . $last3;
        }

        $text = '₹' . $whole . ($paise > 0 ? '.' . str_pad((string) $paise, 2, '0', STR_PAD_LEFT) : '');

        return $negative ? '-' . $text : $text;
    }
}
