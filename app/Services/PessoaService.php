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

    public function buscar()
    {
        return $this->repository->getAll();
    }

    public function store(array $data)
    {
        return $this->repository->create($data);
    }
}
