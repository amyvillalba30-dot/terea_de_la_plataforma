@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-lg-12 d-flex justify-content-between align-items-center">
        <h2>Listado de Categorías</h2>
        <div>
            <a class="btn btn-secondary me-2" href="{{ route('products.index') }}">Ir a Productos</a>
            <a class="btn btn-success" href="{{ route('categories.create') }}">Crear Nueva Categoría</a>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description ?? 'N/A' }}</td>
                <td>
                    <form action="{{ route('categories.destroy',$category->id) }}" method="POST">
                        <a class="btn btn-primary btn-sm" href="{{ route('categories.edit',$category->id) }}">Editar</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de eliminar esta categoría?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No hay categorías registradas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {!! $categories->links('pagination::bootstrap-5') !!}
</div>
@endsection
