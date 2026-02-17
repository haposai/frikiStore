@extends('layouts.appadmin')

@section('title', 'Editar Categoría')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="row">
                <div class="col-sm-8 m-auto">

                    <div class="card">
                        <div class="card-body">

                            <div class="card-header-2">
                                <h5>Editar Categoría</h5>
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
                                  action="{{ route('admin.categories.update', $category) }}"
                                  class="theme-form theme-form-2 mega-form">

                                @csrf
                                @method('PUT')

                                {{-- Nombre --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Nombre
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="text"
                                               name="name"
                                               class="form-control"
                                               value="{{ old('name', $category->name) }}"
                                               placeholder="Nombre de la categoría"
                                               required>
                                    </div>
                                </div>

                                {{-- Descripción --}}
                                <div class="mb-4 row">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Descripción
                                    </label>
                                    <div class="col-sm-9">
                                        <textarea name="description"
                                                  class="form-control"
                                                  rows="4"
                                                  placeholder="Descripción opcional">{{ old('description', $category->description) }}</textarea>
                                    </div>
                                </div>

                                {{-- Botones --}}
                                <div class="row">
                                    <div class="col-sm-9 offset-sm-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="submit" class="btn btn-solid">
                                                Actualizar Categoría
                                            </button>

                                            <a href="{{ route('admin.categories.index') }}"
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
