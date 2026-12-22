<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@admin.com',
        ]);


        //call BookSeeder
        $this->call(
            [
                AgamaSeeder::class,
                RuanganSeeder::class,
                KategoriBerkasSeeder::class,
                StatusPegawaiSeeder::class,
                JabatanSeeder::class,
                BerkasSeeder::class,
                PotonganSeeder::class,
                JenjangPendidikanSeeder::class,
                ProfesiSeeder::class,
                HonorSeeder::class,
                TunjanganSeeder::class,
                WilayahIndonesiaSeeder::class,
                MasterSasaranKinerjaSeeder::class,
            ]
        );
    }
}
