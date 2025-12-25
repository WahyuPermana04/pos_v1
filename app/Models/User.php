<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nama',
        'username',
        'password',
        'is_super_admin',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Relasi: user -> roles (many to many)
     */
    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'user_roles',
            'user_id',
            'role_id'
        );
    }


    /**
     * Helper: cek super admin
     */
    public function isSuperAdmin()
    {
        return $this->is_super_admin == 1;
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->is_super_admin) {
            return true;
        }

        return $this->roles()
            ->whereHas('permissions', function ($q) use ($permission) {
                $q->where('kode_permission', $permission);
            })->exists();
    }
    
}
