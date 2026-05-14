<?php

namespace App\Models; // <--- ESSA LINHA É O QUE ESTÁ FALTANDO!

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pop extends Model
{
    use HasFactory;

    protected $table = 'pops';
    protected $primaryKey = 'cd_pop'; 
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'codigo',
        'Ultima_Revisao',
        'Proxima_Revisao',
        'tipo_pop',
        'status',
        'treinamentos',
        'controle_doc',
        'descricao',
        'cd_setor'
    ];

    // Relacionamento com o Setor
    public function sector() {
        return $this->belongsTo(Sector::class, 'cd_setor', 'cd_setor');
    }
    // No arquivo app/Models/Pop.php

}