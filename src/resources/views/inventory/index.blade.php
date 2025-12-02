@extends('layout')

@section('content')

<h3>Listado de Almacén</h3>

<a href="{{ route('products.create') }}">Crear Nuevo Producto</a>
<br><br>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Descripción categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones Producto</th>
            <th>Acciones Categoría</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($products as $product)
        <tr>
            <td>{{ $product->id }}</td>

            <td>{{ $product->name }}</td>

            <td>{{ $product->category->name }}</td>

            <td>{{ $product->category->description }}</td>

            <td>{{ number_format($product->price, 2) }}</td>

            <td>{{ $product->stock }}</td>

            <td>
                <a href="{{ route('products.edit', $product) }}">Editar</a>
                <form action="{{ route('products.destroy', $product) }}" 
                      method="POST" 
                      style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('¿Borrar producto?')">Borrar</button>
                </form>
            </td>

            <td>
                <a href="{{ route('categories.edit', $product->category) }}">Editar</a>
                <form action="{{ route('categories.destroy', $product->category) }}"
                      method="POST"
                      style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('¿Borrar categoría?')">Borrar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
