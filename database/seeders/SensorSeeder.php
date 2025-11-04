<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class SensorSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $tipelist = ['TMP2346', 'TMP3542', 'TMP2233', 'TMP2235'];

        for ($i = 0; $i < 100; $i++) {
            DB::table('sensor')->insert([
                'uuid' => $faker->uuid,
                'tipe' => $faker->randomElement($tipelist),
                'deskripsi' => $faker->sentence,
                'latitude' => $faker->latitude,
                'longitude' => $faker->longitude,
                'alamat' => $faker->address,
                'nilai' => $faker->numberBetween(0, 100),
                'tanggal' => $faker->date(),
                'waktu' => $faker->time(),
                'is_alarm' => $faker->boolean,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
