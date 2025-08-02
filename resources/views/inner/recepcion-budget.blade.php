
@if (isset($usuario->accesos['Recepción/Nuevo presupuesto'])) 
<button type="button" class="btn btn-default" onclick="genPresupuesto('{{$form['recepcion']->recepcion_id}}', null, 1, 'form-recepcion-presupuesto');"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M400-400h160v-80H400v80Zm0-120h320v-80H400v80Zm0-120h320v-80H400v80Zm-80 400q-33 0-56.5-23.5T240-320v-480q0-33 23.5-56.5T320-880h480q33 0 56.5 23.5T880-800v480q0 33-23.5 56.5T800-240H320Zm0-80h480v-480H320v480ZM160-80q-33 0-56.5-23.5T80-160v-560h80v560h560v80H160Zm160-720v480-480Z"/></svg> Nuevo informe</button>
<button type="button" class="btn btn-success" onclick="showPresupuestoAprobacion('{{$form['recepcion']->recepcion_id}}');"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M160-80v-240q0-33 23.5-56.5T240-400h480q33 0 56.5 23.5T800-320v240H160Zm80-160h480v-80H240v80Zm240-160L280-680q0-83 58.5-141.5T480-880q83 0 141.5 58.5T680-680L480-400Zm0-112 120-168q0-50-35-85t-85-35q-50 0-85 35t-35 85l120 168Zm0-144Z"/></svg> Contizaci&oacute;n aprobada</button>

<form id="form-recepcion-presupuesto" method="post">
  @csrf
</form>
@endif

<div class="table-responsive">

  <table class="table" id="work-list" width="100%">
    <thead class=" text-primary" >
      <th>
        Presupuesto
      </th>
      <th>
        Fecha
      </th>
      <th>
        Total
      </th>
      <th>
        Estado
      </th>
      <th>
        Registro
      </th>
      <td>
        Acciones
      </td>
    </thead>
    <tbody id="presupuesto-list">
    </tbody>
  </table>

</div>