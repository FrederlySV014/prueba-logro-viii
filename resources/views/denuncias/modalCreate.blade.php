<div class="modal fade" id="modalCreate" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">

            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold">Nueva Denuncia</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('denuncias.store') }}" method="POST" id="formCreate">
                @csrf

                <div class="modal-body p-4">
                    <div class="row g-4">
                        
                        {{-- IZQUIERDA --}}
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3 fw-bold">Información de la Denuncia</h6>

                            {{-- ID --}}
                            <div class="mb-3">
                                <label class="form-label text-muted small">ID</label>
                                <input type="text" id="create_id" class="form-control form-control-sm bg-light" readonly>
                            </div>

                            {{-- Título --}}
                            <div class="mb-3">
                                <label class="form-label text-muted small">Título *</label>
                                <input type="text" name="titulo" class="form-control" required maxlength="100" placeholder="Ingrese el título">
                            </div>

                            {{-- Descripción --}}
                            <div class="mb-3">
                                <label class="form-label text-muted small">Descripción *</label>
                                <textarea name="descripcion" class="form-control" maxlength="255" required placeholder="Ingrese la descripción" rows="3"></textarea>
                            </div>

                            {{-- Ubicación --}}
                            <div class="mb-3">
                                <label class="form-label text-muted small">Ubicación *</label>
                                <input type="text" name="ubicacion" class="form-control" required maxlength="150" placeholder="Ingrese la ubicación">
                            </div>

                            {{-- Estado --}}
                            <div class="mb-3">
                                <label class="form-label text-muted small">Estado *</label>
                                <select name="estado" class="form-select" required>
                                    <option value="">Seleccione un estado</option>
                                    <option value="pendiente">Pendiente</option>
                                    <option value="en proceso">En proceso</option>
                                    <option value="resuelto">Resuelto</option>
                                </select>
                            </div>
                        </div>

                        {{-- DERECHA --}}
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3 fw-bold">Información del Ciudadano</h6>

                            {{-- Ciudadano --}}
                            <div class="mb-3">
                                <label class="form-label text-muted small">Ciudadano *</label>
                                <input type="text" name="ciudadano" class="form-control" required maxlength="100" placeholder="Ingrese el nombre del ciudadano">
                            </div>

                            {{-- Teléfono SOLO NÚMEROS --}}
                            <div class="mb-3">
                                <label class="form-label text-muted small">Teléfono *</label>
                                <input type="text" name="telefono_ciudadano" id="telefonoCreate"
                                       class="form-control" required maxlength="9"
                                       placeholder="Ingrese el teléfono">
                                <small id="telefonoError" class="text-danger d-none">Solo se permiten números</small>
                            </div>

                            {{-- Fecha --}}
                            <div class="mb-3">
                                <label class="form-label text-muted small">Fecha de Registro</label>
                                <input type="text" id="create_fecha_registro" class="form-control" readonly>
                            </div>

                            <div class="alert alert-info alert-sm mt-4" role="alert">
                                <small><strong>Nota:</strong> Los campos marcados con * son obligatorios.</small>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Denuncia</button>
                </div>

            </form>
        </div>
    </div>
</div>
