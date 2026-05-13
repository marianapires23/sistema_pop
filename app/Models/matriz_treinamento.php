<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class matriz_treinamento extends Model


{
    // 1. Nome exato da tabela no phpMyAdmin
    protected $table = 'Perfil'; 

    // 2. Chave primária customizada
    protected $primaryKey = 'cd_treinamento_aplicados';

    // 3. Campos que podem ser preenchidos
    protected $fillable = [
        'cd_pop',
        'cd_treinamento',
    ];

    /**
     * Relacionamento: Este perfil pertence a um POP
     */
    public function pop(): BelongsTo
    {
        return $this->belongsTo(Pop::class, 'cd_pop', 'cd_pop');
    }

    /**
     * Relacionamento: Este perfil pertence a um Treinamento
     */
    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class, 'cd_treinamento', 'cd_treinamento');
    }
}


