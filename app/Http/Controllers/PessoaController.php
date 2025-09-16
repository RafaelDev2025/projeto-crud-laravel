<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePessoaRequest;
use App\Http\Requests\UpdatePessoaRequest;
use App\Services\PessoaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PessoaController extends Controller
{
    protected $service;

    public function __construct(PessoaService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $cpf = $request->get('search');

        $pessoas = $this->service->buscar($cpf);

        return view('dashboard', compact('pessoas'));
    }

    public function store(StorePessoaRequest $request)
    {
        try {
            $this->service->store($request->validated());
            return redirect()->back()->with('success', 'Pessoa cadastrada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao cadastrar pessoa: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Falha ao cadastrar pessoa.');
        }
    }

    public function update(UpdatePessoaRequest $request, $id)
    {
        try {
            $this->service->update($id, $request->validated());
            return redirect()->back()->with('success', 'Pessoa atualizada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar pessoa: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Falha ao atualizar pessoa.');
        }
    }

    public function destroy($id)
    {
        try {
            $this->service->delete($id);
            return redirect()->back()->with('success', 'Pessoa excluída com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao excluir pessoa: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Falha ao excluir pessoa.');
        }
    }
}
