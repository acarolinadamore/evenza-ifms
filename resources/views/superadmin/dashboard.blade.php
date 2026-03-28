@extends('layouts.app')

@section('titulo', 'Super Admin - Dashboard')

@section('conteudo')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Painel - Super Admin</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-2">Total de Organizações</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['total_organizacoes'] }}</p>
            </div>
            <div class="w-16 h-16 bg-[#AD8741] bg-opacity-10 rounded-full flex items-center justify-center">
                <i class="fas fa-building text-2xl text-[#AD8741]"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-2">Organizações Ativas</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['organizacoes_ativas'] }}</p>
            </div>
            <div class="w-16 h-16 bg-[#AD8741] bg-opacity-10 rounded-full flex items-center justify-center">
                <i class="fas fa-check-circle text-2xl text-[#AD8741]"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-2">Total de Usuários</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['total_usuarios'] }}</p>
            </div>
            <div class="w-16 h-16 bg-[#AD8741] bg-opacity-10 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-2xl text-[#AD8741]"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-2">Total de Eventos</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['total_eventos'] }}</p>
            </div>
            <div class="w-16 h-16 bg-[#AD8741] bg-opacity-10 rounded-full flex items-center justify-center">
                <i class="fas fa-calendar text-2xl text-[#AD8741]"></i>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Organizações Recentes</h2>
        <a href="{{ route('superadmin.organizacoes.index') }}" class="text-blue-600 hover:text-blue-700">
            Ver todas <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>

    @if($organizacoes_recentes->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Nome</th>
                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Tipo</th>
                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Plano</th>
                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Status</th>
                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Criado em</th>
                </tr>
            </thead>
            <tbody>
                @foreach($organizacoes_recentes as $org)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-3 px-4">
                        <a href="{{ route('superadmin.organizacoes.show', $org->id) }}" class="text-blue-600 hover:underline font-medium">
                            {{ $org->nome }}
                        </a>
                    </td>
                    <td class="py-3 px-4 text-sm text-gray-600">
                        @switch($org->tipo)
                            @case('empresa') Empresa @break
                            @case('instituicao_ensino') Instituição de Ensino @break
                            @case('ong') ONG @break
                            @case('governo') Governo @break
                            @default Outros
                        @endswitch
                    </td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            @if($org->status === 'ativo') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $org->getPlanoNome() }}
                        </span>
                    </td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            @if($org->status === 'ativo') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($org->status) }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-sm text-gray-600">
                        {{ $org->created_at->format('d/m/Y') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-gray-500 text-center py-8">Nenhuma organização cadastrada ainda.</p>
    @endif
</div>
@endsection
