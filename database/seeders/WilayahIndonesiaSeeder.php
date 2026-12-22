<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;

class WilayahIndonesiaSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('reg_provinces')->truncate();
        DB::table('reg_regencies')->truncate();
        DB::table('reg_districts')->truncate();
        DB::table('reg_villages')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info('Memulai proses seeding wilayah Indonesia...');

        $this->seedProvinces();
        $this->seedRegencies();
        $this->seedDistricts();
        $this->seedVillages();

        $this->command->info('Proses seeding wilayah Indonesia selesai.');
    }

    private function readCSV(string $path, string $delimiter = ','): \Generator {
        $handle = fopen($path, 'r');
        while (($row = fgetcsv($handle, 1000, $delimiter)) !== false) {
            yield $row;
        }
        fclose($handle);
    }

    protected function seedProvinces(): void {
        LazyCollection::make(fn() => $this->readCSV(database_path('seeders/csv/provinces.csv'), ';'))
            ->skip(1)->chunk(1000)->each(function ($chunk) {
            $provinces = $chunk->map(fn($row) => [
                'id'   => trim($row[0]),
                'name' => trim($row[1]),
            ])->filter()->toArray();

            if (! empty($provinces)) {
                DB::table('reg_provinces')->insert($provinces);
            }

        });
        $this->command->line('-> Seeding provinsi selesai.');
    }

    protected function seedRegencies(): void {
        $provinceIds = DB::table('reg_provinces')->pluck('id');

        LazyCollection::make(fn() => $this->readCSV(database_path('seeders/csv/regencies.csv'), ';'))
            ->skip(1)->chunk(2000)->each(function ($chunk) use ($provinceIds) {
            $regencies = $chunk->map(function ($row) use ($provinceIds) {
                $provinceId = trim($row[1]);
                if ($provinceIds->contains($provinceId)) {
                    return [
                        'id'          => trim($row[0]),
                        'province_id' => $provinceId,
                        'name'        => trim($row[2]),
                    ];
                }
                $this->command->warn('Melewatkan kabupaten/kota dengan province_id tidak valid: ' . $provinceId);
                return null;
            })->filter()->toArray();

            if (! empty($regencies)) {
                DB::table('reg_regencies')->insert($regencies);
            }

        });
        $this->command->line('-> Seeding kabupaten/kota selesai.');
    }

    protected function seedDistricts(): void {
        $regencyIds = DB::table('reg_regencies')->pluck('id');
        LazyCollection::make(fn() => $this->readCSV(database_path('seeders/csv/districts.csv'), ';'))
            ->skip(1)->chunk(2000)->each(function ($chunk) use ($regencyIds) {
            $districts = $chunk->map(function ($row) use ($regencyIds) {
                $regencyId = trim($row[1]);
                if ($regencyIds->contains($regencyId)) {
                    return [
                        'id'         => trim($row[0]),
                        'regency_id' => $regencyId,
                        'name'       => trim($row[2]),
                    ];
                }
                $this->command->warn('Melewatkan kecamatan dengan regency_id tidak valid: ' . $regencyId);
                return null;
            })->filter()->toArray();

            if (! empty($districts)) {
                DB::table('reg_districts')->insert($districts);
            }

        });
        $this->command->line('-> Seeding kecamatan selesai.');
    }

    protected function seedVillages(): void {
        $districtIds = DB::table('reg_districts')->pluck('id');

        LazyCollection::make(fn() => $this->readCSV(database_path('seeders/csv/villages.csv'), ';'))
            ->skip(1)->chunk(2000)->each(function ($chunk) use ($districtIds) {
            $villages = $chunk->map(function ($row) use ($districtIds) {
                $districtId = trim($row[1]);
                if ($districtIds->contains($districtId)) {
                    return [
                        'id'          => trim($row[0]),
                        'district_id' => $districtId,
                        'name'        => trim($row[2]),
                    ];
                }
                $this->command->warn('Melewatkan desa/kelurahan dengan district_id tidak valid: ' . $districtId);
                return null;
            })->filter()->toArray();

            if (! empty($villages)) {
                DB::table('reg_villages')->insert($villages);
            }

        });
        $this->command->line('-> Seeding desa/kelurahan selesai.');
    }
}