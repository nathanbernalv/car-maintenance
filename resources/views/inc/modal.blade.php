<div class="modal fade" id="modalFabricanteModeloNuevo" tabindex="-1" role="dialog" aria-labelledby="modalFabricanteModeloNuevo" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Nuevo modelo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="card">
                    <form id="fabricante-modelo-edit">
                        <table class="table table-bordered" width="100%">
                            <tr>
                                <td>Modelo</td>
                                <td>
                                    <input class="form-control" type="text" id="modalFabricanteModeloNuevoNombre" name="modalFabricanteModeloNuevoNombre">
                                </td>
                            </tr>
                        </table>
                    </form>
                </div>

            </div>
            <div class="modal-footer">
                <button id="modalConfirmAceptar_" type="button" class="btn btn-primary" onclick="setFabricanteModelo($('#modalFabricanteModeloNuevoNombre').val());">Guardar</button>
                <button id="modalConfirmCancelar_" type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-recepcion-cierre" tabindex="-1" role="dialog" aria-labelledby="modal-recepcion-cierre" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Cierre de recepci&oacute;n</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="card">
                    <form id="fabricante-modelo-edit">
                        <table class="table table-bordered" width="100%">
                            <tr>
                                <td>Condición</td>
                                <td>
                                    
                                    <select class="form-control" id="modal-recepcion-cierre-list" name="sancionId">
                                    </select>
                                    <input type="hidden" name="recepcionId" id="modal-recepcion-cierre-id" value="">
                                </td>
                            </tr>
                        </table>
                    </form>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="setRecepcionCierre($('#modal-recepcion-cierre-id').val(), $('#modal-recepcion-cierre-list').val());">Aplicar sanci&oacute;n</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPresupuestoItemObservacion" tabindex="-1" role="dialog" aria-labelledby="modalPresupuestoItemObservacion" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Observaci&oacute;n</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="card">
                    <form id="fabricante-modelo-edit">
                        <table class="table table-bordered" width="100%">
                            <tr>
                                <td>Historial</td>
                            </tr>
                            <tr>
                                <td>
                                    <table class="table" width="100%">
                                        <tbody id="modalPresupuestoItemObservacionList"></tbody>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td><textarea rows="3" class="form-control" id="modalPresupuestoItemObservacionObservacion" onfocus="this.select()"></textarea></td>
                            </tr>
                        </table>
                    </form>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="setPresupuestoItemObservacion($('#modalPresupuestoItemObservacionObservacion').val());">Agregar <i class="fa fa-comment"></i></button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPresupuestoItemImagen" tabindex="-1" role="dialog" aria-labelledby="modalPresupuestoItemImagen" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Observaci&oacute;n</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="card">
                    <form id="fabricante-modelo-edit">
                        <table class="table table-bordered" width="100%">
                            <tr>
                                <td>Evidencia</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="table-responsive">
                                        <table class="table table-bordered" width="100%">
                                            <tbody id="modalPresupuestoItemImagenList"></tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </form>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="$('#file-check-img3').click()">Agregar <i class="fa fa-upload"></i></button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRecepcionServicioObservacionEdit" tabindex="-1" role="dialog" aria-labelledby="modalRecepcionServicioObservacionEdit" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Obsercaci&oacute;n</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <label>Obsercai&oacute;n</label>
                <textarea rows="4" class="form-control" id="modalRecepcionServicioObservacionEditTxt" onfocus="this.select()"></textarea>

            </div>
            <div class="modal-footer">
                <input type="hidden" name="modalRecepcionServicioObservacionEditId" id="modalRecepcionServicioObservacionEditId" value="">
                <button id="modalConfirmAceptar_" type="button" class="btn btn-primary"
                    onclick="
                        setRecepcionServicioObservacion( $('#modalRecepcionServicioObservacionEditId').val(), $('#modalRecepcionServicioObservacionEditTxt').val());
                    ">Guardar</button>
                <button id="modalConfirmCancelar_" type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEntrega" tabindex="-1" role="dialog" aria-labelledby="modalEntrega" aria-hidden="true">
  <div class="modal-dialog modal-lg " role="document">
      <div class="modal-content card">
          <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Entrega</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>

          <div class="modal-body">
              <div class="card">
                  <table class="table" width="100%">
                      <tr>
                          <td>Confirmar entrega</td>
                      </tr>
                      <tr>
                          <td>
                              <textarea class="form-control" rows="3" id="modalEntregaObservacion" onfocus="this.select();"></textarea>
                          </td>
                      </tr>
                  </table>
              </div>
          </div>

          <div class="modal-footer">
              <button type="button" class="btn btn-success" onclick="setEntrega($('#recepcion_id').val());">Entregar</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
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
                        <div class="card-body text-warning" id="modalMessageMsg">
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

<div class="modal fade" id="modalProcess" tabindex="-1" role="dialog" aria-labelledby="modalProcess"
    aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Atenci&oacute;</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">

                <div class="card">
                    <h3>
                        <div class="card-body text-warning" id="modalProcessMsg">
                        </div>
                    </h3>
                </div>

            </div>
            <div class="modal-footer">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalConfirm" tabindex="-1" role="dialog" aria-labelledby="modalConfirm"
    aria-hidden="true">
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
                        <div class="card-body text-warning" id="modalConfirmMsg">
                        </div>
                    </h3>
                </div>

                <div class="card-body text-warning" id="modalConfirmBody">
                    123
                </div>

            </div>
            <div class="modal-footer">
                <button id="modalConfirmAceptar" type="button" class="btn btn-secondary" data-dismiss="modal">Aceptar</button>
                <button id="modalConfirmCancelar" type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBitacora" tabindex="-1" role="dialog" aria-labelledby="modalBitacora" aria-hidden="true">
    <div class="modal-dialog modal-xl " role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Registro de actividades / Bit&aacute;cora</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
  
            <div class="modal-body">
                <div class="card">
                    <form id="form-modalBitacora" method="post">
                    <table class="table" width="100%">
                        <tr>
                            <td>Presupuestos</td>
                        </tr>
                        <tbody id="modalBitacoraPresupuesto">
                        </tbody>
                    </table>
                </form>
                </div>
            </div>
  
            <div class="modal-footer">
                <button type="button" class="btn btn-success" onclick="setEntrega($('#recepcion_id').val());">Entregar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
  </div>

  <div class="modal fade" id="modalServicio" tabindex="-1" role="dialog" aria-labelledby="modalServicio" aria-hidden="true">
    <div class="modal-dialog modal-xl " role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Agregar Servicio</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
  
            <div class="modal-body">
                <div class="card">
                    <form id="form-modalBitacora" method="post">
                    <table class="table" width="100%">
                        <tr>
                            <td>Buscador</td>
                            <td>
                                <input type="text" class="form-control" id="servicio-txt" onkeydown="buscarServicio($(this).val(), 'modalServicioTbl');" onkeyup="buscarProducto($(this).val(), 'modalServicioTbl');">
                            </td>
                        </tr>
                        <tbody id="modalServicioTbl">
                        </tbody>
                    </table>
                </form>
                </div>
            </div>
  
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
  </div>

  <div class="modal fade" id="modalPresupuesto" tabindex="-1" role="dialog" aria-labelledby="modalPresupuesto" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Nuevo informe</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-modal-presupuesto" method="post">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <input type="hidden" id="modalPresupuestoDescuento" name="descuento" value="0">
                                    <input type="hidden" id="modalPresupuestoTipo" name="presupuestoTipo" value="{{\App\Models\PresupuestoTipoModel::where('nombre', '=', 'PRE-INFORME')->get()->first()->presupuesto_tipo_id}}">
                                    <table width="100%">
                                        <tr>
                                            <td>
                                                <label>Descipci&oacute;n del trabajo <span class="text text-danger">(*)</span></label>
                                                <textarea class="form-control" rows="2" id="modalPresupuestoDescripcion" name="descripcion" placeholder="Descripción" maxlength="4000"></textarea>
                                            </td>
                                        </tr>
                                        <!--<tr>
                                            <td width="50%">
                                                <label>Descuento % <span class="text text-danger">(*)</span></label>
                                                <input type="number" class="form-control" id="modalPresupuestoDescuento" name="descuento" maxlength="2" onkeyup="$(this).val($(this).val()>99?99:$(this).val());" value="0" onfocus="this.select()">
                                            </td>
                                        </tr>-->
                                        <tr>
                                            <td>
                                                <label>Observaci&oacute;n <span class="text text-danger">(*)</span></label>
                                                <textarea class="form-control" rows="2" id="modalPresupuestoObservacion" name="observacion" placeholder="Observación" maxlength="1000"></textarea>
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
                                                <input type="text" onfocus="this.select()" class="form-control" placeholder="Servicio / Producto" value="" id="modalPresupuestoBusqueda" name="busqueda" maxlength="6" onkeyup="getPresupuestoBuscar($(this).val(), 'modalPresupestoResultado', 1);">
                                                <div class="table-responsive">
                                                    <table class="table" width="100%">
                                                        <tr>
                                                            <th>#Id</th>
                                                            <th>Nombre</th>
                                                            <th>&nbsp;</th>
                                                        </tr>
                                                        <tbody id="modalPresupestoResultado">
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 pr-1">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Servicios seleccionados</label>
                                                <input type="text" onfocus="this.select()" class="form-control" placeholder="Servicio / Producto" value="" id="modalPresupuestoFiltro" name="filtro" maxlength="6" onkeyup="getPresupuestoItem(null, 0, 'modalPresupestoServicio', $(this).val());">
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
                                                        <tbody id="modalPresupestoServicio">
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
                                    <button type="button" class="btn btn-warning" onclick="$('#modalPresupuestoImagenFile').click();">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368">
                                            <path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H200Zm0-80h560v-560H200v560Zm40-80h480L570-480 450-320l-90-120-120 160Zm-40 80v-560 560Z" />
                                        </svg> Agregar imagen</button>
                                </div>
                                <div class="card-body">
                                    <div class="row">

                                        <table width="100%" class="table table-bordered">
                                            <tbody id="modalPresupuestoImagelist">
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>

                <form id="form-modalPresupuestoImagen" method="post" enctype="multipart/form-data">
                    <input type="file" id="modalPresupuestoImagenFile" name="file" onchange="uploadImagen('presupuesto', null, 'modalPresupuestoImagenFile', 'form-modalPresupuestoImagen', 'modalPresupuestoImagelist');" style="display:none">
                </form>

            </div>
            <div class="modal-footer">
                <span class="text text-danger" id="modalPresupuestoMsg" style="display:none"></span>
                <button type="button" class="btn btn-primary" onclick="setPresupuesto($('#recepcion_id').val(), 'form-modal-presupuesto');">Guardar presupuesto</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalServicioItem" tabindex="-1" role="dialog" aria-labelledby="modalServicioItem" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar insumos del servicio</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-modal-presupuesto" method="post">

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
                                                <input type="text" onfocus="this.select()" class="form-control" placeholder="Servicio / Producto" value="" id="item-txt" name="itemBusqueda" maxlength="100" onkeyup="getPresupuestoBuscar($(this).val(), 'modalServicioItemList');">
                                                <div class="table-responsive">
                                                    <table class="table" width="100%">
                                                        <tr>
                                                            <th>#Id</th>
                                                            <th>Nombre</th>
                                                            <th>&nbsp;</th>
                                                        </tr>
                                                        <tbody id="modalServicioItemList">
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 pr-1">
                                            <div class="form-group">
                                                <button type="button" class="btn btn-sm pull-rigth" onclick="showProductoNuevo('modalServicioItem');"><i class="fa fa-plus"></i> Nuevo producto/servicio</button>
                                            </div>
                                        </div>
                                        <div class="col-md-12 pr-1">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Insumos asociados</label>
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
                                                        <tbody id="modalServicioItemSelect">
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

                </form>

            </div>
            <div class="modal-footer">
                <span class="text text-danger" id="modalServicioItemMsg" style="display:none"></span>
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRecepcionInsumosCheck" tabindex="-1" role="dialog" aria-labelledby="modalRecepcionInsumosCheck" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Checklist de insumos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-modal-presupuesto" method="post">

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
                                                <div class="table-responsive">
                                                    <table class="table" width="100%">
                                                        <tr>
                                                            <th>#Id</th>
                                                            <th>Nombre</th>
                                                            <th>Cantidad</th>
                                                            <th>valor</th>
                                                            <th>&nbsp;</th>
                                                        </tr>
                                                        <tbody id="modalRecepcionInsumosCheckList">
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

                </form>

            </div>
            <div class="modal-footer">
                <span class="text text-danger" id="modalServicioItemMsg" style="display:none"></span>
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal-producto-nuevo" tabindex="-1" role="dialog" aria-labelledby="modal-producto-nuevo" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Nuevo producto/servicio</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="modal-producto-nuevo-form" method="post">
                    @csrf
                    <input type="hidden" value="" id="movilId" name="movilId">

                    <h6>Detalle</h6>

                    <div class="row">
                        <div class="col-md-4 pr-1">

                            <div class="form-group">
                                <label>Tipo <span class="text text-danger">(*)</span></label><br>
                                @foreach (\App\Models\ItemTipoModel::all() as $k=>$it)
                                <input type="radio" value="{{$it->item_tipo_id}}" id="tipo_servicio_{{$it->item_tipo_id}}" name="tipo" @if ($k == 0) checked @endif>
                                <label class="text text-primary" for="tipo_servicio">{{ucfirst($it->nombre)}}</label>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-12 pr-1">
                            <div class="form-group">
                                <label for="nombre">Servicio asociado <span class="text text-danger">(*)</span></label>
                                <select class="form-control" id="servicio-producto-edit" name="servicio[]" multiple onclick="this.selectedIndex = 0;" onblur="this.selectedIndex = 0;" >
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12 pr-1">
                            <div class="form-group">
                                <label for="nombre">Nombre <span class="text text-danger">(*)</span></label>
                                <input type="text" class="form-control" value="" id="nombre"
                                    name="nombre" maxlength="1000" style="text-transform:uppercase;" onfocus="this.select()">
                            </div>
                        </div>
                        <div class="col-md-12 pr-1">
                            <div class="form-group">
                                <label for="descripcion">Descripci&oacute;n</label>
                                <textarea class="form-control" rows="5" id="descripcion" name="descripcion" maxlength="1000" style="text-transform:uppercase;" onfocus="this.select()"></textarea>
                            </div>
                        </div>
                        <div class="col-md-3 pr-1">
                            <div class="form-group">
                                <label for="valor">Costo</label>
                                <input class="form-control" type="number" id="costo"
                                    name="costo" onfocus="this.select();" value="0">
                            </div>
                        </div>
                        <div class="col-md-3 pr-1">
                            <div class="form-group">
                                <label for="valor">Valor <span class="text text-danger">(*)</span></label>
                                <input class="form-control" type="number" id="valor"
                                    name="valor" onfocus="this.select();" value="0">
                            </div>

                        </div>
                    </div>

                    <hr>

                </form>

            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" type="button" onclick="checkItemDetalle('modal-producto-nuevo-form', 'servicio', 'modalServicioItem');">Guardar</button>
                <button id="modalConfirmCancelar_" type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-checklist-observacion" tabindex="-1" role="dialog" aria-labelledby="<div class="modal fade" id="modal-checklist-observacion" tabindex="-1" role="dialog" aria-labelledby="modalFabricanteModeloNuevo" aria-hidden="true">
" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Nuevo modelo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="card">
                    <table class="table table-bordered" width="100%">
                        <tr>
                            <td witdh="10%">&Iacute;tem</td>
                            <td><span id="modal-checklist-observacion-item"></span></td>
                        </tr>
                        <tr>
                            <td>Observaci&oacute;n</td>
                            <td>
                                <textarea name="checklist_observacion" id="modal-recepcion-checklist-observacion" onfocus="this.select()" class="form-control" rows="3"></textarea>
                            </td>
                        </tr>
                    </table>
                    <input type="hidden" id="modal-checklist-observacion-id" value="">
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="setRecepcionChecklistObservacion($('#modal-checklist-observacion-id').val(), $('#modal-recepcion-checklist-observacion').val());">Guardar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRecepcionAsignacion" tabindex="-1" role="dialog" aria-labelledby="modalRecepcionAsignacion" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Asignaci&oacute:n de recepci&oacute;n</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="card">
                    <form id="fabricante-modelo-edit">
                        <table class="table table-bordered" width="100%">
                            <tr>
                                <td>Buscar</td>
                                <td colspan="2">
                                    <input class="form-control" type="text" id="modalRecepcionAsignacionBuscar" onkeydown="buscarUsuarioAsignar($('#modal-recepcion-asignacion-id').val(), $(this).val());" onfocus="this.select()">
                                </td>
                            </tr>
                            <tbody id="modalRecepcionAsignacionResultado">
                            </tbody>
                        </table>
                        <table class="table table-bordered" width="100%">
                            <tr>
                                <td colspan="4"><b>Usuarios asignados</b></td>
                            </tr>
                            <tbody id="modalRecepcionAsignacionList">
                            </tbody>
                        </table>
                        <input type="hidden" id="modal-recepcion-asignacion-id" value="">
                    </form>
                </div>

            </div>
            <div class="modal-footer">
                <button id="modalConfirmAceptar_" type="button" class="btn btn-primary" onclick="setFabricanteModelo($('#modalFabricanteModeloNuevoNombre').val());">Guardar</button>
                <button id="modalConfirmCancelar_" type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="recepcion-observaciones-mecanido-modal" tabindex="-1" role="dialog" aria-labelledby="modalRecepcionAsignacion" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Revisi&oacute;n / Comentarios</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="card">
                    <form id="fabricante-modelo-edit">
                        <table class="table table-bordered" width="100%">
                            <tr>
                                <td>Comentario</td>
                                <td colspan="2">
                                    <textarea class="form-control" rows="3" id="recepcion-observaciones-mecanido-modal-txt" onfocus="this.select();"></textarea>
                                </td>
                            </tr>
                        </table>

                        <input type="hidden" id="recepcion-observaciones-mecanido-modal-id" value="">

                    </form>

                    <table class="table table-bordered table-hover table-striped" width="100%">
                        <tbody id="recepcion-observaciones-mecanido-modal-list">
                        </tbody>
                    </table>

                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="setRevisionComentario($('#recepcion-observaciones-mecanido-modal-id').val());">Agregar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>