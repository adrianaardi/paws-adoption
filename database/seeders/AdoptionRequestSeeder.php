<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdoptionRequest;
use App\Models\Animal;
use Carbon\Carbon;

class AdoptionRequestSeeder extends Seeder
{
    public function run(): void
    {
        // Grab some animals safely
        $cat   = Animal::where('species', 'cat')->first();
        $dog   = Animal::where('species', 'dog')->first();
        $rabbit = Animal::where('species', 'rabbit')->first();

        if (!$cat || !$dog) {
            // Safety check so seeder won't crash
            return;
        }

        AdoptionRequest::insert([
            [
                'animal_id'      => $cat->id,
                'applicant_name' => 'Siti Nur',
                'email'          => 'siti@gmail.com',
                'phone'          => '0123456789',
                'reason'         => 'I have experience taking care of cats and live in a landed house.',
                'status'         => 'pending',
                'created_at'     => Carbon::now()->subDays(7),
                'updated_at'     => Carbon::now()->subDays(7),
            ],
            [
                'animal_id'      => $dog->id,
                'applicant_name' => 'Ahmad Faiz',
                'email'          => 'ahmad@gmail.com',
                'phone'          => '0198887766',
                'reason'         => 'Looking to adopt a dog for companionship and security.',
                'status'         => 'approved',
                'created_at'     => Carbon::now()->subMonths(1),
                'updated_at'     => Carbon::now()->subMonths(1),
            ],
            [
                'animal_id'      => $rabbit ? $rabbit->id : $cat->id,
                'applicant_name' => 'Nur Aina',
                'email'          => 'aina@gmail.com',
                'phone'          => '0172233445',
                'reason'         => 'I love small animals and already own a rabbit.',
                'status'         => 'denied',
                'created_at'     => Carbon::now()->subDays(3),
                'updated_at'     => Carbon::now()->subDays(3),
            ],
            [
                'animal_id'      => $cat?->id,
                'applicant_name' => 'Siti Nur Aisyah',
                'email'          => 'siti@gmail.com',
                'phone'          => '0123456789',
                'reason'         => 'I have experience taking care of cats and live in a landed house.',
                'status'         => 'pending',
                'created_at'     => Carbon::now()->subDays(7),
                'updated_at'     => Carbon::now()->subDays(7),
            ],
            [
                'animal_id'      => $dog?->id,
                'applicant_name' => 'Ahmad Faiz',
                'email'          => 'ahmad@gmail.com',
                'phone'          => '0198887766',
                'reason'         => 'Looking to adopt a dog for companionship and security.',
                'status'         => 'approved',
                'created_at'     => Carbon::now()->subMonths(2),
                'updated_at'     => Carbon::now()->subMonths(1),
            ],
            [
                'animal_id'      => $rabbit?->id,
                'applicant_name' => 'Nur Aina',
                'email'          => 'aina@gmail.com',
                'phone'          => '0172233445',
                'reason'         => 'I love small animals and already own a rabbit.',
                'status'         => 'denied',
                'created_at'     => Carbon::now()->subMonths(3),
                'updated_at'     => Carbon::now()->subMonths(3),
            ],
            [
                'animal_id'      => $cat?->id,
                'applicant_name' => 'Daniel Wong',
                'email'          => 'daniel@gmail.com',
                'phone'          => '0169988776',
                'reason'         => 'Previously adopted before and wants to give another animal a home.',
                'status'         => 'pending',
                'created_at'     => Carbon::now()->subDays(2),
                'updated_at'     => Carbon::now()->subDays(2),
            ],
            [
                'animal_id'      => $dog?->id,
                'applicant_name' => 'Aina Farhana',
                'email'          => 'ainaf@gmail.com',
                'phone'          => '0185544332',
                'reason'         => 'Lives in a pet-friendly environment and has sufficient space.',
                'status'         => 'approved',
                'created_at'     => Carbon::now()->subMonths(5),
                'updated_at'     => Carbon::now()->subMonths(4),
            ]
        ]);
    }
}
