@include('inc/header-include')

<body class="">
  <div class="wrapper ">
    <div class="sidebar" data-color="orange">


      @include('inc/menu')

    </div>

    <div class="main-panel" id="main-panel">

      @if (!isset($usuario->accesos['Bandeja de trabajo'])) 
      {{ die('<h4>El acceso a este módulo está deshabilitado</h4>') }}
      @endif

      @include('inc/nav-bar')

      <div class="panel-header panel-header-sm">
      </div>
      <div class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="card">

              <form method="post" action="{{url('/work-recepcion')}}" id="form-work">
                @csrf

                <div class="card-header">
                  <h4 class="card-title"> M&oacute;viles recepcionados</h4>
                </div>
                <div class="card-body">
                  <label>Filtro estado</label>
                  <select class="form-control" onchange="showProcessAlert('Actualizando...'); $('#form-work').submit()" name="cierre">
                    <option value="0" @if (!$form['cierre']) selected @endif>RECEPCIONES EN CURSO</option>
                    <option value="1" @if (isset($form['cierre']) && $form['cierre'] == 1) selected @endif>RECEPCIONES CERRADAS</option>
                    <option value="2" @if (isset($form['cierre']) && $form['cierre'] == 2) selected @endif>TODAS LAS RECEPCIONES</option>
                    <option value="3" @if (isset($form['cierre']) && $form['cierre'] == 3) selected @endif>CHECKLIST CON OBSEDRVACIONES</option>
                  </select>
                  <button type="submit" class="btn btn-info">Buscar</button>

                  <div class="table-responsive">
                    <div class="alert alert-success">EN CURSO</div>
                    <table class="table" id="work-list-open">
                      <thead class=" text-primary">
                        <th width="1%">
                          #
                        </th>
                        <th width="1%">
                          Estado
                        </th>
                        <th class="hidden-xs hidden-sm">
                          Fecha
                        </th>
                        <th>
                          Patente
                        </th>
                        <th width="20%">
                          Veh&iacute;culo
                        </th>
                        <th width="20%">
                          Responsable
                        </th>
                        <th class="text-right">
                          Mandante
                        </th>
                        <th class="text-right">
                          Registro
                        </th>
                        <td>
                          &nbsp;
                        </td>
                      </thead>
                      <tbody>
                      @foreach($form['recepcion_top'] as $r)

                        <tr @if ($r->recepcion_cierre_tipo_id) style="background:#57B913" @endif>
                          <td>
                            <a id="a-route-detail-{{$r->recepcion_id}}" href="{{url('/recepcion-detail')}}/{{$r->recepcion_id}}"  >{{$r->recepcion_id}}</a>
                            
                          </td>
                          <td>
                            @if ($r->ejecucion_flag && !$r->recepcion_cierre_tipo_id)
                              <span class="badge badge-success">EN CURSO</i>
                            @elseif (!$r->recepcion_cierre_tipo_id)
                              <span class="badge badge-warning">PENDIENTE</i>
                            @else
                              <span class="badge badge-default">FINALIZADO</i>
                            @endif
                          </td>
                          <td class="hidden-xs hidden-sm">
                            {{ date('d/m/Y H:i:s', strtotime($r->recepcion_fecha)) }}
                            @if ($r->recepcion_cierre_tipo_id)
                              <br>
                              <b>
                                {!! \App\Models\RecepcionCierreTipoModel::find($r->recepcion_cierre_tipo_id)->icon_material !!}
                                @if ($r->recepcion_cierre_registro_fecha){{ date('d/m/Y', strtotime($r->recepcion_cierre_registro_fecha)) }}@else <small><i>ENTREGA. INDETERM.</i></small> @endif<br>
                                {{ \App\Models\RecepcionCierreTipoModel::find($r->recepcion_cierre_tipo_id)->nombre}}
                              </b>
                            @else
                              <br>
                              @if (\App\Models\RecepcionChecklistModel::where('recepcion_id', '=', $r->recepcion_id)->where('observacion', '<>', null)->count())
                                <div class="text text-danger">
                                  <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M240-400h480v-80H240v80Zm0-120h480v-80H240v80Zm0-120h480v-80H240v80ZM880-80 720-240H160q-33 0-56.5-23.5T80-320v-480q0-33 23.5-56.5T160-880h640q33 0 56.5 23.5T880-800v720ZM160-320h594l46 45v-525H160v480Zm0 0v-480 480Z"/></svg>
                                </div>
                              @else
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="m226-559 78 33q14-28 29-54t33-52l-56-11-84 84Zm142 83 114 113q42-16 90-49t90-75q70-70 109.5-155.5T806-800q-72-5-158 34.5T492-656q-42 42-75 90t-49 90Zm178-65q-23-23-23-56.5t23-56.5q23-23 57-23t57 23q23 23 23 56.5T660-541q-23 23-57 23t-57-23Zm19 321 84-84-11-56q-26 18-52 32.5T532-299l33 79Zm313-653q19 121-23.5 235.5T708-419l20 99q4 20-2 39t-20 33L538-80l-84-197-171-171-197-84 167-168q14-14 33.5-20t39.5-2l99 20q104-104 218-147t235-24ZM157-321q35-35 85.5-35.5T328-322q35 35 34.5 85.5T327-151q-25 25-83.5 43T82-76q14-103 32-161.5t43-83.5Zm57 56q-10 10-20 36.5T180-175q27-4 53.5-13.5T270-208q12-12 13-29t-11-29q-12-12-29-11.5T214-265Z"/></svg>
                              @endif
                            @endif
                          </td>
                          <td>
                            <b>
                              {{strtoupper($r->movil->patente)}}
                              <br>
                              <?php
                              $tipo = \App\Models\RecepcionTipoModel::find($r->recepcion_tipo_id);
                              echo '<span class="badge badge-'.$tipo->badge.'"">'.$tipo->nombre.'</span>';
                              ?>
                            </b>
                          </td>
                          <td>
                            {{$r->movil->fabricante->nombre}}, {{$r->movil->modelo->modelo}}<br>
                            {{$r->movil->cilindrada}} {{$r->movil->combustible_tipo->nombre}}
                          </td>
                          <td class="text-right">
                            {{$r->responsable->nombres}} {{$r->responsable->paterno}} {{$r->responsable->materno}}<br>
                            {{$r->responsable->documento_id}} 
                          </td>
                          <td class="text-right">
                            {{$r->mandante->nombres}}<br>
                            {{$r->mandante->documento_id}} 
                          </td>
                          <td class="text-right">
                            <small>
                            {{$r->registro_fecha}}<br>
                            @if (isset($r->usuario->persona->nombres)) 
                            {{$r->usuario->persona->nombres}} {{$r->usuario->persona->paterno}}
                            @else
                            {{$r->usuario->alias}}
                            @endif
                            </small>
                          </td>
                          <td>
                            @if (isset($usuario->accesos['Bandeja de trabajo/Ejecutar']))
                            <a id="a-route-detail-{{$r->recepcion_id}}" href="{{url('/recepcion-detail')}}/{{$r->recepcion_id}}" class="btn btn-primary" ><i class="now-ui-icons arrows-1_minimal-right"></i></a>
                            @else
                            <a href="#" class="btn btn-defaut" disabled><i class="now-ui-icons arrows-1_minimal-right"></i></a>
                            @endif
                            <button type="button" class="btn btn-success" onclick="$('#form-print').prop('action', '{{url('/recepcion-print')}}/{{ encode($r->recepcion_id, env('AGRO_KEY')) }}'); $('#form-print').submit();" ><i class="fa fa-print"></i></button>
                          </td>
                        </tr>

                        @endforeach

                      </tbody>
                    </table>

                  </div>

                  <div class="table-responsive">
                    <div class="alert alert-info">RECIBIDOS</div>
                    <table class="table" id="work-list">
                      <thead class=" text-primary">
                        <th width="1%">
                          #
                        </th>
                        <th width="1%">
                          Estado
                        </th>
                        <th class="hidden-xs hidden-sm">
                          Fecha
                        </th>
                        <th>
                          Patente
                        </th>
                        <th width="20%">
                          Veh&iacute;culo
                        </th>
                        <th width="20%">
                          Responsable
                        </th>
                        <th class="text-right">
                          Mandante
                        </th>
                        <th class="text-right">
                          Registro
                        </th>
                        <td>
                          &nbsp;
                        </td>
                      </thead>
                      <tbody>
                      @foreach($form['recepcion'] as $r)

                        <tr @if ($r->recepcion_cierre_tipo_id) style="background:#57B913" @endif>
                          <td>
                            <a id="a-route-detail-{{$r->recepcion_id}}" href="{{url('/recepcion-detail')}}/{{$r->recepcion_id}}"  >{{$r->recepcion_id}}</a>
                            
                          </td>
                          <td>
                            @if ($r->recepcion_estado_id == 11)
                              <span class="badge badge-info">REVISI&Oacute;N REALIZADA</i>
                            @elseif ($r->ejecucion_flag && !$r->recepcion_cierre_tipo_id)
                              <span class="badge badge-success">EN CURSO</i>
                            @elseif (!$r->recepcion_cierre_tipo_id)
                              <span class="badge badge-warning">PENDIENTE</i>
                            @else
                              <span class="badge badge-default">FINALIZADO</i>
                            @endif
                          </td>
                          <td class="hidden-xs hidden-sm">
                            {{ date('d/m/Y H:i:s', strtotime($r->recepcion_fecha)) }}
                            @if ($r->recepcion_cierre_tipo_id)
                              <br>
                              <b>
                                {!! \App\Models\RecepcionCierreTipoModel::find($r->recepcion_cierre_tipo_id)->icon_material !!}
                                @if ($r->recepcion_cierre_registro_fecha){{ date('d/m/Y', strtotime($r->recepcion_cierre_registro_fecha)) }}@else <small><i>ENTREGA. INDETERM.</i></small> @endif<br>
                                {{ \App\Models\RecepcionCierreTipoModel::find($r->recepcion_cierre_tipo_id)->nombre}}
                              </b>
                            @else
                              <br>

                              @if ($r->recepcion_estado_id == 11)
                                <div class="text text-info"">
                                  <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M440-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47Zm0-80q33 0 56.5-23.5T520-640q0-33-23.5-56.5T440-720q-33 0-56.5 23.5T360-640q0 33 23.5 56.5T440-560ZM884-20 756-148q-21 12-45 20t-51 8q-75 0-127.5-52.5T480-300q0-75 52.5-127.5T660-480q75 0 127.5 52.5T840-300q0 27-8 51t-20 45L940-76l-56 56ZM660-200q42 0 71-29t29-71q0-42-29-71t-71-29q-42 0-71 29t-29 71q0 42 29 71t71 29Zm-540 40v-111q0-34 17-63t47-44q51-26 115-44t142-18q-12 18-20.5 38.5T407-359q-60 5-107 20.5T221-306q-10 5-15.5 14.5T200-271v31h207q5 22 13.5 42t20.5 38H120Zm320-480Zm-33 400Z"/></svg>
                                </div>
                              @elseif (\App\Models\RecepcionChecklistModel::where('recepcion_id', '=', $r->recepcion_id)->where('observacion', '<>', null)->count())
                                <div class="text text-danger">
                                  <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M240-400h480v-80H240v80Zm0-120h480v-80H240v80Zm0-120h480v-80H240v80ZM880-80 720-240H160q-33 0-56.5-23.5T80-320v-480q0-33 23.5-56.5T160-880h640q33 0 56.5 23.5T880-800v720ZM160-320h594l46 45v-525H160v480Zm0 0v-480 480Z"/></svg>
                                </div>
                              @else
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="m226-559 78 33q14-28 29-54t33-52l-56-11-84 84Zm142 83 114 113q42-16 90-49t90-75q70-70 109.5-155.5T806-800q-72-5-158 34.5T492-656q-42 42-75 90t-49 90Zm178-65q-23-23-23-56.5t23-56.5q23-23 57-23t57 23q23 23 23 56.5T660-541q-23 23-57 23t-57-23Zm19 321 84-84-11-56q-26 18-52 32.5T532-299l33 79Zm313-653q19 121-23.5 235.5T708-419l20 99q4 20-2 39t-20 33L538-80l-84-197-171-171-197-84 167-168q14-14 33.5-20t39.5-2l99 20q104-104 218-147t235-24ZM157-321q35-35 85.5-35.5T328-322q35 35 34.5 85.5T327-151q-25 25-83.5 43T82-76q14-103 32-161.5t43-83.5Zm57 56q-10 10-20 36.5T180-175q27-4 53.5-13.5T270-208q12-12 13-29t-11-29q-12-12-29-11.5T214-265Z"/></svg>
                              @endif
                            @endif
                          </td>
                          <td>
                            <b>
                              {{strtoupper($r->movil->patente)}}
                              <br>
                              <?php
                              $tipo = \App\Models\RecepcionTipoModel::find($r->recepcion_tipo_id);
                              echo '<span class="badge badge-'.$tipo->badge.'"">'.$tipo->nombre.'</span>';
                              ?>
                            </b>
                          </td>
                          <td>
                            {{$r->movil->fabricante->nombre}}, {{$r->movil->modelo->modelo}}<br>
                            {{$r->movil->cilindrada}} {{$r->movil->combustible_tipo->nombre}}
                          </td>
                          <td class="text-right">
                            {{$r->responsable->nombres}} {{$r->responsable->paterno}} {{$r->responsable->materno}}<br>
                            {{$r->responsable->documento_id}} 
                          </td>
                          <td class="text-right">
                            {{$r->mandante->nombres}}<br>
                            {{$r->mandante->documento_id}} 
                          </td>
                          <td class="text-right">
                            <small>
                            {{$r->registro_fecha}}<br>
                            {{$r->usuario->persona->nombres}} {{$r->usuario->persona->paterno}}
                            </small>
                          </td>
                          <td>
                            @if (isset($usuario->accesos['Bandeja de trabajo/Ejecutar']))
                            <a id="a-route-detail-{{$r->recepcion_id}}" href="{{url('/recepcion-detail')}}/{{$r->recepcion_id}}" class="btn btn-primary" ><i class="now-ui-icons arrows-1_minimal-right"></i></a>
                            @else
                            <a href="#" class="btn btn-defaut" disabled><i class="now-ui-icons arrows-1_minimal-right"></i></a>
                            @endif
                            @if (count($usuario->perfil) == 1 && isset($usuario->perfil["Mecánico"]))
                            &nbsp;
                            @else 
                            <button type="button" class="btn btn-info" onclick="showAsignar('{{$r->recepcion_id}}');"><i class="now-ui-icons business_badge"></i></a>
                            @endif
                            <button type="button" class="btn btn-success" onclick="$('#form-print').prop('action', '{{url('/recepcion-print')}}/{{ encode($r->recepcion_id, env('AGRO_KEY')) }}'); $('#form-print').submit();" ><i class="fa fa-print"></i></button>
                          </td>
                        </tr>

                        @endforeach

                      </tbody>
                    </table>

                  </div>

                </div>

              </form>
              <form id="form-print" method="get" target="_blank" >
                @csrf
              </form>


            </div>
          </div>

        </div>
      </div>

      
      @include('inc/footer-include')

      @include('inc/js')
      <script src="//cdn.datatables.net/2.0.7/js/dataTables.min.js"></script>

  
  <script>
    $('#work-list').dataTable(
      {
        "oLanguage":{"sSearch":"Buscar: _INPUT_",
        "order": [2, 'ASC'],
        "responsive": true
      }
    });
    $('#work-list-open').dataTable(
      {
        "oLanguage":{"sSearch":"Buscar: _INPUT_",
        "order": [2, 'ASC'],
        "responsive": true
      }
    });

    
  </script>


</body>

</html>