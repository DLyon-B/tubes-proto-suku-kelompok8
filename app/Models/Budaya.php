<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budaya extends Model
{
    protected $fillable = ['suku_id', 'kategori', 'nama_budaya', 'deskripsi'];

    public function suku(): BelongsTo
    {
        return $this->belongsTo(Suku::class);
    }
}