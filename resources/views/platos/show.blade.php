@extends('layouts.app')

@section('title', 'Detalles del Plato')

@section('header', 'Detalles del Plato')

@section('actions')
    <a href="{{ route('platos.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
    <a href="{{ route('platos.edit', $plato) }}" class="btn btn-warning btn-sm">
        <i class="bi bi-pencil"></i> Editar
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Información del Plato</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <!-- Estado destacado -->
                    <div class="col-12">
                        <div class="text-center p-3 bg-light rounded-3">
                            @if($plato->estado)
                                <span class="badge bg-success fs-5">✅ Activo</span>
                            @else
                                <span class="badge bg-danger fs-5">⛔ Inactivo</span>
                            @endif
                        </div>
                    </div>

                    <!-- Nombre -->
                    <div class="col-12">
                        <div class="border-bottom pb-2">
                            <label class="text-muted small">Nombre del Plato</label>
                            <h4 class="mb-0">{{ $plato->nombre }}</h4>
                        </div>
                    </div>

                    <!-- Precio -->
                    <div class="col-12 col-md-6">
                        <div class="border-bottom pb-2">
                            <label class="text-muted small">Precio</label>
                            <h3 class="text-success mb-0">Bs. {{ number_format($plato->precio, 2) }}</h3>
                        </div>
                    </div>

                    <!-- Categoría -->
                    <div class="col-12 col-md-6">
                        <div class="border-bottom pb-2">
                            <label class="text-muted small">Categoría</label>
                            <p class="mb-0">
                                <span class="badge bg-info fs-6">{{ $plato->categoria }}</span>
                            </p>
                        </div>
                    </div>

                    <!-- Fechas -->
                    <div class="col-12 col-md-6">
                        <div class="border-bottom pb-2">
                            <label class="text-muted small">Fecha de Creación</label>
                            <p class="mb-0">
                                <i class="bi bi-calendar-plus"></i>
                                {{ $plato->created_at ? $plato->created_at->format('d/m/Y H:i') : 'N/A' }}
                            </p>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="border-bottom pb-2">
                            <label class="text-muted small">Última Actualización</label>
                            <p class="mb-0">
                                <i class="bi bi-calendar-check"></i>
                                {{ $plato->updated_at ? $plato->updated_at->format('d/m/Y H:i') : 'N/A' }}
                            </p>
                        </div>
                    </div>

                    <!-- Resumen -->
                    <div class="col-12 mt-3">
                        <div class="alert alert-secondary">
                            <div class="row g-2 text-center">
                                <div class="col-6 col-sm-3">
                                    <div class="fw-bold">ID</div>
                                    <div>#{{ $plato->id }}</div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="fw-bold">Estado</div>
                                    <div>
                                        @if($plato->estado)
                                            <span class="text-success">Activo</span>
                                        @else
                                            <span class="text-danger">Inactivo</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="fw-bold">Categoría</div>
                                    <div>{{ $plato->categoria }}</div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="fw-bold">Precio</div>
                                    <div class="text-success">Bs. {{ number_format($plato->precio, 2) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex flex-column flex-sm-row gap-2 justify-content-end">
                    <a href="{{ route('platos.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver al listado
                    </a>
                    <a href="{{ route('platos.edit', $plato) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Editar Plato
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge.fs-5 {
        font-size: 1.25rem;
        padding: 0.5rem 1.5rem;
    }
    .badge.fs-6 {
        font-size: 1rem;
        padding: 0.4rem 1rem;
    }
</style>
@endpush