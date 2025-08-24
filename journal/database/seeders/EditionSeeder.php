<?php

namespace Database\Seeders;

use App\Models\Edition;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Edition::create([
            'title' => 'Mon premier journal - Édition Spéciale Été',
            'slug' => 'mon-premier-journal-special-ete',
            'description' => 'Découvrez les dernières actualités et reportages de l\'été. Une édition riche en photos et en histoires exclusives !',
        ]);

        Edition::create([
            'title' => 'Le journal de la rentrée 2025',
            'slug' => 'journal-rentree-2025',
            'description' => 'Tout savoir sur les tendances de la rentrée, les nouveautés et les interviews exclusives avec les stars du moment.',
        ]);

        Edition::create([
            'title' => 'Édition Hiver - Fêtes de fin d\'année',
            'slug' => 'edition-hiver-fetes',
            'description' => 'Un guide complet pour les fêtes de fin d\'année. Recettes, idées cadeaux, et articles pour passer un hiver au chaud.',
        ]);
    }
}
