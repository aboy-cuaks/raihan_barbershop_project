<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Faker\Factory;
use Illuminate\Database\Seeder;

class CreatePelangganDummy extends Seeder
{
    /**
     * Membuat 100 data pelanggan dummy menggunakan Faker.
     */
    public function run(): void
    {
        $faker = Factory::create('id_ID');

        for ($i = 0; $i < 100; $i++) {
            $gender = $faker->randomElement(['Male', 'Female']);

            Pelanggan::create([
                'first_name' => $faker->firstName($gender === 'Male' ? 'male' : 'female'),
                'last_name' => $faker->lastName(),
                'birthday' => $faker->dateTimeBetween('-50 years', '-17 years')->format('Y-m-d'),
                'gender' => $gender,
                'email' => $faker->unique()->safeEmail(),
                'phone' => $faker->numerify('08##########'),
            ]);
        }
    }
}
