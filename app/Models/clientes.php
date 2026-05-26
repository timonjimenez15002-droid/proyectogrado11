<?php

namespace App\Models;

use CodeIgniter\Model;

class ClienteModel extends Model
{
    protected $table            = 'cliente';
    protected $primaryKey       = 'id_cliente';
    
    protected $allowedFields    = [
        'nombre',
        'apellido',
        'tipo_documento',
        'numero_documento',
        'edad',
        'telefono',
        'correo',
        'fecha_registro',
        'es_propietario',
        'hectareas'
    ];

    protected $useTimestamps    = false; // Cambiar a true si agregas campos created_at y updated_at
}