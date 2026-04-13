<?php

namespace App\Models;

use CodeIgniter\Model;

class Produk extends Model {
    protected $table = 'produk';
    protected $primarykey = 'id';
    protected $allowedFields = ['kode_produk','nama_produk', 'harga'];
}