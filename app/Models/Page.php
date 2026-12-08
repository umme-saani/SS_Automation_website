<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use TCG\Voyager\Traits\Translatable;
use App\Http\Traits\RevisionTrait;
use App\Http\Traits\ActivityTrait;
use VanOns\Laraberg\Models\Gutenbergable;

class Page extends Model
{
    use HasFactory;
    use Translatable;
    use RevisionTrait;
    use ActivityTrait;
    use Gutenbergable;
    
    protected $translatable = ['title', 'slug', 'body'];

    /**
     * Statuses.
     */
    public const STATUS_ACTIVE = 'ACTIVE';
    public const STATUS_INACTIVE = 'INACTIVE';

    /**
     * List of statuses.
     *
     * @var array
     */
    public static $statuses = [self::STATUS_ACTIVE, self::STATUS_INACTIVE];

    protected $guarded = [];

    public function save(array $options = [])
    {
        // If no author has been assigned, assign the current user's id as the author of the post
        if (!$this->author_id && Auth::user()) {
            $this->author_id = Auth::user()->getKey();
        }
        $this->lb_content = $this->body;

        return parent::save();
    }

    /**
     * Scope a query to only include active pages.
     *
     * @param  $query  \Illuminate\Database\Eloquent\Builder
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', static::STATUS_ACTIVE);
    }

    public function turnkey_solutions()
    {
        return $this->hasMany('\App\Models\TurnkeySolution', 'page_id', 'id')->active()->orderBy('order');
    }

    public function domain_solutions()
    {
        return $this->hasMany('\App\Models\DomainSolution', 'page_id', 'id')->active()->orderBy('order');
    }

}
