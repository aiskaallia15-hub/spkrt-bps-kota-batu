<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SatuanLokal extends Model
{
    protected $table = 'satuan_lokal';

    protected $fillable = ['komoditas_id', 'nama', 'berat', 'satuan_standar'];

    protected $casts = ['berat' => 'float'];

    public function komoditas(): BelongsTo
    {
        return $this->belongsTo(Komoditas::class);
    }
}
