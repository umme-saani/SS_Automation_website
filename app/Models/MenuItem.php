<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends \TCG\Voyager\Models\MenuItem
{
    use HasFactory;

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            $model->menu->removeMenuFromCache();
        });

        static::saved(function ($model) {
            $model->menu->removeMenuFromCache();
        });

        static::deleted(function ($model) {
            $model->menu->removeMenuFromCache();
        });
    }

    public function children()
    {
        return $this->hasMany('\App\Models\MenuItem', 'parent_id')
            ->with('children');
            //->where('status', 1);
    }

    public function menu()
    {
        return $this->belongsTo('\App\Models\Menu');
    }
}
