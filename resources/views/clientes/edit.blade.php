@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('header', 'Editar Cliente')

@section('actions')
    <a href="{{ route('clientes.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Editar: {{ $cliente->nombre_completo }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('clientes.update', $cliente) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <!-- Nombre Completo -->
                        <div class="col-12">
                            <label for="nombre_completo" class="form-label required">Nombre Completo *</label>
                            <input type="text" 
                                   class="form-control @error('nombre_completo') is-invalid @enderror" 
                                   id="nombre_completo" 
                                   name="nombre_completo" 
                                   value="{{ old('nombre_completo', $cliente->nombre_completo) }}"
                                   required>
                            @error('nombre_completo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- CI -->
                        <div class="col-12 col-md-6">
                            <label for="ci" class="form-label">Cédula de Identidad</label>
                            <input type="text" 
                                   class="form-control @error('ci') is-invalid @enderror" 
                                   id="ci" 
                                   name="ci" 
                                   value="{{ old('ci', $cliente->ci) }}">
                            @error('ci')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Celular -->
                        <div class="col-12 col-md-6">
                            <label for="celular" class="form-label required">Celular *</label>
                            <input type="text" 
                                   class="form-control @error('celular') is-invalid @enderror" 
                                   id="celular" 
                                   name="celular" 
                                   value="{{ old('celular', $cliente->celular) }}"
                                   required>
                            @error('celular')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Correo -->
                        <div class="col-12">
                            <label for="correo" class="form-label required">Correo Electrónico *</label>
                            <input type="email" 
                                   class="form-control @error('correo') is-invalid @enderror" 
                                   id="correo" 
                                   name="correo" 
                                   value="{{ old('correo', $cliente->correo) }}"
                                   required>
                            @error('correo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- ContVisitas -->
                        <div class="col-12 col-md-6">
                            <label for="contVisitas" class="form-label">Número de Visitas</label>
                            <input type="number" 
                                   class="form-control @error('contVisitas') is-invalid @enderror" 
                                   id="contVisitas" 
                                   name="contVisitas" 
                                   value="{{ old('contVisitas', $cliente->contVisitas ?? 0) }}"
                                   min="0">
                            @error('contVisitas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4 d-flex flex-column flex-sm-row gap-2 justify-content-end">
                        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Actualizar Cliente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .required:after {
        content: " *";
        color: red;
    }
</style>
@endpush