<?php

namespace App\Support;

/**
 * Aritmatika uang berbasis bilangan bulat (sen) agar bebas error floating-point.
 * Nilai dari database (DECIMAL) selalu berupa string "123.45".
 */
final class Money
{
    /** Pola validasi input uang: angka non-negatif, maksimal 2 desimal. */
    public const REGEX = '/^\d{1,13}(\.\d{1,2})?$/';

    /** "1234.5" | "1234.50" | 1234 -> 123450 */
    public static function toCents(string|int|float|null $value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }

        $str = is_float($value) ? number_format($value, 2, '.', '') : trim((string) $value);
        $str = str_replace(',', '', $str);

        if (! preg_match('/^(-?)(\d+)(?:\.(\d{1,2}))?\d*$/', $str, $m)) {
            return 0;
        }

        $cents = ((int) $m[2]) * 100 + (int) str_pad($m[3] ?? '0', 2, '0');

        return $m[1] === '-' ? -$cents : $cents;
    }

    /** 123450 -> "1234.50" */
    public static function fromCents(int $cents): string
    {
        $sign = $cents < 0 ? '-' : '';
        $abs  = abs($cents);

        return sprintf('%s%d.%02d', $sign, intdiv($abs, 100), $abs % 100);
    }

    /** qty x harga satuan -> string 2 desimal */
    public static function multiply(int $quantity, string|int|float|null $unitPrice): string
    {
        return self::fromCents($quantity * self::toCents($unitPrice));
    }

    /** Format tampilan: Rp 1.234.500,00 */
    public static function format(string|int|float|null $value): string
    {
        return 'Rp ' . number_format(self::toCents($value) / 100, 2, ',', '.');
    }
}
