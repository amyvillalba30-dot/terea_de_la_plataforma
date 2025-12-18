@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3 shadow-sm h-100">
            <div class="card-header">Usuarios Registrados</div>
            <div class="card-body">
                <h2 class="card-title display-4">{{ $stats['users'] }}</h2>
                <p class="card-text">Total de usuarios en plataforma.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3 shadow-sm h-100">
            <div class="card-header">Productos Activos</div>
            <div class="card-body">
                <h2 class="card-title display-4">{{ $stats['products'] }}</h2>
                <p class="card-text">Total de productos en inventario.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3 shadow-sm h-100">
            <div class="card-header">Categorías</div>
            <div class="card-body">
                <h2 class="card-title display-4 text-dark">{{ $stats['categories'] }}</h2>
                <p class="card-text text-dark">Categorías definidas.</p>
            </div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="m-0 font-weight-bold text-primary">Usuarios Recientes</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Fecha Registro</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">No hay usuarios registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end">
            {!! $users->links('pagination::bootstrap-5') !!}
        </div>
    </div>
</div>
@endsection
