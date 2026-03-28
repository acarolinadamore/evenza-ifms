@extends('layouts.app')

@section('titulo', 'Gerenciar Organizações')

@section('conteudo')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Organizações</h1>
        <p class="text-gray-600 mt-2">Gerenciar todas as organizações do sistema</p>
    </div>
    <a href="{{ route('superadmin.organizacoes.create') }}"
       class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-lg transition-all inline-flex items-center">
        <i class="fas fa-plus mr-2"></i>
        Nova Organização
    </a>
</div>

@if($organizacoes->count() > 0)
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-700">Nome</th>
                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-700">Tipo</th>
                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-700">Plano</th>
                <th class="text-center py-4 px-6 text-sm font-semibold text-gray-700">Usuários</th>
                <th class="text-center py-4 px-6 text-sm font-semibold text-gray-700">Eventos</th>
                <th class="text-center py-4 px-6 text-sm font-semibold text-gray-700">Ações</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($organizacoes as $org)
            <tr class="hover:bg-gray-50">
                <td class="py-4 px-6">
                    <a href="{{ route('superadmin.organizacoes.show', $org->id) }}" class="text-blue-600 hover:underline font-medium">
                        {{ $org->nome }}
                    </a>
                    @if($org->documento)
                    <p class="text-xs text-gray-500">{{ $org->documento }}</p>
                    @endif
                </td>
                <td class="py-4 px-6 text-sm text-gray-600">
                    @switch($org->tipo)
                        @case('empresa') Empresa @break
                        @case('instituicao_ensino') Instituição de Ensino @break
                        @case('ong') ONG @break
                        @case('governo') Governo @break
                        @default Outros
                    @endswitch
                </td>
                <td class="py-4 px-6">
                    <span class="px-3 py-1 text-xs rounded-full font-medium
                        @if($org->status === 'ativo') bg-blue-100 text-blue-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ $org->getPlanoNome() }}
                    </span>
                    @if($org->status === 'ativo')
                    <span class="text-xs text-gray-500 ml-2">R$ 49/mês</span>
                    @endif
                </td>
                <td class="py-4 px-6 text-center">
                    <span class="text-sm">{{ $org->users_count }}</span>
                </td>
                <td class="py-4 px-6 text-center">
                    <span class="text-sm">{{ $org->eventos_count }}</span>
                </td>
                <td class="py-4 px-6">
                    <div class="flex justify-center gap-2">
                        <a href="{{ route('superadmin.organizacoes.show', $org->id) }}"
                           class="text-blue-600 hover:text-blue-800 p-2" title="Visualizar">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('superadmin.organizacoes.edit', $org->id) }}"
                           class="text-gray-600 hover:text-gray-800 p-2" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('superadmin.organizacoes.destroy', $org->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Tem certeza que deseja excluir esta organização? Todos os usuários e eventos serão excluídos também!')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 p-2" title="Excluir">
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
@else
<div class="bg-white rounded-lg shadow p-12 text-center">
    <i class="fas fa-building text-6xl text-gray-300 mb-4"></i>
    <p class="text-gray-500 text-lg mb-4">Nenhuma organização cadastrada ainda.</p>
    <a href="{{ route('superadmin.organizacoes.create') }}" class="text-blue-600 hover:underline">
        Cadastrar primeira organização
    </a>
</div>
@endif
@endsection
