

<div class="modal fade" id="modalAsistencia" tabindex="-1" role="dialog" aria-labelledby="modalAsistencia" aria-hidden="true">
  <div class="modal-dialog modal-lg " role="document">
    <div class="modal-content card">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Agregar asistente</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        <div class="card" id="modalAsistenciaBody">

          <div class="card-body" >

            <form id="form-moda-asistencia-edit" method="post" >
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="bmd-label-floating">Filtro</label>
                    <input type="text" class="form-control" value="" id="modalAsistenciaTxt" name="filtro" onkeydown="getTemporeroFiltro($(this).val());" onkeyup="getTemporeroFiltro($(this).val());" >
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <h4>Sugerencias</h4>
                  <table witdh="100%" class="table">
                    <tr>
                      <th></th>
                    </tr>
                    <tbody id="modalAsistenciaSugerencia">

                    </tbody>
                  </table>
                </div>
              </div>
            </form>

          </div>

        </div>

      </div>
      <div class="modal-footer">
        <div id="modalAsistenciaSugerenciaMsg"></div>
        <button type="button" class="btn btn-primary" onclick="$('#modalAsistencia').modal('hide'); clearTemporeroModalData2(); $('#modalTemporeroEdit2').modal({'backdrop':false, 'keyboard':false});">Nuevo temporero</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>



<div class="modal fade" id="modalProduccionHistoria" tabindex="-1" role="dialog" aria-labelledby="modalAsistencia" aria-hidden="true">
  <div class="modal-dialog modal-lg " role="document">
    <div class="modal-content card">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Historial producción</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        <div class="card">
          <div class="card-body" >

            <table class="table">
              <tbody id="modalProduccionHistoriaBody">
              </tbody>
            </table>

          </div>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalTemporeroEdit2" tabindex="-1" role="dialog" aria-labelledby="modalTemporeroEdit2" aria-hidden="true">
  <div class="modal-dialog modal-lg " role="document">
    <div class="modal-content card">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Aistencia / Nuevo temporeros</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        <div class="card">
          <div class="card-body" >
            <form id="form-modal-temporero-edit2" method="post" >
              <input type="hidden" id="modalTemporeroEdit2TemporeroId" name="id" value="">
              <div class="row">
                <div class="col-md-5">
                  <div class="form-group">
                    <label class="bmd-label-floating">#ID</label>
                    <input type="text" class="form-control" disabled value="NUEVO" id="modalTemporeroEdit2Id">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Nombres <span class="text text-warning">(*)</span></label>
                    <input type="text" class="form-control" value="" id="modalTemporeroEdit2Nombres" name="nombres">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Apellido paterno <span class="text text-warning">(*)</span></label>
                    <input type="text" class="form-control" value="" id="modalTemporeroEdit2Paterno" name="paterno">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Apellido materno</label>
                    <input type="text" class="form-control" value="" id="modalTemporeroEdit2Materno" name="materno">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label class="bmd-label-floating">Sexo</label>
                    <select class="form-control" value="" id="modalTemporeroEdit2SexoId" name="sexoId">
                      @foreach(\App\Models\SexoModel::all() as $s)
                      <option value="{{$s->sexo_id}}" >{{$s->nombre}}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">N° Identificaci&oacute;n</label>
                    <input type="text" class="form-control" value="" id="modalTemporeroEdit2DocumentoId" name="documentoId" maxlength="100">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="bmd-label-floating">Nacionalidad</label>
                    <select class="form-control" value="" id="modalTemporeroEdit2NacionalidadId" name="nacionalidadId">
                      @foreach(\App\Models\PaisModel::all() as $p)
                      <option value="{{$p->pais_id}}" >{{$p->gentilicio}}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label class="bmd-label-floating">Observaci&oacute;n</label>
                    <textarea class="form-control" rows="3" id="modalTemporeroEdit2Observacion" name="observacion"></textarea>
                  </div>
                </div>
              </div>

            </form>

          </div>
        </div>

      </div>
      <div class="modal-footer">
        <span class="text text-danger pull-left" id="modalTemporeroEdit2Msg" style="display:none;"></span>
        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="$('#modalTemporeroEdit2BtnEliminar').prop('disabled', true); $('#modalTemporeroEdit2BtnEliminar').css('display', 'none');">Cerrar</button>
        <button type="button" class="btn btn-primary" onclick="setTemporero2('form-modal-temporero-edit2');">Guardar</button>
      </div>
    </div>
  </div>
</div>

  <div class="modal fade" id="modalMessage" tabindex="-1" role="dialog" aria-labelledby="modalMessage" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
      <div class="modal-content card">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Atenci&oacute;</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="card">
            <h3>
              <div class="card-body text-warning" id="modalMessageMsg" >
              </div>
            </h3>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalFaenaEdit" tabindex="-1" role="dialog" aria-labelledby="modalFaenaEdit" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
      <div class="modal-content card">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Nueva faena</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="card">
            <div class="card-body" >

              <form id="form-moda-faena-edit" method="post" >
                <div class="row">
                  <div class="col-md-5">
                    <div class="form-group">
                      <label class="bmd-label-floating">#ID</label>
                      <input type="text" class="form-control" disabled value="NUEVO" id="modalFaenaEditFaenaId" name="faenaId">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label class="bmd-label-floating">Inicio</label>
                      <input type="date" class="form-control" value="{{date('Y-m-d')}}" id="modalFaenaEditInicio" name="inicio">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label class="bmd-label-floating">T&eacute;rmino</label>
                      <input type="date" class="form-control" value="{{date('Y-m-d')}}" id="modalFaenaEditTermino" name="termino">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="bmd-label-floating">Mandante</label>
                      <select class="form-control" id="modalFaenaEditMandanteId" name="mandanteId">
                        <option value="0">INDETERMINADO</option>
                      @foreach(\App\Models\MandanteModel::all() as $m)  
                        <option value="{{$m->mandante_id}}">{{$m->nombre}}</option>
                      @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="bmd-label-floating">Nombre faena</label>
                      <input type="text" class="form-control" id="modalFaenaEditNombre" name="nombre">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label>Descripci&oacute;n</label>
                      <div class="form-group">
                        <label class="bmd-label-floating"></label>
                        <textarea class="form-control" rows="3" id="modalFaenaEditDescripcion" name="descripcion"></textarea>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row">
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="bmd-label-floating">Regi&oacute;n</label>
                      <select class="form-control" id="modalFaenaEditRegionId" name="regionId" onchange="getSelectList('comuna', $(this).val(), 'modalFaenaEditComunaId');">
                        @foreach(\App\Models\RegionModel::all() as $r)
                          <option value="{{$r->region_id}}">{{$r->nombre}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="bmd-label-floating">Comuna</label>
                      <select class="form-control" id="modalFaenaEditComunaId" name="comunaId" disabled>
                        <option value="0">SELECCIONE REGIÓN</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label class="bmd-label-floating">Aclaratoria</label>
                      <input type="text" class="form-control" id="modalFaenaEditAclaratoria" name="aclaratoria">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label class="bmd-label-floating">Par&aacute;metros</label>
                      <table width="100%">
                        <tr>
                          <td colspan="2"><b>Comisi&oacute;n temporero</n></td>
                        </tr>
                        <tr>
                          <td width="80%">Unidad de medida</td>
                          <td><input type="text" id="modalFaenaEditComisionUnidadMedida" name="comision_unidad_medida" value="TARRO" onfocus="this.select()"></td>
                        </tr>
                        <tr>
                          <td>Comisi&oacute;n</td>
                          <td><input type="number" id="modalFaenaEditComisionValor" name="comision_valor" value="0" onfocus="this.select()" onblur="if ($.trim($(this).val()) == '') { $(this).val('0'); } else { $(this).val($.trim($(this).val())); }"></td>
                        </tr>
                        <tr>
                          <td colspan="2"><b>Producci&oacute;n</b></td>
                        </tr>
                        <tr>
                          <td>Unidad de medida</td>
                          <td><input type="text" id="modalFaenaEditProduccionUnidadMedida" name="produccion_unidad_medida" value="KILO" onfocus="this.select()"></td>
                        </tr>
                        <tr>
                          <td>Valor</td>
                          <td><input type="number" id="modalFaenaEditProduccionValor" name="produccion_valor" value="0" onfocus="this.select()" onblur="if ($.trim($(this).val()) == '') { $(this).val('0'); } else { $(this).val($.trim($(this).val())); }"></td>
                        </tr>
                      </table>
                    </div>
                  </div>
                </div>
              </form>

            </div>
          </div>
  
        </div>
        <div class="modal-footer">
          <h4>
          <span class="text text-danger pull-left" id="modalFaenaEditMsg" style="display:none;"></span>
          </h4>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
          <button type="button" class="btn btn-primary" onclick="setFaena('form-moda-faena-edit');">Guardar</button>
          <button id="modalFaenaEditBtnEliminar" type="button" class="btn btn-danger" onclick="unsetFaena($('#modalFaenaEditFaenaId').val());" disabled style="display:none">Eliminar</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalMandanteEdit" tabindex="-1" role="dialog" aria-labelledby="modalMandanteEdit" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
      <div class="modal-content card">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Edici&oacute;n de mandantes</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="card">
            <div class="card-body" >

              <form id="form-moda-mandante-edit" method="post" >
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="bmd-label-floating">#ID <span class="text text-warning">(*)</span></label>
                      <input type="text" class="form-control" disabled value="NUEVO">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="bmd-label-floating">Run</label>
                      <input type="text" class="form-control" id="modalMandanteEditRun" name="run" value="">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="bmd-label-floating">Nombre <span class="text text-warning">(*)</span></label>
                      <input type="text" class="form-control" value="" id="modalMandanteEditNombre" name="nombre">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="bmd-label-floating">Raz&oacute;n social <span class="text text-warning">(*)</span></label>
                      <input type="text" class="form-control" value="" id="modalMandanteEditRazonSocial" name="razonSocial">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label class="bmd-label-floating">Direcci&oacute;n <span class="text text-warning">(*)</span></label>
                      <input type="text" class="form-control" id="modalMandanteEditDireccion" name="direccion">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="bmd-label-floating">Region <span class="text text-warning">(*)</span></label>
                      <select class="form-control" id="modalMandanteEditRegionId" name="regionId" onchange="getSelectList('comuna', $(this).val(),'modalMandanteEditComunaId');">
                        @foreach(\App\Models\RegionModel::all() as $r)
                        <option value="{{$r->region_id}}" data-id="{{$r->numero}}">{{$r->nombre}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="bmd-label-floating">Comuna <span class="text text-warning">(*)</span></label>
                      <select class="form-control" id="modalMandanteEditComunaId" name="comunaId" disabled>
                        <option value="0">SELECCIONE REGIÓN</option>
                      </select>
                    </div>
                  </div>
                </div>

              </form>

            </div>
          </div>
  
        </div>
        <div class="modal-footer">
          <span class="text text-danger pull-left" id="modalMandanteEditMsg" style="display:none;"></span>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
          <button type="button" class="btn btn-primary" onclick="setMandante('form-moda-mandante-edit');">Guardar</button>
        </div>
      </div>
    </div>
  </div>
  
  <div class="modal fade" id="modalTemporeroEdit" tabindex="-1" role="dialog" aria-labelledby="modalTemporeroEdit" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
      <div class="modal-content card">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Edici&oacute;n de temporeros</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="card">
            <div class="card-body" >
              <form id="form-modal-temporero-edit" method="post" >
                <input type="hidden" id="modalTemporeroEditTemporeroId" name="id" value="">
                <div class="row">
                  <div class="col-md-5">
                    <div class="form-group">
                      <label class="bmd-label-floating">#ID</label>
                      <input type="text" class="form-control" disabled value="NUEVO" id="modalTemporeroEditId">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label class="bmd-label-floating">Nombres <span class="text text-warning">(*)</span></label>
                      <input type="text" class="form-control" value="" id="modalTemporeroEditNombres" name="nombres">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label class="bmd-label-floating">Apellido paterno <span class="text text-warning">(*)</span></label>
                      <input type="text" class="form-control" value="" id="modalTemporeroEditPaterno" name="paterno">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label class="bmd-label-floating">Apellido materno</label>
                      <input type="text" class="form-control" value="" id="modalTemporeroEditMaterno" name="materno">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="bmd-label-floating">Sexo</label>
                      <select class="form-control" value="" id="modalTemporeroEditSexoId" name="sexoId">
                        @foreach(\App\Models\SexoModel::all() as $s)
                        <option value="{{$s->sexo_id}}" >{{$s->nombre}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label class="bmd-label-floating">N° Identificaci&oacute;n</label>
                      <input type="text" class="form-control" value="" id="modalTemporeroEditDocumentoId" name="documentoId" maxlength="100">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label class="bmd-label-floating">Nacionalidad</label>
                      <select class="form-control" value="" id="modalTemporeroEditNacionalidadId" name="nacionalidadId">
                        @foreach(\App\Models\PaisModel::all() as $p)
                        <option value="{{$p->pais_id}}" >{{$p->gentilicio}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="bmd-label-floating">Observaci&oacute;n</label>
                      <textarea class="form-control" rows="3" id="modalTemporeroEditObservacion" name="observacion"></textarea>
                    </div>
                  </div>
                </div>

              </form>

            </div>
          </div>
  
        </div>
        <div class="modal-footer">
          <span class="text text-danger pull-left" id="modalTemporeroEditMsg" style="display:none;"></span>
          <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="$('#modalTemporeroEditBtnEliminar').prop('disabled', true); $('#modalTemporeroEditBtnEliminar').css('display', 'none');">Cerrar</button>
          <button type="button" class="btn btn-primary" onclick="setTemporero('form-modal-temporero-edit');">Guardar</button>
          <button id="modalTemporeroEditBtnEliminar" type="button" class="btn btn-danger" style="display:none" disabled onclick="unsetTemporero()">Eliminar</button>
        </div>
      </div>
    </div>
  </div>
    


  <div class="modal fade" id="modalConfirm" tabindex="-1" role="dialog" aria-labelledby="modalConfirm" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
      <div class="modal-content card">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Atenci&oacute;</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="card">
            <h3>
              <div class="card-body text-warning" id="modalConfirmMsg" >
              </div>
            </h3>
          </div>

        </div>
        <div class="modal-footer">
          <button id="modalConfirmAceptar" type="button" class="btn btn-secondary" data-dismiss="modal">Aceptar</button>
          <button id="modalConfirmCancelar" type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        </div>
      </div>
    </div>
  </div>