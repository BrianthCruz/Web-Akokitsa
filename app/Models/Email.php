<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    use HasFactory;
    protected $table = 'suscriptores';

    // Campos que puedes asignar de manera masiva
    protected $fillable = ['email'];
}
