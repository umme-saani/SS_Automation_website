<?php

namespace App\Http\Traits;

use Illuminate\Support\Facades\Log;

trait RevisionTrait {

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::created(function ($revision) {
            //
            return $revision->saveRevision();
        });

        static::updated(function ($revision) {
            //
            return $revision->saveRevision();
        });
    }

    public function saveRevision(){
        $revision = $this;
        $model = strtolower( class_basename($revision) );
        $model_table = $revision->getTable();
        $revisions_table = $model_table.'_revisions';
        $revision_foreign_key = $model.'_id';

        $revision_obj = $revision->replicate();
        $revision_obj->setTable($revisions_table);
        $revision_obj->{$revision_foreign_key} = $revision->id;
        //$revision_obj->unset('id');
        return $revision_obj->saveQuietly();
        //Log::info(json_encode($revision_obj));
    }

    public function getTableColumns() {
        return $this->getConnection()->getSchemaBuilder()->getColumnListing($this->getTable());
    }
    /**
     * Get the revisions for the model.
     */
    // public function revisions($model)
    // {
    //     return $this->hasMany($model.'_revision'::class);
    // }
}