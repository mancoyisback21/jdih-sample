<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Kamus extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'term',
        'definition',
        'source',
        'slug',
        'view'
    ];

    protected $casts = [
        'view' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->slug) {
                $model->slug = Str::slug($model->term);
            }
        });
    }

    public function incrementView()
    {
        $this->increment('view');
    }

    public function scopeSearch($query, $search)
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function ($query) use ($search) {
            $query->where('term', 'like', "%{$search}%")
                ->orWhere('definition', 'like', "%{$search}%")
                ->orWhere('source', 'like', "%{$search}%");
        });
    }
}
