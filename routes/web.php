<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventosController;
use App\Http\Controllers\ParticipantesController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\FormularioPublicoController;
use App\Http\Controllers\EventoLandingPageController;
use App\Http\Controllers\EventoBlocoController;
use App\Http\Controllers\EventoFormularioController;
use App\Http\Controllers\FormularioRespostaController;
use App\Http\Controllers\CompartilhamentoController;
use App\Http\Controllers\EventoOrganizadorController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', function () {
    return redirect('/site');
});

Route::get('/site', function () {
    return view('site');
})->name('site');

// Auth routes
require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/painel', [DashboardController::class, 'index'])->name('painel');

    Route::get('/eventos', [EventosController::class, 'index']);
    Route::get('/eventos/novo', [EventosController::class, 'create']);
    Route::get('/eventos/{id}', [EventosController::class, 'show']);
    Route::get('/eventos/editar/{id}', [EventosController::class, 'edit']);
    Route::post('/eventos/salvar', [EventosController::class, 'store']);
    Route::delete('/eventos/excluir', [EventosController::class, 'destroy']);
    Route::put('/eventos/alterar', [EventosController::class, 'update']);
    Route::get('/api/eventos/verificar-slug', [EventosController::class, 'verificarSlug'])->name('eventos.verificar-slug');
    Route::post('/eventos/{evento}/relatorio', [EventosController::class, 'gerarRelatorio'])->name('eventos.relatorio.gerar');

    Route::get('/participantes', [ParticipantesController::class, 'index']);
    Route::get('/participantes/novo', [ParticipantesController::class, 'create']);
    Route::get('/participantes/{id}', [ParticipantesController::class, 'show']);
    Route::get('/participantes/editar/{id}', [ParticipantesController::class, 'edit']);
    Route::post('/participantes/salvar', [ParticipantesController::class, 'store']);
    Route::delete('/participantes/excluir', [ParticipantesController::class, 'destroy']);
    Route::put('/participantes/alterar', [ParticipantesController::class, 'update']);

    // API para buscar participantes disponíveis e vincular múltiplos ao evento
    Route::get('/api/participantes/disponiveis', [ParticipantesController::class, 'disponiveis']);
    Route::post('/eventos/{evento}/participantes/vincular', [ParticipantesController::class, 'vincularMultiplos']);

    // Configuração da landing page do evento
    Route::get('/eventos/{evento}/landing-page', [EventoLandingPageController::class, 'edit'])->name('eventos.landing-page.edit');
    Route::put('/eventos/{evento}/landing-page', [EventoLandingPageController::class, 'update'])->name('eventos.landing-page.update');
    Route::get('/eventos/{evento}/landing-page/preview', [EventoLandingPageController::class, 'preview'])->name('eventos.landing-page.preview');

    // Gerenciamento de blocos de conteúdo
    Route::get('/eventos/{evento}/blocos', [EventoBlocoController::class, 'index'])->name('eventos.blocos.index');
    Route::get('/eventos/{evento}/blocos/novo', [EventoBlocoController::class, 'create'])->name('eventos.blocos.create');
    Route::post('/eventos/{evento}/blocos', [EventoBlocoController::class, 'store'])->name('eventos.blocos.store');
    Route::get('/eventos/{evento}/blocos/{bloco}/editar', [EventoBlocoController::class, 'edit'])->name('eventos.blocos.edit');
    Route::put('/eventos/{evento}/blocos/{bloco}', [EventoBlocoController::class, 'update'])->name('eventos.blocos.update');
    Route::delete('/eventos/{evento}/blocos/{bloco}', [EventoBlocoController::class, 'destroy'])->name('eventos.blocos.destroy');
    Route::post('/eventos/{evento}/blocos/reordenar', [EventoBlocoController::class, 'reorder'])->name('eventos.blocos.reorder');
    Route::post('/eventos/{evento}/blocos/{bloco}/ordem-componentes', [EventoBlocoController::class, 'updateComponentsOrder'])->name('eventos.blocos.ordem-componentes');

    // Gerenciamento de formulários
    Route::get('/eventos/{evento}/formularios', [EventoFormularioController::class, 'index'])->name('eventos.formularios.index');
    Route::get('/eventos/{evento}/formularios/novo', [EventoFormularioController::class, 'create'])->name('eventos.formularios.create');
    Route::post('/eventos/{evento}/formularios', [EventoFormularioController::class, 'store'])->name('eventos.formularios.store');
    Route::get('/eventos/{evento}/formularios/{formulario}/editar', [EventoFormularioController::class, 'edit'])->name('eventos.formularios.edit');
    Route::put('/eventos/{evento}/formularios/{formulario}', [EventoFormularioController::class, 'update'])->name('eventos.formularios.update');
    Route::delete('/eventos/{evento}/formularios/{formulario}', [EventoFormularioController::class, 'destroy'])->name('eventos.formularios.destroy');
    Route::post('/eventos/{evento}/formularios/reordenar', [EventoFormularioController::class, 'reorder'])->name('eventos.formularios.reorder');
    Route::post('/eventos/{evento}/formularios/{formulario}/landing-page-config', [EventoFormularioController::class, 'updateLandingPageConfig'])->name('eventos.formularios.landing-page-config');

    // Visualização de respostas dos formulários
    Route::get('/eventos/{evento}/formularios/{formulario}/respostas', [FormularioRespostaController::class, 'index'])->name('eventos.formularios.respostas.index');
    Route::get('/eventos/{evento}/formularios/{formulario}/respostas/{resposta}', [FormularioRespostaController::class, 'show'])->name('eventos.formularios.respostas.show');
    Route::delete('/eventos/{evento}/formularios/{formulario}/respostas/{resposta}', [FormularioRespostaController::class, 'destroy'])->name('eventos.formularios.respostas.destroy');
    Route::get('/eventos/{evento}/formularios/{formulario}/respostas/exportar', [FormularioRespostaController::class, 'export'])->name('eventos.formularios.respostas.export');

    // Gerenciamento de organizadores
    Route::get('/eventos/{evento}/organizadores', [EventoOrganizadorController::class, 'index'])->name('eventos.organizadores.index');
    Route::post('/eventos/{evento}/organizadores', [EventoOrganizadorController::class, 'store'])->name('eventos.organizadores.store');
    Route::get('/eventos/{evento}/organizadores/{organizador}/editar', [EventoOrganizadorController::class, 'edit'])->name('eventos.organizadores.edit');
    Route::put('/eventos/{evento}/organizadores/{organizador}', [EventoOrganizadorController::class, 'update'])->name('eventos.organizadores.update');
    Route::delete('/eventos/{evento}/organizadores/{organizador}', [EventoOrganizadorController::class, 'destroy'])->name('eventos.organizadores.destroy');

    // Compartilhamento
    Route::get('/eventos/{evento}/compartilhar', [CompartilhamentoController::class, 'evento'])->name('eventos.compartilhar');
    Route::get('/eventos/{evento}/participantes/{participante}/compartilhar', [CompartilhamentoController::class, 'participante'])->name('eventos.participantes.compartilhar');
    Route::post('/compartilhamento/gerar-link', [CompartilhamentoController::class, 'gerarLink'])->name('compartilhamento.gerar-link');
});

// Super Admin routes - protected by superadmin middleware
Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Superadmin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/organizacoes', [\App\Http\Controllers\Superadmin\OrganizacaoController::class, 'index'])->name('organizacoes.index');
    Route::get('/organizacoes/nova', [\App\Http\Controllers\Superadmin\OrganizacaoController::class, 'create'])->name('organizacoes.create');
    Route::post('/organizacoes', [\App\Http\Controllers\Superadmin\OrganizacaoController::class, 'store'])->name('organizacoes.store');
    Route::get('/organizacoes/{id}', [\App\Http\Controllers\Superadmin\OrganizacaoController::class, 'show'])->name('organizacoes.show');
    Route::get('/organizacoes/{id}/editar', [\App\Http\Controllers\Superadmin\OrganizacaoController::class, 'edit'])->name('organizacoes.edit');
    Route::put('/organizacoes/{id}', [\App\Http\Controllers\Superadmin\OrganizacaoController::class, 'update'])->name('organizacoes.update');
    Route::delete('/organizacoes/{id}', [\App\Http\Controllers\Superadmin\OrganizacaoController::class, 'destroy'])->name('organizacoes.destroy');

    // Gerenciamento de usuários das organizações
    Route::get('/organizacoes/{organizacao_id}/users/novo', [\App\Http\Controllers\Superadmin\OrganizacaoUserController::class, 'create'])->name('organizacoes.users.create');
    Route::post('/organizacoes/{organizacao_id}/users', [\App\Http\Controllers\Superadmin\OrganizacaoUserController::class, 'store'])->name('organizacoes.users.store');
    Route::get('/organizacoes/{organizacao_id}/users/{user_id}/editar', [\App\Http\Controllers\Superadmin\OrganizacaoUserController::class, 'edit'])->name('organizacoes.users.edit');
    Route::put('/organizacoes/{organizacao_id}/users/{user_id}', [\App\Http\Controllers\Superadmin\OrganizacaoUserController::class, 'update'])->name('organizacoes.users.update');
    Route::delete('/organizacoes/{organizacao_id}/users/{user_id}', [\App\Http\Controllers\Superadmin\OrganizacaoUserController::class, 'destroy'])->name('organizacoes.users.destroy');
});

// Admin routes - protected by admin middleware
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/novo', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/editar', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});

// ===== ROTAS PÚBLICAS =====

// Página pública do evento
Route::get('/evento/{slug}', [EventosController::class, 'paginaPublica'])->name('evento.publico');
Route::post('/evento/{slug}/inscricao', [EventosController::class, 'inscricaoPublica'])->name('evento.inscricao');

// Submissão de formulário público
Route::post('/{eventoSlug}/{formularioSlug}', [FormularioPublicoController::class, 'submit'])->name('landing-page.formulario.submit');

// Landing page pública (deve ser a última rota para não capturar as outras)
Route::get('/{slug}', [LandingPageController::class, 'show'])->name('landing-page.show');
