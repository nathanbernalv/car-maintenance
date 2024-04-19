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
                  <p class="card-category">Faenas con turno vigente</p>
                  <select class="form-control" name="faenaId" id="faenaId" onchange="showTemporeroTurnoProduccionForm($(this).val());">
                    <option value="0">SELECCIÓN DE FAENA</option>
                    @foreach($form["faena"] as $f)
                    <option value="{{$f->faena_id}}-{{$f->turno_id}}">{{$f->mandante_nombre}} / {{$f->faena_nombre}}</option>
                    @endforeach
                  </select>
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
                </div>

                <form>
                  @csrf
                </form>

                <div class="card-body">
                  <div class="table-responsive">
                    <table id="temporeros" class="table hover">
                      <thead class=" text-primary">
                        <th width="1%">
                          ID
                        </th>
                        <th width="30%">
                          Nombre
                        </th>
                        <th width="30%">
                          Apellido
                        </th>
                        <th width="10%">
                          Tarros
                        </th>
                        <th width="10%">
                          Valor
                        </th>
                        <th width="10%">
                          Kilos
                        </th>
                        <th width="10%">
                          Producci&oacute;n valorizada
                        </th>
                      </thead>
                      <tbody id="temporeros-produccion-table">
                      </tbody>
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
          order: [[2, "asc"]],
          paging: true,

          columns: [
            { title: "ID" },
            { title: "Nombre" },
            { title: "Apellido" },
            { title: "Tarros" },
            { title: "Valor unitario" },
            { title: "Kilos" },
            { title: "Valorizado" },
          ],

          columnDefs: [
            { targets: [1,2,3]}
          ],
          "bDestroy": true,

        });
    });


    </script>

  @include('inc/modal')
  @include('inc/footer-include')
  @include('js/scripts')