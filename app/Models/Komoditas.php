<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Komoditas extends Model
{
    protected $table = 'komoditas';

    protected $fillable = ['nama', 'foto', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function satuan(): HasMany
    {
        return $this->hasMany(SatuanLokal::class)->orderBy('berat');
    }

    /** Foto resolusi tinggi untuk tampilan layar penuh (bila tersedia), selain itu foto biasa. */
    public function getFotoFullUrlAttribute(): ?string
    {
        if ($this->foto && is_file(public_path('images/komoditas/full/'.$this->foto))) {
            return asset('images/komoditas/full/'.$this->foto);
        }

        return $this->foto_url;
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('images/komoditas/'.$this->foto) : null;
    }
}
