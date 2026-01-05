@extends('layouts.app')

@section('title', 'Gestión de Categorías')

@section('content')
<div class="card">
    <h2>🏷️ Gestión de Categorías</h2>

    <div style="margin-top: 30px; margin-bottom: 30px;">
        <h3>➕ Registrar Nueva Categoría</h3>
        <form action="{{ route('categories.store') }}" method="POST" style="margin-top: 20px;">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 2fr 1fr; gap: 15px; align-items: end;">
                <div class="form-group">
                    <label for="nombre">Nombre *</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required placeholder="Nombre de la categoría">
                </div>
                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <input type="text" name="descripcion" id="descripcion" class="form-control" value="{{ old('descripcion') }}" placeholder="Descripción opcional">
                </div>
                <div>
                    <button type="submit" class="btn btn-success" style="width: 100%;">💾 Registrar</button>
                </div>
            </div>
        </form>
    </div>

    <hr>

    @if($categories->count() > 0)
        <h3 style="margin-bottom: 20px; margin-top: 30px;">📋 Categorías Registradas</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Productos Asociados</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td><span class="badge">#{{ $category->id }}</span></td>
                        <td><strong>{{ $category->nombre }}</strong></td>
                        <td>
                            @if($category->descripcion)
                                {{ $category->descripcion }}
                            @else
                                <span style="color: #a0aec0;">Sin descripción</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                {{ $category->products_count }} producto(s)
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <p style="font-size: 18px; margin-top: 20px;">No hay categorías registradas aún.</p>
            <p style="color: #a0aec0; margin-top: 10px;">Use el formulario de arriba para crear la primera categoría.</p>
        </div>
    @endif
</div>
@endsection
