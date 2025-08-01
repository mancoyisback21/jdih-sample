<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class InfoGrafis extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'thumbnail',
        'published_at',
        'status',
        'view'
    ];

    protected $casts = [
        'published_at' => 'date',
        'view' => 'integer'
    ];

    public function galleries(): HasMany
    {
        return $this->hasMany(InfoGrafisGaleri::class);
    }

    protected static function booted(): void
    {
        static::creating(function ($infoGrafis) {
            $infoGrafis->slug = $infoGrafis->slug ?? Str::slug($infoGrafis->title);
        });
    }

    public function incrementView(): void
    {
        $this->increment('view');
    }
}
