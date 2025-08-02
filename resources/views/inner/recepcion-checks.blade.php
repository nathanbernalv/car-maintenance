<div class="table-responsive">
    <table with="100%">
        <tr>
            <td>
                <!--<button type="button" class="btn btn-default" onclick="showInsumos('{{$form['recepcion']->recepcion_id}}');">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M756-120 537-339l84-84 219 219-84 84Zm-552 0-84-84 276-276-68-68-28 28-51-51v82l-28 28-121-121 28-28h82l-50-50 142-142q20-20 43-29t47-9q24 0 47 9t43 29l-92 92 50 50-28 28 68 68 90-90q-4-11-6.5-23t-2.5-24q0-59 40.5-99.5T701-841q15 0 28.5 3t27.5 9l-99 99 72 72 99-99q7 14 9.5 27.5T841-701q0 59-40.5 99.5T701-561q-12 0-24-2t-23-7L204-120Z"/></svg>
                    Insumos presupuestados
                </button>-->
                <button type="button" class="btn btn-info" onclick="showServicioBuscar('{{$form['recepcion']->recepcion_id}}');">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M480-240Zm-320 80v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q37 0 73 4.5t72 14.5l-67 68q-20-3-39-5t-39-2q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32h240v80H160Zm400 40v-123l221-220q9-9 20-13t22-4q12 0 23 4.5t20 13.5l37 37q8 9 12.5 20t4.5 22q0 11-4 22.5T903-340L683-120H560Zm300-263-37-37 37 37ZM620-180h38l121-122-18-19-19-18-122 121v38Zm141-141-19-18 37 37-18-19ZM480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47Zm0-80q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm0-80Z"/></svg>
                    Nuevo servicio
                </button>

                <!--@if (\App\Models\RecepcionEstadoModel::find($form['recepcion']->recepcion_estado_id)->terminal_flag == 1)
                    <button id="btn-entrega" type="button" class="btn btn-warning" onclick="showEntrega('{{$form['recepcion']->recepcion_id}}');"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M240-160q-50 0-85-35t-35-85H40v-440q0-33 23.5-56.5T120-800h560v160h120l120 160v200h-80q0 50-35 85t-85 35q-50 0-85-35t-35-85H360q0 50-35 85t-85 35Zm0-80q17 0 28.5-11.5T280-280q0-17-11.5-28.5T240-320q-17 0-28.5 11.5T200-280q0 17 11.5 28.5T240-240ZM120-360h32q17-18 39-29t49-11q27 0 49 11t39 29h272v-360H120v360Zm600 120q17 0 28.5-11.5T760-280q0-17-11.5-28.5T720-320q-17 0-28.5 11.5T680-280q0 17 11.5 28.5T720-240Zm-40-200h170l-90-120h-80v120ZM360-540Z"/></svg> Anular entrega</button>
                @else
                    <button id="btn-entrega" type="button" class="btn btn-success" onclick="showEntrega('{{$form['recepcion']->recepcion_id}}');"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M240-160q-50 0-85-35t-35-85H40v-440q0-33 23.5-56.5T120-800h560v160h120l120 160v200h-80q0 50-35 85t-85 35q-50 0-85-35t-35-85H360q0 50-35 85t-85 35Zm0-80q17 0 28.5-11.5T280-280q0-17-11.5-28.5T240-320q-17 0-28.5 11.5T200-280q0 17 11.5 28.5T240-240ZM120-360h32q17-18 39-29t49-11q27 0 49 11t39 29h272v-360H120v360Zm600 120q17 0 28.5-11.5T760-280q0-17-11.5-28.5T720-320q-17 0-28.5 11.5T680-280q0 17 11.5 28.5T720-240Zm-40-200h170l-90-120h-80v120ZM360-540Z"/></svg> Entrega</button>
                @endif-->

                <!--<button type="button" class="btn btn-danger" onclick="unsetRecepcion('{{$form['recepcion']->recepcion_id}}');"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M240-160q-50 0-85-35t-35-85H40v-440q0-33 23.5-56.5T120-800h560v160h120l120 160v200h-80q0 50-35 85t-85 35q-50 0-85-35t-35-85H360q0 50-35 85t-85 35Zm0-80q17 0 28.5-11.5T280-280q0-17-11.5-28.5T240-320q-17 0-28.5 11.5T200-280q0 17 11.5 28.5T240-240ZM120-360h32q17-18 39-29t49-11q27 0 49 11t39 29h272v-360H120v360Zm600 120q17 0 28.5-11.5T760-280q0-17-11.5-28.5T720-320q-17 0-28.5 11.5T680-280q0 17 11.5 28.5T720-240Zm-40-200h170l-90-120h-80v120ZM360-540Z"/></svg> Anular recepci&oacute;n</button>-->
            </td>
        </tr>
    </table>
    <h4>Servicios seleccionados</h4>
    <table class="table table-bordered" width="100%">
        <tr>
            <th>Nombre/Descripci&oacute;n</th>
            <th width="1%">Servicio/Producto</th>
            <th>Im&aacute;genes</th>
            <th>Observaci&oacute;n</th>
            <!--<th>Inicio/T&eacute;rmino</th>-->
            <!--<th>Duraci&oacute;n</th>-->
        </tr>
        <tbody id="recepcion-servicio-list">
            <tr>
                <td colspan="3"><i class="fa fa-cog fa-spin"></i></td>
            </tr>
        </tbody>
    </table>

    <form id="form-check-img" name="form_check_img" method="post" enctype="multipart/form-data">
        <input type="file" style="display:none" id="file-check-img" name="file-check-img" onchange="uploadCheckFile('recepcion', '{{ $form['recepcion']->recepcion_id }}', 'file-check-img', 'form-check-img', $('#recepcion-check-id').val()+'_imgs');" >
        <input type="hidden" id="recepcion-id" name="recepcion_id" value="{{ $form['recepcion']->recepcion_id }}">
        <input type="hidden" id="recepcion-check-id" name="recepcion_check_id" value="">
        <input type="hidden" id="servicio-id" name="servicio_id" value="">
    </form>
    
</div>