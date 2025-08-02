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
                                <h4><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960"
                                        width="24px" fill="#5f6368">
                                        <path
                                            d="m620-284 56-56q6-6 6-14t-6-14L540-505q4-11 6-22t2-25q0-57-40.5-97.5T410-690q-17 0-34 4.5T343-673l94 94-56 56-94-94q-8 16-12.5 33t-4.5 34q0 57 40.5 97.5T408-412q13 0 24.5-2t22.5-6l137 136q6 6 14 6t14-6ZM480-80q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q134 0 227-93t93-227q0-134-93-227t-227-93q-134 0-227 93t-93 227q0 134 93 227t227 93Zm0-320Z" />
                                    </svg> Producto/Servicio</h4>
                            </div>
                            <div class="card-body">
                                <form id="form-item" method="post">
                                    @csrf
                                    <input type="hidden" value="" id="movilId" name="movilId">

                                    <h6>Detalle</h6>

                                    <div class="row">
                                        <div class="col-md-4 pr-1">

                                            <div class="form-group">
                                                <label>Tipo <span class="text text-danger">(*)</span></label><br>
                                                @foreach (\App\Models\ItemTipoModel::all() as $it)
                                                <input type="radio" value="{{$it->item_tipo_id}}" id="tipo_servicio_{{$it->item_tipo_id}}" name="tipo">
                                                <label class="text text-primary" for="tipo_servicio">{{ucfirst($it->nombre)}}</label>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="col-md-12 pr-1">
                                            <div class="form-group">
                                                <label for="nombre">Servicio asociado <span class="text text-danger">(*)</span></label>
                                                <select class="form-control" id="servicio" name="servicio[]" multiple>
                                                    @foreach($form['servicio'] as $s)
                                                    <option value="{{$s->servicio_id}}">{{$s->nombre}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12 pr-1">
                                            <div class="form-group">
                                                <label for="nombre">Nombre <span class="text text-danger">(*)</span></label>
                                                <input type="text" class="form-control" value="" id="nombre"
                                                    name="nombre" maxlength="1000" style="text-transform:uppercase;">
                                            </div>
                                        </div>
                                        <div class="col-md-12 pr-1">
                                            <div class="form-group">
                                                <label for="descripcion">Descripci&oacute;n</label>
                                                <textarea class="form-control" rows="5" id="descripcion" name="descripcion" maxlength="1000" style="text-transform:uppercase;"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-3 pr-1">
                                            <div class="form-group">
                                                <label for="valor">Costo</label>
                                                <input class="form-control" type="number" id="costo"
                                                    name="costo">
                                            </div>
                                        </div>
                                        <div class="col-md-3 pr-1">
                                            <div class="form-group">
                                                <label for="valor">Valor <span class="text text-danger">(*)</span></label>
                                                <input class="form-control" type="number" id="valor"
                                                    name="valor">
                                            </div>

                                        </div>
                                    </div>

                                    <hr>

                                    <button class="btn btn-primary" type="button" onclick="checkItemDetalle('form-item', 'servicio');">Guardar</button>
                                    <a href="{{url('/option/admin')}}" class="btn btn-default">Volver</a>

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

</body>

</html>
