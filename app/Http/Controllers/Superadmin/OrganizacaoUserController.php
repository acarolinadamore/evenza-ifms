<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Organizacao;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OrganizacaoUserController extends Controller
{
    public function create($organizacao_id)
    {
        $organizacao = Organizacao::findOrFail($organizacao_id);
        return view('superadmin.organizacoes.users.create', compact('organizacao'));
    }

    public function store(Request $request, $organizacao_id)
    {
        $organizacao = Organizacao::findOrFail($organizacao_id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:administrador,organizador',
        ], [
            'name.required' => 'O nome é obrigatório.',
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'O email deve ser válido.',
            'email.unique' => 'Este email já está cadastrado.',
            'password.required' => 'A senha é obrigatória.',
            'password.min' => 'A senha deve ter no mínimo 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não corresponde.',
            'role.required' => 'A função é obrigatória.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'organizacao_id' => $organizacao->id,
        ]);

        return redirect()
            ->route('superadmin.organizacoes.show', $organizacao->id)
            ->with('sucesso', 'Usuário adicionado com sucesso!');
    }

    public function edit($organizacao_id, $user_id)
    {
        $organizacao = Organizacao::findOrFail($organizacao_id);
        $user = User::where('organizacao_id', $organizacao_id)->findOrFail($user_id);

        return view('superadmin.organizacoes.users.edit', compact('organizacao', 'user'));
    }

    public function update(Request $request, $organizacao_id, $user_id)
    {
        $organizacao = Organizacao::findOrFail($organizacao_id);
        $user = User::where('organizacao_id', $organizacao_id)->findOrFail($user_id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:administrador,organizador',
        ], [
            'name.required' => 'O nome é obrigatório.',
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'O email deve ser válido.',
            'email.unique' => 'Este email já está cadastrado.',
            'password.min' => 'A senha deve ter no mínimo 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não corresponde.',
            'role.required' => 'A função é obrigatória.',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()
            ->route('superadmin.organizacoes.show', $organizacao->id)
            ->with('sucesso', 'Usuário atualizado com sucesso!');
    }

    public function destroy($organizacao_id, $user_id)
    {
        $organizacao = Organizacao::findOrFail($organizacao_id);
        $user = User::where('organizacao_id', $organizacao_id)->findOrFail($user_id);

        // Não permitir excluir o próprio usuário logado
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('superadmin.organizacoes.show', $organizacao->id)
                ->with('erro', 'Você não pode excluir sua própria conta.');
        }

        $user->delete();

        return redirect()
            ->route('superadmin.organizacoes.show', $organizacao->id)
            ->with('sucesso', 'Usuário excluído com sucesso!');
    }
}
