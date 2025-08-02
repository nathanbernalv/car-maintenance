<!DOCTYPE html>
<html>
    <heade>
        <title>Presupuesto {{$presupuesto->presupuesto_id}}</title>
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
            <td rowspan="2">
                <img src="data:image/png;base64,{{$logo_base64}}" width="100px" />
            </td>
            <td style="align:rigth">N° COTIZACIÓN INFORME <b>#{{$presupuesto->recepcion_id}}-{{$presupuesto->secuencia}}</b></td>
        </tr>
        <tr>
            <td colspan="2">
                @if (isset($_POST['cotizacion']))
                    <h3>COTIZACIÓN DE TRABAJO EN TALLER SEGÚN OT</h3>
                @endif
                @if (isset($_POST['informe']))
                    <h3>INFORME DE TRABAJO EN TALLER SEGÚN OT</h3>
                @endif
            </td>
        </tr>
    </table>
    <br>
    <table class="td-border">
        <tr>
            <td width="30%">CLIENTE</td>
            <td class="td-border"><b>
                @if (isset($presupuesto->mandante->nombres))
                    {{$presupuesto->mandante->nombres}} {{$presupuesto->mandante->paterno}} {{$presupuesto->mandante->materno}}
                @else
                    {{$presupuesto->recepcion->mandante_nombre}}
                @endif
            </b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">FAENA</td>
            <td class="td-border"><b>
                @if (isset($presupuesto->faena->nombre))
                    {{$presupuesto->faena->nombre}}
                @else
                    <i>INDETERMINADA</i>
                @endif
            </b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">FECHA</td>
            <td class="td-border"><b>{{ date("d/m/Y H:i:s", strtotime($presupuesto->registro_fecha)) }}</b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">EQUIPO</td>
            <td class="td-border"><b>{{$presupuesto->recepcion->equipo}}</b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">MARCA</td>
            <td class="td-border"><b>{{$presupuesto->movil->fabricante->nombre}}</b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">MODELO</td>
            <td class="td-border"><b>{{$presupuesto->movil->modelo->modelo}}</b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">PPU / VIN / N° INTERNO</td>
            <td class="td-border"><b>{{strtoupper($presupuesto->movil->patente)}}</b></td>
        </tr>
        <tr>
            <td width="30%">CLIENTE</td>
            <td class="td-border"><b>
                @if (isset($presupuesto->mandante->nombres))
                    {{$presupuesto->mandante->nombres}}
                @else
                    {{$presupuesto->recepcion->mandante_nombre}}
                @endif
            </b></td>
        </tr>
    </table>
    <br>
    <table width="100%" class="td-border">
        <tr>
            <td width="30%">CONTACTO NOMBRE</td>
            <td class="td-border"><b>{{$presupuesto->responsable->nombres}} {{$presupuesto->responsable->paterno}} {{$presupuesto->responsable->materno}}</b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">EMAIL</td>
            <td class="td-border"><b>{{$presupuesto->responsable->contacto->email}}</b></td>
        </tr>
        <tr>
            <td class="td-border" width="30%">N° TELÉFONO</td>
            <td class="td-border"><b>{{$presupuesto->responsable->contacto->telefonos}}</b></td>
        </tr>
    </table>
    <br>
    <table width="100%" class="td-border">
        <tr>
            <td style="background: yellow" class="td-border" colspan="5" align="center"><b>DESCRIPCIÓN DE TRABAJO</b></td>
        </tr>
        <tr>
            <td colspan="5"><b>@if ($presupuesto->descripcion) <b>{{$presupuesto->descripcion}}</b> @else <i>SIN OBSERVACIONES</i> @endif&nbsp;</b></td>
        </tr>

        @if (isset($_POST["group"]) && $_POST["group"] == "no-group")

        <tr>
            <td class="td-border" colspan="2">&nbsp;</td>
            <td class="td-border" width="5%" align="center" style="background: yellow" ><b>INCLUYE<br>HH<br>MAXPRO</b></td>
            <td class="td-border" width="5%" align="center" style="background: yellow" ><b>INCLUYE<br>COMPONENDE</b></td>
            <td class="td-border" width="5%" align="center" style="background: yellow" ><b>QUIEN APORTA EL<br>REPUESTO/MATERIAL</b></td>
        </tr>
        @foreach($presupuesto->detail as $item)
        <tr>
            <td class="td-border" colspan="2"><b>{{$item->item->nombre}}</b></td>
            <td class="td-border" width="5%" align="center">@if ($item->hh_flag) SI @else NO @endif</td>
            <td class="td-border" width="5%" align="center">@if ($item->componente_flag) SI @else NO @endif</td>
            <td class="td-border" width="5%" align="center">MAXPRO</td>
        </tr>

        @endforeach

        @else

        <tr>
            <td class="td-border" colspan="2"><b>Servicios</b>;</td>
            <td class="td-border" width="5%" align="center" style="background: yellow" ><b>INCLUYE<br>HH<br>MAXPRO</b></td>
            <td class="td-border" width="5%" align="center" style="background: yellow" ><b>INCLUYE<br>COMPONENDE</b></td>
            <td class="td-border" width="5%" align="center" style="background: yellow" ><b>QUIEN APORTA EL<br>REPUESTO/MATERIAL</b></td>
        </tr>

        @foreach($presupuesto->detail as $item)
        @if ($item->item->item_tipo_id == 1)
        <tr>
            <td class="td-border" colspan="2"><b>{{$item->item->nombre}}</b></td>
            <td class="td-border" width="5%" align="center">@if ($item->hh_flag) SI @else NO @endif</td>
            <td class="td-border" width="5%" align="center">@if ($item->componente_flag) SI @else NO @endif</td>
            <td class="td-border" width="5%" align="center">MAXPRO</td>
        </tr>
        @endif
        @endforeach

        <tr>
            <td class="td-border" colspan="2"><b>Repuestos/Refacciones</td>
            <td class="td-border" width="5%" align="center" style="background: yellow" ><b>INCLUYE<br>HH<br>MAXPRO</b></td>
            <td class="td-border" width="5%" align="center" style="background: yellow" ><b>INCLUYE<br>COMPONENDE</b></td>
            <td class="td-border" width="5%" align="center" style="background: yellow" ><b>QUIEN APORTA EL<br>REPUESTO/MATERIAL</b></td>
        </tr>
        @foreach($presupuesto->detail as $item)
        @if ($item->item->item_tipo_id == 2)
        <tr>
            <td class="td-border" colspan="2"><b>{{$item->item->nombre}}</b></td>
            <td class="td-border" width="5%" align="center">@if ($item->hh_flag) SI @else NO @endif</td>
            <td class="td-border" width="5%" align="center">@if ($item->componente_flag) SI @else NO @endif</td>
            <td class="td-border" width="5%" align="center">MAXPRO</td>
        </tr>
        @endif
        @endforeach

        @endif
        <tr>
            <td width="25%" class="td-border" width="30%">FECHA EN INGRESO<br>TALLER</td>
            <td colspan="4" class="td-border"><b>{{ date("d/m/Y H:i:s", strtotime($presupuesto->registro_fecha)) }}</b></td>
        </tr>
        <tr>
            <td width="25%" class="td-border" width="30%">DÍAS EN TALLER</td>
            <td colspan="4" class="td-border"><b>{{ $presupuesto->dias_taller }}</b></td>
        </tr>
        <tr>
            <td width="25%" class="td-border" width="30%">FECHA DE ENTREGA</td>
            <td colspan="4" class="td-border"><b>{{ date("d/m/Y H:i:s", strtotime($presupuesto->registro_fecha)) }}</b></td>
        </tr>
        <tr>
            <td width="25%" class="td-border" width="30%">TÉCNICO A CARGO</td>
            <td colspan="4" class="td-border"><b>{{ date("d/m/Y H:i:s", strtotime($presupuesto->registro_fecha)) }}</b></td>
        </tr>
        <tr>
            <td width="25%" class="td-border" width="30%">RESPONSABLE TALLER</td>
            <td colspan="4" class="td-border"><b>{{ date("d/m/Y H:i:s", strtotime($presupuesto->registro_fecha)) }}</b></td>
        </tr>
        <tr>
            <td colspan="5" class="td-border"><u>OBSERVACIONES:</u></td>
        </tr>
        <tr>
            <td colspan="5" class="td-border">
                <b>
                @if ($presupuesto->observacion)
                {{$presupuesto->observacion}}
                @else
                <k>SIN OBSERVACIONES</k>
                @endif
                </b>
            </td>
        </tr>
    </table>

    @pageBreak

    <?php $hh = getHH($presupuesto->presupuesto_id); ?>

    @if (isset($_POST['informe']))

    <table width="80%" class="td-border">
        <tr>
            <td class="td-border" colspan="4"><b>REGITRO DE HH</b></td>
        </tr>
        @if ($hh)
        @foreach($hh as $pi=>$h)
        <tr>
            <td class="td-border" style="margin: 3px;" width="1%">#{{$pi}}</td>
            <td class="td-border" style="margin: 3px;" width="15%">{{$h['item']->item_tipo->nombre}}</td>
            <td class="td-border" style="margin: 3px;" width="50%">[{{$h['item']->item_id}}] {{$h['item']->nombre}}</td>
            <td class="td-border" style="margin: 3px;" width="25%">
                @if (!$h['termino_flag'])
                    <b>[EN CURSO]</b>
                @endif
                @if ($h['interval']['anios'] != '00')
                    {{$h['interval']['anios']}} a&ntilde;os
                @endif
                @if ($h['interval']['meses'] != '00')
                    {{$h['interval']['meses']}} meses
                @endif
                {{$h['interval']['horas']}}:{{$h['interval']['minutos']}}:{{$h['interval']['segundos']}} hrs.
            </td>
        </tr>
        @endforeach
        @else
        <tr>
            <td>No se encuentra HH registrado.</td>
        </tr>
        @endif
    </table>
    <br>

    @endif

    <table width="80%" class="td-border">
        <tr>
            <td class="td-border">REGISTRO FOTOGRÁFICO</td>
        </tr>
        <tr>
            <td style="margin: 3px;">
                <br><br><br><br>
                <div>
                @if (count($imagen))
                @foreach($imagen as $i)
                    <img src="data:image/png;base64,{{$i}}" width="33%" border="1px" />
                @endforeach
                @else
                SIN IM&Aacute;GENES
                @endif
                </div>
            </td>
        </tr>
    </table>
    <br>
    @if (isset($_POST['cotizacion']) || isset($_POST['informe']))
    <table width="80%" class="td-border">
        <tr>
            <td class="td-border" colspan="5" style="background: yellow">CUADRO DE VALOR</td>
        </tr>
        <tr>
            <td class="td-border" style="background:aqua" width="15%">ITEM</td>
            <td class="td-border" style="background:aqua">DESCRIPCIÓN</td>
            <td class="td-border" style="background:aqua" width="10%">CANTIDAD</td>
            <td class="td-border" style="background:aqua" width="15%">VALOR UNITARIO</td>
            <td class="td-border" style="background:aqua" width="15%">SUB TOTAL</td>
        </tr>
        <tr width="15%" style="background: yellow" >
            <td class="td-border" colspan="5">DESCRIPCIÓN DE LO REALIZADO</td>
        </tr>
        @foreach($presupuesto->detail as $k=>$item)
        <tr>
            <td class="td-border" ><b>{{$k+1}}</b></td>
            <td class="td-border"><b>{{$item->item->nombre}}</b></td>
            <td class="td-border" align="center"><b>{{$item->item_cantidad}}</b></td>
            <td class="td-border" align="right"><b>${{number_format($item->item_unidad_valor, 0, ',', '.')}}</b></td>
            <td class="td-border" align="right"><b>$ {{number_format($item->item_unidad_valor * $item->item_cantidad, 0, ',', '.')}}</b></td>
        </tr>
        @endforeach
        <tr>
            <td class="td-border" colspan="3" >&nbsp;</td>
            <td class="td-border" >SUB NETO</td>
            <td class="td-border" align="right"><b>${{number_format($totales["total_sub"], 0, ',', '.')}}</b></td>
        </tr>
        <tr>
            <td class="td-border" colspan="3" >&nbsp;</td>
            <td class="td-border" style="background: yellow;" >DESCUENTO <b>{{$presupuesto->descuento_porcentual}}%</b></td>
            <td class="td-border" align="right"><b>${{number_format($totales["descuento"], 0, ',', '.')}}</b></td>
        </tr>
        <tr>
            <td class="td-border" colspan="3" >&nbsp;</td>
            <td class="td-border" >NETO%</td>
            <td class="td-border" align="right"><b>${{number_format($totales["neto"], 0, ',', '.')}}</b></td>
        </tr>
        <tr>
            <td class="td-border" colspan="3" >&nbsp;</td>
            <td class="td-border" >IVA</td>
            <td class="td-border" align="right"><b>${{number_format($totales["iva"], 0, ',', '.')}}</b></td>
        </tr>
        <tr>
            <td class="td-border" colspan="3" >&nbsp;</td>
            <td class="td-border" >TOTAL</td>
            <td class="td-border" align="right"><b>${{number_format($totales["total"], 0, ',', '.')}}</b></td>
        </tr>

    </table>
    @endif
</body>
</html>