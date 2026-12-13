<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referensi extends Model
{
    protected $fillable = ['suku_id', 'judul_sumber', 'tahun', 'tautan'];

    public function suku(): BelongsTo
    {
        return $this->belongsTo(Suku::class);
    }
}