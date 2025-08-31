<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Enums\UserRole;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'apporteur_id',
        'telephone',
        'adresse',
        'ville',
    ];

    // ===== Relations =====

    // Le client appartient à un user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Le client peut être lié à un apporteur
    public function apporteur()
    {
        return $this->belongsTo(User::class, 'apporteur_id');
    }
    /**
     * Vérifie si le client a un apporteur
     */
    public function hasApporteur(): bool
    {
        return $this->apporteur_id !== null;
    }
}
