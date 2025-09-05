<?php

namespace App\Repositories;

use App\Models\Pessoa;

class PessoaRepository
{
    public function getAll()
    {
        return Pessoa::all();
    }

    public function create(array $data): Pessoa
    {
        return Pessoa::create($data);
    }
}
