<h2>Registro de checkeo / revisi&oacute;n de m&oacute;vil</h2>
<div class="row">
    <div class="col-lg-12">
        @if (isset($usuario->accesos['Recepción/Chequeo/Buscar ítem']))
        <label>Servicio / Producto</label>
        <input type="text" class="form-control" id="txt" name="txt" onkeypress="buscarServicioCheck($(this).val(), 'busquedaResultTbl', 'recepcionCheckItemList');" onkeyup="buscarServicioCheck($(this).val(), 'busquedaResultTbl', 'recepcionCheckItemList');" onkeydown="buscarServicioCheck($(this).val(), 'busquedaResultTbl', 'recepcionCheckItemList');" onfocus="this.select();">
        <hr>
        <table class="table table-bordered" width="100%">
            <tbody id="busquedaResultTbl"></tbody>
        </table>
        <hr>
        @endif
        <h5>Detalles encontrados</h5>
        <table class="table table-bordered" width="100%">
            <tbody id="recepcionCheckItemList">
                <tr>
                    <td>Sin detalles</td>
                </tr>
            </tbody>
        </table>

    </div>
</div>
EXISTE {{ isset($usuario->accesos['Recepción/Chequeo/Agregar imagen']) }}
<form id="form-check-img" name="form_check_img" method="post" enctype="multipart/form-data">
    <input type="file" style="display:none" id="file-check-img" name="file-check-img" onchange="uploadCheckFile('recepcion', '{{ $form['recepcion']->recepcion_id }}', 'file-check-img', 'form-check-img', $('#recepcion-check-id').val()+'_imgs');" >
    <input type="hidden" id="recepcion-id" name="recepcion_id" value="{{ $form['recepcion']->recepcion_id }}">
    <input type="hidden" id="recepcion-check-id" name="recepcion_check_id" value="">
</form>
