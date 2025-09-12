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
                @endforeach
            </tbody>
        </table>
    </div>
</div>
