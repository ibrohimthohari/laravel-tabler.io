<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasActivity;

class Role extends BaseModel
{
    use SoftDeletes, HasActivity;

    protected $table = 'roles';

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_roles');
    }

    public function level()
    {
        return $this->belongsTo(Level::class, 'level_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }
}
