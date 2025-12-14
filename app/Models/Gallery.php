<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_image',
    ];

    /**
     * Usar slug en vez de ID en las rutas
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
