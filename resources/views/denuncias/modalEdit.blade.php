<div class="modal fade" id="modalEdit{{ $denuncia->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">

            <!-- Header -->
            <div class="modal-header text-white border-0"
                 style="background: linear-gradient(135deg, #0f4c75 0%, #1fb5ad 100%);">
                <h5 class="modal-title fw-bold">Editar Denuncia</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('denuncias.update', $denuncia->id) }}">
                @csrf
                @method('PUT')

                <div class="modal-body p-4">

                    <div class="row g-4">

                        <!-- IZQUIERDA -->
                        <div class="col-md-6">
                            <h6 class="text-primary fw-bold mb-3">Información de la Denuncia</h6>

                            <!-- ID -->
                            <div class="mb-3">
                                <label class="form-label text-muted small">ID</label>
                                <input type="text" class="form-control form-control-sm bg-light"
                                       value="{{ $denuncia->id }}" readonly>
                            </div>

                            <!-- Título -->
                            <div class="mb-3">
                                <label class="form-label text-muted small">Título *</label>
                                <input type="text" name="titulo" class="form-control" required maxlength="100"
                                       value="{{ $denuncia->titulo }}">
                            </div>

                            <!-- Descripción -->
                            <div class="mb-3">
                                <label class="form-label text-muted small">Descripción *</label>
                                <textarea name="descripcion" class="form-control" maxlength="255" required
                                          rows="3">{{ $denuncia->descripcion }}</textarea>
                            </div>

                            <!-- Ubicación -->
                            <div class="mb-3">
                                <label class="form-label text-muted small">Ubicación *</label>
                                <input type="text" name="ubicacion" class="form-control" required maxlength="150"
                                       value="{{ $denuncia->ubicacion }}">
                            </div>

                            <!-- Estado -->
                            <div class="mb-3">
                                <label class="form-label text-muted small">Estado *</label>
                                <select name="estado" class="form-select" required>
                                    <option value="pendiente" {{ $denuncia->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="en proceso" {{ $denuncia->estado == 'en proceso' ? 'selected' : '' }}>En proceso</option>
                                    <option value="resuelto" {{ $denuncia->estado == 'resuelto' ? 'selected' : '' }}>Resuelto</option>
                                </select>
                            </div>
                        </div>

                        <!-- DERECHA -->
                        <div class="col-md-6">
                            <h6 class="text-primary fw-bold mb-3">Información del Ciudadano</h6>

                            <!-- Ciudadano -->
                            <div class="mb-3">
                                <label class="form-label text-muted small">Ciudadano *</label>
                                <input type="text" name="ciudadano" class="form-control" required maxlength="100"
                                       value="{{ $denuncia->ciudadano }}">
                            </div>

                            <!-- Teléfono: solo números -->
                            <div class="mb-3">
                                <label class="form-label text-muted small">Teléfono *</label>
                                <input type="text" 
                                       name="telefono_ciudadano" 
                                       class="form-control"
                                       required maxlength="9"
                                       inputmode="numeric"
                                       pattern="[0-9]*"
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                       value="{{ $denuncia->telefono_ciudadano }}">
                            </div>

                            <!-- Fecha registro -->
                            <div class="mb-3">
                                <label class="form-label text-muted small">Fecha de Registro</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ $denuncia->fecha_registro }}" readonly>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>

            </form>
        </div>
    </div>
</div>
