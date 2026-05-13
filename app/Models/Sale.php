<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory;

    // Adicione esta linha abaixo:
    protected $fillable = [
        'cliente',
        'valor',
        'status',
    ];
}

