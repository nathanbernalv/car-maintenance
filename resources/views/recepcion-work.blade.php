@include('inc/header-include')

<style>
    .nav-tabs>li.active>a,
    .nav-tabs>li.active>a:focus,
    .nav-tabs>li.active>a:hover {
        color: #555;
        cursor: default;
        background-color: #fff;
        border: 1px solid #ddd;
        border-bottom-color: transparent;
    }

    ul.test2 a {
        color: #337ab7;
        text-decoration: none !important;
        border-radius: 4px;
    }

    .nav-tabs>li>a {
        margin-right: 2px;
        line-height: 1.42857143;
        border: 1px solid transparent;
        border-radius: 4px 4px 0 0;
    }

    .nav>li>a {
        position: relative;
        display: block;
        padding: 10px 15px;
    }

    .nav-tabs>li.active>a,
    .nav-tabs>li.active>a:focus,
    .nav-tabs>li.active>a:hover {
        color: #555;
        cursor: default;
        background-color: #fff;
        border: 1px solid #ddd;
        border-bottom-color: transparent;
    }
</style>

<body class="">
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
                                <h4 class="card-title"><svg xmlns="http://www.w3.org/2000/svg" height="24px"
                                        viewBox="0 -960 960 960" width="24px" fill="#5f6368">
                                        <path d="M240-160q-50 0-85-35t-35-85H40v-440q0-33 23.5-56.5T120-800h560v160h120l120 160v200h-80q0 50-35 85t-85 35q-50 0-85-35t-35-85H360q0 50-35 85t-85 35Zm0-80q17 0 28.5-11.5T280-280q0-17-11.5-28.5T240-320q-17 0-28.5 11.5T200-280q0 17 11.5 28.5T240-240ZM120-360h32q17-18 39-29t49-11q27 0 49 11t39 29h272v-360H120v360Zm600 120q17 0 28.5-11.5T760-280q0-17-11.5-28.5T720-320q-17 0-28.5 11.5T680-280q0 17 11.5 28.5T720-240Zm-40-200h170l-90-120h-80v120ZM360-540Z" />
                                        </svg> Recepción #{{ $form['recepcion']->recepcion_id }} /
                                        <?php
                                        $tipo = \App\Models\RecepcionTipoModel::find($form['recepcion']->recepcion_tipo_id);
                                        ?>
                                        <span class="badge badge-{{ $tipo->badge }}" >{{ $tipo->nombre }}</span>
                                        <span class="btn btn-info pull-right" onclick="nextRecepcion('{{$form['recepcion']->recepcion_id}}');">
                                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M504-480 320-664l56-56 240 240-240 240-56-56 184-184Z"/></svg>
                                        </span>
                                        <span class="btn btn-info pull-right" onclick="prevRecepcion('{{$form['recepcion']->recepcion_id}}');">
                                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M560-240 320-480l240-240 56 56-184 184 184 184-56 56Z"/></svg>
                                        </span>
                                </h4>
                                
                            </div>

                            <form action="{{ url('/recepcion-edit') }}/{{ $form['recepcion']->recepcion_id }}" method="post" id="form-recepcion-work">

                                @csrf

                                <div class="card-body">

                                    <div class="table-responsive">
                                        <table class="table" id="work-list">
                                            <tr>
                                                <th class="text-right">
                                                    Patente
                                                </th>
                                                <th class="text-right">
                                                    Veh&iacute;culo
                                                </th>
                                            </tr>
                                            <tr>
                                                <td class="text-right">
                                                    {{ strtoupper($form['recepcion']->movil->patente) }}
                                                </td>
                                                <td class="text-right">
                                                    @if ($form['recepcion']->fabricante)
                                                        {{ $form['recepcion']->fabricante->nombre }}
                                                    @else
                                                        INDETERMINADO
                                                    @endif
                                                    @if ($form['recepcion']->modelo)
                                                        , {{ $form['recepcion']->modelo->modelo }}<br>
                                                    @endif
                                                    @if ($form['recepcion']->movil->cilindrada)
                                                        {{ $form['recepcion']->movil->cilindrada }}
                                                    @endif
                                                    @if ($form['recepcion']->movil->combustible_tipo)
                                                        {{ $form['recepcion']->movil->combustible_tipo->nombre }}
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-right">
                                                    Responsable
                                                </th>
                                                <th class="text-right">
                                                    Mandante
                                                </th>
                                            </tr>
                                            <tr>
                                                <td class="text-right">
                                                    {{ $form['recepcion']->responsable->nombres }}
                                                    {{ $form['recepcion']->responsable->paterno }}
                                                    {{ $form['recepcion']->responsable->materno }}<br>
                                                    {{ $form['recepcion']->responsable->documento_id }}<br>
                                                    <a target="_blank"
                                                        href="tel:{{ $form['recepcion']->responsable->contacto->telefonos }}"><svg
                                                            xmlns="http://www.w3.org/2000/svg" height="24px"
                                                            viewBox="0 -960 960 960" width="24px" fill="#5f6368">
                                                            <path
                                                                d="M798-120q-125 0-247-54.5T329-329Q229-429 174.5-551T120-798q0-18 12-30t30-12h162q14 0 25 9.5t13 22.5l26 140q2 16-1 27t-11 19l-97 98q20 37 47.5 71.5T387-386q31 31 65 57.5t72 48.5l94-94q9-9 23.5-13.5T670-390l138 28q14 4 23 14.5t9 23.5v162q0 18-12 30t-30 12ZM241-600l66-66-17-94h-89q5 41 14 81t26 79Zm358 358q39 17 79.5 27t81.5 13v-88l-94-19-67 67ZM241-600Zm358 358Z" />
                                                        </svg>
                                                        {{ $form['recepcion']->responsable->contacto->telefonos }}</a><br>
                                                    <a target="_blank"
                                                        href="mailto:{{ $form['recepcion']->responsable->contacto->email }}"><svg
                                                            xmlns="http://www.w3.org/2000/svg" height="24px"
                                                            viewBox="0 -960 960 960" width="24px" fill="#5f6368">
                                                            <path
                                                                d="M160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h640q33 0 56.5 23.5T880-720v480q0 33-23.5 56.5T800-160H160Zm320-280L160-640v400h640v-400L480-440Zm0-80 320-200H160l320 200ZM160-640v-80 480-400Z" />
                                                        </svg>
                                                        {{ $form['recepcion']->responsable->contacto->email }}</a>
                                                </td>
                                                <td class="text-right">

                                                    @if (isset($form['recepcion']->mandante->nombres))
                                                    {{ $form['recepcion']->mandante->nombres }}<br>
                                                    @else
                                                    {{ $form['recepcion']->mandante_nombre}}
                                                    @endif<br>

                                                    <br>

                                                    @if (isset($form['recepcion']->mandante->documento_id))
                                                    {{$form['recepcion']->mandante->documento_id}}
                                                    @endif

                                                </td>
                                            </tr>

                                            <tr>
                                                <th class="text-right">
                                                    Faena
                                                </th>
                                                <th class="text-right">
                                                    Equipo
                                                </th>
                                            </tr>
                                            <tr>
                                                <td class="text-right">
                                                    @if (isset($form['recepcion']->faena))
                                                        {{ $form['recepcion']->faena->nombre }}
                                                    @else
                                                    <i>INDETERMINADO</i>
                                                    @endif
                                                </td>
                                                <td class="text-right">
                                                    @if (isset($form['recepcion']->equipo))
                                                        {{ $form['recepcion']->equipo }}
                                                    @else
                                                        <i>SIN EQUIPO INFORMADO</i>
                                                    @endif
                                                    </td>
                                            </tr>

<!--                                            <tr>
                                                <td colspan="4">
                                                    <h4>Ovservaci&oacute;n: @if ($form['recepcion']->observacion)
                                                            {{ $form['recepcion']->observacion }}
                                                        @else
                                                            <small><i>SIN OBSERVAC&Oacute;N</i></small>
                                                        @endif
                                                    </h4>
                                                </td>
                                            </tr>-->

                                            
                                            </tbody>
                                        </table>

                                    </div>
                                    @if (isset($usuario->accesos['Bandeja de trabajo/Editar recepción']) && !$form['recepcion']->recepcion_cierre_tipo_id)
                                        <button type="submit" name="editar" class="btn btn-info" onclick="$('#form-recepcion-work').prop('action', '{{ url('/recepcion-edit') }}/{{ $form['recepcion']->recepcion_id }}');"><i class="fa fa-edit"></i> Editar recepci&oacute;n</button>
                                    @endif
                                    @if (isset($usuario->accesos['Bandeja de trabajo/Editar recepción']) && !$form['recepcion']->recepcion_cierre_tipo_id)
                                        <button type="button" name="editar" class="btn btn-success" onclick="showRecepcionCierre('{{$form['recepcion']->recepcion_id}}')"><i class="fa fa-cube"></i> Cerrar recepci&oacute;n</button>
                                    @endif

                                    @if ($form['recepcion']->recepcion_cierre_tipo_id)
                                    <div class="alert alert-success">Recepci&oacute;n cerrada</div>
                                    @endif

                                </div>

                            </form>

                        </div>

                        <div class="card">

                            <div class="card-header">
                                <h4 class="card-title"><svg xmlns="http://www.w3.org/2000/svg" height="24px"
                                        viewBox="0 -960 960 960" width="24px" fill="#5f6368">
                                        <path
                                            d="M740-208v-112h-40v128l86 86 28-28-74-74ZM480-800 243-663l237 137 237-137-237-137ZM120-321v-318q0-22 10.5-40t29.5-29l280-161q10-5 19.5-8t20.5-3q11 0 21 3t19 8l280 161q19 11 29.5 29t10.5 40v159h-80v-116L479-434 200-596v274l240 139v92L160-252q-19-11-29.5-29T120-321ZM720 0q-83 0-141.5-58.5T520-200q0-83 58.5-141.5T720-400q83 0 141.5 58.5T920-200q0 83-58.5 141.5T720 0ZM480-491Z" />
                                    </svg> Procedimientos</h4>
                            </div>
                            <pre>
                            
                            </pre>
                            <div class="card-body">

                                <ul class="nav nav-tabs" id="recepcion-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link active" id="home-tab" data-toggle="tab" data-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Checklist</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link" id="profile-tab" data-toggle="tab" data-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Choques</button>
                                    </li>

                                    <?php
                                    $aprobacion =
                                        \App\Models\PresupuestoAprobacionModel::
                                            join('carmaint_manager.ge_presupuesto', 'ge_presupuesto_aprobacion.presupuesto_id', 'ge_presupuesto.presupuesto_id')
                                            ->join('carmaint_garage.ga_recepcion', 'ge_presupuesto.recepcion_id', 'ga_recepcion.recepcion_id')
                                            ->where('carmaint_garage.ga_recepcion.recepcion_id', '=', $form['recepcion']->recepcion_id)->get();
                                    ?>

                                    @if (!$form['recepcion']->recepcion_flag && (isset($usuario->accesos['Recepción/Chequeo/Buscar ítem']) || isset($usuario->accesos['Recepción/Chequeo/Agregar ítem']) || isset($usuario->accesos['Recepción/Chequeo/Agregar imagen']) || isset($usuario->accesos['Recepción/Chequeo/Eliminar ítem'])))
                                    <li class="nav-item" role="presentation" onclick="
                                        //getItemRecepcion('{{$form['recepcion']->recepcion_id}}', 'recepcionCheckItemList');
                                        getRecepcionServicio('{{ $form['recepcion']->recepcion_id }}', 'presupuesto-aprobado-detalle');
                                        ">
                                        <button class="nav-link" id="check-tab" data-toggle="tab" data-target="#check" type="button" role="tab" aria-controls="contact" aria-selected="false" >Chequeo / Revisi&oacute;n</button>
                                    </li>
                                    @endif

                                    @if (count($aprobacion))
                                    <li class="nav-item" role="presentation" onclick="
                                        getPresupuestoServicioAprobado('{{ $form['recepcion']->recepcion_id }}', 'presupuesto-aprobado-detalle');
                                        ">
                                        <button class="nav-link" id="work-tab" data-toggle="tab" data-target="#task" type="button" role="tab" aria-controls="contact" aria-selected="false">Ejecuci&oacute;n</button>
                                    </li>
                                    @endif

                                    @if (isset($usuario->accesos['Recepción/Nuevo presupuesto']) || isset($usuario->accesos['Recepción/Editar presupuesto']) || isset($usuario->accesos['Recepción/Imprimir pre-informe']) || isset($usuario->accesos['Recepción/Imprimir cotización']) || isset($usuario->accesos['Recepción/Imprimir informe']))
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link" id="contact-tab" data-toggle="tab" data-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Presupuesto / Cotizaci&oacute;n</button>
                                    </li>
                                    @endif
                                    @if ($form['recepcion']->recepcion_flag && (isset($usuario->accesos['Recepción/Servicios']) || isset($usuario->accesos['Recepción/Servicios/Insumos presupuestados']) || isset($usuario->accesos['Recepción/Servicios/Nuevo servicio']) || isset($usuario->accesos['Recepción/Servicios/Entrega']) || isset($usuario->accesos['Recepción/Servicios/Anular recepción']) || isset($usuario->accesos['Recepción/Servicios/Agregar insumos']) || isset($usuario->accesos['Recepción/Servicios/Iniciar ejecución']) || isset($usuario->accesos['Recepción/Servicios/Finalizar ejecución'])))
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="actions-tab" data-toggle="tab" data-target="#actions" type="button" role="tab" aria-controls="contact" aria-selected="false">Servicios</button>
                                    </li>
                                    @endif
                                </ul>
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        @include('inner/recepcion-checklist')
                                    </div>
                                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                        @include('inner/recepcion-images')
                                    </div>
                                    @if (!$form['recepcion']->recepcion_flag && (isset($usuario->accesos['Recepción/Chequeo/Buscar ítem']) || isset($usuario->accesos['Recepción/Chequeo/Agregar ítem']) || isset($usuario->accesos['Recepción/Chequeo/Agregar imagen']) || isset($usuario->accesos['Recepción/Chequeo/Eliminar ítem'])))
                                    @if (!count($aprobacion))
                                    <div class="tab-pane fade" id="check" role="tabpanel" aria-labelledby="check-tab">
                                        @include('inner/recepcion-checks')
                                    </div>
                                    @endif
                                    @endif

                                    @if (!$form['recepcion']->recepcion_flag && (isset($usuario->accesos['Recepción/Chequeo/Buscar ítem']) || isset($usuario->accesos['Recepción/Chequeo/Agregar ítem']) || isset($usuario->accesos['Recepción/Chequeo/Agregar imagen']) || isset($usuario->accesos['Recepción/Chequeo/Eliminar ítem'])))
                                    @if (count($aprobacion))
                                    <div class="tab-pane fade" id="task" role="tabpanel" aria-labelledby="work-tab">
                                        @include('inner/recepcion-task')
                                    </div>
                                    @endif
                                    @endif

                                    @if (isset($usuario->accesos['Recepción/Nuevo presupuesto']) || isset($usuario->accesos['Recepción/Editar presupuesto']) || isset($usuario->accesos['Recepción/Imprimir pre-informe']) || isset($usuario->accesos['Recepción/Imprimir cotización']) || isset($usuario->accesos['Recepción/Imprimir informe']))
                                    <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                                        @include('inner/recepcion-budget')
                                    </div>
                                    @endif
                                    @if ($form['recepcion']->recepcion_flag && (isset($usuario->accesos['Recepción/Servicios']) || isset($usuario->accesos['Recepción/Servicios/Insumos presupuestados']) || isset($usuario->accesos['Recepción/Servicios/Nuevo servicio']) || isset($usuario->accesos['Recepción/Servicios/Entrega']) || isset($usuario->accesos['Recepción/Servicios/Anular recepción']) || isset($usuario->accesos['Recepción/Servicios/Agregar insumos']) || isset($usuario->accesos['Recepción/Servicios/Iniciar ejecución']) || isset($usuario->accesos['Recepción/Servicios/Finalizar ejecución'])))
                                    <div class="tab-pane fade" id="actions" role="tabpanel" aria-labelledby="contact-tab">
                                        @include('inner/recepcion-actions')
                                    </div>
                                    @endif
                                  </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <form method="post" id="form-adjuntos">
                <input type="hidden" id="recepcion_id" name="recepcion_id" value="{{ $form['recepcion']->recepcion_id }}">
                @csrf
            </form>
            @include('inc/footer-include')

            @include('inc/js')


</body>

<script>
    $(document).ready(
        function() {
            getRecepcionServicio('{{$form['recepcion']->recepcion_id}}', 'recepcion-servicio-list');
            setInterval("getRecepcionServicio('{{$form['recepcion']->recepcion_id}}', 'recepcion-servicio-list');", 50000);
            $("#tab_presupuesto").click();
            getPresupuestoList('{{ $form['recepcion']->recepcion_id }}', 'presupuesto-list');
            getRecepcionObservacion('{{ $form["recepcion"]->recepcion_id }}', 'recepcion-revision-comentarios');
        }
    );


</script>



</html>
