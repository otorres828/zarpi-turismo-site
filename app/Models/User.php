<?php

namespace App\Models;

use App\Support\PersonalData;
use App\Traits\AuthenticatesModel;
use App\Traits\TraitGeneral;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends ModelHelper implements Authenticatable, Authorizable, CanResetPassword, JWTSubject
{
    use AuthenticatesModel;
    use HasFactory;
    use TraitGeneral;

    protected $guarded = ['id'];

    protected $hidden = ['password', 'remember_token', 'telefono_hash'];

    public function getJWTIdentifier(): string
    {
        return (string) $this->getAuthIdentifier();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'telefono' => 'encrypted',
            'status' => 'integer',
        ];
    }

    public function getConnectionName()
    {
        return config('catalogo.conexion') ?? parent::getConnectionName();
    }

    public function viajeros(): HasMany
    {
        return $this->hasMany(Viajero::class, 'usuario_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'usuario_id');
    }

    protected static function booted(): void
    {
        static::saving(function (User $user) {
            if ($user->isDirty('telefono')) {
                $user->telefono_hash = PersonalData::hashTelefono($user->telefono);
            }
        });
    }
}
