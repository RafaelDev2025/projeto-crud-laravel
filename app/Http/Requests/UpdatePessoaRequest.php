<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePessoaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'nome' => 'string|max:255',
            'idade' => 'integer|min:1|max:200',
            'sexo' => 'in:m,f',
            'cidade' => 'string|max:255',
            'estado' => 'string|size:2',
            'cor' => 'in:branco,preto,pardo,amarelo,indigena,outra',
            'cpf' => "string|size:14|unique:pessoas,cpf,{$id}",
            'rg' => "string|size:12|unique:pessoas,rg,{$id}",
            'altura' => 'string|max:5',
            'peso' => 'integer|min:1|max:999',
        ];
    }
}
