<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';

    public $timestamps = false;

    protected $fillable = [
        'nama_role',
        'deskripsi',
        'status',
    ];

    /**
     * Relasi: role -> users
     */
    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'user_roles',
            'role_id',
            'user_id'
        );
    }

    /**
     * Relasi: role -> permissions
     */
    public function permissions()
    {
        return $this->belongsToMany(
            Permission::class,
            'role_permissions',
            'role_id',
            'permission_id'
        );
    }

    // HELPER STATUS
    public function isActive()
    {
        return $this->status === 'aktif';
    }
}
