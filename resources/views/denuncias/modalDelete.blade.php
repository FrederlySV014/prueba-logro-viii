<!-- MODAL ELIMINAR -->
<div class="modal fade" id="modalDelete{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content delete-modal">

            <div class="modal-header delete-header">
                <h6 class="modal-title">Confirmar</h6>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <p class="text-muted mb-3">¿Desea eliminar esta denuncia?</p>

                <form action="{{ route('denuncias.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button type="submit" class="btn btn-danger btn-sm">
                            Eliminar
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>
