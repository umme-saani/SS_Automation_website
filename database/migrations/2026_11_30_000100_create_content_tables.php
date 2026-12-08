<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Content tables that were originally created by hand through the Voyager
 * database tool. Every step is guarded, so on a database that already has
 * them this migration changes nothing.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->create('home_banners', function (Blueprint $table) {
            $table->string('title_part1')->nullable();
            $table->string('title_part2')->nullable();
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('link_text')->nullable();
            $table->text('link_url')->nullable();
            $table->text('animated_icon')->nullable();
            $table->text('background_image_desktop')->nullable();
            $table->text('background_image_mobile')->nullable();
            $table->tinyInteger('featured_banner')->nullable()->default(0);
        });

        $this->create('industries', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->text('icon')->nullable();
            $table->text('home_description')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('slug')->nullable();
            $table->integer('home_order')->nullable();
        }, order: false);

        $this->create('clients', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->text('logo')->nullable();
            $table->tinyInteger('display_on_home')->nullable();
        });

        $this->create('testimonials', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->text('image')->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('display_on_home')->nullable();
        });

        $this->create('awards', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->string('year', 20)->nullable();
            $table->text('description')->nullable();
            $table->text('image')->nullable();
        });

        $this->create('teams', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->string('designation')->nullable();
            $table->text('description')->nullable();
            $table->text('image')->nullable();
        });

        $this->create('milestones', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->string('year', 20)->nullable();
            $table->text('description')->nullable();
        });

        $this->create('case_studies', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->text('icon')->nullable();
            $table->text('image')->nullable();
            $table->text('scope_of_work')->nullable();
            $table->text('solution')->nullable();
            $table->text('highlights')->nullable();
            $table->text('key_benefits')->nullable();
        });

        $this->create('turnkey_solutions', function (Blueprint $table) {
            $table->integer('page_id')->nullable()->index();
            $table->integer('author_id')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->longText('solution')->nullable();
            $table->text('image')->nullable();
            $table->string('video_url')->nullable();
        });

        $this->create('domain_solutions', function (Blueprint $table) {
            $table->integer('page_id')->nullable()->index();
            $table->integer('author_id')->nullable();
            $table->string('title')->nullable();
            $table->longText('solutions')->nullable();
        });

        $product = function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->string('slug')->nullable()->index();
            $table->text('description')->nullable();
            $table->longText('features')->nullable();
            $table->text('image')->nullable();
            $table->text('desktop_banner')->nullable();
            $table->text('mobile_banner')->nullable();
            $table->text('meta_description')->nullable();
        };

        $this->create('products', $product);
        $this->create('products_revisions', function (Blueprint $table) use ($product) {
            $table->integer('product_id')->nullable()->index();
            $product($table);
        });

        if (! Schema::hasTable('leads')) {
            Schema::create('leads', function (Blueprint $table) {
                $table->increments('id');
                // Sizes match the live table; LeadFormController validates against them.
                $table->string('firstname', 50)->nullable();
                $table->string('lastname', 50)->nullable();
                $table->string('email')->nullable();
                $table->string('phone', 20)->nullable();
                $table->string('address')->nullable();
                $table->string('subject', 100)->nullable();
                $table->text('message')->nullable();
                $table->string('page_url', 100)->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasColumn('pages', 'mobile_image')) {
            Schema::table('pages', fn (Blueprint $table) => $table->text('mobile_image')->nullable());
        }

        if (! Schema::hasColumn('users', 'last_session')) {
            Schema::table('users', fn (Blueprint $table) => $table->string('last_session')->nullable());
        }

        if (! Schema::hasTable('pages_revisions')) {
            Schema::create('pages_revisions', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('page_id')->nullable()->index();
                $table->integer('author_id');
                $table->string('title');
                $table->text('excerpt')->nullable();
                $table->text('body')->nullable();
                $table->string('image')->nullable();
                $table->string('slug');
                $table->text('meta_description')->nullable();
                $table->text('meta_keywords')->nullable();
                $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('INACTIVE');
                $table->timestamps();
                $table->text('mobile_image')->nullable();
            });
        }

        if (! Schema::hasTable('posts_revisions')) {
            Schema::create('posts_revisions', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('post_id')->nullable()->index();
                $table->integer('author_id');
                $table->integer('category_id')->nullable();
                $table->string('title');
                $table->string('seo_title')->nullable();
                $table->text('excerpt')->nullable();
                $table->text('body');
                $table->string('image')->nullable();
                $table->string('slug');
                $table->text('meta_description')->nullable();
                $table->text('meta_keywords')->nullable();
                $table->enum('status', ['PUBLISHED', 'DRAFT', 'PENDING'])->default('DRAFT');
                $table->boolean('featured')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Intentionally empty: on an existing database these tables pre-date this
     * migration, so rolling back must never drop them.
     */
    public function down(): void
    {
        //
    }

    private function create(string $name, Closure $columns, bool $order = true): void
    {
        if (Schema::hasTable($name)) {
            return;
        }

        Schema::create($name, function (Blueprint $table) use ($columns, $order) {
            $table->increments('id');
            $columns($table);
            if ($order) {
                $table->integer('order')->nullable();
            }
            $table->tinyInteger('status')->nullable()->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }
};
