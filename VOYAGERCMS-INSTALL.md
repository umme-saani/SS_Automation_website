## INSTALLATION STEPS

1. git clone 
2. configure .env
3. setup database
4. upload voyager_cms.sql to your database
5. run composer install #make sure to user composer ^V2
6. visit <laravel-root>/admin


## Packages installed with the CMS
composer2 require artesaos/seotools
composer2 require league/flysystem-aws-s3-v3:^1.0.29
composer2 require predis/predis
composer2 require renatomarinho/laravel-page-speed
composer2 require silber/page-cache
composer2 require spatie/laravel-activitylog:3.17.0


## Create revision for model on create and update

1. Create revision for the model
-  php artisan revision:create [model name in small letters]

2.  use RevisionTrait in the model
use App\Http\Traits\RevisionTrait;

3. Rollback to specific key to specific revision for the model
-  php artisan revision:rollback [model name in small letters] --mid=[primary key of the model] --rid=[specific revision id(primary key) of the model_revisions]


## Activity log for the model
1. use ActivityTrait in the model
use App\Http\Traits\ActivityTrait;


## Command to take Code backup
php artisan backup:run