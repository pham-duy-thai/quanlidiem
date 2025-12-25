<?php

namespace Database\Seeders;

use App\Models\GradingRule;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        if (! $admin->api_token) {
            $admin->api_token = 'admin-token';
            $admin->save();
        }

        if (! GradingRule::query()->exists()) {
            GradingRule::create([
                'name' => 'Default 40/60',
                'midterm_weight' => 0.4,
                'final_weight' => 0.6,
                'grade_a_min' => 8.5,
                'grade_b_min' => 7.0,
                'grade_c_min' => 5.5,
                'grade_d_min' => 4.0,
                'is_active' => true,
            ]);
        }
    }
}
