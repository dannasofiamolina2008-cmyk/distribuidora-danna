<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Producto::query();
        if (!$request->user()->esAdministrador()) $consulta->where('activo', true);
        if ($request->filled('buscar')) {
            $buscar = trim($request->string('buscar')->toString());
            $consulta->where(fn ($q) => $q->where('nombre', 'like', "%{$buscar}%")->orWhere('sku', 'like', "%{$buscar}%"));
        }
        if ($request->filled('precio_max')) $consulta->where('precio_cop', '<=', $request->input('precio_max'));
        return ProductoResource::collection($consulta->orderBy('nombre')->paginate(10)->withQueryString());
    }

    public function store(StoreProductoRequest $request)
    {
        $producto = Producto::create($request->validated());
        return (new ProductoResource($producto))->response()->setStatusCode(201);
    }

    public function show(Producto $producto) { return new ProductoResource($producto); }

    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $producto->update($request->validated());
        return new ProductoResource($producto->refresh());
    }

    public function destroy(Producto $producto)
    {
        if ($producto->detallesPedido()->exists()) {
            return response()->json(['mensaje' => 'No se puede eliminar: el producto ya aparece en pedidos. Desactívalo en su lugar.'], 409);
        }
        $producto->delete();
        return response()->noContent();
    }
}
