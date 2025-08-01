<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Str;

class Artikel extends Model
{
    use HasFactory, SoftDeletes, HasRoles;

    protected $fillable = [
      'judul',
        'deskripsi',
        'teu',
        'subject', 
        'lampiran',
        'lampiran2',
        'description2',
        'tahun_artikel',
        'tempat_artikel',
        'tanggal_artikel',
        'sumber',
        'language_id',
        'label_id',
        'lokasi',
        'attachment_pdf',
        'publish',
        'thumbnail',
        'slug',
        'view'
    ];

    protected static function booted()
    {
        parent::booted();

        static::addGlobalScope('data_visibility', function ($query) {
            if (Auth::check()) {
                $user = Auth::user();
                if (!$user->hasRole('super_admin')) {
                    $query->where('create_by', $user->tim_id);
                }
            }
        });
          static::creating(function ($model) {
            if (!$model->slug) {
                $model->slug = Str::slug($model->judul);
            }
        });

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

    // public function heading()
    // {
    //     return $this->belongsTo(MainEntryHeading::class, 'heading_id', 'heading_id');
    // }

    // public function type()
    // {
    //     return $this->belongsTo(DocumentType::class, 'type_id', 'type_id');
    // }

    // public function penulis()
    // {
    //     return $this->belongsTo(Penulis::class, 'penulis_id');
    // }

    // public function theme()
    // {
    //     return $this->belongsTo(Theme::class, 'theme_id', 'theme_id');
    // }

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id', 'id');
    }

    public function label()
    {
        return $this->belongsTo(Label::class, 'label_id', 'label_id');
    }
}
