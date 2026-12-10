<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'sku', 'descripcion', 'precio_cop', 'stock', 'activo'];
    protected function casts(): array { return ['precio_cop' => 'decimal:2', 'stock' => 'integer', 'activo' => 'boolean']; }
    public function detallesPedido(): HasMany { return $this->hasMany(DetallePedido::class); }
}
