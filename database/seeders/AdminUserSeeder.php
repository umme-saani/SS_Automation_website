<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use TCG\Voyager\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (User::count() > 0) {
            return;
        }

        $email = env('ADMIN_EMAIL') ?: 'admin@example.com';
        $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

        $user = new User;
        $user->name = 'Administrator';
        $user->email = $email;
        $user->password = Hash::make($password);
        $user->role_id = Role::where('name', 'admin')->firstOrFail()->id;
        $user->save();

        $this->command?->warn("Admin created: {$email}");

        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Generated password (shown once): {$password}");
        }
    }
}
