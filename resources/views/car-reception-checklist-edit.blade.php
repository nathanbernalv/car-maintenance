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
                        <?php
                        $tipo = \App\Models\RecepcionTipoModel::find($recepcion->recepcion_tipo_id);
                        echo '<span class="badge badge-'.$tipo->badge.'">'.$tipo->nombre.'</span>';
                        ?>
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
                        <label for="rut">Rut <span class="text text-danger">(*)</span></label>
                        <input type="text" class="form-control" placeholder="Rut" value="@if (isset($recepcion->responsable->documento_id)){{$recepcion->responsable->documento_id}}@endif" name="rut" id="rut" required /*oninput="checkRut(this)"*/ onfocus="this.select();" onblur="checkRutPersona($(this).val());">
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
                        <label for="run">Run <span class="text text-danger">(*)</span></label>
                        <input type="text" class="form-control" placeholder="Run" value="@if (isset($recepcion->mandante)){{$recepcion->mandante->documento_id}}@endif" name="run" id="run" required  onfocus="this.select();" onblur="checkRutMandante($(this).val(), '1');">
                      </div>
                    </div>

                    <div class="col-md-9 pr-1">
                      <div class="form-group">
                        <label>Nombre de la empresa <span class="text text-danger">(*)</span></label>
                        <input type="text" class="form-control" placeholder="Razón social" value="@if (isset($recepcion->mandante)){{$recepcion->responsable->nombres}}@endif" name="razonSocial" id="razonSocial">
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
                          <label for="fabricante">Fabricante <span class="text text-danger">(*)</span> <i class="fa fa-plus"></i></label>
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
                        <label for="modelo">Modelo <i class="fa fa-plus" style="cursor:pointer;" onclick="showFabricanteModeloNuevo($(this).val());"></i></label>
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

                  <hr>

                  <button type="button" class="btn btn-lg btn-primary pull-right" onclick="setRecepcion('form-reception');" id="btn-recepcion-registrar">Guardar cambios</button>
                  <a class="btn btn-lg btn-default pull-right" href="{{url('/recepcion-detail/')}}/{{$recepcion->recepcion_id}}"><i class="fa fa-chevron-left"></i> Volver</a>

                </form>

                <form id="form-img" method="post">
                  <input type="file" id="img-upload" style="display:none;" onchange="uploadImagen('recepcion', null, $(this).prop('id'), 'form-img', 'checklist-img');" >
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

      getObservacion('cliente', 'observacion-cliente-list', '{{$recepcion->recepcion_id}}');
      getObservacion('mecanico', 'observacion-mecanico-list', '{{$recepcion->recepcion_id}}');

      getFileImg('recepcion', 'checklist-img', '{{$recepcion->recepcion_id}}');

      //getChecklistItems($('input[name="tipo"]:checked').val(), 'checklist-items', '{{$recepcion->recepcion_id}}');
      console.log('Checklist **');
      getChecklist('checklist', '{{$recepcion->recepcion_id}}');

    }
  );

</script>
</body>

</html>