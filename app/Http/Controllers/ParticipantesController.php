<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Participante;
use App\Models\Evento;

class ParticipantesController extends Controller
{
    public function index()
    {
        $participantes = Participante::all();
        return view('participantes.index', ['participantes' => $participantes]);
    }

    public function create(Request $request)
    {
        $eventos = Evento::all();
        $eventoId = $request->query('evento_id');
        $evento = $eventoId ? Evento::find($eventoId) : null;

        return view('participantes.create', [
            'eventos' => $eventos,
            'eventoId' => $eventoId,
            'evento' => $evento
        ]);
    }

    public function store(Request $request)
{
    $participante = new Participante();
    $participante->nome = $request->nome;
    $participante->email = $request->email ?? null;
    $participante->telefone = $request->telefone ?? null;
    $participante->is_whatsapp = $request->has('is_whatsapp') ? 1 : 0;
    $participante->evento_id = $request->evento_id ?? null;
    $participante->observacoes = $request->observacoes ?? null;
    $participante->data_nascimento = $request->data_nascimento ?? null;
    $participante->idade = $request->idade ?? null;
    $participante->sexo = $request->sexo ?? null;
    $participante->save();

    // Se veio de um evento específico, redireciona de volta para o evento
    if ($request->evento_id) {
        return redirect('/eventos/' . $request->evento_id)->with('sucesso', 'Participante cadastrado com sucesso!');
    }

    return redirect('/participantes')->with('sucesso', 'Participante cadastrado com sucesso!');
}

    public function show(string $id)
    {
        $participante = Participante::with('evento')->find($id);

        // Buscar todos os participantes com o mesmo email ou telefone (histórico)
        $historico = Participante::with('evento')
            ->where('id', '!=', $id)
            ->where(function($query) use ($participante) {
                if ($participante->email) {
                    $query->orWhere('email', $participante->email);
                }
                if ($participante->telefone) {
                    $query->orWhere('telefone', $participante->telefone);
                }
            })
            ->get();

        $totalEventos = $historico->count() + ($participante->evento ? 1 : 0);

        return view('participantes.show', [
            'participante' => $participante,
            'historico' => $historico,
            'totalEventos' => $totalEventos
        ]);
    }

    public function edit(string $id)
    {
        $participante = Participante::find($id);
        $eventos = Evento::all();
        return view('participantes.edit', ['participante' => $participante, 'eventos' => $eventos]);
    }

   public function update(Request $request)
{
    $participante = Participante::find($request->id);
    $participante->nome = $request->nome;
    $participante->email = $request->email ?? null;
    $participante->telefone = $request->telefone ?? null;
    $participante->is_whatsapp = $request->has('is_whatsapp') ? 1 : 0;
    $participante->evento_id = $request->evento_id ?? null;
    $participante->observacoes = $request->observacoes ?? null;
    $participante->data_nascimento = $request->data_nascimento ?? null;
    $participante->idade = $request->idade ?? null;
    $participante->sexo = $request->sexo ?? null;
    $participante->save();

    return redirect('/participantes')->with('sucesso', 'Participante atualizado com sucesso!');
}

    public function destroy(Request $request)
    {
        Participante::destroy($request->id);
        return redirect('/participantes')->with('sucesso', 'Participante excluído com sucesso!');
    }

    /**
     * Retorna lista de participantes disponíveis para seleção
     */
    public function disponiveis(Request $request)
    {
        $eventoId = $request->query('evento_id');
        $organizacaoId = auth()->user()->organizacao_id;

        // Buscar todos os eventos da organização
        $eventosIds = Evento::where('organizacao_id', $organizacaoId)->pluck('id');

        // Buscar emails e telefones dos participantes já inscritos neste evento
        $jaInscritos = Participante::where('evento_id', $eventoId)
            ->get()
            ->map(function($p) {
                return [
                    'email' => $p->email,
                    'telefone' => $p->telefone,
                    'nome' => $p->nome
                ];
            });

        // Buscar todos os participantes da organização (incluindo sem evento_id)
        $participantes = Participante::select('id', 'nome', 'email', 'telefone', 'evento_id')
            ->where(function($query) use ($eventosIds) {
                $query->whereIn('evento_id', $eventosIds)
                      ->orWhereNull('evento_id');
            })
            ->orderBy('nome')
            ->get()
            ->unique(function ($item) {
                // Agrupar por nome + email + telefone para evitar duplicatas exatas
                return $item->nome . '|' . ($item->email ?: '') . '|' . ($item->telefone ?: '');
            })
            ->filter(function($participante) use ($jaInscritos, $eventoId) {
                // Excluir participantes que já estão neste evento específico
                if ($participante->evento_id == $eventoId) {
                    return false;
                }

                // Excluir participantes que têm mesmo email, telefone ou nome dos já inscritos
                foreach ($jaInscritos as $inscrito) {
                    // Se tiver email igual
                    if ($participante->email && $inscrito['email'] && $participante->email === $inscrito['email']) {
                        return false;
                    }
                    // Se tiver telefone igual
                    if ($participante->telefone && $inscrito['telefone'] && $participante->telefone === $inscrito['telefone']) {
                        return false;
                    }
                    // Se tiver nome igual E não tiver email nem telefone (ambos)
                    if ($participante->nome === $inscrito['nome'] &&
                        !$participante->email && !$inscrito['email'] &&
                        !$participante->telefone && !$inscrito['telefone']) {
                        return false;
                    }
                }
                return true;
            })
            ->values();

        return response()->json($participantes);
    }

    /**
     * Vincula múltiplos participantes existentes a um evento
     */
    public function vincularMultiplos(Request $request, string $eventoId)
    {
        $participanteIds = $request->input('participantes', []);

        if (empty($participanteIds)) {
            return redirect('/eventos/' . $eventoId)->with('erro', 'Nenhum participante selecionado');
        }

        $evento = Evento::findOrFail($eventoId);
        $count = 0;

        foreach ($participanteIds as $participanteId) {
            $participanteOriginal = Participante::find($participanteId);

            if ($participanteOriginal) {
                // Verifica se já existe um participante com mesmo email/telefone/nome neste evento
                $exists = false;

                if ($participanteOriginal->email || $participanteOriginal->telefone) {
                    // Se tem email ou telefone, verifica por eles
                    $exists = Participante::where('evento_id', $eventoId)
                        ->where(function($query) use ($participanteOriginal) {
                            if ($participanteOriginal->email) {
                                $query->where('email', $participanteOriginal->email);
                            }
                            if ($participanteOriginal->telefone) {
                                $query->orWhere('telefone', $participanteOriginal->telefone);
                            }
                        })
                        ->exists();
                } else {
                    // Se não tem email nem telefone, verifica apenas por nome
                    $exists = Participante::where('evento_id', $eventoId)
                        ->where('nome', $participanteOriginal->nome)
                        ->whereNull('email')
                        ->whereNull('telefone')
                        ->exists();
                }

                if (!$exists) {
                    // Cria uma nova inscrição com os dados do participante
                    $novoParticipante = new Participante();
                    $novoParticipante->nome = $participanteOriginal->nome;
                    $novoParticipante->email = $participanteOriginal->email;
                    $novoParticipante->telefone = $participanteOriginal->telefone;
                    $novoParticipante->is_whatsapp = $participanteOriginal->is_whatsapp;
                    $novoParticipante->data_nascimento = $participanteOriginal->data_nascimento;
                    $novoParticipante->idade = $participanteOriginal->idade;
                    $novoParticipante->sexo = $participanteOriginal->sexo;
                    $novoParticipante->observacoes = $participanteOriginal->observacoes;
                    $novoParticipante->evento_id = $eventoId;
                    $novoParticipante->save();
                    $count++;
                }
            }
        }

        return redirect('/eventos/' . $eventoId)->with('sucesso', "$count participante(s) adicionado(s) ao evento!");
    }
}