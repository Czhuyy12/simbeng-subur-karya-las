<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RabItem extends Model
{
    protected $fillable = [
        'project_id',
        'rab_category_id',
        'nama_item',
        'volume',
        'satuan',
        'harga_satuan',
        'subtotal',
        'keterangan',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(RabCategory::class, 'rab_category_id');
    }
}