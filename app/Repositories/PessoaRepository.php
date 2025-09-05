<?php

namespace App\Repositories;

use App\Models\Pessoa;

class PessoaRepository
{
    public function create(array $data): Pessoa
    {
        return Pessoa::create($data);
    }
}
