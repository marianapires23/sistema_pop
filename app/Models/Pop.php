<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pop extends Model
{
    use HasFactory;

    protected $table = 'pops';
    protected $primaryKey = 'cd_pop'; // Se sua chave no banco for cd_pop
    public $incrementing = true;

    protected $fillable = [
        'Nome_POP',
        'codigo',
        'Revisao',
        'Ultima_Revisao',
        'Proxima_Revisao',
        'Obsoleto_em',
        'status',
        'treinamentos',
        'controle_doc',
        'observacoes',
        'cd_setor' // ADICIONADO: Sem isso, o setor não salva!
    ];

    public $timestamps = true;

    // Relacionamento (FORA do fillable)
    public function sector() {
        return $this->belongsTo(Sector::class, 'cd_setor', 'cd_setor');
    }

}