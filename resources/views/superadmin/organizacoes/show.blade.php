@extends('layouts.app')

@section('titulo', 'Detalhes da Organização')

@section('conteudo')
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('superadmin.organizacoes.index') }}"
               class="inline-flex items-center justify-center w-10 h-10 text-gray-600 rounded-lg hover:bg-gray-100">
                <i class="fas fa-chevron-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $organizacao->nome }}</h1>
                <p class="text-gray-600 mt-1">Detalhes e estatísticas da organização</p>
            </div>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('superadmin.organizacoes.edit', $organizacao->id) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <i class="fas fa-edit mr-2"></i> Editar
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-600 mb-2">Total de Usuários</p>
            <p class="text-3xl font-bold text-gray-800">{{ $organizacao->users->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-600 mb-2">Total de Eventos</p>
            <p class="text-3xl font-bold text-gray-800">{{ $organizacao->eventos->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-600 mb-2">Plano</p>
            <span class="px-3 py-1 text-sm rounded-full font-medium inline-block
                @if($organizacao->status === 'ativo') bg-green-100 text-green-800
                @else bg-red-100 text-red-800 @endif">
                {{ $organizacao->getPlanoNome() }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Informações Gerais</h2>
            <dl class="space-y-3">
                <div>
                    <dt class="text-sm text-gray-600">Tipo</dt>
                    <dd class="text-gray-900 font-medium">
                        @switch($organizacao->tipo)
                            @case('empresa') Empresa @break
                            @case('instituicao_ensino') Instituição de Ensino @break
                            @case('ong') ONG @break
                            @case('governo') Governo @break
                            @default Outros
                        @endswitch
                    </dd>
                </div>
                @if($organizacao->documento)
                <div>
                    <dt class="text-sm text-gray-600">Documento</dt>
                    <dd class="text-gray-900 font-medium">{{ $organizacao->documento }}</dd>
                </div>
                @endif
                @if($organizacao->data_contratacao)
                <div>
                    <dt class="text-sm text-gray-600">Data de Contratação</dt>
                    <dd class="text-gray-900 font-medium">{{ $organizacao->data_contratacao->format('d/m/Y') }}</dd>
                </div>
                @endif
                @if($organizacao->data_vencimento)
                <div>
                    <dt class="text-sm text-gray-600">Data de Vencimento</dt>
                    <dd class="text-gray-900 font-medium">{{ $organizacao->data_vencimento->format('d/m/Y') }}</dd>
                </div>
                @endif
            </dl>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Contato</h2>
            <dl class="space-y-3">
                @if($organizacao->contato_responsavel)
                <div>
                    <dt class="text-sm text-gray-600">Responsável</dt>
                    <dd class="text-gray-900 font-medium">{{ $organizacao->contato_responsavel }}</dd>
                </div>
                @endif
                @if($organizacao->email_responsavel)
                <div>
                    <dt class="text-sm text-gray-600">Email</dt>
                    <dd class="text-gray-900 font-medium">{{ $organizacao->email_responsavel }}</dd>
                </div>
                @endif
                @if($organizacao->telefone)
                <div>
                    <dt class="text-sm text-gray-600">Telefone</dt>
                    <dd class="text-gray-900 font-medium">{{ $organizacao->telefone }}</dd>
                </div>
                @endif
            </dl>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mt-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800">Usuários ({{ $organizacao->users->count() }})</h2>
            <a href="{{ route('superadmin.organizacoes.users.create', $organizacao->id) }}"
               class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                <i class="fas fa-plus mr-2"></i> Adicionar Usuário
            </a>
        </div>
        @if($organizacao->users->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b">
                    <tr>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Nome</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Email</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Função</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-gray-700">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($organizacao->users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $user->name }}</td>
                        <td class="py-3 px-4">{{ $user->email }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-1 text-xs rounded-full
                                @if($user->role === 'administrador') bg-purple-100 text-purple-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('superadmin.organizacoes.users.edit', [$organizacao->id, $user->id]) }}"
                                   class="text-blue-600 hover:text-blue-800 p-2" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('superadmin.organizacoes.users.destroy', [$organizacao->id, $user->id]) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Tem certeza que deseja excluir este usuário?')">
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
        <p class="text-gray-500 text-center py-8">Nenhum usuário cadastrado</p>
        @endif
    </div>
</div>
@endsection
