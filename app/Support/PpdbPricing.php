<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Perhitungan biaya pendaftaran SPMB (RA & KOBER).
 * Persentase diskon jalur Dhuafa dapat diatur admin melalui menu "Biaya & Diskon SPMB".
 */
class PpdbPricing
{
    public const REGULER_RA = 900000;
    public const REGULER_KOBER = 500000;
    public const DEFAULT_DHUAFA_DISCOUNT = 30;

    /**
     * Persentase diskon jalur Dhuafa (0-100).
     */
    public static function dhuafaDiscountPercent(): int
    {
        $percent = (int) Setting::getByKey('ppdb_dhuafa_discount', self::DEFAULT_DHUAFA_DISCOUNT);

        return max(0, min(100, $percent));
    }

    /**
     * Biaya jalur reguler berdasarkan jenjang.
     */
    public static function reguler(string $jenjang): int
    {
        return strtolower($jenjang) === 'kober' ? self::REGULER_KOBER : self::REGULER_RA;
    }

    /**
     * Biaya jalur Dhuafa setelah dipotong diskon.
     */
    public static function dhuafa(string $jenjang): int
    {
        return (int) round(self::reguler($jenjang) * (100 - self::dhuafaDiscountPercent()) / 100);
    }

    /**
     * Biaya pendaftaran sesuai jalur dan jenjang.
     */
    public static function nominal(string $jalur, string $jenjang): int
    {
        return match ($jalur) {
            'yatim' => 0,
            'kurang_mampu' => self::dhuafa($jenjang),
            default => self::reguler($jenjang),
        };
    }

    /**
     * Format angka menjadi rupiah.
     */
    public static function format(int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
