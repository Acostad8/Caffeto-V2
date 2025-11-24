<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre', 
        'descripcion', 
        'precio', 
        'stock', // NUEVO CAMPO
        'proveedor_id'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer'
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function inventario()
    {
        return $this->hasOne(Inventario::class);
    }

    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    /**
     * Scope para productos con stock disponible
     */
    public function scopeConStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    /**
     * Scope para productos sin stock
     */
    public function scopeSinStock($query)
    {
        return $query->where('stock', '<=', 0);
    }

    /**
     * Verificar si tiene stock suficiente
     */
    public function tieneStockSuficiente($cantidadSolicitada)
    {
        return $this->stock >= $cantidadSolicitada;
    }

    /**
     * Disminuir stock
     */
    public function disminuirStock($cantidad)
    {
        if ($this->tieneStockSuficiente($cantidad)) {
            $this->stock -= $cantidad;
            return $this->save();
        }
        return false;
    }

    /**
     * Aumentar stock
     */
    public function aumentarStock($cantidad)
    {
        $this->stock += $cantidad;
        return $this->save();
    }

    /**
     * Obtener el stock disponible (alias para compatibilidad)
     */
    public function getStockDisponibleAttribute()
    {
        return $this->stock;
    }

    /**
     * Verificar si está disponible
     */
    public function getDisponibleAttribute()
    {
        return $this->stock > 0;
    }
}