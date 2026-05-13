<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sector extends Model
{
    protected $table = 'sectors'; // O Laravel deve estar procurando por 'sectors'
    protected $primaryKey = 'cd_setor';
    protected $fillable = ['nome_setor'];
}

