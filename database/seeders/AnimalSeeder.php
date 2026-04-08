<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Animal;

class AnimalSeeder extends Seeder
{
    public function run(): void
    {
        Animal::insert([
            [
                'animalName' => 'Milo',
                'species' => 'cat',
                'breed' => 'Domestic Short Hair',
                'age' => 2,
                'gender' => 'male',
                'healthStatus' => 'healthy',
                'description' => 'Friendly and playful indoor cat.',
                'animal_status' => 'available',
                'photo' => 'images/animals/cat1.jpg',
            ],
            [
                'animalName' => 'Luna',
                'species' => 'dog',
                'breed' => 'Mixed Breed',
                'age' => 4,
                'gender' => 'female',
                'healthStatus' => 'needs minimal care',
                'description' => 'Calm dog, good with children.',
                'animal_status' => 'available',
                'photo' => 'images/animals/dog1.jpg',
            ],
            [
                'animalName' => 'Snowy',
                'species' => 'rabbit',
                'breed' => 'Mini Lop',
                'age' => 1,
                'gender' => 'female',
                'healthStatus' => 'healthy',
                'description' => 'Small brown rabbit rescued from roadside.',
                'animal_status' => 'available',
                'photo' => 'images/animals/bunny1.jpg',
            ],
            [
                'animalName' => 'Lily',
                'species' => 'cat',
                'breed' => 'Mixed Breed',
                'age' => 1,
                'gender' => 'female',
                'healthStatus' => 'healthy',
                'description' => 'Small stray kitten rescued from roadside.',
                'animal_status' => 'available',
                'photo' => 'images/animals/cat2.jpg',
            ],
            [
                'animalName' => 'Rocky',
                'species' => 'dog',
                'breed' => 'German Shepherd',
                'age' => 6,
                'gender' => 'male',
                'healthStatus' => 'needs special care',
                'description' => 'Undergoing medical treatment.',
                'animal_status' => 'adopted',
                'photo' => 'images/animals/dog2.jpg',
            ],
        ]);
    }
}
