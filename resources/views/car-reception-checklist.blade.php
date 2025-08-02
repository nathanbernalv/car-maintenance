@include('inc/header-include')

<body class="user-profile">
  <div class="wrapper ">
    <div class="sidebar" data-color="orange">

      @include('inc/menu')

    </div>

    <div class="main-panel" id="main-panel">

      @if (!isset($usuario->accesos['Registrar recepción'])) 
      {{ die('<h4>El acceso a este módulo está deshabilitado</h4>') }}
      @endif

      @include('inc/nav-bar')

      <div class="panel-header panel-header-sm">
      </div>
      
      <div class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h4><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M160-400v-80h280v80H160Zm0-160v-80h440v80H160Zm0-160v-80h440v80H160Zm360 560v-123l221-220q9-9 20-13t22-4q12 0 23 4.5t20 13.5l37 37q8 9 12.5 20t4.5 22q0 11-4 22.5T863-380L643-160H520Zm300-263-37-37 37 37ZM580-220h38l121-122-18-19-19-18-122 121v38Zm141-141-19-18 37 37-18-19Z"/></svg> Recepci&oacute;n / Checklist {{isset($recepcion->recepcion_id)?'#'.$recepcion->recepcion_id:''}}</h4>
              </div>
              <div class="card-body">
                {{ $selection }}
                @if (isset($msg) == 1)
                <h3 style="display:none" id="recepcion-msg">{{$msg}}</h3>
                <script>
                  $('#recepcion-msg').fadeIn('fast').delay(3000).fadeOut('slow');
                </script>
                @endif

                <form id="form-reception" method="post" >
                  @csrf
                  <input type="hidden" value="" id="movilId" name="movilId">
                  <input type="hidden" value="" id="recepcionId" name="{{isset($recepcion->recepcion_id)?$recepcion->recepcion_id:''}}">

                  <div class="row">

                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <h5>Procedimiento</h5>

                        @foreach($form["recepcion_tipo"] as $k=>$tipo)
                          <input type="radio" value="{{$tipo->recepcion_tipo_id}}" name="tipo" id="recepcion_tipo_{{$tipo->nombre}}" @if ((isset($recepcion->recepcion_tipo_id) && $recepcion->recepcion_tipo_id == $tipo->recepcion_tipo_id) || (!isset($recepcion->recepcion_tipo_id) && $k == 0)) checked @endif onchange="getChecklistItems($(this).val(), 'checklist-items');">
                          <label for="mecanica">{{$tipo->nombre}}</label><br>
                        @endforeach

                      </div>
                    </div>


                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label>Fecha</label>
                        <input type="text" class="form-control" value="{{date('d-m-Y')}}" name="fecha" id="fecha" readonly>
                      </div>
                    </div>
                  </div>

                  <h6>Datos del cliente</h6>

                  <div class="row">
                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label for="rut">Rut <span class="text text-danger">(*)</span> - Sin puntos ni gui&oacute;n</label>
                        <input type="text" class="form-control" placeholder="Rut" value="@if (isset($recepcion->responsable->documento_id)){{$recepcion->responsable->documento_id}}@endif" name="rut" id="rut" required onfocus="this.select();" onblur="var re = /\D/g; var s = $(this).val(); $(this).val(s.replace(re, '')); checkRutPersona($(this).val(), '0');">
                      </div>
                    </div>
                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label>Nombre <span class="text text-danger">(*)</span></label>
                        <input type="text" class="form-control" placeholder="Nombre" value="@if (isset($recepcion->responsable->documento_id)){{$recepcion->responsable->nombres}}@endif" name="nombre" id="nombre" onfocus="this.select();">
                      </div>
                    </div>

                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label>Apellido paterno</label>
                        <input type="text" class="form-control" placeholder="Apellido paterno" value="@if (isset($recepcion->responsable->paterno)){{$recepcion->responsable->paterno}}@endif" name="paterno" id="paterno" onfocus="this.select();">
                      </div>
                    </div>
                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label>Apellido materno</label>
                        <input type="text" class="form-control" placeholder="Apellido materno" value="@if (isset($recepcion->responsable->materno)){{$recepcion->responsable->materno}}@endif" name="materno" id="materno" onfocus="this.select();">
                      </div>
                    </div>

                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label>Tel&eacute;fono</label>
                        <input type="text" class="form-control" placeholder="999999999" value="@if (isset($recepcion->responsable->contacto->telefonos)){{$recepcion->responsable->contacto->telefonos}}@endif" id="telefono" name="telefono">
                      </div>
                    </div>

                  </div>

                  <div class="row">

                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label for="run">Run <span class="text text-danger">(*) - Sin puntos ni gui&oacute;n</span></label>
                        <input type="text" class="form-control" placeholder="Run" value="@if (isset($recepcion->mandante->documento_id)){{$recepcion->mandante->documento_id}}@endif" name="run" id="run" required  onfocus="this.select();" onblur="var re = /\D/g; var s = $(this).val(); $(this).val(s.replace(re, '')); checkRutMandante($(this).val(), '1');">
                      </div>
                    </div>

                    <div class="col-md-9 pr-1">
                      <div class="form-group">
                        <label>Nombre de la empresa <span class="text text-danger">(*)</span></label>
                        <input type="text" class="form-control" placeholder="Razón social" value="@if (isset($recepcion->responsable->nombres)){{$recepcion->responsable->nombres}}@endif" name="razonSocial" id="razonSocial">
                      </div>
                    </div>

                  </div>

                  <h6>Veh&iacute;culo</h6>

                  <div class="row">
                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label for="patente">Placa patente <span class="text text-danger">(*)</span>
                          <br>
                          (Sin d&iacute;gito verificador)</label>
                        <input type="text" class="form-control" placeholder="XXXX99" value="{{isset($recepcion->movil->patente)?$recepcion->movil->patente:''}}" id="patente" name="patente" maxlength="6" onblur="checkPatente($(this).val());" style="text-transform:uppercase;">
                      </div>
                    </div>
                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                          <label for="fabricante">Fabricante <span class="text text-danger">(*)</span> @if (isset($usuario->accesos['Registrar recepción/Agregar fabricante']))<i class="fa fa-plus" style="cursor:pointer;" onclick="showFabricanteNuevo($(this).val());"></i>@endif</label>
                          <select class="form-control" id="fabricante" name="fabricante" onchange="getSelectList('modelo', $(this).val(), 'modelo', $(this).val());">
                          <option value="0">SELECCIONE FABRICANTE</option>
                          @foreach($form["fabricante"] as $f)
                          <option value="{{$f->fabricante_id}}" @if (isset($recepcion->movil->fabricante_id) && $recepcion->movil->fabricante_id == $f->fabricante_id) selected @endif>{{$f->nombre}}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label for="modelo">Modelo @if (isset($usuario->accesos['Registrar recepción/Agregar fabricante']))<i class="fa fa-plus" style="cursor:pointer;" onclick="showFabricanteModeloNuevo($(this).val());"></i>@endif</label>
                        <select class="form-control" id="modelo" name="modelo">
                          <option value="0">SELECCIONE FABRICANTE</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label for="kilometraje">Kilometraje</label>
                        <input type="number" class="form-control" placeholder="Kilometraje" value="0" name="kilometraje" id="kilometraje" onfocus="this.select();">
                      </div>
                    </div>
                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label for="kilometraje">VIN <small>Vehicle Identification Number</small></label>
                        <input type="text" class="form-control" placeholder="VIN" value="" name="vin" id="vin" onfocus="this.select();">
                      </div>
                    </div>
                  </div>

                  <a href="#" onclick="$('#divAdicionales').css('display', ($('#divAdicionales').css('display') == 'block'?'none':'block')); $('#equipo').focus(); return false;">Antecedentes adicionales</a>

                  <div class="row" style="display:none" id="divAdicionales">
                    <div class="col-md-12 pr-1">
                      <div class="form-group">
                        <label for="patente">Equipo</label>
                        <input type="text" class="form-control" placeholder="Equipo" value="{{isset($recepcion->equipo)?$recepcion->equipo:''}}" id="equipo" name="equipo" maxlength="1000" onfocus="this.select();">
                      </div>
                    </div>

                    <div class="col-md-12 pr-1">
                      <div class="form-group">
                        <label for="patente">Faena</label>
                        <input type="text" class="form-control" placeholder="Faena" value="{{isset($recepcion->faena)?$recepcion->feana:''}}" id="faena" name="faena" maxlength="1000" onfocus="this.select();">
                      </div>
                    </div>
                  </div>

                  <h6>Checklist</h6>

                  <div class="row">
                    <div class="col-md-12 pr-1">
                      <div class="form-group">
                        <div class="row" id="checklist">
                        </div>
                      </div>
                    </div>
                  </div>

                  <hr>
                  <h6>Observaciones del cliente</h6>

                  <div class="row">
                    <div class="col-md-12 pr-1">
                      <div class="form-group">
                        <textarea class="form-control" rows="3" id="observacion-cliente" name="observacion"></textarea>
                        <button type="button" class="btn btn-info" onclick="addObservacion('cliente', $('#observacion-cliente').val());"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h360v80H200v560h560v-360h80v360q0 33-23.5 56.5T760-120H200Zm120-160v-80h320v80H320Zm0-120v-80h320v80H320Zm0-120v-80h320v80H320Zm360-80v-80h-80v-80h80v-80h80v80h80v80h-80v80h-80Z"/></svg> Agregar observaci&oacute;n</button>
                        <table class="table table-bordered table-striped" width="100%">
                          <tbody id="observacion-cliente-list">
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>

                  <hr>

                  <h6>Detalles del servicio</h6>

                  <div class="row">
                    <div class="col-md-12 pr-1">
                      <div class="form-group">
                        <table class="table table-bordered table-striped" width="100%">
                          <tbody id="checklist-items">
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>

                  <hr>

                  <h6>Observaciones del mec&aacute;nico</h6>

                  <div class="row">
                    <div class="col-md-12 pr-1">
                      <div class="form-group">
                        <textarea class="form-control" rows="3" id="observacion-mecanico" name="observacion"></textarea>
                        <button type="button" class="btn btn-info" onclick="addObservacion('mecanico', $('#observacion-mecanico').val())"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h360v80H200v560h560v-360h80v360q0 33-23.5 56.5T760-120H200Zm120-160v-80h320v80H320Zm0-120v-80h320v80H320Zm0-120v-80h320v80H320Zm360-80v-80h-80v-80h80v-80h80v80h80v80h-80v80h-80Z"/></svg> Agregar observaci&oacute;n</button>
                        <table class="table table-bordered table-striped" width="100%">
                          <tbody id="observacion-mecanico-list">
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>

                  <h6>Condiciones del m&oacute;vil</h6>

                  <div class="row">
                    <div class="col-md-12 pr-1">
                      <div id="img">
                        <table width="100%" class="table table-bordered">
                          <tr>
                            <td width="50%">
                              <button type="button" class="btn btn-warning btn-sm" onclick="$('#img-upload').click();"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M480-260q75 0 127.5-52.5T660-440q0-75-52.5-127.5T480-620q-75 0-127.5 52.5T300-440q0 75 52.5 127.5T480-260Zm0-80q-42 0-71-29t-29-71q0-42 29-71t71-29q42 0 71 29t29 71q0 42-29 71t-71 29ZM160-120q-33 0-56.5-23.5T80-200v-480q0-33 23.5-56.5T160-760h126l74-80h240l74 80h126q33 0 56.5 23.5T880-680v480q0 33-23.5 56.5T800-120H160Zm0-80h640v-480H638l-73-80H395l-73 80H160v480Zm320-240Z"/></svg></button>
                            </td>
                            <td>Observaciones choques/raspaduras</td>
                          </tr>
                          <tbody id="checklist-img">
                            <tr>
                              <td colspan="2"><b><i>No hay observaciones</i></b></td>
                            </tr>
                          </tbody>
                        </table>
                        
                      </div>
                    </div>
                  </div>

                  <button type="button" class="btn btn-lg btn-primary pull-right" onclick="setRecepcion('form-reception');" id="btn-recepcion-registrar">Registrar</button>

                </form>

                <form id="form-img" method="post">
                  <input type="file" id="img-upload" style="display:none;" onchange="uploadImagen('recepcion', null, $(this).prop('id'), 'form-img', 'checklist-img');" >
                </form>
                <form id="form-print" method="get" target="_blank" >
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

  $(function () {
      @if (isset($recepcion->movil->fabricante_id) && $recepcion->movil->fabricante_id)
        getSelectList('modelo', $('#fabricante').val(), 'modelo', '@if ($recepcion->movil->fabricante_modelo_id){{$recepcion->movil->fabricante_modelo_id}}@endif' );
      @endif
      @if (isset($recepcion->responsable->contacto->region_id) && $recepcion->responsable->contacto->region_id)
        getSelectList('comuna', '{{$recepcion->responsable->contacto->region_id}}', 'comuna', );
      @endif

      getObservacion('cliente', 'observacion-cliente-list');
      getObservacion('mecanico', 'observacion-mecanico-list');

      getFileImg('recepcion', 'checklist-img');

      getChecklistItems($('input[name="tipo"]:checked').val(), 'checklist-items');
      console.log('Checklist **');
      getChecklist('checklist');

    }
  );

</script>
</body>

</html>