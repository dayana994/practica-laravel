@extends('layouts.app')

@section('title', 'Crear Usuario Interno')

@section('content')
<div class="card">
    <h2>➕ Crear Nuevo Usuario Interno</h2>

    <form action="{{ route('user-admins.store') }}" method="POST" style="margin-top: 20px;">
        @csrf

        <div class="form-group">
            <label for="nombre">Nombre Completo *</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required placeholder="Ingrese el nombre completo del usuario">
        </div>

        <div class="form-group">
            <label for="correo">Correo Electrónico *</label>
            <input type="email" name="correo" id="correo" class="form-control" value="{{ old('correo') }}" required placeholder="usuario@ejemplo.com">
            <span class="help-text">El correo debe ser único y válido</span>
        </div>

        <div class="form-group">
            <label for="rol">Rol del Usuario *</label>
            <input type="text" name="rol" id="rol" class="form-control" value="{{ old('rol') }}" required placeholder="Ej: Administrador, Editor, Usuario">
            <span class="help-text">Ejemplos: Administrador, Editor, Usuario, Supervisor, etc.</span>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">💾 Guardar Usuario</button>
            <a href="{{ route('user-admins.index') }}" class="btn btn-secondary">❌ Cancelar</a>
        </div>
    </form>
</div>
@endsection
