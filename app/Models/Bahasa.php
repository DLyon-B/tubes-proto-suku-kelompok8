<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bahasa extends Model
{
    protected $fillable = ['suku_id', 'nama_bahasa'];

    public function suku(): BelongsTo
    {
        return $this->belongsTo(Suku::class);
    }
}