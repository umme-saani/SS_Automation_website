<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Structure only (admin panel, roles, permissions, admin user, settings).
     * Placeholder content is separate: php artisan db:seed --class=DemoContentSeeder
     */
    public function run(): void
    {
        $this->call([
            VoyagerDatabaseSeeder::class,
            CategoriesTableSeeder::class,
            ContentBreadSeeder::class,
            SiteSettingsSeeder::class,
            AdminUserSeeder::class,
            PermissionRoleTableSeeder::class,
        ]);
    }
}
