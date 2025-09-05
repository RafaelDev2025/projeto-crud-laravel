<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePessoaRequest;
use App\Services\PessoaService;

class PessoaController extends Controller
{
    protected $service;

    public function __construct(PessoaService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $pessoas = $this->service->buscar();

        return view('dashboard', compact('pessoas'));
    }

    public function store(StorePessoaRequest $request)
    {
        $this->service->store($request->validated());

        return redirect()->back()->with('success', 'Pessoa cadastrada com sucesso!');
    }
}
