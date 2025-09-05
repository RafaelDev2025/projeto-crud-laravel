<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pessoa;

class PessoasSeeder extends Seeder
{
    public function run()
    {
        Pessoa::factory()->count(50)->create();
    }
}
