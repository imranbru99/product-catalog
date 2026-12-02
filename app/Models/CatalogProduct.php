<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogProduct extends Model
{
    protected $table = 'catalog_products';

    protected $fillable = ['name', 'price', 'unit', 'for_sale'];

    protected $casts = ['price' => 'decimal:2', 'for_sale' => 'boolean'];
}
