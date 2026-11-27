<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pet;

class PetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pet = new \App\Models\Pet;
        $pet->name        = 'DogPool';
        $pet->kind        = 'Dog';
        $pet->weight      = 10.4;
        $pet->age         = 1;
        $pet->breed       = 'Crestado chino';
        $pet->location    = 'Manizales';
        $pet->description = "Hairless, tongue-out, and zero survival instincts. Loves wet kisses, chewing on villains, and occasionally snacking on human flesh. Don't worry, he already had his shots.";
        $pet->save();

        $pet = new \App\Models\Pet;
        $pet->name        = 'Faraón Loche';
        $pet->kind        = 'Cat';
        $pet->weight      = 5.4;
        $pet->age         = 2;
        $pet->breed       = 'Gatonejo';
        $pet->location    = 'Santa Rosa';
        $pet->description = 'Gato calvo con piel sensible, alérgico a la Yodora, solo usa crema Pond\'s.';
        $pet->save();

        $pet = new \App\Models\Pet;
        $pet->name        = 'Calvin';
        $pet->kind        = 'Ardilla';
        $pet->weight      = 1.4;
        $pet->age         = 6;
        $pet->breed       = 'Ardilla voladora';
        $pet->location    = 'Amazonas';
        $pet->description = 'Ardilla calva voladora.';
        $pet->save();
    }
}