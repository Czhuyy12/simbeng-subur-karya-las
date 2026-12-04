<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RabCategory extends Model
{
    protected $fillable = [
        'nama_kategori',
        'jenis',
        'deskripsi',
    ];

    public function rabItems(): HasMany
    {
        return $this->hasMany(RabItem::class);
    }
}