@extends('layouts.app')

@section('title', 'Editar Plato')

@section('header', 'Editar Plato')

@section('actions')
    <a href="{{ route('platos.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Editar: {{ $plato->nombre }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('platos.update', $plato) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <!-- Nombre -->
                        <div class="col-12">
                            <label for="nombre" class="form-label required">Nombre del Plato *</label>
                            <input type="text" 
                                   class="form-control @error('nombre') is-invalid @enderror" 
                                   id="nombre" 
                                   name="nombre" 
                                   value="{{ old('nombre', $plato->nombre) }}"
                                   placeholder="Ej: Lomo Saltado, Ceviche, etc."
                                   required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Precio -->
                        <div class="col-12 col-md-6">
                            <label for="precio" class="form-label required">Precio (Bs.) *</label>
                            <div class="input-group">
                                <span class="input-group-text">Bs.</span>
                                <input type="number" 
                                       class="form-control @error('precio') is-invalid @enderror" 
                                       id="precio" 
                                       name="precio" 
                                       value="{{ old('precio', $plato->precio) }}"
                                       step="0.01"
                                       min="0"
                                       placeholder="0.00"
                                       required>
                                @error('precio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Categoría -->
                        <div class="col-12 col-md-6">
                            <label for="categoria" class="form-label required">Categoría *</label>
                            <select class="form-select @error('categoria') is-invalid @enderror" 
                                    id="categoria" 
                                    name="categoria" 
                                    required>
                                <option value="">Seleccionar categoría</option>
                                <option value="Entrada" {{ old('categoria', $plato->categoria) == 'Entrada' ? 'selected' : '' }}>Entrada</option>
                                <option value="Plato Principal" {{ old('categoria', $plato->categoria) == 'Plato Principal' ? 'selected' : '' }}>Plato Principal</option>
                                <option value="Postre" {{ old('categoria', $plato->categoria) == 'Postre' ? 'selected' : '' }}>Postre</option>
                                <option value="Bebida" {{ old('categoria', $plato->categoria) == 'Bebida' ? 'selected' : '' }}>Bebida</option>
                                <option value="Acompañamiento" {{ old('categoria', $plato->categoria) == 'Acompañamiento' ? 'selected' : '' }}>Acompañamiento</option>
                            </select>
                            @error('categoria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Estado -->
                        <div class="col-12">
                            <label for="estado" class="form-label required">Estado *</label>
                            <div class="row g-2">
                                <div class="col-12 col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="radio" 
                                               name="estado" 
                                               id="estadoActivo" 
                                               value="1"
                                               {{ old('estado', $plato->estado) == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="estadoActivo">
                                            <span class="badge bg-success">Activo</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="radio" 
                                               name="estado" 
                                               id="estadoInactivo" 
                                               value="0"
                                               {{ old('estado', $plato->estado) == 0 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="estadoInactivo">
                                            <span class="badge bg-danger">Inactivo</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('estado')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Información adicional -->
                        <div class="col-12">
                            <div class="alert alert-info">
                                <div class="row g-2 small">
                                    <div class="col-12 col-sm-6">
                                        <strong>Creado:</strong> {{ $plato->created_at ? $plato->created_at->format('d/m/Y H:i') : 'N/A' }}
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <strong>Última actualización:</strong> {{ $plato->updated_at ? $plato->updated_at->format('d/m/Y H:i') : 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex flex-column flex-sm-row gap-2 justify-content-end">
                        <a href="{{ route('platos.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Actualizar Plato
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validación en tiempo real del precio
        const precioInput = document.getElementById('precio');
        precioInput.addEventListener('input', function() {
            if (this.value < 0) {
                this.value = 0;
            }
            if (this.value.includes('.')) {
                const parts = this.value.split('.');
                if (parts[1] && parts[1].length > 2) {
                    this.value = parseFloat(this.value).toFixed(2);
                }
            }
        });
    });
</script>
@endpush