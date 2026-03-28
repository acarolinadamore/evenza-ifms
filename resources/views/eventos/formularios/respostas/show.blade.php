@extends('layouts.app')

@section('conteudo')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-4 mb-4">
                <a href="{{ route('eventos.formularios.respostas.index', [$evento, $formulario]) }}"
                   class="inline-flex items-center justify-center w-10 h-10 text-gray-600 transition-colors duration-200 rounded-lg hover:bg-gray-100 focus:ring-2 focus:ring-offset-2 focus:ring-gray-400 focus:outline-none"
                   title="Voltar">
                    <i class="fas fa-chevron-left text-xl"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Detalhes da Resposta</h1>
                    <p class="text-gray-600 mt-1">{{ $formulario->nome }}</p>
                </div>
            </div>
        </div>

        <!-- Informações da Resposta -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-6">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">Informações de Envio</h2>
            </div>
            <div class="p-6">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Data e Hora da Resposta</p>
                    <p class="text-base text-gray-900">{{ $resposta->created_at->format('d/m/Y H:i:s') }}</p>
                </div>
            </div>
        </div>

        <!-- Respostas dos Campos -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">Respostas</h2>
            </div>
            <div class="p-6">
                <div class="space-y-6">
                    @foreach($formulario->campos as $campo)
                        @php
                            $valor = $resposta->valores->firstWhere('campo_id', $campo->id);
                        @endphp
                        <div class="border-b border-gray-200 pb-4 last:border-b-0 last:pb-0">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $campo->label }}
                                @if($campo->obrigatorio)
                                    <span class="text-red-500">*</span>
                                @endif
                            </label>
                            @if($valor)
                                @if($campo->tipo === 'textarea')
                                    <div class="bg-gray-50 rounded-lg p-4 text-gray-800 whitespace-pre-wrap">{{ $valor->valor }}</div>
                                @elseif($campo->tipo === 'checkbox')
                                    <div class="bg-gray-50 rounded-lg p-4">
                                        @if(is_array(json_decode($valor->valor, true)))
                                            <ul class="list-disc list-inside space-y-1">
                                                @foreach(json_decode($valor->valor, true) as $opcao)
                                                    <li class="text-gray-800">{{ $opcao }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p class="text-gray-800">{{ $valor->valor }}</p>
                                        @endif
                                    </div>
                                @else
                                    <div class="bg-gray-50 rounded-lg p-4 text-gray-800">{{ $valor->valor }}</div>
                                @endif
                            @else
                                <p class="text-gray-400 italic">Não respondido</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Ações -->
        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('eventos.formularios.respostas.index', [$evento, $formulario]) }}"
               class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Voltar
            </a>
            <form action="{{ route('eventos.formularios.respostas.destroy', [$evento, $formulario, $resposta]) }}"
                  method="POST"
                  onsubmit="return confirm('Deseja realmente excluir esta resposta?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                    <i class="fas fa-trash mr-2"></i>Excluir Resposta
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
