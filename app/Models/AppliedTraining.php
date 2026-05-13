<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppliedTraining extends Model
{
    protected $table = 'Treinamentos_aplicados';
    protected $primaryKey = 'cd_treinamento_aplicados';
    protected $fillable = ['cd_pop', 'cd_treinamento'];
}
