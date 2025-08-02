@include('inc/header-include')

<body class="dark-edition">
  <div class="wrapper ">

    <div class="main-panel">


      <div class="content">

        <div class="container-fluid">
          <div class="row">
            <div class="col-md-6">
              <div class="card">
                <div class="card-header card-header-primary">
                  <h4 class="card-title">Car Maitenance</h4>
                  <p class="card-category">Acceso</p>
                </div>
                <div class="card-body">
                  <form method="post" action="{{ url('/login') }}">
                    @csrf
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">Usuario</label>
                          <input type="text" class="form-control" name="user">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">Contrase&ntilde;a</label>
                          <input type="password" class="form-control" name="pass">
                        </div>
                      </div>
                      @if (isset($msg) && $msg)
                      <div class="col-md-12" id="msg">
                        <h3 class="text text-danger">{{ $msg }}</h3>
                      </div>
                      @endif

                    </div>
                    <button type="submit" class="btn btn-primary pull-right">Entrar</button>
                    <div class="clearfix"></div>
                  </form>
                </div>
              </div>
            </div>
      
      </div>

    </div>
  </div>


  @include('inc/js')

</body>

</html>