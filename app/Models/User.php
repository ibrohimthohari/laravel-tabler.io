<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\HasCreatedUpdatedBy;
use App\Traits\HasActivity;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasCreatedUpdatedBy, SoftDeletes, HasActivity;

    protected $ignoreActivityFields = ['password', 'remember_token', 'updated_at'];

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_users', 'user_id', 'menu_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function level()
    {
        return $this->belongsTo(Level::class, 'level_id');
    }

    public function hasRole($roles): bool
    {
        if (!$this->role) {
            return false;
        }

        $roleName = strtolower($this->role->name);

        if (is_array($roles)) {
            $roles = array_map('strtolower', $roles);
            return in_array($roleName, $roles);
        }

        return $roleName === strtolower($roles);
    }

    public function hasPermissionTo($permissionKey): bool
    {
        if ($this->hasRole('super admin') || $this->hasRole('superadmin')) {
            return true;
        }

        if (!$this->role) {
            return false;
        }

        return $this->role->permissions()->where('key', $permissionKey)->where('active', true)->exists();
    }
}
