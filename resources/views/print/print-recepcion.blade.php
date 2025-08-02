<!DOCTYPE html>
<html>
    <heade>
        <title>Recepci&oacute;n {{$recepcion_form->recepcion_id}}</title>
        <style>
            .td-border {
                border: 1px solid;
                border-collapse: collapse;
            }
            * {
                font-family: sans-serif;
                font-size: 9.5px;
            }
            td {
                height: 15px;
            }
            table {
                width: 80%;
                align-content: center;
                margin: auto;
            }
        </style>

    </heade>
<body>
    <table width="80%">
        <tr>
            <td width="10%">
                <img src="https://tallerteniente.cl/logo.png" width="100%">
            </td>
            <th>
                <h1 style="font-size: 25px;">RECEPCI&Oacute;N #{{$recepcion_form->recepcion_id}}</h1>
            </th>
            <td width="10%">
                <span style="font-size:15px; font-style:italic;">Impresión {{ date('d/m/Y H:i:s') }}</span>
            </td>
        </tr>
    </table>
    <br>
    <table class="td-border">
        <tr>
            <td width="30%">CLIENTE</td>
            <td class="td-border"><b>
                @if (isset($recepcion_form->mandante->nombres))
                    {{$recepcion_form->mandante->nombres}} {{$recepcion_form->mandante->paterno}} {{$recepcion_form->mandante->materno}}
                @else
                    {{$recepcion_form->recepcion->mandante_nombre}}
                @endif
            </b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">FAENA</td>
            <td class="td-border"><b>
                @if (isset($recepcion_form->faena))
                    {{$recepcion_form->faena->nombre}}
                @else
                    <i>INDETERMINADA</i>
                @endif
            </b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">FECHA</td>
            <td class="td-border"><b>{{ date("d/m/Y H:i:s", strtotime($recepcion_form->registro_fecha)) }}</b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">EQUIPO</td>
            <td class="td-border"><b>{{$recepcion_form->recepcion->equipo}}</b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">MARCA</td>
            <td class="td-border"><b>@if ($recepcion_form->movil->fabricante){{$recepcion_form->movil->fabricante->nombre}}@else <span>INDETERMINADO</span>@endif</b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">MODELO</td>
            <td class="td-border"><b>@if ($recepcion_form->movil->modelo){{$recepcion_form->movil->modelo->modelo}}@else <span>INDETERMINADO</span>@endif</b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">PPU / VIN / N° INTERNO</td>
            <td class="td-border"><b>{{strtoupper($recepcion_form->movil->patente)}}</b></td>
        </tr>
        <tr>
            <td width="30%">CLIENTE</td>
            <td class="td-border"><b>
                @if (isset($recepcion_form->mandante->nombres))
                    {{$recepcion_form->mandante->nombres}}
                @else
                    {{$recepcion_form->recepcion->mandante_nombre}}
                @endif
            </b></td>
        </tr>
    </table>
    <br>
    <table width="100%" class="td-border">
        <tr>
            <td width="30%">CONTACTO NOMBRE</td>
            <td class="td-border"><b>{{$recepcion_form->responsable->nombres}} {{$recepcion_form->responsable->paterno}} {{$recepcion_form->responsable->materno}}</b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">EMAIL</td>
            <td class="td-border"><b>{{$recepcion_form->responsable->contacto->email}}</b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">N° TELÉFONO</td>
            <td class="td-border"><b>{{$recepcion_form->responsable->contacto->telefonos}}</b></td>
        </tr>
    </table>
    <br>

    <!--@pageBreak-->

    <?php $hh = getHH($recepcion_form->presupuesto_id); ?>

    <table width="100%" class="td-border">
        <tr>
            <th class="td-border" colspan="8"><span style="font-size: 15px;">CHECKLIST</span></th>
        </tr>
        <tr>
            <th width="40">&Iacute;tem revisi&oacute;n</th>
            <th width="3%">B</th>
            <th width="3%">M</th>
            <th width="3%">N/A</th>
            <th width="40">&Iacute;tem revisi&oacute;n</th>
            <th width="3%">B</th>
            <th width="3%">M</th>
            <th width="3%">N/A</th>
        </tr>
        @for($c=0; $c<count($recepcion_form->checklist); $c+=2)
        <tr class="td-border">
            <td class="td-border">
                @if (isset($recepcion_form->checklist[$c]))
                    {{$recepcion_form->checklist[$c]->item->nombre}}
                @else
                    &nbsp;
                @endif
            </td>
            @if (isset($recepcion_form->checklist[$c]))
                <td class="td-border">
                    @if ($recepcion_form->checklist[$c]->ambito_valor == "B")
                        <b stype="font-size:30px;">X</b>
                    @else
                        &nbsp;
                    @endif
                </td>
                <td class="td-border">
                    @if ($recepcion_form->checklist[$c]->ambito_valor == "M")
                        <b stype="font-size:30px;">X</b>
                    @else
                        &nbsp;
                    @endif
                </td>
                <td class="td-border">
                    @if ($recepcion_form->checklist[$c]->ambito_valor == "N/A")
                        <b stype="font-size:30px;">X</b>
                    @else
                        &nbsp;
                    @endif
                </td>
            @else
                <td colspan="3">&nbsp;</td>
            @endif

            <td class="td-border">
                @if (isset($recepcion_form->checklist[$c+1]))
                    {{$recepcion_form->checklist[$c+1]->item->nombre}}
                @else
                    &nbsp;
                @endif
            </td>
            @if (isset($recepcion_form->checklist[$c+1]))
                <td class="td-border">
                    @if ($recepcion_form->checklist[$c+1]->ambito_valor == "B")
                        <b stype="font-size:30px;">X</b>
                    @else
                        &nbsp;
                    @endif
                </td>
                <td class="td-border">
                    @if ($recepcion_form->checklist[$c+1]->ambito_valor == "M")
                        <b stype="font-size:30px;">X</b>
                    @else
                        &nbsp;
                    @endif
                </td>
                <td class="td-border">
                    @if ($recepcion_form->checklist[$c+1]->ambito_valor == "N/A")
                        <b stype="font-size:30px;">X</b>
                    @else
                        &nbsp;
                    @endif
                </td>
            @else
                <td colspan="3">&nbsp;</td>
            @endif        </tr>
        @endfor
    </table>

    <br>

    <table style="border:1px" class="td-border">
        <tr>
            <th class="td-border"><span style="font-size: 15px;">COMENTARIOS DEL CLIENTE</span></th>
        </tr>
        @if (!count($recepcion_form->comentario_cliente))
        <tr>
            <td colspan="2"  class="td-border">SIN OBSERVACIONES</td>
        </tr>
        @endif
        @foreach($recepcion_form->comentario_cliente as $c)
            @if ($c->rol == "cliente")
            <tr >
                <td class="td-border">{{$c->observacion}}</td>
            </tr>
            @endif
        @endforeach
    </table>

    <br>

    <table style="border:1px" class="td-border">
        <tr>
            <th class="td-border" ><span style="font-size: 15px;">COMENTARIOS DEL MEC&Aacute;NICO</span></th>
        </tr>
        @if (!count($recepcion_form->comentario_mecanico))
        <tr>
            <td colspan="2" class="td-border">SIN OBSERVACIONES</td>
        </tr>
        @endif
        @foreach($recepcion_form->comentario_mecanico as $c)
            @if ($c->rol == "mecanico")
            <tr >
                <td class="td-border">{{$c->observacion}}</td>
            </tr>
            @endif
        @endforeach
    </table>

    <br>

    <table style="border:1px" class="td-border">
        <tr>
            <th colspan="2" class="td-border"><span style="font-size: 15px;"">SERVICIOS SOLICITADOS</span></th>
        </tr>
        <tr>
            <td class="td-border" width="10%">#ID</td>
            <td class="td-border">SERVICIO</td>
        </tr>
        @if (!count($recepcion_form->servicios)) 
        <tr>
                <td colspan="2" class="td-border">NO CUENTA CON SELECCI&Oacute;N DE SERVICIOS.</td>
        </tr>
        @endif
        @foreach($recepcion_form->servicios as $s)
            <tr>
                <td class="td-border">{{$s->servicio_id}}</td>
                <td class="td-border">{{$s->servicio->nombre}}</td>
            </tr>
        @endforeach
    </table>
    <script>
        window.print();
    </script>
</body>

</html>