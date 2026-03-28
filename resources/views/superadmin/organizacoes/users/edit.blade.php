@extends('layouts.app')

@section('titulo', 'Editar Usuário')

@section('conteudo')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('superadmin.organizacoes.show', $organizacao->id) }}"
           class="inline-flex items-center justify-center w-10 h-10 text-gray-600 rounded-lg hover:bg-gray-100">
            <i class="fas fa-chevron-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Editar Usuário</h1>
            <p class="text-gray-600 mt-1">{{ $organizacao->nome }}</p>
        </div>
    </div>

    <form action="{{ route('superadmin.organizacoes.users.update', [$organizacao->id, $user->id]) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h2 class="text-xl font-bold text-gray-800 border-b pb-3">Dados do Usuário</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nova Senha</label>
                    <input type="password" name="password"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-gray-500">Deixe em branco para manter a senha atual</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar Nova Senha</label>
                    <input type="password" name="password_confirmation"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Função *</label>
                    <select name="role" required class="w-full pl-4 pr-10 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="administrador" {{ old('role', $user->role) === 'administrador' ? 'selected' : '' }}>Administrador</option>
                        <option value="organizador" {{ old('role', $user->role) === 'organizador' ? 'selected' : '' }}>Organizador</option>
                    </select>
                    @error('role')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-gray-500">
                        <strong>Administrador:</strong> Pode gerenciar usuários e todos os eventos da organização<br>
                        <strong>Organizador:</strong> Pode gerenciar apenas os eventos atribuídos a ele
                    </p>
                </div>
            </div>
        </div>

        <div class="flex gap-4 justify-end">
            <a href="{{ route('superadmin.organizacoes.show', $organizacao->id) }}"
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Cancelar
            </a>
            <button type="submit"
                    class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-2 rounded-lg">
                Salvar Alterações
            </button>
        </div>
    </form>
</div>
@endsection
