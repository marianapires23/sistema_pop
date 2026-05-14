<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Training extends Model
{
    use HasFactory;


    /**
     * O nome da tabela associada ao modelo.
     */
    protected $table = 'trainings';


    /**
     * Atributos que podem ser preenchidos em massa (Mass Assignment).
     * Adicionamos o 'nome_setor' para permitir que o Controller salve o texto bruto.
     */
    protected $fillable = [
        'colaborador',
        'codigo_pop',
        'cargo',
        'cd_setor',      // Chave Estrangeira (FK)
        'nome_setor',    // Coluna de texto que você criou
        'data_de_integracao',
        'prazo_de_integracao',
        'status',
    ];


    /**
     * Relacionamento com o Setor.
     * Mesmo salvando o nome manualmente, manter o relacionamento é vital para
     * buscas avançadas e garantir a integridade da FK no banco.
     */
    public function sector()
    {
        // Relaciona a coluna 'cd_setor' da tabela trainings com a 'cd_setor' da tabela sectors
        return $this->belongsTo(Sector::class, 'cd_setor', 'cd_setor');
    }
}
