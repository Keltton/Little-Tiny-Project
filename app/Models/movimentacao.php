<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class movimentacoes extends Model
{
    protected $fillable = [
    'hora_saida', 
    'destino',
    'obs_saida', 
    'hora_chegada', 
    'obs_chegada'];
}
