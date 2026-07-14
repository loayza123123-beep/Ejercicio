@extends('layouts.app')

@section('title', 'Detalles del Cliente')

@section('header', 'Detalles del Cliente')

@section('actions')
    <a href="{{ route('clientes.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
    <a href="{{ route('clientes.edit', ['cliente' => $cliente->getRouteKey()]) }}" class="btn btn-warning btn-sm">
        <i class="bi bi-pencil"></i> Editar
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Información del Cliente</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <!-- Nombre Completo -->
                    <div class="col-12">
                        <div class="border-bottom pb-2">
                            <label class="text-muted small">Nombre Completo</label>
                            <h5>{{ $cliente->nombre_completo }}</h5>
                        </div>
                    </div>

                    <!-- CI -->
                    <div class="col-12 col-md-6">
                        <div class="border-bottom pb-2">
                            <label class="text-muted small">Cédula de Identidad</label>
                            <p class="mb-0">{{ $cliente->ci ?? 'No registrado' }}</p>
                        </div>
                    </div>

                    <!-- Celular -->
                    <div class="col-12 col-md-6">
                        <div class="border-bottom pb-2">
                            <label class="text-muted small">Celular</label>
                            <p class="mb-0">{{ $cliente->celular }}</p>
                        </div>
                    </div>

                    <!-- Correo -->
                    <div class="col-12">
                        <div class="border-bottom pb-2">
                            <label class="text-muted small">Correo Electrónico</label>
                            <p class="mb-0">{{ $cliente->correo }}</p>
                        </div>
                    </div>

                    <!-- Visitas -->
                    <div class="col-12 col-md-6">
                        <div class="border-bottom pb-2">
                            <label class="text-muted small">Número de Visitas</label>
                            <p class="mb-0">{{ $cliente->contVisitas ?? 0 }}</p>
                        </div>
                    </div>

                    <!-- Fechas -->
                    <div class="col-12 col-md-6">
                        <div class="border-bottom pb-2">
                            <label class="text-muted small">Fecha de Registro</label>
                            <p class="mb-0">{{ $cliente->created_at ? $cliente->created_at->format('d/m/Y H:i') : 'N/A' }}</p>
                        </div>
                    </div>

                    @if($cliente->updated_at && $cliente->updated_at != $cliente->created_at)
                        <div class="col-12">
                            <div class="border-bottom pb-2">
                                <label class="text-muted small">Última Actualización</label>
                                <p class="mb-0">{{ $cliente->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-4 d-flex flex-column flex-sm-row gap-2 justify-content-end">
                    <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver al listado
                    </a>
                    <a href="{{ route('clientes.edit', ['cliente' => $cliente->getRouteKey()]) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Editar Cliente
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection