<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Cadastrar Pessoa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('pessoas.store') }}" method="POST" class="p-4 border rounded bg-light">
                        @csrf

                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label for="nome">Nome</label>
                                <input type="text" name="nome" id="nome" value="{{ old('nome') }}" required
                                    class="form-control">
                            </div>

                            <div class="form-group col-md-1">
                                <label for="idade">Idade</label>
                                <input type="number" name="idade" id="idade" value="{{ old('idade') }}" required
                                    class="form-control">
                            </div>

                            <div class="form-group col-md-1">
                                <label for="sexo">Sexo</label>
                                <select name="sexo" id="sexo" required class="form-control">
                                    <option disabled {{ old('sexo') ? '' : 'selected' }}>Selecione</option>
                                    <option value="m" {{ old('sexo') == 'm' ? 'selected' : '' }}>Masculino</option>
                                    <option value="f" {{ old('sexo') == 'f' ? 'selected' : '' }}>Feminino</option>
                                </select>
                            </div>

                            <div class="form-group col-md-1">
                                <label for="cidade">Cidade</label>
                                <input type="text" name="cidade" id="cidade" value="{{ old('cidade') }}" required
                                    class="form-control">
                            </div>

                            <div class="form-group col-md-1">
                                <label for="estado">Estado</label>
                                <select name="estado" id="estado" required class="form-control">
                                    <option disabled {{ old('estado') ? '' : 'selected' }}>Selecione</option>
                                    @foreach (['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'] as $uf)
                                        <option value="{{ $uf }}"
                                            {{ old('estado') == $uf ? 'selected' : '' }}>{{ $uf }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-1">
                                <label for="cor">Cor</label>
                                <select name="cor" id="cor" required class="form-control">
                                    <option disabled {{ old('cor') ? '' : 'selected' }}>Selecione</option>
                                    @foreach (['branco', 'preto', 'pardo', 'amarelo', 'indigena', 'outra'] as $cor)
                                        <option value="{{ $cor }}"
                                            {{ old('cor') == $cor ? 'selected' : '' }}>{{ ucfirst($cor) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-1">
                                <label for="cpf">CPF</label>
                                <input type="text" name="cpf" id="cpf" value="{{ old('cpf') }}"
                                    placeholder="000.000.000-00" required class="form-control">
                            </div>

                            <div class="form-group col-md-1">
                                <label for="rg">RG</label>
                                <input type="text" name="rg" id="rg" value="{{ old('rg') }}"
                                    placeholder="00.000.000-0" required class="form-control">
                            </div>

                            <div class="form-group col-md-1">
                                <label for="altura">Altura (m)</label>
                                <input type="text" name="altura" id="altura" value="{{ old('altura') }}"
                                    placeholder="1,75" required class="form-control">
                            </div>

                            <div class="form-group col-md-1">
                                <label for="peso">Peso (kg)</label>
                                <input type="text" name="peso" id="peso" value="{{ old('peso') }}"
                                    placeholder="85" required class="form-control">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block mt-3">Cadastrar</button>
                    </form>
                </div>
            </div>
        </div>
        {{-- Card de sucesso --}}
        @if (session('success'))
            <div
                class="alert-card fixed inset-0 flex items-center justify-center z-50 opacity-100 transition-opacity duration-1000">
                <div class="bg-green-500 shadow-lg rounded-lg p-6 w-96 text-center border border-green-700">
                    <p class="text-white font-semibold">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Card de erro --}}
        @if ($errors->any())
            <div
                class="alert-card fixed inset-0 flex items-center justify-center z-50 opacity-100 transition-opacity duration-1000">
                <div class="bg-red-600 shadow-lg rounded-lg p-6 w-96 text-center border border-red-700">
                    <ul class="text-white font-semibold">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
        <x-tabela :pessoas="$pessoas" />
    </div>
    <script>
        const idadeInput = document.getElementById('idade');

        idadeInput.addEventListener('input', function() {
            let valor = idadeInput.value;
            valor = valor.replace(/\D/g, '');
            valor = valor.replace(/^0+/, '');
            valor = valor.slice(0, 3);

            idadeInput.value = valor;
        });
    </script>
    <script>
        function formatDocumento(input, tipo) {
            input.addEventListener('input', function(e) {
                let valor = input.value.replace(/\D/g, ''); // remove tudo que não seja número

                if (tipo === 'cpf') {
                    valor = valor.slice(0, 11); // máximo 11 números
                    if (valor.length > 9) {
                        valor = valor.replace(/^(\d{3})(\d{3})(\d{3})(\d{0,2})$/, "$1.$2.$3-$4");
                    } else if (valor.length > 6) {
                        valor = valor.replace(/^(\d{3})(\d{3})(\d{0,3})$/, "$1.$2.$3");
                    } else if (valor.length > 3) {
                        valor = valor.replace(/^(\d{3})(\d{0,3})$/, "$1.$2");
                    }
                } else if (tipo === 'rg') {
                    valor = valor.slice(0, 9); // máximo 9 números
                    if (valor.length > 8) {
                        valor = valor.replace(/^(\d{2})(\d{3})(\d{3})(\d{0,1})$/, "$1.$2.$3-$4");
                    } else if (valor.length > 5) {
                        valor = valor.replace(/^(\d{2})(\d{3})(\d{0,3})$/, "$1.$2.$3");
                    } else if (valor.length > 2) {
                        valor = valor.replace(/^(\d{2})(\d{0,3})$/, "$1.$2");
                    }
                }

                input.value = valor;
            });
        }

        formatDocumento(document.getElementById('cpf'), 'cpf');
        formatDocumento(document.getElementById('rg'), 'rg');
    </script>
    <script>
        // Altura: primeiro número + vírgula automática + 2 decimais
        const alturaInput = document.getElementById('altura');

        alturaInput.addEventListener('input', function(e) {
            let valor = alturaInput.value;

            // remove tudo que não seja número
            let apenasNumeros = valor.replace(/\D/g, '');

            if (apenasNumeros.length === 0) {
                alturaInput.value = '';
                return;
            }

            // pega o cursor atual
            const posCursor = alturaInput.selectionStart;

            // só formata se o último caractere digitado for número
            if (e.inputType !== 'deleteContentBackward') {
                if (apenasNumeros.length === 1) {
                    alturaInput.value = apenasNumeros + ',';
                } else {
                    alturaInput.value = apenasNumeros[0] + ',' + apenasNumeros.slice(1, 3);
                }
            }
        });

        // Peso: apenas números inteiros, sem zero à esquerda, máximo 3 dígitos
        const pesoInput = document.getElementById('peso');
        pesoInput.addEventListener('input', function() {
            let valor = pesoInput.value;
            valor = valor.replace(/\D/g, ''); // remove tudo que não seja número
            valor = valor.replace(/^0+/, ''); // remove zeros à esquerda
            valor = valor.slice(0, 3); // limita a 3 dígitos
            pesoInput.value = valor;
        });
    </script>
    <script>
        function closeCard() {
            const card = document.getElementById('successCard');
            card.style.opacity = '0';
            setTimeout(() => card.remove(), 1000); // remove após transição
        }

        // Auto-fechar após 5 segundos
        setTimeout(() => closeCard(), 5000);
    </script>
    <script>
        function closeCards() {
            document.querySelectorAll('.alert-card').forEach(card => {
                // Adiciona fade + slide para cima
                card.classList.add('opacity-0', '-translate-y-4');
                setTimeout(() => card.remove(), 1000); // remove após 1s
            });
        }

        // Fecha os cards automaticamente após 5 segundos
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(closeCards, 5000);
        });
    </script>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</x-app-layout>
