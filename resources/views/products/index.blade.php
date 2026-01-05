@extends('layouts.app')

@section('title', 'Gestión de Productos')

@section('content')
<div class="card">
    <div class="page-header">
        <h2>📦 Listado de Productos</h2>
        <a href="{{ route('products.create') }}" class="btn btn-success">➕ Nuevo Producto</a>
    </div>

    @if($products->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Categoría</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td><span class="badge">#{{ $product->id }}</span></td>
                        <td><strong>{{ $product->nombre }}</strong></td>
                        <td><strong style="color: #28a745;">${{ number_format($product->precio, 2) }}</strong></td>
                        <td>
                            <span style="color: {{ $product->stock > 10 ? '#28a745' : ($product->stock > 0 ? '#ffc107' : '#dc3545') }};">
                                {{ $product->stock }} unidades
                            </span>
                        </td>
                        <td>
                            @if($product->category)
                                <span class="badge" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                                    {{ $product->category->nombre }}
                                </span>
                            @else
                                <span style="color: #a0aec0;">Sin categoría</span>
                            @endif
                        </td>
                        <td class="actions">
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">✏️ Editar</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Está seguro de eliminar este producto?')">🗑️ Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <p style="font-size: 18px; margin-top: 20px;">No hay productos registrados aún.</p>
            <a href="{{ route('products.create') }}" class="btn btn-success" style="margin-top: 20px;">Crear Primer Producto</a>
        </div>
    @endif
</div>
@endsection
