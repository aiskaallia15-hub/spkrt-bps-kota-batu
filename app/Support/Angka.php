<?php

namespace App\Support;

class Angka
{
    /** Format angka gaya Indonesia: 1.234,5 (tanpa nol di belakang koma). */
    public static function format(float $n, int $desimal = 2): string
    {
        $s = number_format($n, $desimal, ',', '.');

        return str_contains($s, ',') ? rtrim(rtrim($s, '0'), ',') : $s;
    }
}
