<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PutusanType extends Model
{
    protected $fillable = [
        'nama',
        'singkatan',
        'description'
    ];

    protected $primaryKey = 'type_id';

    /**
     * Get all putusans for this type.
     */
    public function putusans(): HasMany
    {
        return $this->hasMany(Putusan::class, 'type_id', 'type_id');
    }
}
