<?php

namespace App\Models;

class Organization extends BaseModel
{
    protected $table = 'organizations';

    protected $fillable = [
        'code',
        'name',
        'address',
        'phone',
        'email',
        'logo',
        'active',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'organization_id');
    }
}
