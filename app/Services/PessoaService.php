<?php

namespace App\Services;

use App\Repositories\PessoaRepository;

class PessoaService
{
    protected $repository;

    public function __construct(PessoaRepository $repository)
    {
        $this->repository = $repository;
    }

    public function buscar(?string $cpf = null)
    {
        return $this->repository->getAll($cpf);
    }

    public function store(array $data)
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->repository->updateById($id, $data);
    }

    public function delete(int $id): void
    {
        $this->repository->deleteById($id);
    }
}
