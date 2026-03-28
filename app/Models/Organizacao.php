<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organizacao extends Model
{
    protected $table = 'organizacoes';

    protected $fillable = [
        'nome',
        'tipo',
        'documento',
        'status',
        'data_contratacao',
        'data_vencimento',
        'contato_responsavel',
        'email_responsavel',
        'telefone',
    ];

    protected $casts = [
        'data_contratacao' => 'date',
        'data_vencimento' => 'date',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'organizacao_id');
    }

    public function eventos()
    {
        return $this->hasMany(Evento::class, 'organizacao_id');
    }

    public function isAtivo()
    {
        return $this->status === 'ativo';
    }

    public function getTotalEventos()
    {
        return $this->eventos()->count();
    }

    public function getTotalUsuarios()
    {
        return $this->users()->count();
    }

    public function getPlanoNome()
    {
        return $this->status === 'ativo' ? 'Evenza Pro' : 'Sem Plano';
    }

    public function getPrecoMensal()
    {
        return $this->status === 'ativo' ? 49.00 : 0;
    }
}
