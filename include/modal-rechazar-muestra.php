<!-- Modal: Justificación de rechazo (todas las muestras) -->
<div class="modal fade" id="modalRechazarMuestra" tabindex="-1" role="dialog" aria-labelledby="modalRechazarMuestraLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalRechazarMuestraLabel"><i class="fa-solid fa-x"></i> Rechazar muestra</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="formRechazarMuestra" method="post" action="../php/lab-rechazar-muestra.php">
        <div class="modal-body">
          <input type="hidden" name="IdMuestra" id="rechazarIdMuestra" value="">
          <p class="mb-2">Muestra <strong id="rechazarMuestraInfo"></strong></p>
          <p class="text-muted small mb-2">Indique el motivo del rechazo. Se guardará en el sistema y se enviará por correo al usuario que registró la muestra.</p>
          <div class="form-group">
            <label for="JustificacionRechazo">Justificación <span class="text-danger">*</span></label>
            <textarea name="JustificacionRechazo" id="JustificacionRechazo" class="form-control" rows="4" placeholder="Ej.: Muestra en mal estado, etiqueta ilegible, cantidad insuficiente..." required maxlength="2000"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-danger"><i class="fa-solid fa-x"></i> Rechazar y notificar</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
(function() {
  $(document).on('click', '.btn-rechazar-muestra', function() {
    var id = $(this).data('id-muestra');
    var material = $(this).data('material') || '';
    $('#rechazarIdMuestra').val(id);
    $('#rechazarMuestraInfo').text('#' + id + (material ? ' - ' + material : ''));
    $('#JustificacionRechazo').val('');
    $('#modalRechazarMuestra').modal('show');
  });
})();
</script>
