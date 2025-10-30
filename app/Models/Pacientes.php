<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pacientes extends Model
{
    use HasFactory;
    protected $table='pacientes'; 
    public $timestamps=true; 
    protected $fillable=[
        'nombre',
        'edad'
    ]; 

    /*
     protected $fillable=[
        'TipoDoc',
        'NumDoc',
        'name',
        'email',
        'password',
        'Rol',
        'Estado',
        'Foto',
        'Telefono',
        'IdMedico'
    ]; 
     */
    protected $guarded=['idPaciente']; 
    protected $hidden=['created_at','updated_at'];
    public function scopeBuscar($query,$dato)
    {
        //return $query->where('nombre','LIKE',"%$dato%")->orWhere('edad','LIKE',"%$dato%");
        return $query->where('nombre','LIKE',"%$dato%");

    }
}
