<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            LanguageSeeder::class,
            InquiryTypeSeeder::class,
        ]);

        Admin::firstOrCreate(
            ['email' => 'wathiqa@admin.com'],
            [
                'name' => 'Al-Wathiqa Admin',
                'password' => '123456789',
                'is_active' => true,
            ]
        );
    }
}
