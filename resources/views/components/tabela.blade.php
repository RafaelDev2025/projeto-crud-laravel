<div class="pl-5 pr-5">
    <h4 class="mb-3">Lista de Pessoas</h4>
    @props(['pessoas'])

    <div class="pl-5 pr-5 mt-4">
        <h4 class="mb-3">Lista de Pessoas</h4>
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
                            <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal"
                                data-id="{{ $pessoa->id }}">
                                Excluir
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

<!-- Modal de Confirmação -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirmar Exclusão</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Tem certeza que deseja excluir esta pessoa?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Excluir</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Script para atualizar a ação do form -->
<script>
    $('#deleteModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var pessoaId = button.data('id');
        var form = $('#deleteForm');
        form.attr('action', '/pessoas/' + pessoaId); // Ajuste conforme sua rota
    });
</script>
