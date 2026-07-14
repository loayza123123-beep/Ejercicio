@extends('layouts.app')

@section('title', 'Lista de Platos')

@section('header', 'Platos')

@section('actions')
    <a href="{{ route('platos.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle"></i> Nuevo Plato
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <!-- Filtros -->
                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="searchPlato" placeholder="Buscar plato...">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <select class="form-select" id="filterCategoria">
                            <option value="">Todas las categorías</option>
                            <option value="Entrada">Entradas</option>
                            <option value="Plato Principal">Platos Principales</option>
                            <option value="Postre">Postres</option>
                            <option value="Bebida">Bebidas</option>
                            <option value="Acompañamiento">Acompañamientos</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <select class="form-select" id="filterEstado">
                            <option value="">Todos los estados</option>
                            <option value="1">Activos</option>
                            <option value="0">Inactivos</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-2">
                        <button class="btn btn-outline-secondary w-100" id="clearFilters">
                            <i class="bi bi-eraser"></i> Limpiar
                        </button>
                    </div>
                </div>

                <div class="table-responsive-custom">
                    <table class="table table-striped table-hover" id="platosTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th class="d-none d-md-table-cell">Categoría</th>
                                <th>Precio</th>
                                <th class="d-none d-sm-table-cell">Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($platos ?? [] as $plato)
                                <tr>
                                    <td>{{ $plato->id }}</td>
                                    <td>{{ $plato->nombre }}</td>
                                    <td class="d-none d-md-table-cell">
                                        <span class="badge bg-info">{{ $plato->categoria }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success">
                                            ${{ number_format($plato->precio, 2) }}
                                        </span>
                                    </td>
                                    <td class="d-none d-sm-table-cell">
                                        @if($plato->estado)
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-danger">Inactivo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-buttons d-flex flex-wrap gap-1">
                                            <a href="{{ route('platos.show', $plato) }}" 
                                               class="btn btn-info btn-sm" 
                                               title="Ver">
                                                <i class="bi bi-eye"></i>
                                                <span class="d-none d-sm-inline">Ver</span>
                                            </a>
                                            <a href="{{ route('platos.edit', $plato) }}" 
                                               class="btn btn-warning btn-sm" 
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                                <span class="d-none d-sm-inline">Editar</span>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-danger btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal{{ $plato->id }}"
                                                    title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                                <span class="d-none d-sm-inline">Eliminar</span>
                                            </button>
                                        </div>

                                        <!-- Modal de confirmación de eliminación -->
                                        <div class="modal fade" id="deleteModal{{ $plato->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Confirmar Eliminación</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>¿Estás seguro de que deseas eliminar el plato <strong>{{ $plato->nombre }}</strong>?</p>
                                                        <p class="text-danger">Esta acción no se puede deshacer.</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <form action="{{ route('platos.destroy', $plato) }}" method="POST">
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
                                    <td colspan="6" class="text-center py-4">
                                        <i class="bi bi-egg display-1 d-block text-muted"></i>
                                        <p class="text-muted">No hay platos registrados</p>
                                        <a href="{{ route('platos.create') }}" class="btn btn-primary">
                                            <i class="bi bi-plus-circle"></i> Crear primer plato
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                @if(isset($platos) && method_exists($platos, 'links'))
                    <div class="d-flex justify-content-center mt-3">
                        {{ $platos->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge {
        font-size: 0.85rem;
        padding: 0.35rem 0.65rem;
    }
    .table-responsive-custom {
        overflow-x: auto;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchPlato');
        const filterCategoria = document.getElementById('filterCategoria');
        const filterEstado = document.getElementById('filterEstado');
        const clearBtn = document.getElementById('clearFilters');
        const table = document.getElementById('platosTable');
        const rows = table.querySelectorAll('tbody tr');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            const categoria = filterCategoria.value.toLowerCase();
            const estado = filterEstado.value;

            rows.forEach(row => {
                if (row.querySelector('td[colspan]')) return; // Skip empty state row

                const nombre = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const rowCategoria = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';
                const estadoBadge = row.querySelector('td:nth-child(5)')?.textContent.trim() || '';

                let show = true;

                // Filtro por nombre
                if (searchTerm && !nombre.includes(searchTerm)) {
                    show = false;
                }

                // Filtro por categoría
                if (categoria && rowCategoria !== categoria) {
                    show = false;
                }

                // Filtro por estado
                if (estado) {
                    const isActive = estadoBadge === 'Activo';
                    if ((estado === '1' && !isActive) || (estado === '0' && isActive)) {
                        show = false;
                    }
                }

                row.style.display = show ? '' : 'none';
            });
        }

        // Event listeners
        searchInput.addEventListener('input', filterTable);
        filterCategoria.addEventListener('change', filterTable);
        filterEstado.addEventListener('change', filterTable);

        // Limpiar filtros
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            filterCategoria.value = '';
            filterEstado.value = '';
            filterTable();
        });

        // Auto-cerrar alertas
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