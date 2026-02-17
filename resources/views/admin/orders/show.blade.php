@extends('layouts.appadmin')

@section('title', 'Detalle de Orden')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="row mb-3">
        <div class="col-12">
            <h4>Orden #{{ $order->id }}</h4>
        </div>
    </div>

    <div class="row">

        {{-- INFO ORDEN --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">

                    <div class="card-header-2">
                        <h5>Información de la Orden</h5>
                    </div>

                    <ul class="order-details">
                        <li><strong>ID:</strong> #{{ $order->id }}</li>
                        <li><strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</li>
                        <li>
                            <strong>Estado:</strong>
                            <span class="{{ $order->status === 'paid' ? 'status-close' : 'status-danger' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </li>
                        <li>
                            <strong>Total:</strong>
                            ${{ number_format($order->total_price, 2) }}
                        </li>
                    </ul>

                </div>
            </div>
        </div>

        {{-- CLIENTE --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">

                    <div class="card-header-2">
                        <h5>Cliente</h5>
                    </div>

                    <ul class="order-details">
                        <li><strong>Nombre:</strong> {{ $order->user->name ?? 'N/A' }}</li>
                        <li><strong>Email:</strong> {{ $order->user->email ?? 'N/A' }}</li>
                        <li><strong>Teléfono:</strong> {{ $order->user->phone ?? '—' }}</li>
                        <li>
                            <strong>Dirección:</strong><br>
                            {{ $order->shippingAddress->address ?? '—' }}
                        </li>
                    </ul>

                </div>
            </div>
        </div>

    </div>

    {{-- PAGO --}}
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="card-header-2">
                        <h5>Información de Pago</h5>
                    </div>

                    <ul class="order-details">
                        <li>
                            <strong>Método:</strong>
                            {{ $order->payment->payment_method ?? '—' }}
                        </li>
                        <li>
                            <strong>ID Transacción:</strong>
                            {{ $order->payment->transaction_id ?? '—' }}
                        </li>
                        <li>
                            <strong>Estado:</strong>
                            {{ ucfirst($order->payment->status ?? '—') }}
                        </li>
                    </ul>

                </div>
            </div>
        </div>
    </div>

    {{-- PRODUCTOS --}}
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="card-header-2">
                        <h5>Productos Comprados</h5>
                    </div>

                    <div class="table-responsive">
                        <table class="table theme-table">
                            <thead>
                                <tr>
                                    <th>Imagen</th>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($order->orderItems as $item)
                                    <tr>

                                        {{-- Imagen --}}
                                        <td>
                                            <div class="table-image">
                                                <img
                                                    src="{{ $item->product->image
                                                        ? asset('storage/'.$item->product->image)
                                                        : asset('assetsAdmin/images/product/placeholder.png') }}"
                                                    class="img-fluid"
                                                    style="max-width: 60px;">
                                            </div>
                                        </td>

                                        {{-- Nombre --}}
                                        <td>
                                            {{ $item->product->name ?? 'Producto eliminado' }}
                                        </td>

                                        {{-- Precio --}}
                                        <td>
                                            ${{ number_format($item->price, 2) }}
                                        </td>

                                        {{-- Cantidad --}}
                                        <td>
                                            {{ $item->quantity }}
                                        </td>

                                        {{-- Subtotal --}}
                                        <td class="td-price">
                                            ${{ number_format($item->subtotal, 2) }}
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    {{-- TOTAL --}}
                    <div class="text-end mt-3">
                        <h5>
                            Total:
                            <span class="text-success">
                                ${{ number_format($order->total_price, 2) }}
                            </span>
                        </h5>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- BOTÓN --}}
    <div class="row mt-3">
        <div class="col-12 text-end">
            <a href="{{ route('admin.orders.index') }}"
               class="btn btn-outline-secondary">
                Volver al listado
            </a>
        </div>
    </div>

</div>

@endsection
