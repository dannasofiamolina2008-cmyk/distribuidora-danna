<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@danna.local'], ['name' => 'Administrador Danna', 'password' => Hash::make('Danna123!'), 'role' => 'admin', 'activo' => true]);
        User::updateOrCreate(['email' => 'vendedor@danna.local'], ['name' => 'Vendedor Demo', 'password' => Hash::make('Danna123!'), 'role' => 'vendedor', 'activo' => true]);

        $productos = [
            ['nombre' => 'Detergente multiusos 1 L', 'sku' => 'ASE-001', 'descripcion' => 'Detergente líquido para limpieza general.', 'precio_cop' => 8500, 'stock' => 80, 'activo' => true],
            ['nombre' => 'Jabón líquido manos 500 ml', 'sku' => 'ASE-002', 'descripcion' => 'Jabón líquido para manos.', 'precio_cop' => 7200, 'stock' => 65, 'activo' => true],
            ['nombre' => 'Cloro tradicional 1 L', 'sku' => 'ASE-003', 'descripcion' => 'Producto de limpieza para superficies.', 'precio_cop' => 4900, 'stock' => 90, 'activo' => true],
            ['nombre' => 'Toallas de papel paquete x 2', 'sku' => 'CAF-001', 'descripcion' => 'Toallas absorbentes para cafetería.', 'precio_cop' => 11800, 'stock' => 45, 'activo' => true],
            ['nombre' => 'Café molido 500 g', 'sku' => 'CAF-002', 'descripcion' => 'Café molido tradicional.', 'precio_cop' => 18900, 'stock' => 38, 'activo' => true],
            ['nombre' => 'Vasos desechables x 50', 'sku' => 'CAF-003', 'descripcion' => 'Vasos para bebidas calientes o frías.', 'precio_cop' => 6500, 'stock' => 120, 'activo' => true],
        ];
        foreach ($productos as $producto) { Producto::updateOrCreate(['sku' => $producto['sku']], $producto); }

        $clientes = [
            ['nombre' => 'Tienda El Progreso', 'nit_o_cedula' => '900123456-1', 'telefono' => '3001234567', 'departamento' => 'Bogotá D.C.', 'ciudad' => 'Bogotá', 'direccion' => 'Carrera 10 # 20-30'],
            ['nombre' => 'Minimercado La 15', 'nit_o_cedula' => '1012345678', 'telefono' => '3109876543', 'departamento' => 'Cundinamarca', 'ciudad' => 'Soacha', 'direccion' => 'Calle 15 # 8-20'],
        ];
        foreach ($clientes as $cliente) { Cliente::updateOrCreate(['nit_o_cedula' => $cliente['nit_o_cedula']], $cliente); }
    }
}
