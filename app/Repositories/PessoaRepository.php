<?php

namespace App\Repositories;

use App\Models\Pessoa;
use Illuminate\Support\Facades\DB;

class PessoaRepository
{
    public function getAll(?string $cpf = null)
    {
        $query = Pessoa::query();

        if (!empty($cpf)) {
            $cpfNumeros = preg_replace('/\D/', '', $cpf);

            $query->where(DB::raw('REPLACE(REPLACE(REPLACE(cpf, ".", ""), "-", ""), " ", "")'), 'like', "%{$cpfNumeros}%");
        }

        return $query->get();
    }

    public function create(array $data): Pessoa
    {
        return Pessoa::create($data);
    }

    public function updateById(int $id, array $data): Pessoa
    {
        $pessoa = Pessoa::findOrFail($id);
        $pessoa->update($data);

        return $pessoa;
    }

    public function deleteById(int $id): bool
    {
        $pessoa = Pessoa::findOrFail($id);
        return $pessoa->delete();
    }
}
