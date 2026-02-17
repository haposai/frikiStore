@extends('layouts.appadmin')

@section('title', 'Productos')

@section('content')

<div class="container-fluid">

    <div class="card">
        <div class="card-body">

            {{-- Header --}}
            <div class="title-header option-title d-sm-flex d-block">
                <h5>Listado de Productos</h5>

                <div class="right-options">
                    <ul>
                        <li>
                            <a class="btn btn-solid"
                               href="{{ route('admin.products.create') }}">
                                Agregar Producto
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Tabla --}}
            <div class="table-responsive">
                <table class="table all-package theme-table table-product"
                       id="products-table">

                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Marca</th>
                            <th>Stock</th>
                            <th>Precio</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($products as $product)
                            <tr>

                                {{-- Miniatura --}}
                                <td>
                                    <div class="table-image">
                                        <img
                                            src="{{ $product->image
                                                    ? asset('storage/' . $product->image)
                                                    : asset('assetsAdmin/images/product/placeholder.png') }}"
                                            class="img-fluid"
                                            style="max-width: 60px"
                                            alt="{{ $product->name }}">
                                    </div>
                                </td>

                                {{-- Nombre --}}
                                <td>{{ $product->name }}</td>

                                {{-- Categoría --}}
                                <td>{{ $product->category?->name ?? '-' }}</td>

                                {{-- Marca --}}
                                <td>{{ $product->brand?->name ?? '-' }}</td>

                                {{-- Stock --}}
                                <td>{{ $product->stock }}</td>

                                {{-- Precio --}}
                                <td class="td-price">
                                    ${{ number_format($product->price, 2) }}
                                </td>

                                {{-- Acciones --}}
                                <td>
                                    <ul>
                                        <li>
                                            <a href="{{ route('admin.products.edit', $product) }}">
                                                <i class="ri-pencil-line"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <form method="POST"
                                                  action="{{ route('admin.products.destroy', $product) }}"
                                                  class="form-delete">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="btn-delete bg-transparent border-0">
                                                    <i class="ri-delete-bin-line text-danger"></i>
                                                </button>
                                            </form>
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
@endsection

@push('scripts')

<script>
    $(document).ready(function () {
        $('#products-table').DataTable({
            pageLength: 10,
            order: [[0, 'desc']],
            language: {
                search: "Buscar:",
                lengthMenu: "Mostrar _MENU_ registros",
                info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                zeroRecords: "No se encontraron resultados",
                paginate: {
                    next: "Siguiente",
                    previous: "Anterior"
                }
            }
        });
    });

    $('.btn-delete').on('click', function (e) {
        e.preventDefault();

        let form = $(this).closest('form');

        Swal.fire({
            title: '¿Eliminar producto?',
            text: 'Esta acción no se puede deshacer',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            confirmButtonText: 'Eliminar'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
</script>
@endpush