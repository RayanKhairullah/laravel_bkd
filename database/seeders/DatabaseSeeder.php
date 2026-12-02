<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1 admin, 5 operator, 20 user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        User::factory()->count(5)->create([
            'role' => 'operator',
        ]);

        User::factory()->count(20)->create([
            'role' => 'user',
        ]);

        // Seeder absensi 1 bulan (lewati Sabtu & Minggu)
        $users = User::all();
        $statuses = ['H', 'I', 'TK'];
        $period = CarbonPeriod::create(
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth()
        );

        $rows = [];
        $now = now();

        foreach ($users as $user) {
            foreach ($period as $date) {
                if ($date->isWeekend()) {
                    continue;
                }

                $rows[] = [
                    'user_id' => $user->id,
                    'tanggal' => $date->toDateString(),
                    'status' => $statuses[array_rand($statuses)],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('absensi')->insert($chunk);
        }
    }
}
