<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CreateRevisions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'revision:create {model}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a revision table and define a relation with model';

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

        //DB::statement('drop table users');

        if (class_exists("App\\Models\\" . Str::studly($this->argument('model')))) {

            $model_table = app("App\\Models\\" . Str::studly($this->argument('model')))->getTable();
            $revisions_table = $model_table.'_revisions';
            $primary_key = app("App\\Models\\" . Str::studly($this->argument('model')))->getKeyName();

            if(!class_exists("App\\Models\\Revisions\\" . Str::studly(Str::singular($revisions_table)))){
                $this->info('Creating revisions table: '.$revisions_table);
                DB::statement( 'CREATE TABLE IF NOT EXISTS '.$revisions_table.' LIKE '.$model_table );

                $this->info('Inserting records from table '.$model_table.' to revisions table '.$revisions_table);
                DB::statement( 'INSERT '.$revisions_table.' SELECT * FROM '.$model_table );

                //Remove existing primary key and rename it to modelname_revisions
                $this->info('Adding '.$model_table.'_id foreign key to revisions table '.$revisions_table);
                DB::statement('ALTER TABLE '.$revisions_table.' MODIFY '.$primary_key.' INT NOT NULL');
                DB::statement('ALTER TABLE '.$revisions_table.' DROP PRIMARY KEY');
                DB::statement('ALTER TABLE '.$revisions_table.' CHANGE '.$primary_key.' '.Str::singular($model_table).'_id INT(11)');//foreign key
                DB::statement('ALTER TABLE '.$revisions_table.' ADD id INT(11) PRIMARY KEY AUTO_INCREMENT FIRST');//Add primary key to revisions

                //ALTER TABLE modelname_revisions DROP INDEX pages_slug_unique;
                $this->info('Dropping unique key constrain to to store multiple revisions with duplication');
                $revision_indexes = Schema::getIndexes($revisions_table);
                foreach($revision_indexes as $revision_index){
                    if(!$revision_index['primary'] && $revision_index['unique']){
                        DB::statement('ALTER TABLE '.$revisions_table.' DROP INDEX '.$revision_index['name']);
                    }
                }

                // Create revision model
                $revision_model_name = Str::studly(Str::singular($revisions_table));
                \Artisan::call('make:model Revisions/'.$revision_model_name);

                $this->info('Revision created successfully for model '.$model);
            }else{
                $this->info('Revision aleady exists for model '.$model);
            }
        }else{
            $this->info($this->argument('model').' model not found!');
        }
        return 0;
    }
}
