<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    // Définissez vos constantes ici avec les valeurs numériques
    public const STATUS_PENDING = 0;
    public const STATUS_PAID = 1;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'edition_id',
        'whatsapp_number',
        'payment_status',
        'paid_at',
    ];

    // ... (vos relations de modèle restent inchangées)

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function edition()
    {
        return $this->belongsTo(Edition::class);
    }
}
