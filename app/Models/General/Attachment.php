<?php

namespace App\Models\General;

use App\Models\BaseModel;

class Attachment extends BaseModel
{
    protected $table = 'attachments';

    public $timestamps = false;

    protected $fillable = [
        'attachable_type',
        'attachable_id',
        'file_name',
        'path',
        'mime_type',
        'size',
        'created_by',
    ];

    public function attachable()
    {
        return $this->morphTo();
    }
}
