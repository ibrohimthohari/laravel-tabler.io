<?php

namespace App\Models\General;

use App\Models\BaseModel;

class Tag extends BaseModel
{
    protected $table = 'tags';

    protected $fillable = [
        'name',
        'slug',
        'active',
    ];

    public function taggable()
    {
        return $this->morphTo();
    }
}
