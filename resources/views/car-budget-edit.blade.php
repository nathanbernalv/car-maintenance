@include('inc/header-include')

<body class="user-profile">
    <div class="wrapper ">
        <div class="sidebar" data-color="orange">

            @include('inc/menu')

        </div>

        <div class="main-panel" id="main-panel">

            @include('inc/nav-bar')

            <div class="panel-header panel-header-sm">
            </div>

            <div class="content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">

                                <h4>
                                    <button type="button" class="btn btn-info"
                                        onclick="
                                            $('#form-modal-presupuesto').prop('action', '{{ url('/recepcion-detail') }}/{{ $form['presupuesto']->recepcion_id }}');
                                            $('#form-modal-presupuesto').submit();"><i
                                            class="fa fa-chevron-left"></i></button> <svg
                                        xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960"
                                        width="24px" fill="#5f6368">
                                        <path
                                            d="M160-400v-80h280v80H160Zm0-160v-80h440v80H160Zm0-160v-80h440v80H160Zm360 560v-123l221-220q9-9 20-13t22-4q12 0 23 4.5t20 13.5l37 37q8 9 12.5 20t4.5 22q0 11-4 22.5T863-380L643-160H520Zm300-263-37-37 37 37ZM580-220h38l121-122-18-19-19-18-122 121v38Zm141-141-19-18 37 37-18-19Z" />
                                    </svg> Presupuesto
                                    {{ isset($form['presupuesto']->recepcion_id) ? '#' . $form['presupuesto']->recepcion_id . '-' . $form['presupuesto']->secuencia : '' }}
                                </h4>
                                <span class="text text-danger">(*) Los cambios realizados en esta edici&oacute;n
                                    ser&aacute;n aplicados de forma inmediata.</span>
                            </div>
                            <div class="card-body">

                                <form id="form-modal-presupuesto" method="post">
                                    @csrf

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card">
                                                <div class="card-body">

                                                    <table width="100%">
                                                        <tr>
                                                            <td>
                                                                <label>Descipci&oacute;n del trabajo <span
                                                                        class="text text-danger">(*)</span></label><br>
                                                                <span
                                                                    onclick="$('#presupuestoDescripcion').prop('disabled', false); $('#presupuestoDescripcion').focus(); $('#descripcion-edit').css('display', 'none'); $('#descripcion-save').css('display', 'block');"
                                                                    id="descripcion-edit">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        height="24px" viewBox="0 -960 960 960"
                                                                        width="24px" fill="#5f6368">
                                                                        <path
                                                                            d="M200-200h57l391-391-57-57-391 391v57Zm-80 80v-170l528-527q12-11 26.5-17t30.5-6q16 0 31 6t26 18l55 56q12 11 17.5 26t5.5 30q0 16-5.5 30.5T817-647L290-120H120Zm640-584-56-56 56 56Zm-141 85-28-29 57 57-29-28Z" />
                                                                    </svg>
                                                                </span>
                                                                <span style="display:none"
                                                                    onclick="$('#presupuestoDescripcion').prop('disabled', true); $('#descripcion-edit').css('display', 'block'); $('#descripcion-save').css('display', 'none');  setPresupuestoAttr('{{ $form['presupuesto']->presupuesto_id }}', 'descripcion', $('#presupuestoDescripcion').val());"
                                                                    id="descripcion-save">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        height="24px" viewBox="0 -960 960 960"
                                                                        width="24px" fill="#5f6368">
                                                                        <path
                                                                            d="M268-240 42-466l57-56 170 170 56 56-57 56Zm226 0L268-466l56-57 170 170 368-368 56 57-424 424Zm0-226-57-56 198-198 57 56-198 198Z" />
                                                                    </svg>
                                                                </span>

                                                                <textarea style="cursor:text" class="form-control" rows="2" id="presupuestoDescripcion" name="descripcion"
                                                                    placeholder="Descripción" maxlength="4000" onfocus="this.select();">{{ $form['presupuesto']->descripcion }}</textarea>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="50%">
                                                                <label>Descuento % <span
                                                                        class="text text-danger">(*)</span></label><br>
                                                                <span
                                                                    onclick="$('#presupuestoDescuento').prop('disabled', false); $('#presupuestoDescuento').focus(); $('#descuento-edit').css('display', 'none'); $('#descuento-save').css('display', 'block');"
                                                                    id="descuento-edit">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        height="24px" viewBox="0 -960 960 960"
                                                                        width="24px" fill="#5f6368">
                                                                        <path
                                                                            d="M200-200h57l391-391-57-57-391 391v57Zm-80 80v-170l528-527q12-11 26.5-17t30.5-6q16 0 31 6t26 18l55 56q12 11 17.5 26t5.5 30q0 16-5.5 30.5T817-647L290-120H120Zm640-584-56-56 56 56Zm-141 85-28-29 57 57-29-28Z" />
                                                                    </svg>
                                                                </span>
                                                                <span style="display:none"
                                                                    onclick="$('#presupuestoDescuento').prop('disabled', true); $('#descuento-edit').css('display', 'block'); $('#descuento-save').css('display', 'none');  setPresupuestoAttr('{{ $form['presupuesto']->presupuesto_id }}', 'descuento_porcentual', $('#presupuestoDescuento').val());"
                                                                    id="descuento-save">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        height="24px" viewBox="0 -960 960 960"
                                                                        width="24px" fill="#5f6368">
                                                                        <path
                                                                            d="M268-240 42-466l57-56 170 170 56 56-57 56Zm226 0L268-466l56-57 170 170 368-368 56 57-424 424Zm0-226-57-56 198-198 57 56-198 198Z" />
                                                                    </svg>
                                                                </span>

                                                                <input type="number" class="form-control"
                                                                    id="presupuestoDescuento" name="descuento"
                                                                    maxlength="2"
                                                                    onkeyup="$(this).val($(this).val()>99?99:$(this).val());"
                                                                    value="{{ $form['presupuesto']->descuento_porcentual }}"
                                                                    onfocus="this.select()" >
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label>Observaci&oacute;n <span
                                                                        class="text text-danger">(*)</span></label><br>

                                                                <span
                                                                    onclick="$('#presupuestoObservacion').prop('disabled', false); $('#presupuestoObservacion').focus(); $('#observacion-edit').css('display', 'none'); $('#observacion-save').css('display', 'block');"
                                                                    id="observacion-edit">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        height="24px" viewBox="0 -960 960 960"
                                                                        width="24px" fill="#5f6368">
                                                                        <path
                                                                            d="M200-200h57l391-391-57-57-391 391v57Zm-80 80v-170l528-527q12-11 26.5-17t30.5-6q16 0 31 6t26 18l55 56q12 11 17.5 26t5.5 30q0 16-5.5 30.5T817-647L290-120H120Zm640-584-56-56 56 56Zm-141 85-28-29 57 57-29-28Z" />
                                                                    </svg>
                                                                </span>
                                                                <span style="display:none"
                                                                    onclick="$('#presupuestoObservacion').prop('disabled', true); $('#observacion-edit').css('display', 'block'); $('#observacion-save').css('display', 'none'); setPresupuestoAttr('{{ $form['presupuesto']->presupuesto_id }}', 'observacion', $('#presupuestoObservacion').val());"
                                                                    id="observacion-save">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        height="24px" viewBox="0 -960 960 960"
                                                                        width="24px" fill="#5f6368">
                                                                        <path
                                                                            d="M268-240 42-466l57-56 170 170 56 56-57 56Zm226 0L268-466l56-57 170 170 368-368 56 57-424 424Zm0-226-57-56 198-198 57 56-198 198Z" />
                                                                    </svg>
                                                                </span>

                                                                <textarea class="form-control" rows="2" id="presupuestoObservacion" name="observacion" placeholder="Observación"
                                                                    maxlength="1000" onfocus="this.select()">{{ $form['presupuesto']->observacion }}</textarea>
                                                            </td>
                                                        </tr>
                                                    </table>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    &nbsp;
                                                </div>
                                                <div class="card-body">

                                                    <div class="row">
                                                        <div class="col-md-12 pr-1">
                                                            <div class="form-group">
                                                                <label for="patente">B&uacute;queda</label>
                                                                <input type="text" onfocus="this.select()"
                                                                    class="form-control"
                                                                    placeholder="Servicio / Producto" value=""
                                                                    id="modalPresupuestoBusqueda" name="buqeuda"
                                                                    maxlength="6"
                                                                    onkeyup="getPresupuestoBuscar2($(this).val(), 'presupestoResultado');">
                                                                <div class="table-responsive">
                                                                    <table class="table" width="100%">
                                                                        <tr>
                                                                            <th>#Id</th>
                                                                            <th>Nombre</th>
                                                                            <th>&nbsp;</th>
                                                                        </tr>
                                                                        <tbody id="presupestoResultado">
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 pr-1">
                                                            <div class="form-group">
                                                                <label for="exampleInputEmail1">Servicios
                                                                    seleccionados</label>
                                                                <input type="text" onfocus="this.select()"
                                                                    class="form-control"
                                                                    placeholder="Servicio / Producto" value=""
                                                                    id="modalPresupuestoFiltro" name="filtro"
                                                                    maxlength="6"
                                                                    onkeyup="getPresupuestoItem(null, 0, 'tblPresupestoServicio', $(this).val());">
                                                                <div class="table-responsive">
                                                                    <table class="table" width="100%">
                                                                        <tr>
                                                                            <th>#Id</th>
                                                                            <th>Nombre</th>
                                                                            <th align="rigth">Cantidad</th>
                                                                            <th align="rigth">Valor</th>
                                                                            <th align="rigth">Total</th>
                                                                            <th colspan="3">&nbsp;</th>
                                                                        </tr>
                                                                        <tbody id="tblPresupestoServicio">
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3>Im&aacute;genes</h3>
                                                    <div id="modalPresupuestoImagenMsg"></div>
                                                    <button type="button" class="btn btn-warning"
                                                        onclick="$('#presupuesto_img').click();">
                                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px"
                                                            viewBox="0 -960 960 960" width="24px" fill="#5f6368">
                                                            <path
                                                                d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H200Zm0-80h560v-560H200v560Zm40-80h480L570-480 450-320l-90-120-120 160Zm-40 80v-560 560Z" />
                                                        </svg> Agregar imagen
                                                    </button>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">

                                                        <table width="100%" class="table table-bordered">
                                                            <tbody id="presupuestoImagelist">
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <button type="button" class="btn btn-primary pull-right" onclick="setPresupuestoActualizar('form-modal-presupuesto', '{{ $form['presupuesto']->presupuesto_id }}');"><i class="fa fa-save"></i> Actualizar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </form>
                                <form id="form-presupuesto-edit-img" name="form-presupuesto-edit-img" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input style="display:none" type="file" name="presupuesto_img"
                                        id="presupuesto_img"
                                        onchange="uploadPresupuetoImagen('{{ $form['presupuesto']->presupuesto_id }}', $(this).prop('id'));">
                                </form>

                            </div>

                        </div>
                    </div>

                </div>
            </div>
            <footer class="footer">

                @include('inc/footer-include')
            </footer>
        </div>
    </div>



    @include('inc/js')

    <script>
        $(document).ready(
            function() {
                getPresupuestoItem('{{ $form['presupuesto']->presupuesto_id }}', null, 'tblPresupestoServicio', '');
                getFileImgPresupuesto('{{ $form['presupuesto']->presupuesto_id }}', 'presupuestoImagelist');

            }
        );
    </script>

</body>

</html>
