<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Root database seeder for local development and onboarding.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TaskTemplateSeeder::class,
        ]);

        User::query()->updateOrCreate([
            'email' => 'admin@opsarena.local',
        ], [
            'name' => 'Administrador OpsArena',
            'role' => UserRole::ADMIN,
            'email_verified_at' => now(),
            'password' => Hash::make('Admin@123456'),
        ]);

        User::query()->updateOrCreate([
            'email' => 'student@opsarena.local',
        ], [
            'name' => 'Aluno OpsArena',
            'role' => UserRole::STUDENT,
            'email_verified_at' => now(),
            'password' => Hash::make('Student@123456'),
        ]);
    }
}
