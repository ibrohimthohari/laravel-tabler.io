<?php

namespace App\Models;

use Database\Factories\AttachmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['model_type', 'model_id', 'filename', 'path', 'type', 'mime_type', 'size', 'original_name', 'description'])]
class Attachment extends Model
{
    /** @use HasFactory<AttachmentFactory> */
    use HasFactory;

    protected $casts = [
        'size' => 'integer',
    ];

    public function model()
    {
        return $this->morphTo();
    }
}
