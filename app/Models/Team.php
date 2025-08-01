<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->create_by && Auth::check()) {
                $model->create_by = Auth::user()->tim_id ?? 0;
            }
        });
        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::user()->tim_id ?? 0;
            }
        });
        static::deleting(function ($model) {
            if (Auth::check()) {
                $model->deleted_by = Auth::user()->tim_id ?? 0;
                $model->save();
            }
        });
    }

    /**
     * Get the users that belong to this team.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'tim_id');
    }
} 