@include('inc/header-include')

<body class="">
  <div class="wrapper ">
    <div class="sidebar" data-color="orange">

        @include('inc/menu')
        
    </div>
    <div class="main-panel" id="main-panel">

      @if (!isset($usuario->accesos['Administración/Editar producto servicio'])) 
      {{ die('<h4>El acceso a este módulo está deshabilitado</h4>') }}
      @endif

        @include('inc/nav-bar')
        
      <div class="panel-header panel-header-lg">
        <canvas id="bigDashboardChart"></canvas>
      </div>
      <div class="content">

        <div class="row">
          
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h5 class="card-category">Administraci&oacute;n</h5>
                <h4 class="card-title"> Producto / Servicio</h4>
              </div>
              <div class="card-body">
                <form method="post" id="form-item">
                  <select class="form-control" name="tipo" id="tipo" onchange="$('#form-item').submit();">
                    <option value="0" @if (isset($_POST["tipo"]) && $_POST["tipo"] == "0") selected @endif>TODOS</option>
                    <option value="p" @if (isset($_POST["tipo"]) && $_POST["tipo"] == "p") selected @endif>REFACCIÓN / PRODUCTO</option>
                    <option value="s" @if (isset($_POST["tipo"]) && $_POST["tipo"] == "s") selected @endif>SERVICIOS</option>
                  </select>
                  @csrf
                  <button type="button" onclick="goItemNuevo();" class="btn btn-primary">Nuevo producto/servicio</button>
                  <div class="table-responsive">

                  <table class="display table" id="producto-list">
                    <thead class=" text-primary">
                      <th width="5%">
                        Id
                      </th>
                      <th width="5%">
                        Tipo
                      </th>
                      <th width="5%">
                        Servicio
                      </th>
                      <th width="15%">
                        Nombre
                      </th>
                      <th width="15%">
                        Descripci&oacute;n
                      </th>
                      <th width="15%" class="text-right">
                        Valor
                      </th>
                      <th width="1%">
                        &nbsp;
                      </th>
                    </thead>
                    <tbody>
                        @foreach($form["item"] as $i)
                        <th>
                            {{$i->item_id}}
                        </th>
                        <th>
                            {{$i->tipo_nombre}}
                        </th>
                        <th>
                          {{$i->servicio_nombre}}
                        </th>
                        <th>
                            {{$i->nombre}}
                        </th>
                        <th>
                            {{$i->descripcion}}
                        </th>
                        <th class="text-right">
                          <?php
                            $precio_item =
                              \App\Models\PrecioListaItemModel::
                                where('carmaint_manager.ge_precio_lista_item.item_id', '=', $i->item_id)
                                ->join('carmaint_manager.ge_precio_lista', 'ge_precio_lista.preciol_lista_id', 'ge_precio_lista_item.precio_lista_id')
                                ->get();
                            $precio_html = '';
                            foreach($precio_item as $pi) {
                              if ($pi->precio_lista_id) { ?>
                                  <div class="text text-info"><small><b>{{$pi->nombre}} ${{number_format($pi->valor, 0, ',', '.')}}</n></small></div><br>
                              <?php
                              }
                            }
                            ?>
                          {{$precio_html}}
                          ${{number_format($i->valor, 0, ',', '.')}}
                      </th>
                      <th class="text-right">
                          <button type="button" class="btn btn-sm btn-info" onclick="itemEdit('{{$i->item_id}}');">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M200-200h57l391-391-57-57-391 391v57Zm-80 80v-170l528-527q12-11 26.5-17t30.5-6q16 0 31 6t26 18l55 56q12 11 17.5 26t5.5 30q0 16-5.5 30.5T817-647L290-120H120Zm640-584-56-56 56 56Zm-141 85-28-29 57 57-29-28Z"/></svg>
                          </button>
                          <button type="button" class="btn btn-sm btn-danger" onclick="if (confirm('¿Está seguro de eliminar el producto/servicio seleccionado?')) { unsetItem('{{$i->item_id}}'); }">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="m376-300 104-104 104 104 56-56-104-104 104-104-56-56-104 104-104-104-56 56 104 104-104 104 56 56Zm-96 180q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520Zm-400 0v520-520Z"/></svg>
                          </button>
                      </th>
                    </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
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

</body>

</html>