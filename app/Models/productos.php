<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductosModel extends Model
{
    protected $table            = 'productos';
    protected $primaryKey       = 'id_producto';
    
    protected $allowedFields    = [
        'nombre_del_producto',
        'precio',
        'stock',
        'id_categoria',
        'id_marca',
        'id_proveedor'
    ];

    protected $useTimestamps    = false;
}