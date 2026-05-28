<?php

namespace App\Models;

use App\Traits\HasActivity;

class Level extends BaseModel
{
    use HasActivity;

    protected $table = 'levels';

    protected $guarded = ['id'];

    public function roles()
    {
        return $this->hasMany(Role::class, 'level_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'level_id');
    }
}
