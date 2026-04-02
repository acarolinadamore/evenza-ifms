@extends('layouts.app')

@section('titulo', 'Eventos')

@section('conteudo')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-5xl font-bold text-gray-800 mb-2 font-titulo">Eventos</h1>
        <a href="/eventos/novo" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium tracking-wide text-white transition-colors duration-200 rounded-md bg-green-600 hover:bg-green-700 focus:ring-2 focus:ring-offset-2 focus:ring-green-600 focus:shadow-outline focus:outline-none">
            <i class="fas fa-plus mr-2"></i>Novo Evento
        </a>
    </div>

    <div class="flex flex-col">
        <div class="overflow-x-auto">
            <div class="inline-block min-w-full">
                <div class="overflow-hidden border rounded-lg">
                    <table class="min-w-full" style="table-layout: auto;">
                        <thead class="bg-neutral-50">
                            <tr class="text-neutral-500">
                                <th class="px-5 py-3 text-xs font-medium text-left uppercase cursor-pointer hover:bg-neutral-100" style="width: 20%;" onclick="sortTable(0)">
                                    Nome <i class="fas fa-sort ml-1 text-gray-300" id="sortIcon0"></i>
                                </th>
                                <th class="px-5 py-3 text-xs font-medium text-left uppercase cursor-pointer hover:bg-neutral-100" style="width: 15%;" onclick="sortTable(1)">
                                    Data do Evento <i class="fas fa-sort ml-1 text-gray-300" id="sortIcon1"></i>
                                </th>
                                <th class="px-5 py-3 text-xs font-medium text-left uppercase" style="width: 15%;">Local</th>
                                <th class="px-5 py-3 text-xs font-medium text-left uppercase" style="width: 12%;">Status</th>
                                <th class="px-5 py-3 text-xs font-medium text-left uppercase" style="width: 13%;">Participantes</th>
                                <th class="px-5 py-3 text-xs font-medium text-center uppercase sticky right-0 bg-neutral-50 z-20" style="box-shadow: -4px 0 6px -1px rgba(0, 0, 0, 0.1);">Ações</th>
                            </tr>
                            <tr class="bg-white">
                                <th class="px-2 py-3">
                                    <input type="text" id="searchNome" placeholder="Buscar nome..."
                                           class="w-full px-3 py-2 text-xs font-normal bg-gray-50 border-0 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                                </th>
                                <th class="px-2 py-3">
                                    <input type="text" id="searchData" placeholder="dd/mm/aaaa" maxlength="10"
                                           class="w-full px-3 py-2 text-xs font-normal bg-gray-50 border-0 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                                </th>
                                <th class="px-2 py-3">
                                    <input type="text" id="searchLocal" placeholder="Buscar local..."
                                           class="w-full px-3 py-2 text-xs font-normal bg-gray-50 border-0 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                                </th>
                                <th class="px-2 py-3">
                                    <select id="searchStatus" style="
                                        background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23666%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e');
                                        background-repeat: no-repeat;
                                        background-position: right 0.5rem center;
                                        background-size: 1.2em;
                                        padding-right: 2rem;
                                    " class="w-full h-9 px-3 py-2 text-xs font-normal bg-gray-50 border border-gray-200 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white focus:border-blue-500 hover:bg-white hover:border-gray-300 transition-all cursor-pointer appearance-none">
                                        <option value="" class="bg-white py-2 px-3 hover:bg-blue-50">Todos</option>
                                        <option value="rascunho" class="bg-white py-2 px-3 hover:bg-blue-50">Rascunho</option>
                                        <option value="publicado" class="bg-white py-2 px-3 hover:bg-blue-50">Publicado</option>
                                        <option value="inscricoes_encerradas" class="bg-white py-2 px-3 hover:bg-blue-50">Inscrições Encerradas</option>
                                        <option value="finalizado" class="bg-white py-2 px-3 hover:bg-blue-50">Finalizado</option>
                                        <option value="cancelado" class="bg-white py-2 px-3 hover:bg-blue-50">Cancelado</option>
                                    </select>
                                </th>
                                <th class="px-2 py-3">
                                    <input type="text" id="searchParticipantes" placeholder="Buscar..."
                                           class="w-full px-3 py-2 text-xs font-normal bg-gray-50 border-0 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                                </th>
                                <th class="px-2 py-3 sticky right-0 bg-white z-20" style="box-shadow: -4px 0 6px -1px rgba(0, 0, 0, 0.1);"></th>
                            </tr>
                        </thead>
                        <tbody id="eventosTableBody">
                            <tr id="noResultsRow" style="display: none;">
                                <td colspan="6" class="px-5 py-8 text-center text-gray-400 text-sm">
                                    Nenhum resultado encontrado
                                </td>
                            </tr>
                            @foreach ($eventos as $evento)
                            <tr class="text-neutral-800 data-row hover:bg-neutral-50" data-status="{{ $evento->status }}">
                                <td class="px-5 py-4 text-sm whitespace-nowrap align-middle">
                                    <a href="/eventos/{{ $evento->id }}" class="text-blue-600 hover:underline font-medium">
                                        {{ $evento->nome }}
                                    </a>
                                </td>
                                <td class="px-5 py-4 text-sm align-middle">
                                    @if($evento->data_evento)
                                        @php
                                            $dataEvento = \Carbon\Carbon::parse($evento->data_evento)->startOfDay();
                                            $hoje = \Carbon\Carbon::now()->startOfDay();
                                            $diasRestantes = (int) $hoje->diffInDays($dataEvento, false);
                                        @endphp
                                        <div class="flex items-center gap-2">
                                            <span class="whitespace-nowrap">{{ date('d/m/Y', strtotime($evento->data_evento)) }}</span>
                                            @if($diasRestantes > 0)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 whitespace-nowrap">
                                                    Faltam {{ $diasRestantes }} dia{{ $diasRestantes > 1 ? 's' : '' }}
                                                </span>
                                            @elseif($diasRestantes == 0)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 whitespace-nowrap">
                                                    Hoje
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs">Não definida</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-sm align-middle">
                                    @php
                                        $textoLocal = '';
                                        if($evento->local && $evento->endereco) {
                                            $textoLocal = $evento->local . ' - ' . $evento->endereco;
                                        } elseif($evento->local) {
                                            $textoLocal = $evento->local;
                                        } elseif($evento->endereco) {
                                            $textoLocal = $evento->endereco;
                                        }
                                    @endphp
                                    @if($textoLocal)
                                        <div class="flex items-start gap-2">
                                            <div class="flex-1 min-w-0">
                                                <div class="line-clamp-2 text-gray-700">
                                                    {{ $textoLocal }}
                                                </div>
                                            </div>
                                            @if(strlen($textoLocal) > 50)
                                            <button onclick="mostrarEnderecoModal('{{ addslashes($evento->nome) }}', '{{ addslashes($evento->local ?? '') }}', '{{ addslashes($evento->endereco ?? '') }}')"
                                                    class="flex-shrink-0 text-blue-600 hover:text-blue-800 p-1 rounded hover:bg-blue-50 transition-colors"
                                                    title="Ver endereço completo">
                                                <i class="fas fa-expand-alt text-xs"></i>
                                            </button>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-sm whitespace-nowrap align-middle">
                                    @if($evento->status == 'rascunho')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Rascunho
                                        </span>
                                    @elseif($evento->status == 'publicado')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Publicado
                                        </span>
                                    @elseif($evento->status == 'inscricoes_encerradas')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Inscrições Encerradas
                                        </span>
                                    @elseif($evento->status == 'finalizado')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Finalizado
                                        </span>
                                    @elseif($evento->status == 'cancelado')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Cancelado
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-sm whitespace-nowrap">
                                    @php
                                        $inscritos = $evento->participantes->count();
                                        $capacidade = $evento->capacidade;
                                    @endphp

                                    @if($capacidade)
                                        @php
                                            $percentual = ($inscritos / $capacidade) * 100;
                                        @endphp

                                        @if($percentual >= 100)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Esgotado ({{ $inscritos }}/{{ $capacidade }})
                                            </span>
                                        @else
                                            <span class="text-sm text-gray-600 font-normal">{{ $inscritos }}/{{ $capacidade }} vagas</span>
                                        @endif
                                    @else
                                        <span class="text-sm text-gray-600 font-normal">{{ $inscritos }} inscritos</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-sm font-medium sticky right-0 bg-white z-30" style="box-shadow: -4px 0 6px -1px rgba(0, 0, 0, 0.1);">
                                    <div class="flex justify-center gap-2">
                                        <a href="/eventos/{{ $evento->id }}"
                                           class="text-blue-600 hover:text-blue-800 p-2" title="Visualizar">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="/eventos/editar/{{ $evento->id }}"
                                           class="text-yellow-600 hover:text-yellow-800 p-2" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="/eventos/excluir" method="post" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $evento->id }}">
                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-800 p-2" title="Excluir"
                                                    onclick="return confirm('Deseja excluir este evento?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Endereço Completo -->
<div id="enderecoModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4" onclick="fecharEnderecoModal(event)">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full" onclick="event.stopPropagation()">
        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="flex items-center justify-center w-10 h-10 bg-blue-100 rounded-full">
                    <i class="fas fa-map-marker-alt text-blue-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900" id="modalEventoNome">Localização do Evento</h3>
                    <p class="text-xs text-gray-500">Detalhes completos</p>
                </div>
            </div>
            <button onclick="fecharEnderecoModal()" class="text-gray-400 hover:text-gray-600 transition-colors p-1">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-4 space-y-4">
            <!-- Local -->
            <div id="modalLocalContainer" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-building mr-2 text-gray-400"></i>Local
                </label>
                <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                    <p class="text-sm text-gray-900" id="modalLocal"></p>
                </div>
            </div>

            <!-- Endereço -->
            <div id="modalEnderecoContainer" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-map-marked-alt mr-2 text-gray-400"></i>Endereço
                </label>
                <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                    <p class="text-sm text-gray-900" id="modalEndereco"></p>
                </div>
            </div>

            <!-- Botão de copiar -->
            <div class="flex items-center gap-2 pt-2">
                <button onclick="copiarEndereco()"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                    <i class="fas fa-copy mr-2"></i>Copiar endereço
                </button>
                <button onclick="abrirMapa()"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-map mr-2"></i>Abrir no Google Maps
                </button>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
            <button onclick="fecharEnderecoModal()"
                    class="w-full inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                Fechar
            </button>
        </div>
    </div>
</div>

<script>
// Variáveis globais para o modal de endereço
let enderecoAtual = {
    evento: '',
    local: '',
    endereco: ''
};

// Funções do Modal de Endereço
function mostrarEnderecoModal(nomeEvento, local, endereco) {
    const modal = document.getElementById('enderecoModal');
    const modalEventoNome = document.getElementById('modalEventoNome');
    const modalLocal = document.getElementById('modalLocal');
    const modalEndereco = document.getElementById('modalEndereco');
    const modalLocalContainer = document.getElementById('modalLocalContainer');
    const modalEnderecoContainer = document.getElementById('modalEnderecoContainer');

    // Armazenar dados atuais
    enderecoAtual = { evento: nomeEvento, local: local, endereco: endereco };

    // Preencher modal
    modalEventoNome.textContent = nomeEvento;

    // Mostrar/ocultar seções baseado no que tem conteúdo
    if (local) {
        modalLocal.textContent = local;
        modalLocalContainer.classList.remove('hidden');
    } else {
        modalLocalContainer.classList.add('hidden');
    }

    if (endereco) {
        modalEndereco.textContent = endereco;
        modalEnderecoContainer.classList.remove('hidden');
    } else {
        modalEnderecoContainer.classList.add('hidden');
    }

    // Mostrar modal
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function fecharEnderecoModal(event) {
    // Se o evento for passado e não for clique no backdrop, não fechar
    if (event && event.target !== event.currentTarget) {
        return;
    }

    const modal = document.getElementById('enderecoModal');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

function copiarEndereco() {
    let textoParaCopiar = '';

    if (enderecoAtual.local) {
        textoParaCopiar += enderecoAtual.local;
    }

    if (enderecoAtual.endereco) {
        if (textoParaCopiar) textoParaCopiar += '\n';
        textoParaCopiar += enderecoAtual.endereco;
    }

    if (navigator.clipboard) {
        navigator.clipboard.writeText(textoParaCopiar).then(() => {
            // Feedback visual
            const btn = event.target.closest('button');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check mr-2"></i>Copiado!';
            btn.classList.add('bg-green-50', 'border-green-300', 'text-green-700');

            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.classList.remove('bg-green-50', 'border-green-300', 'text-green-700');
            }, 2000);
        }).catch(err => {
            alert('Erro ao copiar: ' + err);
        });
    } else {
        // Fallback para navegadores antigos
        const textarea = document.createElement('textarea');
        textarea.value = textoParaCopiar;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        alert('Endereço copiado!');
    }
}

function abrirMapa() {
    let query = '';

    if (enderecoAtual.local) {
        query = enderecoAtual.local;
    }

    if (enderecoAtual.endereco) {
        if (query) query += ', ';
        query += enderecoAtual.endereco;
    }

    if (query) {
        const url = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(query)}`;
        window.open(url, '_blank');
    }
}

// Fechar modal com tecla ESC
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        fecharEnderecoModal();
    }
});

let sortDirections = [0, 0]; // 0 = não ordenado, 1 = crescente, -1 = decrescente

function sortTable(columnIndex) {
    const tableBody = document.getElementById('eventosTableBody');
    const rows = Array.from(tableBody.getElementsByTagName('tr')).filter(row => row.classList.contains('data-row'));
    const sortIcon = document.getElementById('sortIcon' + columnIndex);

    // Atualizar direção da ordenação
    sortDirections[columnIndex] = sortDirections[columnIndex] === 1 ? -1 : 1;

    // Atualizar todos os ícones
    for (let i = 0; i < 2; i++) {
        const icon = document.getElementById('sortIcon' + i);
        if (i === columnIndex) {
            icon.className = sortDirections[i] === 1 ? 'fas fa-arrow-up ml-1 text-blue-600' : 'fas fa-arrow-down ml-1 text-blue-600';
        } else {
            icon.className = 'fas fa-sort ml-1 text-gray-300';
            sortDirections[i] = 0;
        }
    }

    rows.sort((a, b) => {
        let aValue = a.getElementsByTagName('td')[columnIndex].textContent.trim();
        let bValue = b.getElementsByTagName('td')[columnIndex].textContent.trim();

        // Para data, converter para formato comparável
        if (columnIndex === 1) {
            const aDate = aValue.split('/').reverse().join('');
            const bDate = bValue.split('/').reverse().join('');
            return sortDirections[columnIndex] * aDate.localeCompare(bDate);
        }

        return sortDirections[columnIndex] * aValue.localeCompare(bValue);
    });

    // Reordenar as linhas na tabela
    const noResultsRow = document.getElementById('noResultsRow');
    rows.forEach(row => tableBody.appendChild(row));
    tableBody.insertBefore(noResultsRow, tableBody.firstChild);
}

document.addEventListener('DOMContentLoaded', function() {
    const searchNome = document.getElementById('searchNome');
    const searchData = document.getElementById('searchData');
    const searchLocal = document.getElementById('searchLocal');
    const searchStatus = document.getElementById('searchStatus');
    const searchParticipantes = document.getElementById('searchParticipantes');
    const tableBody = document.getElementById('eventosTableBody');
    const rows = tableBody.getElementsByTagName('tr');

    // Máscara de data
    searchData.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.substring(0, 2) + '/' + value.substring(2);
        }
        if (value.length >= 5) {
            value = value.substring(0, 5) + '/' + value.substring(5, 9);
        }
        e.target.value = value;
    });

    function filterTable() {
        const nomeValue = searchNome.value.toLowerCase();
        const dataValue = searchData.value.toLowerCase();
        const localValue = searchLocal.value.toLowerCase();
        const statusValue = searchStatus.value.toLowerCase();
        const participantesValue = searchParticipantes.value.toLowerCase();
        let visibleCount = 0;

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];

            // Pular a linha de "nenhum resultado"
            if (row.id === 'noResultsRow') continue;

            const cells = row.getElementsByTagName('td');

            if (cells.length > 0) {
                const nome = cells[0].textContent.toLowerCase();
                const data = cells[1].textContent.toLowerCase();
                const local = cells[2].textContent.toLowerCase();
                const status = row.getAttribute('data-status').toLowerCase();
                const participantes = cells[4].textContent.toLowerCase();

                const matchNome = nome.includes(nomeValue);
                const matchData = data.includes(dataValue);
                const matchLocal = local.includes(localValue);
                const matchStatus = statusValue === '' || status === statusValue;
                const matchParticipantes = participantes.includes(participantesValue);

                if (matchNome && matchData && matchLocal && matchStatus && matchParticipantes) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            }
        }

        // Mostrar/ocultar mensagem de "nenhum resultado"
        const noResultsRow = document.getElementById('noResultsRow');
        if (visibleCount === 0) {
            noResultsRow.style.display = '';
        } else {
            noResultsRow.style.display = 'none';
        }
    }

    searchNome.addEventListener('keyup', filterTable);
    searchData.addEventListener('keyup', filterTable);
    searchLocal.addEventListener('keyup', filterTable);
    searchStatus.addEventListener('change', filterTable);
    searchParticipantes.addEventListener('keyup', filterTable);
});
</script>
@endsection