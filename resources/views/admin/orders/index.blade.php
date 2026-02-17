@extends('layouts.appadmin')

@section('title', 'Órdenes')

@section('content')

<div class="container-fluid">

    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-body">

                    <div class="title-header option-title d-sm-flex d-block">
                        <h5>Listado de Órdenes</h5>
                    </div>

                    <div class="table-responsive">
                        <table class="table all-package theme-table" id="ordersTable">
                            <thead>
                                <tr>
                                    <th># Orden</th>
                                    <th>Cliente</th>
                                    <th>Total</th>
                                    <th>Método Pago</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>

                                        {{-- ID --}}
                                        <td>#{{ $order->id }}</td>

                                        {{-- Cliente --}}
                                        <td>
                                            {{ $order->user->name ?? 'N/A' }} <br>
                                            <small class="text-muted">
                                                {{ $order->user->email ?? '' }}
                                            </small>
                                        </td>

                                        {{-- Total --}}
                                        <td class="td-price">
                                            ${{ number_format($order->total_price, 2) }}
                                        </td>

                                        {{-- Pago --}}
                                        <td>
                                            {{ $order->payment->payment_method ?? '—' }}
                                        </td>

                                        {{-- Estado --}}
                                        <td>
                                            @php
                                                $statusClass = match($order->status) {
                                                    'paid' => 'status-close',
                                                    'pending' => 'status-danger',
                                                    'cancelled' => 'status-danger',
                                                    default => 'status-close'
                                                };
                                            @endphp

                                            <span class="{{ $statusClass }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>

                                        {{-- Fecha --}}
                                        <td>
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </td>

                                        {{-- Acciones --}}
                                        <td>
                                            <ul>
                                                <li>
                                                    <a href="{{ route('admin.orders.show', $order->id) }}">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#ordersTable').DataTable({
            order: [[0, 'desc']],
            pageLength: 10,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            }
        });
    });
</script>
@endpush
