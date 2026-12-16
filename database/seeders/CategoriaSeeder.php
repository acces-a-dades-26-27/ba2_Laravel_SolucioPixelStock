<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Videojocs',
            'Consoles',
            'Comandaments',
            'Accessoris',
            'Cables i alimentadors',
            'Targetes de memòria',
            'Recanvis',
            'Edicions de col·leccionista',
            'Packs',
            'Merchandising',
        ];
        foreach ($categories as $categoria) {
            Categoria::create(['nom' => $categoria]);
        }
    }
}
