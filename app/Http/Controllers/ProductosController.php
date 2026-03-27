<?php

namespace App\Http\Controllers;

use App\Models\Productos;
use App\utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ProductosController extends Controller
{
    public function mostrarProductos(Request $request): JsonResponse{
        try {
            $productos = Productos::with(['unidad'=> function ($query) {
                $query->select('id','nombre','descripcion');
            }]);

            $per_page = $request->per_page ?? 10;   //cantidad de registros por pagina
            $page = $request->page ?? 1;    //pagina
            $sortField = $request->sort ?? 'created_at';    //campo por el que se ordenara
            $sortDirection = $request->sort_direction ?? 'asc'; //direccion en la que se ordenara

            $productos->orderBy($sortField,$sortDirection);
            $data = $productos->paginate($per_page,['*'],'page',$page);

            return ApiResponse::success("lista de productos", $data);
        }catch (\Exception $e) {
            Log::error("Error en mostrarProductos: {$e->getMessage()}");
            return ApiResponse::error("Error al intentar mostrar los productos");
        }
    }
    public function buscarProducto(Request $request): JsonResponse{
        try{
            $producto = Productos::with(['unidad'=> function ($query) {
                $query->select('id','nombre','descripcion');
            }])->find($request->id_producto);

            if(!$producto){
                return ApiResponse::error("Producto no encontrado");
            }

            return ApiResponse::success("producto {$request->id_producto}", $producto);

        }catch (\Exception $e) {
            Log::error("Error en buscarProductos: {$e->getMessage()}");
            return ApiResponse::error("Error al intentar buscar el producto");
        }
    }
    public function registrarProducto(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:255|min:6',
                'descripcion' => 'nullable|string|max:255|min:6',
                'precio' => 'required|numeric|min:0',
                'unidad_id' => 'required|exists:unidad_producto_servicios,id',
            ]);

            if ($validator->fails()) {
                return ApiResponse::error("Erro en validacion",400,$validator->errors());
            }
            DB::beginTransaction();
            $producto = Productos::create($request->all());
            DB::commit();
            return ApiResponse::success("producto registrado", $producto);

        }catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error en registrarProductos: {$e->getMessage()}");
            return ApiResponse::error("Error al intentar registrar el producto");
        }
    }
    public function actualizarProducto(Request $request):JsonResponse{
        try {
            $validator = Validator::make($request->all(), [
                'nombre' => 'string|max:255|min:6',
                'descripcion' => 'nullable|string|max:255|min:6',
                'precio' => 'numeric|min:0',
                'unidad_id' => 'exists:unidad_producto_servicios,id',
            ]);
            if ($validator->fails()) {
                return ApiResponse::error("Erro en validacion",400,$validator->errors());
            }

            $producto = Productos::find($request->id_producto);

            if(!$producto){
                return ApiResponse::error("Producto no encontrado",400);
            }

            DB::beginTransaction();
            $producto->update($request->all());
            DB::commit();
            return ApiResponse::success("producto actualizado", $producto);

        }catch (\Exception $e) {
            Log::error("Error en actualizarProductos: {$e->getMessage()}");
            return ApiResponse::error("Error al intentar actualizar el producto");
        }
    }
    public function eliminarProducto(Request $request): JsonResponse {
        try {
            $producto = Productos::find($request->id_producto);
            if(!$producto){
                return ApiResponse::error("Producto no encontrado");
            }
            DB::beginTransaction();
            $producto->deleted_at = date('Y-m-d H:i:s');
            $producto->save();
            DB::commit();
            return ApiResponse::success("producto eliminado", $producto);
        }catch (\Exception $e) {
            Log::error("Error en eliminarProductos: {$e->getMessage()}");
            return ApiResponse::error("Error al intentar eliminar el producto");
        }
    }
}
