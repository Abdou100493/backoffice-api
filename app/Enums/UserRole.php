<?php

namespace App\Enums;

enum UserRole: string
{
    case APPORTEUR = 'apporteur';
    case CLIENT = 'client';
    case VENDEUR = 'vendeur';
}
