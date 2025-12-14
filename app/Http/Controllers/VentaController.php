<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Cliente;
use App\Models\DetalleVenta;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;

class VentaController extends Controller
{
    private $productosServiceBaseUrl;

    public function __construct()
    {
        $host = env('PRODUCTOS_SERVICE_HOST', 'miramar-productos');
        $port = env('PRODUCTOS_SERVICE_PORT', '80');
        $this->productosServiceBaseUrl = "http://{$host}:{$port}";
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'id_cliente' => 'required|exists:clientes,id',
            'fecha' => 'required|date',
            'medio_pago' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.producto_id' => 'required|integer',
            'items.*.tipo' => 'required|in:servicio,paquete',
        ]);

        $totalVenta = 0;
        $detallesProcesados = [];

        DB::beginTransaction();

        try {
            foreach ($request->input('items') as $item) {
                $endpoint = ($item['tipo'] === 'servicio') ? 'servicios' : 'paquetes';
                
                $url = "{$this->productosServiceBaseUrl}/{$endpoint}/{$item['producto_id']}";
                
                $costoUnitario = $this->getCostoFromProductosService($endpoint, $item['producto_id']); 

                if ($costoUnitario === null) {
                    throw new \Exception("Producto o Paquete ID {$item['producto_id']} no encontrado en el Microservicio de Productos.");
                }

                $totalVenta += $costoUnitario;
                
                $detallesProcesados[] = [
                    'producto_id' => $item['producto_id'],
                    'tipo' => $item['tipo'],
                    'costo' => $costoUnitario,
                ];
            }

            $venta = Venta::create([
                'id_cliente' => $request->input('id_cliente'),
                'fecha' => $request->input('fecha'),
                'medio_pago' => $request->input('medio_pago'),
                'costo_total' => $totalVenta,
            ]);

            foreach ($detallesProcesados as $detalle) {
                DetalleVenta::create(array_merge($detalle, ['id_venta' => $venta->id]));
            }

            DB::commit();

            return response()->json($venta->load('detalles'), Response::HTTP_CREATED);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    public function index()
    {
        $ventas = Venta::with('detalles')->get();
        return response()->json($ventas);
    }

    public function show($id)
    {
        $venta = Venta::with('detalles')->findOrFail($id);
        return response()->json($venta);
    }

    public function update(Request $request, $id)
    {
        return response()->json(['message' => 'Lógica de actualización compleja omitida por simplificación de demo.'], Response::HTTP_NOT_IMPLEMENTED);
    }

    public function destroy($id)
    {
        $venta = Venta::findOrFail($id);
        
        $venta->delete(); 
        
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    private function getCostoFromProductosService(string $endpoint, int $productoId)
    {
        if ($productoId % 2 == 0) {
            return 100.00; 
        } else {
            return 150.00;
        }
    }
}