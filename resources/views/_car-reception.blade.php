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
                <h4><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M160-400v-80h280v80H160Zm0-160v-80h440v80H160Zm0-160v-80h440v80H160Zm360 560v-123l221-220q9-9 20-13t22-4q12 0 23 4.5t20 13.5l37 37q8 9 12.5 20t4.5 22q0 11-4 22.5T863-380L643-160H520Zm300-263-37-37 37 37ZM580-220h38l121-122-18-19-19-18-122 121v38Zm141-141-19-18 37 37-18-19Z"/></svg> Recepci&oacute;n #{{isset($recepcion->recepcion_id)?$recepcion->recepcion_id:''}}</h4>
              </div>
              <div class="card-body">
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

                  <h6>Veh&iacute;culo</h6>

                  <div class="row">
                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label for="patente">Placa patente <span class="text text-danger">(*)</span></label>
                        <input type="text" class="form-control" placeholder="XXXX99" value="{{isset($recepcion->movil->patente)?$recepcion->movil->patente:''}}" id="patente" name="patente" maxlength="6" onblur="checkPatente($(this).val());" style="text-transform:uppercase;">
                      </div>
                    </div>
                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                          <label for="exampleInputEmail1">Fabricante <span class="text text-danger">(*)</span> <i class="fa fa-plus"></i></label>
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
                        <label for="fabricante">A&ntilde;o</label>
                        <select class="form-control" id="anio" name="anio">
                          <option value="0">SELECCIONE AÑO</option>
                          @for($anio=date("Y"); $anio>1960; $anio--)
                          <option value="{{$anio}}" @if (isset($recepcion->movil->anio) && $recepcion->movil->anio == $anio) selected @endif>{{$anio}}</option>
                          @endfor
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-4 pr-1">
                      <div class="form-group">
                        <label>Combustible</label>
                        <select class="form-control" id="combustible" name="combustible">
                          <option value="0">SELECCIONE TIPO DE COMBUSTIBLE</option>
                          @foreach($form['combustible'] as $c)
                          <option value="{{$c->combustible_tipo_id}}" @if (isset($recepcion->movil->combustible_tipo_id) && $recepcion->movil->combustible_tipo_id == $c->combustible_tipo_id) selected @endif>{{$c->nombre}}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-md-2 pr-1">
                      <div class="form-group">
                        <label>Cilindrada</label>
                        <input type="number" class="form-control" placeholder="Cilindrada" value="@if (isset($recepcion->movil->cilindrada) && $recepcion->movil->cilindrada){{$recepcion->movil->cilindrada}}@endif" name="cilindrada" id="cilindrada">
                      </div>
                    </div>
                    <div class="col-md-2 pr-1">
                      <div class="form-group">
                        <label>Color</label>
                        <input type="text" class="form-control" placeholder="color" value="@if (isset($recepcion->color) && $recepcion->color){{$recepcion->color}}@endif" name="color" id="color">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6 pr-1">
                      <div class="form-group">
                        <label>Faena <span class="text text-danger">(*)</span></label>
                        <input type="text" maxlength="1000" class="form-control" id="faena" name="faena" value="@if (isset($recepcion->faena->nombre) && $recepcion->faena->nombre){{$recepcion->faena->nombre}}@endif">
                      </div>
                    </div>
                    <div class="col-md-6 pr-1">
                      <div class="form-group">
                        <label>Equipo</label>
                        <input type="text" maxlength="1000" class="form-control" id="equipo" name="equipo" value="@if (isset($recepcion->equipo) && $recepcion->equipo){{$recepcion->equipo}}@endif">
                      </div>
                    </div>
                  </div>

                  <hr>

                  <h6>Niveles</h6>

                  <div class="row">
                    <div class="col-md-4 pr-1">
                      <div class="form-group">
                        <label>Combustible</label>
                        <label class="text text-primary" for="combustible_alto">Alto</label>
                        <input type="radio" value="bajo" id="combustible_alto" name="combustible_nivel" @if (isset($recepcion->combustible_nivel) && $recepcion->combustible_nivel == 'bajo') checked @endif>
                        <label class="text text-primary" for="combustible_medio">Medio</label>
                        <input type="radio" value="medio" id="combustible_medio" name="combustible_nivel" @if (isset($recepcion->combustible_nivel) && $recepcion->combustible_nivel == 'medio') checked @endif>
                        <label class="text text-primary" for="combustible_bajo">Bajo</label>
                        <input type="radio" value="alto" id="combustible_bajo" name="combustible_nivel" @if (isset($recepcion->combustible_nivel) && $recepcion->combustible_nivel == 'alto') checked @endif>
                      </div>

                    </div>

                    <div class="col-md-4 pr-1">

                      <div class="form-group">
                        <label>Aceite</label>
                        <label class="text text-primary" for="aceite_alto">Alto</label>
                        <input type="radio" value="bajo" id="aceite_alto" name="aceite_nivel" @if (isset($recepcion->aceite_nivel) && $recepcion->aceite_nivel == 'bajo') checked @endif>
                        <label class="text text-primary" for="aceite_medio">Medio</label>
                        <input type="radio" value="medio" id="aceite_medio" name="aceite_nivel" @if (isset($recepcion->aceite_nivel) && $recepcion->aceite_nivel == 'medio') checked @endif>
                        <label class="text text-primary" for="aceite_bajo">Bajo</label>
                        <input type="radio" value="alto" id="aceite_bajo" name="aceite_nivel" @if (isset($recepcion->aceite_nivel) && $recepcion->aceite_nivel == 'alto') checked @endif>
                      </div>
                    </div>

                    <div class="col-md-4 pr-1">
                      <div class="form-group">
                        <label>Refrigerante</label>
                        <label class="text text-primary" for="refrigerante_alto">Alto</label>
                        <input type="radio" value="bajo" id="refrigerante_alto" name="refrigerante_nivel" @if (isset($recepcion->refrigerante_nivel) && $recepcion->refrigerante_nivel == 'bajo') checked @endif>
                        <label class="text text-primary" for="refrigerante_medio">Medio</label>
                        <input type="radio" value="medio" id="refrigerante_medio" name="refrigerante_nivel" @if (isset($recepcion->refrigerante_nivel) && $recepcion->refrigerante_nivel == 'medio') checked @endif>
                        <label class="text text-primary" for="refrigerante_bajo">Bajo</label>
                        <input type="radio" value="alto" id="refrigerante_bajo" name="refrigerante_nivel" @if (isset($recepcion->refrigerante_nivel) && $recepcion->refrigerante_nivel == 'alto') checked @endif>
                      </div>
                    </div>
                  </div>

                  <hr>
                  <h6>Datos responsable</h6>
                  <div class="row">
                    <div class="col-md-6 pr-1">
                      <div class="form-group">
                        <label for="rut">Rut <span class="text text-danger">(*)</span></label>
                        <input type="text" class="form-control" placeholder="Rut" value="@if (isset($recepcion->responsable->documento_id)){{$recepcion->responsable->documento_id}}@endif" name="rut" id="rut" onblur="checkRut($(this).val());">
                      </div>
                    </div>
                    <div class="col-md-6 pr-1">
                      <div class="form-group">
                        <label>Nombre <span class="text text-danger">(*)</span></label>
                        <input type="text" class="form-control" placeholder="Nombre" value="@if (isset($recepcion->responsable->documento_id)){{$recepcion->responsable->nombres}}@endif" name="nombre" id="nombre">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6 pr-1">
                      <div class="form-group">
                        <label>Apellido paterno</label>
                        <input type="text" class="form-control" placeholder="Apellido paterno" value="@if (isset($recepcion->responsable->paterno)){{$recepcion->responsable->paterno}}@endif" name="paterno" id="paterno">
                      </div>
                    </div>
                    <div class="col-md-6 pr-1">
                      <div class="form-group">
                        <label>Apellido materno</label>
                        <input type="text" class="form-control" placeholder="Apellido materno" value="@if (isset($recepcion->responsable->materno)){{$recepcion->responsable->materno}}@endif" name="materno" id="materno">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-4 pr-1">
                      <div class="form-group">
                        <label>Domicilio</label>
                        <input type="text" class="form-control" placeholder="Domicilio" value="@if (isset($recepcion->responsable->contacto->direccion)){{$recepcion->responsable->contacto->direccion}}@endif" id="direccion" name="direccion">
                      </div>
                    </div>
                    <div class="col-md-4 pr-1">
                      <div class="form-group">
                        <label>Tel&eacute;fono</label>
                        <input type="text" class="form-control" placeholder="999999999" value="@if (isset($recepcion->responsable->contacto->telefonos)){{$recepcion->responsable->contacto->telefonos}}@endif" id="telefono" name="telefono">
                      </div>
                    </div>
                    <div class="col-md-4 pr-1">
                      <div class="form-group">
                        <label>Email</label>
                        <input type="text" class="form-control" placeholder="responsble@mandante.cl" value="@if (isset($recepcion->responsable->contacto->email)){{$recepcion->responsable->contacto->email}}@endif" id="email" name="email">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label>Regi&oacute;n</label>
                        <select class="form-control" id="region" name="region" onchange="getSelectList('comuna', $(this).val(), 'comuna');">
                          @foreach(\App\Models\RegionModel::orderBy('nombre')->get() as $r)
                          <option value="{{$r->region_id}}" @if (isset($recepcion->responsable->contacto->region_id) && $recepcion->responsable->contacto->region_id == $r->region_id) selected @endif >{{$r->nombre}}</option>
                        @endforeach
                        </select>
                      </div>
                    </div>

                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label>Comuna</label>
                        <select class="form-control" id="comuna" name="comuna">
                          <option value="0">SELECCIONE REGIÓN</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-6 pr-1">
                      <div class="form-group">
                        <label>Aclaratoria</label>
                        <input type="text" class="form-control" id="aclaratoria" name="aclaratoria" value="@if (isset($recepcion->responsable->contacto->aclaratoria)){{$recepcion->responsable->contacto->aclaratoria}} @endif">
                      </div>
                    </div>

                  </div>

                  <hr>
                  <h6>Organizaci&oacute;n</h6>

                  <div class="row">
                    <div class="col-md-6 pr-1">
                      <div class="form-group">
                        <label for="run">Run <span class="text text-danger">(*)</span> <a href="#" onclick="return setResponsableDatos();">Repetir datos responsable</a></label>
                        <input type="text" class="form-control" placeholder="Rol único tributario" value="@if (isset($recepcion->mandante->documento_id)){{$recepcion->mandante->documento_id}}@endif" name="run" id="run" onblur="checkRut($(this).val());">
                      </div>
                    </div>
                    <div class="col-md-6 pr-1">
                      <div class="form-group">
                        <label>Raz&oacute;n social <span class="text text-danger">(*)</span></label>
                        <input type="text" class="form-control" placeholder="Razón social" value="@if (isset($recepcion->responsable->nombres)){{$recepcion->responsable->nombres}}@endif" name="razonSocial" id="razonSocial">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6 pr-1">
                      <div class="form-group">
                        <label>Giro</label>
                        <input type="text" class="form-control" placeholder="Giro" value="@if (isset($recepcion->mandante->giro)){{$recepcion->mandante->giro}}@endif" id="giro" name="giro">
                      </div>
                    </div>
                    <div class="col-md-6 pr-1">
                      <div class="form-group">
                        <label>Domicilio</label>
                        <input type="text" class="form-control" placeholder="Domicilio" value="@if (isset($recepcion->mandante->direccion)){{$recepcion->mandante->direccion}}@endif" id="juridicaDireccion" name="juridicaDireccion">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label>Regi&oacute;n</label>
                        <select class="form-control" id="juridicaRegion" name="juridicaRegion" onchange="getSelectList('comuna', $(this).val(), 'juridicaComuna');">
                          @foreach(\App\Models\RegionModel::orderBy('nombre')->get() as $r)
                          <option value="{{$r->region_id}}" @if (isset($recepcion->mandante->contacto->region_id) && $recepcion->mandante->contacto->region_id == $r->region_id)selected @endif>{{$r->nombre}}</option>
                        @endforeach
                        </select>
                      </div>
                    </div>

                    <div class="col-md-3 pr-1">
                      <div class="form-group">
                        <label>Comuna</label>
                        <select class="form-control" id="juridicaComuna" name="juridicaComuna">
                          <option value="0">SELECCIONE REGIÓN</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-6 pr-1">
                      <div class="form-group">
                        <label>Aclaratoria</label>
                        <input type="text" class="form-control" id="juridicaAclaratoria" name="juridicaAclaratoria" value="@if (isset($recepcion->mandante->contacto->aclaratoria)){{$recepcion->mandante->contacto->aclaratoria}}@endif">
                      </div>
                    </div>

                  </div>



                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label>Condici&oacute;n del möacute;vil</label>
                        <textarea rows="4" cols="80" class="form-control" placeholder="Observaciones" name="observacion" >@if (isset($recepcion->observacion)){{$recepcion->observacion}}@endif</textarea>
                      </div>
                    </div>
                  </div>

                  <button type="button" class="btn btn-primary" onclick="setRecepcion('form-reception');" id="btn-recepcion-registrar">Registrar</button>
                  <!--<button type="button" class="btn btn-default">Limpiar</button>-->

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

  @include('inc/js'))

  <script>
    @if (isset($recepcion->movil->fabricante_id) && $recepcion->movil->fabricante_id)
      getSelectList('modelo', $('#fabricante').val(), 'modelo', '@if ($recepcion->movil->fabricante_modelo_id){{$recepcion->movil->fabricante_modelo_id}}@endif' );
    @endif
    @if (isset($recepcion->responsable->contacto->region_id) && $recepcion->responsable->contacto->region_id)
      getSelectList('comuna', '{{$recepcion->responsable->contacto->region_id}}', 'comuna', );
    @endif
    @if (isset($recepcion->mandante->contacto->region_id) && $recepcion->mandante->contacto->region_id)
      getSelectList('comuna', '{{$recepcion->mandante->contacto->region_id}}', 'juridicaComuna');
    @endif
  </script>

</body>

</html>