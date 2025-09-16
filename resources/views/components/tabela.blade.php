<div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    @props(['pessoas'])

    <div class="pl-5 pr-5 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Lista de Pessoas</h4>

            <form action="{{ route('pessoas.index') }}" method="GET" class="col-md-4">
                <div class="input-group">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                        placeholder="Digite o CPF para buscar">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-outline-secondary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th>Sexo</th>
                    <th>Cidade</th>
                    <th>Estado</th>
                    <th>Cor</th>
                    <th>CPF</th>
                    <th>RG</th>
                    <th>Altura</th>
                    <th>Peso</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pessoas as $pessoa)
                    <tr>
                        <td>{{ $pessoa->nome }}</td>
                        <td>{{ $pessoa->idade }}</td>
                        <td>{{ strtoupper($pessoa->sexo) }}</td>
                        <td>{{ $pessoa->cidade }}</td>
                        <td>{{ $pessoa->estado }}</td>
                        <td>{{ ucfirst($pessoa->cor) }}</td>
                        <td>{{ $pessoa->cpf }}</td>
                        <td>{{ $pessoa->rg }}</td>
                        <td>{{ $pessoa->altura }}</td>
                        <td>{{ $pessoa->peso }}</td>
                        <td>
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                data-target="#editPessoaModal{{ $pessoa->id }}">
                                Editar
                            </button>
                            <form action="{{ route('pessoas.destroy', $pessoa->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="editPessoaModal{{ $pessoa->id }}" tabindex="-1" role="dialog"
                        aria-labelledby="editPessoaModalLabel{{ $pessoa->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <form action="{{ route('pessoas.update', $pessoa->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editPessoaModalLabel{{ $pessoa->id }}">
                                            Editar Pessoa
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label for="nome">Nome</label>
                                                <input type="text" name="nome" id="nome"
                                                    class="form-control form-control-sm" value="{{ $pessoa->nome }}">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="idade">Idade</label>
                                                <input type="number" name="idade" id="idade"
                                                    class="form-control form-control-sm" value="{{ $pessoa->idade }}">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="sexo">Sexo</label>
                                                <select name="sexo" id="sexo"
                                                    class="form-control form-control-sm">
                                                    <option disabled {{ $pessoa->sexo ? '' : 'selected' }}>Selecione
                                                    </option>
                                                    <option value="m"
                                                        {{ $pessoa->sexo == 'm' ? 'selected' : '' }}>Masculino</option>
                                                    <option value="f"
                                                        {{ $pessoa->sexo == 'f' ? 'selected' : '' }}>Feminino</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="cidade">Cidade</label>
                                                <input type="text" name="cidade" id="cidade"
                                                    class="form-control form-control-sm" value="{{ $pessoa->cidade }}">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="estado">Estado</label>
                                                <select name="estado" id="estado"
                                                    class="form-control form-control-sm">
                                                    <option disabled {{ $pessoa->estado ? '' : 'selected' }}>Selecione
                                                    </option>
                                                    @foreach (['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'] as $uf)
                                                        <option value="{{ $uf }}"
                                                            {{ $pessoa->estado == $uf ? 'selected' : '' }}>
                                                            {{ $uf }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="cor">Cor</label>
                                                <select name="cor" id="cor"
                                                    class="form-control form-control-sm">
                                                    <option disabled {{ $pessoa->cor ? '' : 'selected' }}>Selecione
                                                    </option>
                                                    @foreach (['branco', 'preto', 'pardo', 'amarelo', 'indigena', 'outra'] as $cor)
                                                        <option value="{{ $cor }}"
                                                            {{ $pessoa->cor == $cor ? 'selected' : '' }}>
                                                            {{ ucfirst($cor) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="cpf">CPF</label>
                                                <input type="text" name="cpf" id="cpf"
                                                    class="form-control form-control-sm" placeholder="000.000.000-00"
                                                    value="{{ $pessoa->cpf }}">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="rg">RG</label>
                                                <input type="text" name="rg" id="rg"
                                                    class="form-control form-control-sm" placeholder="00.000.000-0"
                                                    value="{{ $pessoa->rg }}">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="altura">Altura (m)</label>
                                                <input type="text" name="altura" id="altura"
                                                    class="form-control form-control-sm" placeholder="1,75"
                                                    value="{{ $pessoa->altura }}">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="peso">Peso (kg)</label>
                                                <input type="text" name="peso" id="peso"
                                                    class="form-control form-control-sm" placeholder="85"
                                                    value="{{ $pessoa->peso }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm"
                                            data-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-success btn-sm">Salvar
                                            Alterações</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
