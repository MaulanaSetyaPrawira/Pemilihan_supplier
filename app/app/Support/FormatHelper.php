<?php

namespace App\Support;

use Carbon\Carbon;
use DateTimeInterface;

class FormatHelper
{
    public static function angka(float|int|null $nilai, int $desimal = 4): string
    {
        if ($nilai === null) {
            return '-';
        }

        return number_format((float) $nilai, $desimal, ',', '.');
    }

    public static function tanggal(DateTimeInterface|string|null $tanggal): string
    {
        if (empty($tanggal)) {
            return '-';
        }

        return Carbon::parse($tanggal)
            ->timezone('Asia/Jakarta')
            ->locale('id')
            ->translatedFormat('d M Y');
    }
}
