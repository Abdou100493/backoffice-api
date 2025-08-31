<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Enums\UserRole;


class Vendeur extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'apporteur_id',
        'telephone',
        'entreprise',
        'secteur',
    ];

    // ===== Relations =====

    // Le vendeur appartient à un user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Le vendeur peut être lié à un apporteur
    public function apporteur()
    {
        return $this->belongsTo(User::class, 'apporteur_id');
    }

    /**
     * Vérifie si le vendeur a un apporteur
     */
    public function hasApporteur(): bool
    {
        return $this->apporteur_id !== null;
    }
}
