<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penulis extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'penulis';

    protected $fillable = [
        'nama_pengarang',
        'badan',
        'deskripsi',
    ];

    public function monografis()
    {
        return $this->hasMany(Monografi::class, 'penulis_id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'penulis_id');
    }

    public function putusans()
    {
        return $this->hasMany(Putusan::class, 'penulis_id');
    }

    public function artikels()
    {
        return $this->hasMany(Artikel::class, 'penulis_id');
    }
}
