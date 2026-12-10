<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class registrarAtividadeModel extends Model
{
    //Definir o banco de dados
    use HasFactory;
    protected $table = 'registro';//Tabela do Banco
}//fim da model
