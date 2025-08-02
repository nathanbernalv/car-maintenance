<div class="table-responsive">
    <table with="100%">
        <tr>
            <td>

                <h4>Presupuesto #{{ $form['recepcion']->recepcion_id }}/1 <span class="badge badge-success">Aprobada</span></h4>
                
            </td>
        </tr>
    </table>
    <h4>Servicios seleccionados</h4>
    <table class="table table-bordered" width="100%">
        <tr>
            <th>#</th>
            <th>Servicio</th>
            <th width="1%">Cantidad</th>
            <th>Im&aacute;genes.</th>
            <th>Procedimiento</th>
            <th>Duraci&oacute;n</th>
        </tr>
        <tbody id="presupuesto-aprobado-detalle">
            <tr>
                <td colspan="5"><i class="fa fa-cog fa-spin"></i></td>
            </tr>
        </tbody>
    </table>

    <form id="form-check-img2" name="form_check_img2" method="post" enctype="multipart/form-data">
        <input type="file" style="display:none" id="file-check-img3" name="file-check-img"
            onchange="uploadTaskFile('presupuesto_item', $('#presupuesto-item-id').val(), 'file-check-img3', 'form-check-img2');" >
        <input type="hidden" id="presupuesto-item-id" name="presupuesto_item_id" value="">
    </form>
    
    <script>
        // desactivaf
        clearInterval(intervalId);
        // activar
        var intervalId = setInterval('getProcedimientoTiempo({{ $form['recepcion']->recepcion_id }});', 1500);
        document.write(intervalId);
    </script>

</div>