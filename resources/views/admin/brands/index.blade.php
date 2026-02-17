@extends('layouts.appadmin')

@section('title', 'Marcas')

@section('content')

<div class="card">
    <div class="card-body">

        <!-- Header -->
        <div class="title-header option-title d-sm-flex d-block">
            <h5>Listado de Marcas</h5>

            <div class="right-options">
                <ul>
                    <li>
                        <a href="{{ route('admin.brands.index') }}">Refresh</a>
                    </li>
                    <li>
                        <a class="btn btn-solid"
                           href="{{ route('admin.brands.create') }}">
                            Nueva Marca
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Mensajes -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Table -->
        <div class="table-responsive">
            <table class="table all-package theme-table"
                   id="brandsTable">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Slug</th>
                        <th>Descripción</th>
                        <th>Opciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($brands as $brand)
                        <tr>
                            <td>{{ $brand->id }}</td>

                            <td>
                                <strong>{{ $brand->name }}</strong>
                            </td>

                            <td>{{ $brand->slug }}</td>

                            <td>
                                {{ $brand->description ?? '-' }}
                            </td>

                            <td>
                                <ul class="d-flex gap-2">
                                    <li>
                                        <a href="{{ route('admin.brands.edit', $brand) }}">
                                            <i class="ri-pencil-line"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <form action="{{ route('admin.brands.destroy', $brand) }}"
                                              method="POST"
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

@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#brandsTable').DataTable({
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
            title: '¿Eliminar marca?',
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
