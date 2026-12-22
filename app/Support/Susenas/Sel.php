<?php

namespace App\Support\Susenas;

/** Bantuan alamat sel Excel (A1, kolom huruf <-> indeks). */
class Sel
{
    /** @return array{0: string, 1: int} ['D', 6] */
    public static function pisah(string $ref): array
    {
        preg_match('/^([A-Z]+)(\d+)$/', $ref, $m);

        return [$m[1], (int) $m[2]];
    }

    /** A=1, Z=26, AA=27 */
    public static function indeks(string $kolom): int
    {
        $n = 0;
        foreach (str_split($kolom) as $huruf) {
            $n = $n * 26 + (ord($huruf) - 64);
        }

        return $n;
    }

    public static function huruf(int $indeks): string
    {
        $s = '';
        while ($indeks > 0) {
            $m = ($indeks - 1) % 26;
            $s = chr(65 + $m).$s;
            $indeks = intdiv($indeks - 1, 26);
        }

        return $s;
    }

    /** @return list<string> semua sel dalam rentang "A1:C3" */
    public static function rentang(string $rentang): array
    {
        [$awal, $akhir] = array_pad(explode(':', $rentang), 2, null);
        $akhir ??= $awal;
        [$k1, $b1] = self::pisah($awal);
        [$k2, $b2] = self::pisah($akhir);
        $hasil = [];
        for ($b = $b1; $b <= $b2; $b++) {
            for ($k = self::indeks($k1); $k <= self::indeks($k2); $k++) {
                $hasil[] = self::huruf($k).$b;
            }
        }

        return $hasil;
    }

    /** "5.0" -> "5", "0.25" tetap */
    public static function rapikanAngka(string $v): string
    {
        if (is_numeric($v) && (float) $v == (int) $v && abs((float) $v) < 1e15) {
            return (string) (int) $v;
        }

        return $v;
    }
}
