<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Throwable;

class CrudOrderViewController extends Controller
{
    /**
     * Listado de órdenes
     */
    public function index()
    {
        try {
            $orders = Order::with([
                    'user',
                    'payment'
                ])
                ->latest()
                ->paginate(15);

            Log::info('Listado de órdenes visualizado', [
                'admin_id' => auth()->id(),
            ]);

            return view('admin.orders.index', compact('orders'));

        } catch (Throwable $e) {

            Log::error('Error al listar órdenes', [
                'admin_id' => auth()->id(),
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
            ]);

            abort(500, 'Error al cargar las órdenes.');
        }
    }

    /**
     * Ver detalle de una orden
     */
    public function show(Order $order)
    {
        try {
            $order->load([
                'user',
                'orderItems.product',
                'payment',
                'shippingAddress'
            ]);

            Log::info('Detalle de orden visualizado', [
                'admin_id' => auth()->id(),
                'order_id' => $order->id,
            ]);

            return view('admin.orders.show', compact('order'));

        } catch (Throwable $e) {

            Log::error('Error al ver detalle de orden', [
                'admin_id' => auth()->id(),
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
            ]);

            abort(500, 'Error al cargar el detalle de la orden.');
        }
    }
}
