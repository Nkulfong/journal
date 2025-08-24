<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Edition extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'heyzine_public_link',
        'heyzine_private_link',
        'thumbnail_path',
        'cover_path', // <-- Cette ligne manquait, ajoutez-la
    ];

    public function usersWhoPurchased()
    {
        return $this->belongsToMany(User::class, 'purchases');
    }
}
