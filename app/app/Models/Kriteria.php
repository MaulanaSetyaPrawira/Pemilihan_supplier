<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    protected $table = 'kriterias';

    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'tipe',
        'skor_kepentingan',
        'bobot_normalisasi',
    ];

    protected function casts(): array
    {
        return [
            'skor_kepentingan' => 'integer',
            'bobot_normalisasi' => 'float',
        ];
    }

    public function subKriterias(): HasMany
    {
        return $this->hasMany(SubKriteria::class)->orderByDesc('nilai');
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }
}
