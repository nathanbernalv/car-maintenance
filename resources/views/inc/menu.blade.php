<div class="sidebar" data-color="purple" data-background-color="black" data-image="assets/img/sidebar-2.jpg">

  <div class="logo"><a href="http://www.creative-tim.com" class="simple-text logo-normal">
      AGROHARVEST
    </a></div>
  <div class="sidebar-wrapper">
    <ul class="nav">
      <li class="nav-item @if ($selection == 'main') active @endif">
        <a class="nav-link" href="{{ url('option/main') }}">
          <i class="material-icons">view_timeline</i>
          <p>Dashboard</p>
        </a>
      </li>
      <li class="nav-item @if ($selection == 'mandante') active @endif">
        <a class="nav-link" href="{{ url('option/mandante') }}">
          <i class="material-icons">transcribe</i>
          <p>Mandante</p>
        </a>
      </li>
      <li class="nav-item @if ($selection == 'faena') active @endif">
        <a class="nav-link" href="{{ url('option/faena') }}">
          <i class="material-icons">compost</i>
          <p>Faena</p>
        </a>
      </li>
      <li class="nav-item @if ($selection == 'temporero') active @endif">
        <a class="nav-link" href="{{ url('option/temporero') }}">
          <i class="material-icons">group</i>
          <p>Temporeros</p>
        </a>
      </li>
      <li class="nav-item @if ($selection == 'asistencia') active @endif">
        <a class="nav-link" href="{{ url('option/asistencia') }}">
          <i class="material-icons">check</i>
          <p>Asistencia</p>
        </a>
      </li>
      <li class="nav-item @if ($selection == 'produccion') active @endif">
        <a class="nav-link" href="{{ url('option/produccion') }}">
          <i class="material-icons">content_paste</i>
          <p>Producci&oacute;n</p>
        </a>
      </li>
<!--      <li class="nav-item ">
        <a class="nav-link" href="./typography.html">
          <i class="material-icons">library_books</i>
          <p>Typography</p>
        </a>
      </li>-->
      <li class="nav-item @if ($selection == 'administracion') active @endif">
        <a class="nav-link" href="{{ url('option/administracion') }}">
          <i class="material-icons">bubble_chart</i>
          <p>Administraci&oacute;n</p>
        </a>
      </li>
      
<!--      <li class="nav-item ">
        <a class="nav-link" href="./map.html">
          <i class="material-icons">location_ons</i>
          <p>Maps</p>
        </a>
      </li>
      <li class="nav-item ">
        <a class="nav-link" href="./notifications.html">
          <i class="material-icons">notifications</i>
          <p>Notifications</p>
        </a>
      </li>-->
      <li class="nav-item active-pro ">
            <a class="nav-link" href="{{url('/salir')}}">
                <i class="material-icons">logout</i>
                Salir</p>
            </a>
      </li>
    </ul>
  </div>
</div>