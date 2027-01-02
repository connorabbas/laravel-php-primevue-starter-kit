<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        if (app()->environment(['local', 'testing'])) {
            $today = today();

            User::factory(100)->sequence(function (Sequence $user) use ($today): array {
                $createdAt = $today->subDays($user->index + 1);

                return [
                    'created_at' => $createdAt,
                    'email_verified_at' => $user->index % 3 === 0 ? null : $createdAt->addDay(),
                ];
            })->create();
        }
    }
}
