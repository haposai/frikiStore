@extends('layouts.appadmin')

@section('title', 'Editar Usuario')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="row">
                <div class="col-sm-8 m-auto">

                    <div class="card">
                        <div class="card-body">

                            <div class="card-header-2">
                                <h5>Editar Usuario</h5>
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
                                  action="{{ route('admin.users.update', $user) }}"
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
                                               value="{{ old('name', $user->name) }}"
                                               placeholder="Nombre completo"
                                               required>
                                    </div>
                                </div>

                                {{-- Email (solo lectura) --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Email
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="email"
                                               class="form-control"
                                               value="{{ $user->email }}"
                                               readonly>
                                    </div>
                                </div>

                                {{-- Teléfono --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Teléfono
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="text"
                                               name="phone"
                                               class="form-control"
                                               value="{{ old('phone', $user->phone) }}"
                                               placeholder="Teléfono (opcional)">
                                    </div>
                                </div>

                                {{-- Dirección --}}
                                <div class="mb-4 row">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Dirección
                                    </label>
                                    <div class="col-sm-9">
                                        <textarea name="address"
                                                  class="form-control"
                                                  rows="3"
                                                  placeholder="Dirección (opcional)">{{ old('address', $user->address) }}</textarea>
                                    </div>
                                </div>

                                {{-- Rol --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Rol
                                    </label>
                                    <div class="col-sm-9">
                                        <select name="role"
                                                class="form-control"
                                                required>
                                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                                Admin
                                            </option>
                                            <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>
                                                Usuario
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Nueva contraseña (opcional) --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Nueva contraseña
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="password"
                                               name="password"
                                               class="form-control"
                                               placeholder="Dejar vacío para no cambiar">
                                    </div>
                                </div>

                                {{-- Confirmar contraseña --}}
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0">
                                        Confirmar contraseña
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="password"
                                               name="password_confirmation"
                                               class="form-control"
                                               placeholder="Confirmar contraseña">
                                    </div>
                                </div>

                                {{-- Botones --}}
                                <div class="row">
                                    <div class="col-sm-9 offset-sm-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="submit" class="btn btn-solid">
                                                Actualizar Usuario
                                            </button>

                                            <a href="{{ route('admin.users.index') }}"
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
