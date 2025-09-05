<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePessoaRequest;
use App\Services\PessoaService;
use Illuminate\Http\JsonResponse;

class PessoaController extends Controller
{
    protected $service;

    public function __construct(PessoaService $service)
    {
        $this->service = $service;
    }

    // public function store(StorePessoaRequest $request): JsonResponse
    // {
    //     $pessoa = $this->service->store($request->validated());

    //     return response()->json([
    //         // 'success' => true,
    //         'message' => 'Pessoa cadastrada com sucesso!',
    //         // 'data' => $pessoa
    //     ]);
    // }

    public function store(StorePessoaRequest $request)
    {
        $this->service->store($request->validated());

        return redirect()->back()->with('success', 'Pessoa cadastrada com sucesso!');
    }
}
