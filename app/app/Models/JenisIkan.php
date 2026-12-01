<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisIkan extends Model
{
    protected $table = 'jenis_ikans';

    protected $fillable = [
        'kode_ikan',
        'nama_ikan',
    ];

    public function suppliers(): BelongsToMany
    {
        return $this->belongsToMany(Supplier::class, 'supplier_ikan')
            ->withTimestamps();
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }

    public function hasilTopsis(): HasMany
    {
        return $this->hasMany(HasilTopsis::class);
    }
}
