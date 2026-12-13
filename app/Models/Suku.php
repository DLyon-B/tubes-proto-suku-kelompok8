<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Suku extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_suku',
        'pulau',
        'provinsi',
        'latitude',
        'longitude',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function bahasas(): HasMany
    {
        return $this->hasMany(Bahasa::class);
    }

    public function budayas(): HasMany
    {
        return $this->hasMany(Budaya::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function referensis(): HasMany
    {
        return $this->hasMany(Referensi::class);
    }
}