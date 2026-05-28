<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasActivity;

class Menu extends BaseModel
{
    use SoftDeletes, HasActivity;
    
    protected $table = 'menu';

    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('sort');
    }

    public function child()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('sort');
    }

    public function languages()
    {
        return $this->belongsToMany(Language::class, 'menu_languages')->withPivot('mark');
    }

    public function lang()
    {
        return $this->belongsToMany(Language::class, 'menu_languages', 'menu_id', 'language_id')->withPivot('mark');
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeVisible($query)
    {
        return $query->where('visible', true);
    }

    public function scopePlacement($query, $placement)
    {
        return $query->where(function($q) use ($placement) {
            $q->where('placement', $placement)->orWhere('placement', 'both');
        });
    }
}