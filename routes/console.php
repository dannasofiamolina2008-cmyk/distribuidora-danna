<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('danna:info', function () {
    $this->info('Distribuidora Danna: backend de pedidos e inventario listo.');
})->purpose('Muestra información del proyecto');
