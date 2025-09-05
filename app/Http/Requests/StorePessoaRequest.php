<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePessoaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'idade' => 'required|integer|min:1|max:200',
            'sexo' => 'required|in:m,f',
            'cidade' => 'required|string|max:255',
            'estado' => 'required|string|size:2',
            'cor' => 'required|in:branco,preto,pardo,amarelo,indigena,outra',
            'cpf' => 'required|string|size:14|unique:pessoas,cpf',
            'rg' => 'required|string|size:12|unique:pessoas,rg',
            'altura' => 'required|string|max:5', // ex: 1,75
            'peso' => 'required|integer|min:1|max:999',
        ];
    }
}
