@extends('layouts.app')

@section('titulo', 'Adicionar Participantes')

@section('conteudo')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ isset($evento) ? '/eventos/' . $evento->id : '/participantes' }}"
           class="inline-flex items-center justify-center w-10 h-10 text-gray-600 transition-colors duration-200 rounded-lg hover:bg-gray-100 focus:ring-2 focus:ring-offset-2 focus:ring-gray-400 focus:outline-none"
           title="Voltar">
            <i class="fas fa-chevron-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Adicionar Participantes</h1>
            @if(isset($evento))
                <p class="text-gray-600 mt-1">ao evento: {{ $evento->nome }}</p>
            @endif
        </div>
    </div>

    @if(isset($evento))
    <!-- Interface com abas quando vier de um evento -->
    <div class="bg-white rounded-lg shadow">
        <!-- Tabs -->
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <button type="button"
                        class="tab-button py-4 px-6 text-center border-b-2 font-medium text-sm transition-colors whitespace-nowrap border-[#AD8741] text-[#AD8741]"
                        data-tab="selecionar">
                    <i class="fas fa-users mr-2"></i>Selecionar Existentes
                </button>
                <button type="button"
                        class="tab-button py-4 px-6 text-center border-b-2 font-medium text-sm transition-colors whitespace-nowrap border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300"
                        data-tab="novo">
                    <i class="fas fa-user-plus mr-2"></i>Cadastrar Novo
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-8">
            <!-- Tab: Selecionar Existentes -->
            <div id="tab-selecionar" class="tab-content">
                <form action="/eventos/{{ $evento->id }}/participantes/vincular" method="POST">
                    @csrf

                    <!-- Search -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Buscar Participante</label>
                        <div class="relative">
                            <input type="text"
                                   id="searchParticipante"
                                   placeholder="Digite o nome para buscar..."
                                   class="w-full px-4 py-2 pl-10 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Lista de participantes -->
                    <div class="mb-6">
                        <div class="text-sm text-gray-600 mb-3">
                            <span id="selectedCount">0</span> participante(s) selecionado(s)
                        </div>
                        <div id="participantesList" class="space-y-2 max-h-96 overflow-y-auto border rounded-lg p-4">
                            <div class="text-center text-gray-400 py-8" id="emptyState">
                                <i class="fas fa-inbox text-4xl mb-3"></i>
                                <p>Carregando participantes...</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-4">
                        <a href="/eventos/{{ $evento->id }}"
                           class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed"
                                id="btnVincular"
                                disabled>
                            <i class="fas fa-check mr-2"></i>Adicionar Selecionados
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tab: Cadastrar Novo -->
            <div id="tab-novo" class="tab-content hidden">
                <x-participantes.form action="/participantes/salvar" submit="Cadastrar Participante" :eventos="$eventos" :eventoId="$eventoId"/>
            </div>
        </div>
    </div>
    @else
    <!-- Formulário simples quando não vier de um evento -->
    <div class="bg-white rounded-lg shadow p-8">
        <x-participantes.form action="/participantes/salvar" submit="Cadastrar Participante" :eventos="$eventos" :eventoId="$eventoId"/>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    @if(isset($evento))
    let participantes = [];
    let selectedParticipantes = new Set();
    const eventoId = {{ $evento->id }};

    // Tabs functionality
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const tabName = button.getAttribute('data-tab');

            // Update buttons
            tabButtons.forEach(btn => {
                btn.classList.remove('border-[#AD8741]', 'text-[#AD8741]');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            button.classList.remove('border-transparent', 'text-gray-500');
            button.classList.add('border-[#AD8741]', 'text-[#AD8741]');

            // Update content
            tabContents.forEach(content => {
                content.classList.add('hidden');
            });
            document.getElementById(`tab-${tabName}`).classList.remove('hidden');
        });
    });

    // Carregar participantes
    fetch('/api/participantes/disponiveis?evento_id=' + eventoId)
        .then(response => response.json())
        .then(data => {
            participantes = data;
            renderParticipantes(participantes);
        })
        .catch(error => {
            console.error('Erro ao carregar participantes:', error);
            document.getElementById('emptyState').innerHTML = `
                <i class="fas fa-exclamation-triangle text-4xl mb-3 text-red-400"></i>
                <p class="text-red-600">Erro ao carregar participantes</p>
            `;
        });

    // Search functionality
    const searchInput = document.getElementById('searchParticipante');
    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase();
        const filtered = participantes.filter(p =>
            p.nome.toLowerCase().includes(searchTerm) ||
            (p.email && p.email.toLowerCase().includes(searchTerm)) ||
            (p.telefone && p.telefone.includes(searchTerm))
        );
        renderParticipantes(filtered);
    });

    function renderParticipantes(list) {
        const container = document.getElementById('participantesList');
        const emptyState = document.getElementById('emptyState');

        if (list.length === 0) {
            emptyState.innerHTML = `
                <i class="fas fa-inbox text-4xl mb-3"></i>
                <p>Nenhum participante encontrado</p>
            `;
            emptyState.classList.remove('hidden');
            return;
        }

        emptyState.classList.add('hidden');

        container.innerHTML = list.map(p => `
            <label class="flex items-center p-3 hover:bg-gray-50 rounded-lg cursor-pointer border border-transparent hover:border-gray-200 transition-all">
                <input type="checkbox"
                       name="participantes[]"
                       value="${p.id}"
                       class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500 checkbox-participante"
                       ${selectedParticipantes.has(p.id) ? 'checked' : ''}>
                <div class="ml-3 flex-1">
                    <div class="font-medium text-gray-900">${p.nome}</div>
                    <div class="text-sm text-gray-500">
                        ${p.email || 'Sem email'}
                        ${p.telefone ? ` • ${p.telefone}` : ''}
                    </div>
                </div>
            </label>
        `).join('');

        // Reattach event listeners
        const checkboxes = document.querySelectorAll('.checkbox-participante');
        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateSelectedCount);
        });
    }

    function updateSelectedCount() {
        const checkboxes = document.querySelectorAll('.checkbox-participante:checked');
        const count = checkboxes.length;
        document.getElementById('selectedCount').textContent = count;
        document.getElementById('btnVincular').disabled = count === 0;

        // Update selectedParticipantes set
        selectedParticipantes.clear();
        checkboxes.forEach(cb => {
            selectedParticipantes.add(parseInt(cb.value));
        });
    }
    @endif
});
</script>
@endsection
