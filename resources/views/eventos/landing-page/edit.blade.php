@extends('layouts.app')

@section('conteudo')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-4">
                    <a href="/eventos/{{ $evento->id }}"
                       class="inline-flex items-center justify-center w-10 h-10 text-gray-600 transition-colors duration-200 rounded-lg hover:bg-gray-100 focus:ring-2 focus:ring-offset-2 focus:ring-gray-400 focus:outline-none"
                       title="Voltar">
                        <i class="fas fa-chevron-left text-xl"></i>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Configurar Landing Page</h1>
                        <p class="text-gray-600 mt-1">{{ $evento->nome }}</p>
                    </div>
                </div>
                @if($evento->landing_page_ativa && $evento->slug)
                <a href="{{ route('landing-page.show', $evento->slug) }}" target="_blank"
                   class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium tracking-wide text-white transition-colors duration-200 rounded-md bg-blue-600 hover:bg-blue-700 focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 focus:shadow-outline focus:outline-none">
                    <i class="fas fa-external-link-alt mr-2"></i>Ver Landing Page
                </a>
                @endif
            </div>
        </div>

        <!-- Formulário de Configuração - Cores e Tema -->
        <form id="form-landing-page" action="{{ route('eventos.landing-page.update', $evento) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Cores e Tema -->
            <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
                <div class="p-6 border-b">
                    <h2 class="text-2xl font-bold text-gray-800">Tema e Cores</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Cor Principal
                            </label>
                            <div class="flex gap-2">
                                <input type="color"
                                       name="cor_principal"
                                       value="{{ $evento->tema->cor_principal ?? '#1a1a1a' }}"
                                       class="h-10 w-20 rounded border border-gray-300 cursor-pointer">
                                <input type="text"
                                       value="{{ $evento->tema->cor_principal ?? '#1a1a1a' }}"
                                       readonly
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Cor de fundo do hero e footer</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Cor dos Botões
                            </label>
                            <div class="flex gap-2">
                                <input type="color"
                                       name="cor_destaque"
                                       value="{{ $evento->tema->cor_destaque ?? '#ad8741' }}"
                                       class="h-10 w-20 rounded border border-gray-300 cursor-pointer">
                                <input type="text"
                                       value="{{ $evento->tema->cor_destaque ?? '#ad8741' }}"
                                       readonly
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Cor dos botões e elementos interativos</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Configurações da Landing Page -->
            <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
                <div class="p-6 border-b">
                    <h2 class="text-2xl font-bold text-gray-800">Configurações</h2>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg mb-6">
                        <div>
                            <p class="font-medium text-gray-800">Landing Page Ativa</p>
                            <p class="text-sm text-gray-600">Permite que o público acesse a página via /{!! $evento->slug ?: 'seu-evento' !!}</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="landing_page_ativa" value="1"
                                   @if($evento->landing_page_ativa) checked @endif
                                   class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            URL Personalizada (Slug)
                        </label>
                        <div class="flex items-center gap-2">
                            <span class="text-gray-600">{{ url('/') }}/</span>
                            <input type="text" name="slug" value="{{ $evento->slug }}"
                                   class="flex-1 pl-4 pr-10 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="meu-evento"
                                   pattern="[a-z0-9-]+"
                                   title="Use apenas letras minúsculas, números e hífens">
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            Use apenas letras minúsculas, números e hífens. Ex: workshop-laravel-2024
                        </p>
                    </div>

                    @if($evento->slug)
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-sm text-gray-700">
                            <i class="fas fa-link mr-2"></i><strong>URL Atual:</strong>
                            <a href="{{ url('/' . $evento->slug) }}" target="_blank" class="text-blue-600 hover:underline">
                                {{ url('/' . $evento->slug) }}
                            </a>
                        </p>
                    </div>
                    @endif
                </div>
            </div>

        <!-- Blocos de Conteúdo -->
        <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
            <div class="p-6 border-b flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Blocos de Conteúdo</h2>
                    <p class="text-sm text-gray-600 mt-1">Gerencie seções de hero, descrição, agenda, banners e mais</p>
                </div>
                <a href="{{ route('eventos.blocos.create', $evento) }}"
                   class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium tracking-wide text-white transition-colors duration-200 rounded-md bg-green-600 hover:bg-green-700 focus:ring-2 focus:ring-offset-2 focus:ring-green-600 focus:shadow-outline focus:outline-none">
                    <i class="fas fa-plus mr-2"></i>Novo Bloco
                </a>
            </div>

            @if($blocos->count() > 0)
            <div class="bg-blue-50 border-b border-blue-200 px-6 py-3">
                <p class="text-sm text-blue-800">
                    <i class="fas fa-grip-vertical mr-2"></i>
                    Arraste os blocos para reordenar
                </p>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Ordem
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tipo
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Conteúdo
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Ações
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="blocos-sortable">
                    @foreach($blocos as $bloco)
                    <tr class="hover:bg-gray-50 cursor-move" data-bloco-id="{{ $bloco->id }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-grip-vertical text-gray-400"></i>
                                <span class="text-sm font-bold text-gray-900">{{ $bloco->ordem + 1 }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $tipos = [
                                    'hero' => ['label' => 'Seção com imagem', 'icon' => 'fa-box', 'color' => 'purple'],
                                    'descricao' => ['label' => 'Seção sem imagem', 'icon' => 'fa-align-left', 'color' => 'blue'],
                                    'agenda' => ['label' => 'Agenda', 'icon' => 'fa-calendar', 'color' => 'green'],
                                    'banner' => ['label' => 'Banner', 'icon' => 'fa-image', 'color' => 'yellow'],
                                    'mapa' => ['label' => 'Mapa', 'icon' => 'fa-map-marker-alt', 'color' => 'red'],
                                    'galeria' => ['label' => 'Galeria', 'icon' => 'fa-images', 'color' => 'pink'],
                                ];
                                $tipo = $tipos[$bloco->tipo] ?? ['label' => $bloco->tipo, 'icon' => 'fa-question', 'color' => 'gray'];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-{{ $tipo['color'] }}-100 text-{{ $tipo['color'] }}-800">
                                <i class="fas {{ $tipo['icon'] }} mr-1"></i>
                                {{ $tipo['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($bloco->ativo)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Ativo
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                <i class="fas fa-times-circle mr-1"></i>Inativo
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-600">
                                @if($bloco->conteudo)
                                    @if(is_array($bloco->conteudo))
                                        {{ count($bloco->conteudo) }} item(ns)
                                    @else
                                        Configurado
                                    @endif
                                @else
                                    <span class="text-gray-400">Sem conteúdo</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('eventos.blocos.edit', [$evento, $bloco]) }}"
                               class="text-yellow-600 hover:text-yellow-900 mr-3">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <form action="{{ route('eventos.blocos.destroy', [$evento, $bloco]) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Deseja realmente excluir este bloco?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-trash"></i> Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="p-12 text-center text-gray-500">
                <i class="fas fa-th-large text-6xl mb-4 text-gray-300"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Nenhum bloco criado ainda</h3>
                <p class="text-sm text-gray-600">
                    Comece adicionando blocos de conteúdo para construir sua landing page.
                </p>
            </div>
            @endif

            <!-- Legenda: Tipos de Blocos -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-4">Tipos de Blocos Disponíveis</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start gap-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 flex-shrink-0">
                            <i class="fas fa-box mr-1"></i>Seção com imagem
                        </span>
                        <div class="text-sm text-gray-600">
                            Título, Imagem, texto
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 flex-shrink-0">
                            <i class="fas fa-align-left mr-1"></i>Seção sem imagem
                        </span>
                        <div class="text-sm text-gray-600">
                            Título e Texto
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 flex-shrink-0">
                            <i class="fas fa-image mr-1"></i>Banner
                        </span>
                        <div class="text-sm text-gray-600">
                            Imagens de destaque
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 flex-shrink-0">
                            <i class="fas fa-map-marker-alt mr-1"></i>Mapa
                        </span>
                        <div class="text-sm text-gray-600">
                            Localização do evento
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulários de Inscrição -->
        <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
            <div class="p-6 border-b flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Formulários de Inscrição</h2>
                    <p class="text-sm text-gray-600 mt-1">Crie formulários personalizados para captar informações dos participantes</p>
                </div>
                <a href="{{ route('eventos.formularios.create', $evento) }}"
                   class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium tracking-wide text-white transition-colors duration-200 rounded-md bg-green-600 hover:bg-green-700 focus:ring-2 focus:ring-offset-2 focus:ring-green-600 focus:shadow-outline focus:outline-none">
                    <i class="fas fa-plus mr-2"></i>Novo Formulário
                </a>
            </div>

            @if($formularios->count() > 0)
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($formularios as $formulario)
                    <div class="bg-gray-50 rounded-lg border border-gray-200 hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-800 mb-1">{{ $formulario->nome }}</h3>
                                    <p class="text-sm text-gray-500">/{{ $evento->slug }}/formulario/{{ $formulario->slug }}</p>
                                </div>
                                @if($formulario->ativo)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>Ativo
                                </span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Inativo
                                </span>
                                @endif
                            </div>

                            <div class="mb-4">
                                <div class="text-sm text-gray-600">
                                    <i class="fas fa-list mr-2"></i>{{ $formulario->campos->count() }} campo(s)
                                </div>
                                <div class="text-sm text-gray-600 mt-1">
                                    <i class="fas fa-inbox mr-2"></i>{{ $formulario->respostas->count() }} resposta(s)
                                </div>
                            </div>

                            <!-- Configuração Landing Page -->
                            <div class="mb-4 pt-4 border-t border-gray-300">
                                <h4 class="text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-globe mr-1"></i>Configuração Landing Page
                                </h4>

                                <!-- Checkbox Exibir na Landing Page -->
                                <div class="mb-3">
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="checkbox"
                                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                               data-formulario-id="{{ $formulario->id }}"
                                               onchange="toggleExibirLandingPage(this)"
                                               {{ $formulario->exibir_landing_page ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-gray-700">Exibir na landing page</span>
                                    </label>
                                </div>

                                <!-- Color Picker para Background -->
                                <div id="bg-color-container-{{ $formulario->id }}"
                                     class="{{ $formulario->exibir_landing_page ? '' : 'hidden' }}">
                                    <label class="block text-xs text-gray-600 mb-1">
                                        <i class="fas fa-palette mr-1"></i>Cor de Fundo do Container
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <input type="color"
                                               id="bg-color-{{ $formulario->id }}"
                                               value="{{ $formulario->background_cor ?? '#ffffff' }}"
                                               class="h-10 w-20 rounded border border-gray-300 cursor-pointer"
                                               onchange="updateBackgroundCor({{ $formulario->id }}, this.value)">
                                        <input type="text"
                                               id="bg-color-text-{{ $formulario->id }}"
                                               value="{{ $formulario->background_cor ?? '#ffffff' }}"
                                               class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               placeholder="#ffffff"
                                               onchange="updateBackgroundCorFromText({{ $formulario->id }}, this.value)">
                                    </div>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('eventos.formularios.edit', [$evento, $formulario]) }}"
                                   class="flex-1 text-center px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 text-sm">
                                    <i class="fas fa-edit mr-1"></i>Editar
                                </a>
                                <a href="{{ route('eventos.formularios.respostas.index', [$evento, $formulario]) }}"
                                   class="flex-1 text-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 text-sm">
                                    <i class="fas fa-eye mr-1"></i>Respostas
                                </a>
                                <form action="{{ route('eventos.formularios.destroy', [$evento, $formulario]) }}"
                                      method="POST"
                                      class="flex-1"
                                      onsubmit="return confirm('Deseja realmente excluir este formulário?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 text-sm">
                                        <i class="fas fa-trash mr-1"></i>Excluir
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="p-12 text-center text-gray-500">
                <i class="fas fa-clipboard-list text-6xl mb-4 text-gray-300"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Nenhum formulário criado ainda</h3>
                <p class="text-sm text-gray-600 mb-6">
                    Crie formulários para coletar informações dos visitantes da landing page.
                </p>
                <a href="{{ route('eventos.formularios.create', $evento) }}"
                   class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    <i class="fas fa-plus mr-2"></i>Criar Primeiro Formulário
                </a>
            </div>
            @endif
        </div>

        <!-- WhatsApp de Contato -->
        <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
            <div class="p-6 border-b">
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fab fa-whatsapp text-green-500 mr-2"></i>WhatsApp de Contato
                </h2>
                <p class="text-sm text-gray-600 mt-1">Configure o número do WhatsApp que aparecerá na landing page</p>
            </div>
            <div class="p-6">
                <div class="max-w-xl">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Número do WhatsApp
                    </label>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-600 px-4 py-3 bg-gray-100 rounded-l-lg border border-r-0 border-gray-300 text-sm font-medium">+55</span>
                        <input type="text"
                               name="whatsapp_contato"
                               value="{{ $evento->whatsapp_oficial ?? '' }}"
                               form="form-landing-page"
                               class="flex-1 px-4 py-3 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="67999999999"
                               pattern="[0-9]{10,11}"
                               title="Digite apenas números (DDD + número). Ex: 67999999999"
                               maxlength="11"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Digite apenas números com DDD. Ex: <strong>67999999999</strong>
                    </p>
                    <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-xs text-green-800">
                            <i class="fab fa-whatsapp mr-1"></i>
                            O botão flutuante do WhatsApp na landing page abrirá conversa direta com este número usando <strong>wa.me</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botões de Ação -->
        <div class="flex justify-end gap-3">
            <a href="/eventos/{{ $evento->id }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                Cancelar
            </a>
            <button type="submit" form="form-landing-page" class="inline-flex items-center justify-center px-6 py-2 text-sm font-medium tracking-wide text-white transition-colors duration-200 rounded-md bg-green-600 hover:bg-green-700 focus:ring-2 focus:ring-offset-2 focus:ring-green-600 focus:shadow-outline focus:outline-none">
                <i class="fas fa-save mr-2"></i>Salvar Configurações
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sortable = document.getElementById('blocos-sortable');

        if (sortable) {
            new Sortable(sortable, {
                animation: 150,
                handle: '.cursor-move',
                ghostClass: 'bg-blue-50',
                onEnd: function(evt) {
                    // Pega a nova ordem dos blocos
                    const blocos = [];
                    sortable.querySelectorAll('tr[data-bloco-id]').forEach((tr, index) => {
                        blocos.push(tr.dataset.blocoId);
                        // Atualiza o número de ordem visualmente
                        tr.querySelector('.text-sm.font-bold').textContent = index + 1;
                    });

                    // Envia a nova ordem para o servidor
                    fetch('{{ route("eventos.blocos.reorder", $evento) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            blocos: blocos
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Mostra feedback visual
                            const toast = document.createElement('div');
                            toast.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
                            toast.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Ordem atualizada!';
                            document.body.appendChild(toast);
                            setTimeout(() => toast.remove(), 2000);
                        }
                    })
                    .catch(error => {
                        console.error('Erro ao reordenar:', error);
                        alert('Erro ao salvar a nova ordem. Tente novamente.');
                    });
                }
            });
        }
    });

    // Funções para gestão de formulários
    function toggleExibirLandingPage(checkbox) {
        const formularioId = checkbox.dataset.formularioId;
        const exibir = checkbox.checked;
        const colorContainer = document.getElementById(`bg-color-container-${formularioId}`);

        // Toggle color picker visibility
        if (exibir) {
            colorContainer.classList.remove('hidden');
        } else {
            colorContainer.classList.add('hidden');
        }

        // Save to backend
        fetch(`/eventos/{{ $evento->id }}/formularios/${formularioId}/landing-page-config`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                exibir_landing_page: exibir
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarToast(exibir ? 'Formulário adicionado à landing page' : 'Formulário removido da landing page', 'success');
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            mostrarToast('Erro ao atualizar configuração', 'error');
            // Revert checkbox on error
            checkbox.checked = !exibir;
        });
    }

    function updateBackgroundCor(formularioId, cor) {
        // Update text input
        document.getElementById(`bg-color-text-${formularioId}`).value = cor;

        // Save to backend
        saveBackgroundCor(formularioId, cor);
    }

    function updateBackgroundCorFromText(formularioId, cor) {
        // Validate hex color
        const hexPattern = /^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/;
        if (!hexPattern.test(cor)) {
            mostrarToast('Cor inválida. Use formato hexadecimal (#ffffff)', 'error');
            return;
        }

        // Update color picker
        document.getElementById(`bg-color-${formularioId}`).value = cor;

        // Save to backend
        saveBackgroundCor(formularioId, cor);
    }

    function saveBackgroundCor(formularioId, cor) {
        fetch(`/eventos/{{ $evento->id }}/formularios/${formularioId}/landing-page-config`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                background_cor: cor
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarToast('Cor de fundo atualizada', 'success');
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            mostrarToast('Erro ao atualizar cor de fundo', 'error');
        });
    }

    function mostrarToast(mensagem, tipo) {
        // Simple toast notification
        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white z-50 ${tipo === 'success' ? 'bg-green-500' : 'bg-red-500'}`;
        toast.textContent = mensagem;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
</script>
@endsection
