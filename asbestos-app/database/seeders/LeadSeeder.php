<?php

namespace Database\Seeders;

use App\Models\Lead;
use App\Models\State;
use App\Models\City;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        
        $states = State::all();
        $guideTypes = ['asbestos_exposure', 'mesothelioma', 'legal_guide', 'compensation', 'other'];
        $sources = ['website', 'google', 'facebook', 'referral', 'direct', 'other'];
        $devices = ['Desktop', 'Mobile', 'Tablet'];
        $browsers = ['Chrome', 'Firefox', 'Safari', 'Edge'];

        // Create 50 sample leads
        for ($i = 0; $i < 50; $i++) {
            $state = $states->random();
            $cities = City::where('state_id', $state->id)->get();
            $city = $cities->isNotEmpty() ? $cities->random() : null;

            Lead::create([
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'phone' => $faker->phoneNumber(),
                'state' => $state->name,
                'city' => $city ? $city->name : $faker->city(),
                'zip_code' => $faker->postcode(),
                'address' => $faker->streetAddress(),
                'country' => 'USA',
                'device' => $faker->randomElement($devices),
                'browser' => $faker->randomElement($browsers),
                'ip_address' => $faker->ipv4(),
                'guide_type' => $faker->randomElement($guideTypes),
                'source' => $faker->randomElement($sources),
                'message' => $faker->optional(0.7)->paragraph(),
                'created_at' => $faker->dateTimeBetween('-6 months', 'now'),
            ]);
        }
    }
}