@include('inc/header-include')

<link href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>

<body class="dark-edition">
  <div class="wrapper ">
    <div class="sidebar" data-color="purple" data-background-color="black" data-image="../assets/img/sidebar-2.jpg">
      <!--
        Tip 1: You can change the color of the sidebar using: data-color="purple | azure | green | orange | danger"

        Tip 2: you can also add an image using data-image tag
    -->
      <div class="logo"><a href="http://www.creative-tim.com" class="simple-text logo-normal">
          Creative Tim
        </a></div>
      <div class="sidebar-wrapper">
        @include('inc/menu')
      </div>
    </div>
    <div class="main-panel">

      @include('inc/navbar')
      
      <div class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header card-header-primary">
                  <h4 class="card-title ">Faena</h4>
                  <select class="form-control" name="faenaId" id="faenaId" onchange="showTemporeroTurnoProduccion($(this).val());">
                    <option value="0">SELECCIÓN DE FAENA</option>
                    @foreach(\App\Models\FaenaModel::selectRaw('ge_mandante.nombre mandante_nombre, ge_faena.nombre faena_nombre , ge_faena.faena_id faena_id')->where('vigencia', '=', 1)->join('agroharvest_manager.ge_mandante', 'ge_faena.mandante_id', 'ge_mandante.mandante_id')->get() as $f)
                    {{$f}}<br>
                    <option value="{{$f->faena_id}}">{{$f->mandante_nombre}} / {{$f->faena_nombre}}</option>
                    @endforeach
                  </select>
                  <input type="hidden" id="turnoId" name="turnoId" value="0">
                  <div style="display:none" id="divTurnoIniciar">
                    <button id="btnTurnoIniciar" class="btn btn-success" type="button" onclick="showTurnoIniciar($('#faenaId').val());" disabled>
                      <i class="material-icons">browse_gallery</i> Iniciar turno</button>
                  </div>
                  <div style="display:none" id="divTurnoFinalizar">
                    <button id="btnTurnoFinalizar" class="btn btn-danger" type="button" onclick="showTurnoFinalizar($('#faenaId').val());" disabled>
                      <i class="material-icons">close</i> Finalizar turno</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header card-header-primary">
                  <h4 class="card-title ">Temporeros</h4>
                  <p class="card-category"> N&oacute;mina de temporeros</p>
                  <button type="button" class="btn btn-primary" onclick="showAsistencia($('#faenaId').val());">
                    Agregar asistencia
                  </button>
                  <button type="button" class="btn btn-primary" onclick="genAsistenciaUltima($('#faenaId').val());">
                    Replicar asistencia
                  </button>

                </div>

                <form>
                  @csrf
                </form>

                <div class="card-body">
                  <div class="table-responsive">
                    <table id="temporeros" class="table">
                      <thead class=" text-primary">
                        <th>
                          ID
                        </th>
                        <th>
                          Nombre
                        </th>
                        <th>
                          Apellido
                        </th>
                        <th>
                          Rut
                        </th>
                        <th>
                          Nacionalidad
                        </th>
                        <th>
                          &nbsp;
                        </th>
                      </thead>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <footer class="footer">

        @include('inc/footer')

      </footer>

    </div>
  </div>
  <div class="fixed-plugin">
    @include('inc/panel-float')
  </div>

  <script>

    var temporeroTable = null;
    $(document).ready(function () {
      temporeroTable = new DataTable(
        '#temporeros',
        {
          info: true,
          ordering: true,
          paging: true,

          columns: [
            { title: "ID" },
            { title: "Nombre" },
            { title: "Apellido" },
            { title: "Rut" },
            { title: "Nacionalidad" },
            { title: '<i class="fa fa-list" style="font-size:15px;"></i>' },
          ],

          columnDefs: [
              { targets: 4, visible: false },
              {
                  targets: -1,
                  orderable: false,
                  data: null,
                  render: function (data, type, row, meta) {
                      let fila = meta.row;
                      let botones = `
                              <button class='btn-sm btn btn-primary'
                                  onclick="if (confirm('¿Desea anular la asistencia del temporero seleccionado?')) { unsetFaenaTemporero(${row[0]}); }">
                                  <i class="fa fa-trash" style="font-size:15px;"></i>
                              </button>`;
                      return botones;
                  }
              }
          ],
          "bDestroy": true,

          ajax:
            {
              url: "{{url('/temporero-list-asistencia')}}",
              type: 'GET',
              data:
                function (d) {
                  console.log("Faena "+$('#faenaId').val()+" Turno "+$("#turnoId").val());
                  d.faena_id = $('#faenaId').val();
                  d.turno_id = $('#turnoId').val();
                }
            }
        });
    });
  
    </script>

  @include('inc/modal')
  @include('inc/footer-include')
  @include('js/scripts')