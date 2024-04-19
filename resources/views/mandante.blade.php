@include('inc/header-include')

<link href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>

<body class="dark-edition">
  <div class="wrapper ">
    <div class="sidebar" data-color="purple" data-background-color="black" data-image="../assets/img/sidebar-2.jpg">

      @include('inc/menu')

    </div>
    <div class="main-panel">

      @include('inc/navbar')
      
      <!-- End Navbar -->
      <div class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header card-header-primary">

                  <h4 class="card-title ">Mantante</h4>
                  <p class="card-category">Lista de mandantes</p>

                  <button type="button" class="btn btn-primary" onclick="$('#modalMandanteEdit').modal({'backdrop':false, 'keyboard':false});">
                    Nuevo mandante
                  </button>
                
                </div>
                <div class="card-body">
                  <div class="table-responsive">

                    <form>
                      @csrf
                    </form>

                    <table id="mandantes" class="display" style="width:100%">
                      <thead>
                        <th>
                          #ID
                        </th>
                        <th>
                          Nombre
                        </th>
                        <th>
                          RUN
                        </th>
                        <th>
                            Raz&oacute;n social
                          </th>
                          <th>
                          Direcci&oacute;n
                        </th>
                        <th>
                          Comuna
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

  var mandanteTable = null;
  $(document).ready(function () {
    mandanteTable = new DataTable(
      '#mandantes',
      {
        info: true,
        ordering: true,
        paging: true,
        ajax:
          {
            url: "{{url('/mandante-list')}}",
            type: 'GET',
            data: {
              _token: $('#input [name="_token"]').val(),
            }
          }
      });
  });

  </script>

@include('inc/modal')
@include('inc/footer-include')
@include('js/scripts')