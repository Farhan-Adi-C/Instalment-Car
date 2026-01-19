<?php

namespace Database\Seeders;

use App\Models\CarMonth;
use App\Models\InstalmentCar;
use App\Models\JobCategory;
use App\Models\Regional;
use App\Models\Society;
use App\Models\User;
use App\Models\Validator;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Regional::create([
            'province' => "Jawa Tengah",
            'district' => "Semarang"
        ]);

        Society::create([
            "id_card_number" => "SomeText",
            "password" => Hash::make("password"),
            "name" => "Farhan Adi",
            "born_date" => Date::now(),
            "gender" => "male",
            "address" => "coba",
            "regional_id" => Regional::first()->id
        ]);

        JobCategory::create([
            "job_category" => "Programming"
        ]);

        Validator::create([
            'user_id' => User::first()->id,
            'role' => 'officer',
            'name' => "officer"
        ]);

        InstalmentCar::create([
            "car" => "Toyota FT 86",
            "brand" => "Toyota",
            "price" => "90000000",
            "description" => "Toyota Ft sangat kencang sekali"
        ]);

        InstalmentCar::create([
            "car" => "Penter josjis",
            "brand" => "Penter",
            "price" => "50000000",
            "description" => "Penter Ft sangat kencang sekali"
        ]);

        CarMonth::create([
            "car_id" => 1,
            "month" => 12,
            "description" => "12 Month"
        ]);

        CarMonth::create([
            "car_id" => 1,
            "month" => 24,
            "description" => "24 Month"
        ]);

        CarMonth::create([
            "car_id" => 1,
            "month" => 36,
            "description" => "36 Month"
        ]);

        CarMonth::create([
            "car_id" => 2,
            "month" => 24,
            "description" => "24 Month"
        ]);
    }
}
