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
                                    <input class="form-control" type="text" id="modalFabricanteModeloNuevoNombre"
                                        name="modalFabricanteModeloNuevoNombre">
                                </td>
                            </tr>
                        </table>
                    </form>
                </div>

            </div>
            <div class="modal-footer">
                <button id="modalConfirmAceptar" type="button" class="btn btn-primary"
                    onclick="setFabricanteModelo($('#modalFabricanteModeloNuevoNombre').val());">Guardar</button>
                <button id="modalConfirmCancelar" type="button" class="btn btn-secondary"
                    data-dismiss="modal">Cerrar</button>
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
              <button type="button" class="btn btn-success"
                  onclick="setEntrega($('#recepcion_id').val());">Entregar</button>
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

            </div>
            <div class="modal-footer">
                <button id="modalConfirmAceptar" type="button" class="btn btn-secondary"
                    data-dismiss="modal">Aceptar</button>
                <button id="modalConfirmCancelar" type="button" class="btn btn-secondary"
                    data-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBitacora" tabindex="-1" role="dialog" aria-labelledby="modalBitacora aria-hidden="true">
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
                <button type="button" class="btn btn-success"
                    onclick="setEntrega($('#recepcion_id').val());">Entregar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
  </div>

  <div class="modal fade" id="modalPresupuesto" tabindex="-1" role="dialog" aria-labelledby="modalPresupuesto" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Nuevo presupuesto</h5>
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

                                    <table width="100%">
                                        <tr>
                                            <td>
                                                <label>Descipci&oacute;n del trabajo <span
                                                        class="text text-danger">(*)</span></label>
                                                <textarea class="form-control" rows="2" id="modalPresupuestoDescripcion" name="descripcion" placeholder="Descripción" maxlength="4000"></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="50%">
                                                <label>Descuento % <span class="text text-danger">(*)</span></label>
                                                <input type="number" class="form-control"
                                                    id="modalPresupuestoDescuento" name="descuento" maxlength="2"
                                                    onkeyup="$(this).val($(this).val()>99?99:$(this).val());"
                                                    value="0" onfocus="this.select()">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label>Observaci&oacute;n <span
                                                        class="text text-danger">(*)</span></label>
                                                <textarea class="form-control" rows="2" id="modalPresupuestoObservacion" name="observacion"
                                                    placeholder="Observación" maxlength="1000"></textarea>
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
                                                <input type="text" onfocus="this.select()" class="form-control"
                                                    placeholder="Servicio / Producto" value=""
                                                    id="modalPresupuestoBusqueda" name="buqeuda" maxlength="6"
                                                    onkeyup="getPresupuestoBuscar($(this).val(), 'modalPresupestoResultado');">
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
                                                <input type="text" onfocus="this.select()" class="form-control"
                                                    placeholder="Servicio / Producto" value=""
                                                    id="modalPresupuestoFiltro" name="filtro" maxlength="6"
                                                    onkeyup="getPresupuestoItem(null, 0, 'modalPresupestoServicio', $(this).val());">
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
                                    <button type="button" class="btn btn-warning"
                                        onclick="$('#modalPresupuestoImagenFile').click();"><svg
                                            xmlns="http://www.w3.org/2000/svg" height="24px"
                                            viewBox="0 -960 960 960" width="24px" fill="#5f6368">
                                            <path
                                                d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H200Zm0-80h560v-560H200v560Zm40-80h480L570-480 450-320l-90-120-120 160Zm-40 80v-560 560Z" />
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
                    <input type="file" id="modalPresupuestoImagenFile" name="file" onchange="
                        uploadImagen('presupuesto', null, 'modalPresupuestoImagenFile', 'form-modalPresupuestoImagen', 'modalPresupuestoImagelist');
                        " style="display:none">
                </form>

            </div>
            <div class="modal-footer">
                <span class="text text-danger" id="modalPresupuestoMsg" style="display:none"></span>
                <button type="button" class="btn btn-primary"
                    onclick="setPresupuesto($('#recepcion_id').val(), 'form-modal-presupuesto');">Guardar
                    presupuesto</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>