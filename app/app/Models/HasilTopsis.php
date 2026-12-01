<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilTopsis extends Model
{
    protected $table = 'hasil_topsis';

    protected $fillable = [
        'periode',
        'jenis_ikan_id',
        'supplier_id',
        'd_plus',
        'd_minus',
        'nilai_preferensi',
        'peringkat',
        'bobot_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'd_plus' => 'float',
            'd_minus' => 'float',
            'nilai_preferensi' => 'float',
            'peringkat' => 'integer',
            'bobot_snapshot' => 'array',
        ];
    }

    public function jenisIkan(): BelongsTo
    {
        return $this->belongsTo(JenisIkan::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }
}
