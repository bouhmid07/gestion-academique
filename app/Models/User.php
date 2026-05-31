<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $fillable = [
    'name', 'email', 'password', 'role'
];

public function isAdmin(): bool
{
    return $this->role === 'admin';
}

public function isProfesseur(): bool
{
    return $this->role === 'professeur';
}

public function isEtudiant(): bool
{
    return $this->role === 'etudiant';
}

public function etudiant(): HasOne
{
    return $this->hasOne(Etudiant::class);
}

public function professeur(): HasOne
{
    return $this->hasOne(Professeur::class);
}
}