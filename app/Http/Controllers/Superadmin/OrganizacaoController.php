<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Organizacao;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class OrganizacaoController extends Controller
{
    public function index()
    {
        $organizacoes = Organizacao::withCount(['users', 'eventos'])->orderBy('nome', 'asc')->get();
        return view('superadmin.organizacoes.index', ['organizacoes' => $organizacoes]);
    }

    public function create()
    {
        return view('superadmin.organizacoes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|in:empresa,instituicao_ensino,ong,governo,outros',
            'status' => 'required|in:ativo,inativo',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|string|email|max:255|unique:users,email',
            'admin_password' => 'required|string|min:8|confirmed',
        ]);

        $organizacao = Organizacao::create([
            'nome' => $request->nome,
            'tipo' => $request->tipo,
            'documento' => $request->documento,
            'status' => $request->status,
            'data_contratacao' => $request->data_contratacao,
            'data_vencimento' => $request->data_vencimento,
            'contato_responsavel' => $request->contato_responsavel,
            'email_responsavel' => $request->email_responsavel,
            'telefone' => $request->telefone,
        ]);

        User::create([
            'name' => $request->admin_name,
            'email' => $request->admin_email,
            'password' => Hash::make($request->admin_password),
            'role' => 'administrador',
            'organizacao_id' => $organizacao->id,
        ]);

        return redirect()->route('superadmin.organizacoes.index')->with('sucesso', 'Organização criada com sucesso!');
    }

    public function show($id)
    {
        $organizacao = Organizacao::with(['users', 'eventos'])->findOrFail($id);
        return view('superadmin.organizacoes.show', ['organizacao' => $organizacao]);
    }

    public function edit($id)
    {
        $organizacao = Organizacao::findOrFail($id);
        return view('superadmin.organizacoes.edit', ['organizacao' => $organizacao]);
    }

    public function update(Request $request, $id)
    {
        $organizacao = Organizacao::findOrFail($id);

        $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|in:empresa,instituicao_ensino,ong,governo,outros',
            'status' => 'required|in:ativo,inativo',
        ]);

        $organizacao->update([
            'nome' => $request->nome,
            'tipo' => $request->tipo,
            'documento' => $request->documento,
            'status' => $request->status,
            'data_contratacao' => $request->data_contratacao,
            'data_vencimento' => $request->data_vencimento,
            'contato_responsavel' => $request->contato_responsavel,
            'email_responsavel' => $request->email_responsavel,
            'telefone' => $request->telefone,
        ]);

        return redirect()->route('superadmin.organizacoes.index')->with('sucesso', 'Organização atualizada com sucesso!');
    }

    public function destroy($id)
    {
        $organizacao = Organizacao::findOrFail($id);
        $organizacao->delete();
        return redirect()->route('superadmin.organizacoes.index')->with('sucesso', 'Organização excluída com sucesso!');
    }
}
