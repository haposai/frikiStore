@extends('layouts.appadmin')

@section('title', 'Crear Producto')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="row">
                <div class="col-sm-8 m-auto">

                    <div class="card">
                        <div class="card-body">

                            <div class="card-header-2">
                                <h5>Información del Producto</h5>
                            </div>

                            {{-- Errores --}}
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST"
                                  action="{{ route('admin.products.store') }}"
                                  enctype="multipart/form-data"
                                  class="theme-form theme-form-2 mega-form">

                                @csrf

                                {{-- Nombre --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Nombre
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="text"
                                               name="name"
                                               class="form-control"
                                               value="{{ old('name') }}"
                                               required>
                                    </div>
                                </div>

                                {{-- Categoría --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Categoría
                                    </label>
                                    <div class="col-sm-9">
                                        <select name="category_id"
                                                class="form-control"
                                                required>
                                            <option value="">Seleccione</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Marca --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Marca
                                    </label>
                                    <div class="col-sm-9">
                                        <select name="brand_id"
                                                class="form-control">
                                            <option value="">Seleccione</option>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}">
                                                    {{ $brand->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Precio --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Precio
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="number"
                                               name="price"
                                               step="0.01"
                                               class="form-control"
                                               required>
                                    </div>
                                </div>

                                {{-- Stock --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Stock
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="number"
                                               name="stock"
                                               class="form-control"
                                               required>
                                    </div>
                                </div>

                                {{-- Estado --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Estado
                                    </label>
                                    <div class="col-sm-9">
                                        <select name="status"
                                                class="form-control">
                                            <option value="active">Activo</option>
                                            <option value="inactive">Inactivo</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Imagen --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Imagen
                                    </label>

                                    <div class="col-sm-9">
                                        <input type="file"
                                               name="image"
                                               id="imageInput"
                                               class="form-control"
                                               accept="image/*">

                                        {{-- Preview --}}
                                        <div class="mt-3">
                                            <img id="imagePreview"
                                                 src="{{ asset('assetsAdmin/images/product/placeholder.png') }}"
                                                 class="img-fluid rounded"
                                                 style="max-width: 120px;">
                                        </div>
                                    </div>
                                </div>

                                {{-- Botones --}}
                                <div class="row">
                                    <div class="col-sm-9 offset-sm-3">
                                        <div class="d-flex gap-2">
                                            <button type="submit"
                                                    class="btn btn-solid">
                                                Guardar Producto
                                            </button>

                                            <a href="{{ route('admin.products.index') }}"
                                               class="btn btn-outline-secondary">
                                                Cancelar
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.getElementById('imageInput').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('imagePreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
