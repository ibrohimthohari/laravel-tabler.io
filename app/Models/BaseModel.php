<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasCreatedUpdatedBy;

abstract class BaseModel extends Model
{
    use HasCreatedUpdatedBy;

    // By default, no guarded attributes
    protected $guarded = ['id'];
}
