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

                  <h4 class="card-title ">Faenas</h4>
                  <p class="card-category"> Lista de faenas activas y no activas</p>

                  <button type="button" class="btn btn-primary" onclick="showFaenaNuevo(null); ">
                    Nueva faena
                  </button>
                
                </div>
                <div class="card-body">
                  <div class="table-responsive">

                    <form>
                      @csrf
                    </form>

                    <table id="faenas" class="display" style="width:100%">
                      <thead>
                        <th>
                          ID
                        </th>
                        <th>
                          Descripci&oacute;n
                        </th>
                        <th>
                          Mandante
                        </th>
                        <th>
                          Comuna
                        </th>
                        <th>
                          Parámetros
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

  var faenaTable = null;
  $(document).ready(function () {
    faenaTable = new DataTable(
      '#faenas',
      {
        info: true,
        ordering: true,
        paging: true,
        ajax:
          {
            url: "{{url('/faena-list')}}",
            type: 'GET',
            data: {
              _token: $('#input [name="_token"]').val(),
            }
          },
          columnDefs: [
              { targets: 5},
              {
                  targets: -1,
                  orderable: false,
                  data: null,
                  render: function (data, type, row, meta) {
                      let fila = meta.row;
                      let botones = `
                              <button class='btn-sm btn btn-primary'
                                  onclick="showFaenaEdit(${row[0]})">
                                  <i class="fa fa-edit" style="font-size:15px;"></i>  
                              </button>`;
                      return botones;
                  }
              }
          ],
      });
  });
  </script>

@include('inc/modal')
@include('inc/footer-include')
@include('js/scripts')