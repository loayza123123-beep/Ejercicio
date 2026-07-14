@extends('layouts.app')

@section('title', 'Lista de Clientes')

@section('header', 'Clientes')

@section('actions')
    <a href="{{ route('clientes.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle"></i> Nuevo Cliente
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive-custom">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre Completo</th>
                                <th class="d-none d-md-table-cell">CI</th>
                                <th>Celular</th>
                                <th class="d-none d-lg-table-cell">Correo</th>
                                <th class="d-none d-sm-table-cell">Visitas</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clientes ?? [] as $cliente)
                                <tr>
                                    <td>{{ $cliente->id }}</td>
                                    <td>{{ $cliente->nombre_completo }}</td>
                                    <td class="d-none d-md-table-cell">{{ $cliente->ci ?? 'N/A' }}</td>
                                    <td>{{ $cliente->celular }}</td>
                                    <td class="d-none d-lg-table-cell">{{ $cliente->correo }}</td>
                                    <td class="d-none d-sm-table-cell">{{ $cliente->contVisitas ?? 0 }}</td>
                                    <td>
                                        <div class="action-buttons d-flex flex-wrap gap-1">
                                            <a href="{{ route('clientes.show', $cliente) }}" 
                                               class="btn btn-info btn-sm" 
                                               title="Ver">
                                                <i class="bi bi-eye"></i>
                                                <span class="d-none d-sm-inline">Ver</span>
                                            </a>
                                            <a href="{{ route('clientes.edit', $cliente) }}" 
                                               class="btn btn-warning btn-sm" 
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                                <span class="d-none d-sm-inline">Editar</span>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-danger btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal{{ $cliente->id }}"
                                                    title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                                <span class="d-none d-sm-inline">Eliminar</span>
                                            </button>
                                        </div>

                                        <!-- Modal de confirmación de eliminación -->
                                        <div class="modal fade" id="deleteModal{{ $cliente->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Confirmar Eliminación</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>¿Estás seguro de que deseas eliminar al cliente <strong>{{ $cliente->nombre_completo }}</strong>?</p>
                                                        <p class="text-danger">Esta acción no se puede deshacer.</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <form action="{{ route('clientes.destroy', $cliente) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Eliminar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="bi bi-inbox display-1 d-block text-muted"></i>
                                        <p class="text-muted">No hay clientes registrados</p>
                                        <a href="{{ route('clientes.create') }}" class="btn btn-primary">
                                            <i class="bi bi-plus-circle"></i> Crear primer cliente
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-cerrar alertas después de 5 segundos
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                const closeButton = alert.querySelector('.btn-close');
                if (closeButton) {
                    closeButton.click();
                }
            }, 5000);
        });
    });
</script>
@endpush