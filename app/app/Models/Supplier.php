<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = [
        'kode_supplier',
        'nama_supplier',
        'alamat',
        'no_telepon',
        'status',
    ];

    public function jenisIkans(): BelongsToMany
    {
        return $this->belongsToMany(JenisIkan::class, 'supplier_ikan')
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
