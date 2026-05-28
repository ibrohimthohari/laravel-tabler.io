<?php

namespace App\Models;

class Language extends BaseModel
{
    protected $table = 'languages';

    protected $fillable = [
        'code',
        'name',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }
}
