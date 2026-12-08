<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Traits\RevisionTrait;
use App\Http\Traits\ActivityTrait;
use VanOns\Laraberg\Models\Gutenbergable;

class Product extends Model
{
    use HasFactory;
    use RevisionTrait;
    use ActivityTrait;
    use Gutenbergable;

    protected $guarded = [];

    /**
     * Scope a query to only include active pages.
     *
     * @param  $query  \Illuminate\Database\Eloquent\Builder
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function save(array $options = [])
    {
        $this->lb_content = $this->features;
        return parent::save();
    }

}
