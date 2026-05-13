<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $table = 'trainings'; // O Laravel deve estar procurando por 'trainings'
    protected $primaryKey = 'cd_treinamento';
    protected $fillable = [
        'colaborador', 'mes', 'data_de_integracao', 'prazo_de_integracao', 'status', 
    ];
}
