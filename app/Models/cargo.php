<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cargo extends Model
{
    // 1. Nome exato da tabela no phpMyAdmin
    protected $table = 'cargo'; 

    // 2. Chave primária conforme seu print
    protected $primaryKey = 'cd_cargo';

    // 3. Campos que o Laravel pode preencher
    protected $fillable = [
        'nome_cargo',
        'cd_setor',
    ];

    /**
     * Relacionamento: Um cargo pertence a um setor
     */
    public function setor(): BelongsTo
    {
        return $this->belongsTo(Sector::class, 'cd_setor', 'cd_setor');
    }
}