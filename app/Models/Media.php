<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = ['suku_id', 'jenis', 'alamat_file', 'keterangan'];

    public function suku(): BelongsTo
    {
        return $this->belongsTo(Suku::class);
    }
}