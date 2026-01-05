@extends('layouts.app')

@section('title', 'Gestión de Usuarios Internos')

@section('content')
<div class="card">
    <div class="page-header">
        <h2>👥 Listado de Usuarios Internos</h2>
        <a href="{{ route('user-admins.create') }}" class="btn btn-success">➕ Nuevo Usuario</a>
    </div>

    @if($userAdmins->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo Electrónico</th>
                    <th>Rol</th>
                </tr>
            </thead>
            <tbody>
                @foreach($userAdmins as $userAdmin)
                    <tr>
                        <td><span class="badge">#{{ $userAdmin->id }}</span></td>
                        <td><strong>{{ $userAdmin->nombre }}</strong></td>
                        <td>
                            <a href="mailto:{{ $userAdmin->correo }}" style="color: #667eea; text-decoration: none;">
                                📧 {{ $userAdmin->correo }}
                            </a>
                        </td>
                        <td>
                            <span class="badge" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                {{ $userAdmin->rol }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <p style="font-size: 18px; margin-top: 20px;">No hay usuarios internos registrados aún.</p>
            <a href="{{ route('user-admins.create') }}" class="btn btn-success" style="margin-top: 20px;">Crear Primer Usuario</a>
        </div>
    @endif
</div>
@endsection
