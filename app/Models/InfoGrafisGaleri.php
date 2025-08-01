<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InfoGrafisGaleri extends Model
{
    protected $fillable = [
        'info_grafis_id',
        'path',
        'caption',
        'order'
    ];

    protected $casts = [
        'order' => 'integer'
    ];

    public function infoGrafis(): BelongsTo
    {
        return $this->belongsTo(InfoGrafis::class);
    }
}
