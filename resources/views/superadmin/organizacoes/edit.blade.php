@extends('layouts.app')

@section('titulo', 'Editar Organização')

@section('conteudo')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('superadmin.organizacoes.index') }}"
           class="inline-flex items-center justify-center w-10 h-10 text-gray-600 rounded-lg hover:bg-gray-100">
            <i class="fas fa-chevron-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-gray-800">Editar Organização</h1>
    </div>

    <form action="{{ route('superadmin.organizacoes.update', $organizacao->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h2 class="text-xl font-bold text-gray-800 border-b pb-3">Dados da Organização</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome *</label>
                    <input type="text" name="nome" value="{{ old('nome', $organizacao->nome) }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('nome')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo *</label>
                    <select name="tipo" required class="w-full pl-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" style="padding-right: 3rem;">
                        <option value="empresa" {{ $organizacao->tipo === 'empresa' ? 'selected' : '' }}>Empresa</option>
                        <option value="instituicao_ensino" {{ $organizacao->tipo === 'instituicao_ensino' ? 'selected' : '' }}>Instituição de Ensino</option>
                        <option value="ong" {{ $organizacao->tipo === 'ong' ? 'selected' : '' }}>ONG</option>
                        <option value="governo" {{ $organizacao->tipo === 'governo' ? 'selected' : '' }}>Governo</option>
                        <option value="outros" {{ $organizacao->tipo === 'outros' ? 'selected' : '' }}>Outros</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">CNPJ/CPF</label>
                    <input type="text" name="documento" value="{{ old('documento', $organizacao->documento) }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Plano *</label>
                    <select name="status" required class="w-full pl-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" style="padding-right: 3rem;">
                        <option value="ativo" {{ $organizacao->status === 'ativo' ? 'selected' : '' }}>Evenza Pro - R$ 49/mês</option>
                        <option value="inativo" {{ $organizacao->status === 'inativo' ? 'selected' : '' }}>Sem Plano (Inativo)</option>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Evenza Pro inclui: eventos ilimitados, landing pages personalizadas e gestão completa</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data Contratação</label>
                    <input type="date" name="data_contratacao" value="{{ old('data_contratacao', $organizacao->data_contratacao?->format('Y-m-d')) }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data Vencimento</label>
                    <input type="date" name="data_vencimento" value="{{ old('data_vencimento', $organizacao->data_vencimento?->format('Y-m-d')) }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome do Responsável</label>
                    <input type="text" name="contato_responsavel" value="{{ old('contato_responsavel', $organizacao->contato_responsavel) }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Responsável</label>
                    <input type="email" name="email_responsavel" value="{{ old('email_responsavel', $organizacao->email_responsavel) }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telefone do Responsável</label>
                    <input type="text" name="telefone" value="{{ old('telefone', $organizacao->telefone) }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <div class="flex gap-4 justify-end">
            <a href="{{ route('superadmin.organizacoes.index') }}"
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Cancelar
            </a>
            <button type="submit"
                    class="bg-gradient-to-r from-[#8a6d35] to-[#ad8741] hover:from-[#6d5429] hover:to-[#8a6d35] text-white px-6 py-2 rounded-lg">
                Salvar Alterações
            </button>
        </div>
    </form>
</div>
@endsection
