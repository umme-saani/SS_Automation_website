<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RollbackRevisions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'revision:rollback {model : model name}
                            {--mid= : Primary key of the content}
                            {--rid= : Primary key of the revision table from where content needs to be copied}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rollback model content to specific revision';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $model = strtolower($this->argument('model'));
        $model_id = strtolower((string) $this->option('mid'));
        $revision_id = strtolower((string) $this->option('rid'));

        if (!class_exists("App\\Models\\" . Str::studly($this->argument('model')))) {
            $this->error('Model '.$this->argument('model'). ' does not exists!');
            return false;
        }

        $model_table = app("App\\Models\\" . Str::studly($this->argument('model')))->getTable();
        $revisions_table = $model_table.'_revisions';
        $primary_key = app("App\\Models\\" . Str::studly($this->argument('model')))->getKeyName();

        $model_namespace = 'App\\Models\\'.Str::studly(Str::singular($model));
        $model_data = $model_namespace::find($model_id);
        if($model_data === null){
            $this->error('Record '.$model_id. ' does not exists!');
            return false;
        }

        $revision_namespace = 'App\\Models\\Revisions\\'.Str::studly(Str::singular($revisions_table));
        $revision_foreign_key = $model.'_id';
        $revision_data = $revision_namespace::where('id',$revision_id)
                            ->where(Str::singular($model_table).'_id',$model_id)
                            ->get();

        if($revision_data->isEmpty()){
            $this->error('Revision '.$revision_id. ' does not exists for '.Str::studly(Str::singular($model)).' id '.$model_id);
            return false;
        }

        $this->newLine(2);
        $this->info('------------ Original data of '.Str::studly(Str::singular($model)).' -----------');
        $model_columns = $model_data->getTableColumns();
        //dd($model_columns,array_values($model_data->toArray()));
        $this->table(
            $model_columns,
            [$model_data->toArray()]
        );

        $this->newLine(2);
        $this->info('------------ Revision data of '.Str::studly(Str::singular($revisions_table)).' -----------');
        $revision_columns = array_keys($revision_data->first()->toArray());
        //dd($revision_columns,$revision_data->toArray());
        $this->table(
            $revision_columns,
            $revision_data->toArray()
        );

        $this->newLine(2);
        if ($this->confirm('Do you wish to rollback table record?', true)) {
            $rollback_record = $revision_data->first()->toArray();
            //$rollback_obj->setTable($model_table);
            //$rollback_obj->id = $rollback_obj->{$revision_foreign_key};
            unset($rollback_record['id']);
            unset($rollback_record[$revision_foreign_key]);
            unset($rollback_record['created_at']);
            unset($rollback_record['updated_at']);

            foreach($rollback_record as $key => $rollback_data){
                //$this->info($key.' => '.$rollback_data);
                $model_data->{$key} = $rollback_data;
            }

            $model_data->save();

            $this->info('>success');
        }else{
            $this->info('aborted');   
            return false;         
        }

        $this->newLine(2);
        $this->info('Revision created successfully for model '.Str::studly(Str::singular($model)).' model_id='.$model_id.' revision_id='.$revision_id);
        return 0;
    }
}
