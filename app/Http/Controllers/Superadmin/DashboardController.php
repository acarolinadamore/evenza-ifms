<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Organizacao;
use App\Models\User;
use App\Models\Evento;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_organizacoes' => Organizacao::count(),
            'organizacoes_ativas' => Organizacao::where('status', 'ativo')->count(),
            'total_usuarios' => User::whereNotNull('organizacao_id')->count(),
            'total_eventos' => Evento::count(),
        ];

        $organizacoes_recentes = Organizacao::latest()->take(5)->get();

        return view('superadmin.dashboard', compact('stats', 'organizacoes_recentes'));
    }
}
