@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="card">
    <h2>✏️ Editar Producto</h2>

    <form action="{{ route('products.update', $product) }}" method="POST" style="margin-top: 20px;">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nombre">Nombre del Producto *</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $product->nombre) }}" required placeholder="Ingrese el nombre del producto">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="precio">Precio *</label>
                <input type="number" name="precio" id="precio" class="form-control" step="0.01" min="0" value="{{ old('precio', $product->precio) }}" required placeholder="0.00">
            </div>

            <div class="form-group">
                <label for="stock">Stock *</label>
                <input type="number" name="stock" id="stock" class="form-control" min="0" value="{{ old('stock', $product->stock) }}" required placeholder="0">
            </div>
        </div>

        <div class="form-group">
            <label for="category_id">Categoría</label>
            <select name="category_id" id="category_id" class="form-control">
                <option value="">Sin categoría</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->nombre }}
                    </option>
                @endforeach
            </select>
            <span class="help-text">Asigne una categoría para organizar mejor sus productos</span>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">💾 Actualizar Producto</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">❌ Cancelar</a>
        </div>
    </form>
</div>
@endsection
