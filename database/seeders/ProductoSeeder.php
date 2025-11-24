<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [

            // ---------------------------
            // AMANTES DEL CAFÉ
            // ---------------------------
            ["Capuccino", "Café cremoso con leche espumada", 6500, 20],
            ["Expresso", "Café concentrado", 5000, 20],
            ["Expresso Doble", "Doble carga de espresso", 7000, 20],
            ["Café Americano", "Café negro tradicional", 4500, 30],
            ["Café Americano Pequeño", "Versión pequeña del americano", 3500, 30],
            ["Café Latte", "Café con leche vaporizada", 6500, 20],
            ["Café con Leche", "Café suave con leche caliente", 6000, 20],
            ["Café Campesino", "Café tradicional endulzado y especias", 5500, 20],
            ["Café Cortado", "Espresso con poca leche", 5500, 25],
            ["Café Irlandés", "Café especial con licor", 12000, 10],
            ["Tinto", "Café negro pequeño", 2000, 50],
            ["Carajillo", "Café con licor", 9000, 10],
            ["Mokaccino", "Café, chocolate y leche", 7000, 20],
            ["Frappe Caffeto", "Frappe especial de la casa", 9000, 15],
            ["Affogato", "Helado con espresso caliente", 8000, 10],

            // ---------------------------
            // BEBIDAS FRAPPEADAS
            // ---------------------------
            ["Milo Frappé", "Bebida frappé de Milo", 7000, 20],
            ["Té de Durazno Frappé", "Té de durazno frío y frappé", 6500, 20],
            ["Té de Limón Frappé", "Té limón frappé", 6500, 20],
            ["Limonada de Hierbabuena", "Refrescante con hierbabuena", 7000, 25],
            ["Limonada Cerezada", "Limonada con cereza", 7000, 25],
            ["Malteada de Vainilla", "Malteada con helado de vainilla", 9000, 15],
            ["Malteada de Fresa", "Malteada con helado de fresa", 9000, 15],
            ["Malteada de Chocolate", "Malteada de chocolate", 9000, 15],
            ["Malteada de Arequipe", "Malteada de arequipe", 9000, 15],

            // ---------------------------
            // BEBIDAS CALIENTES
            // ---------------------------
            ["Aromática de Frutos Rojos", "Infusión caliente de frutos rojos", 4000, 30],
            ["Té en Agua", "Té tradicional en agua", 3500, 40],
            ["Té en Leche", "Té con leche caliente", 4500, 40],
            ["Milo Caliente", "Bebida caliente de Milo", 4500, 30],
            ["Licor Adicional", "Complemento de licor", 5000, 15],

            // ---------------------------
            // COCKTAILS
            // ---------------------------
            ["Mojito Verde", "Cóctel refrescante con hierbabuena", 12000, 15],
            ["Daiquiri de Frutas", "Cóctel frutal frappé", 13000, 15],
            ["Caffeto Pasión", "Cóctel especial de la casa", 14000, 10],

            // ---------------------------
            // BEBIDAS FRÍAS
            // ---------------------------
            ["Coca-Cola 400 ml", "Bebida gaseosa", 3500, 40],
            ["Coca-Cola Zero 400 ml", "Gaseosa sin azúcar", 3500, 40],
            ["Pony Malta Mini", "Bebida malteada", 3000, 30],
            ["Jugo Hit", "Jugo de frutas Hit", 3000, 30],
            ["Agua 600 ml", "Agua en botella", 2500, 50],
            ["Agua 280 ml", "Agua pequeña", 2000, 50],
            ["Ginger", "Gaseosa Ginger", 3500, 20],
            ["Soda", "Bebida carbonatada", 3000, 20],

            // ---------------------------
            // TORTAS
            // ---------------------------
            ["Torta de Banano", "Torta artesanal de banano", 6500, 15],
            ["Torta de Chocolate", "Torta de chocolate suave", 7000, 15],
            ["Torta de Zanahoria", "Torta con almendras, ciruelas y maní", 7500, 15],
            ["Torta Húmeda", "Torta húmeda de chocolate", 7500, 15],
            ["Torta de Auyama", "Torta artesanal de auyama", 6500, 15],
            ["Chesse Cake", "Cheesecake tradicional", 8500, 10],
            ["Napoleón", "Postre Napoleón", 8000, 10],
            ["Torta de Maduro", "Torta de maduro con queso", 7000, 10],
            ["Torta del Día", "Torta variada según disponibilidad", 7000, 10],

            // ---------------------------
            // DELICIAS DE SAL
            // ---------------------------
            ["Empanada de Pollo y Queso", "Empanada artesanal de pollo con queso", 3500, 40],
            ["Empanada de Carne", "Empanada de carne", 3500, 40],
            ["Empanada de Pollo con Aceitunas", "Empanada con pollo y aceitunas", 4000, 30],
            ["Muffin Queso y Orégano", "Muffin salado de queso y orégano", 4500, 20],
            ["Muffin Queso y Bocadillo", "Muffin con queso y bocadillo", 4500, 20],
            ["Muffin de Queso Dulce", "Muffin salado dulce", 4500, 20],
            ["Sandwich York", "Sándwich con jamón york y queso", 8000, 20],
        ];

        foreach ($productos as $p) {
            Producto::create([
                'nombre' => $p[0],
                'descripcion' => $p[1],
                'precio' => $p[2],
                'stock' => $p[3],
                'proveedor_id' => 1 // AJUSTAR SEGÚN TU PROVEEDOR
            ]);
        }
    }
}
