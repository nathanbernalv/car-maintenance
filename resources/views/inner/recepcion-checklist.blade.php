<div class="row">
    <div class="col-lg-6">
        @if (!$form['checklist'][array_key_first($form['checklist'])])
        <h1><span class="badge badge-danger">Esta recepcion no cuenta con checklist asociado</spab></h1>
        @endif
        <button @if ($form['recepcion']->recepcion_estado_id == 11) disabled @endif type="button" class="btn btn-danger" onclick="if (confirm('Está seguro de finalizar la revisión?')) { setRevision('{{$form['recepcion']->recepcion_id}}', 'end'); console.log('Revisión finalizada'); }" id="btnRevisionFin">Revisi&oacute;n finalizada</button>
        <button type="button" class="btn btn-primary" onclick="showObservacionesRevisionModal('{{ $form['recepcion']->recepcion_id }}');">Nueva observaci&oacute;n revisi&oacute;n</button>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <table class="table table-bordered table-hover table-striped" style="" id="tbl_observaciones" width="100%">
            <tr>
                <th colspan="3">REVISI&Oacute;N MEC&Aacute;NICA</th>
            </tr>
            <tbody id="recepcion-revision-comentarios">
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    @foreach($form['categoria'] as $c)
    <div class="col-lg-6">
        <table class="table table-bordered" width="100%">
            <tr>
                <td><b>{{$c->nombre}}</b></td>
                @foreach($c->ambito as $a)
                    <td>{{$a->valor}}</td>
                @endforeach
            </tr>
            @foreach($c->item as $i)
            <tr>
                    <td>{{$i->recepcion_checklist_item_id}} {{$i->nombre}}</td>
                    <td width="1%">@if (isset($form['checklist'][$i->recepcion_checklist_item_id]["valor"]) && $form['checklist'][$i->recepcion_checklist_item_id]["valor"] == 'B') <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M268-240 42-466l57-56 170 170 56 56-57 56Zm226 0L268-466l56-57 170 170 368-368 56 57-424 424Zm0-226-57-56 198-198 57 56-198 198Z"/></svg> @endif</td>
                    <td width="1%">@if (isset($form['checklist'][$i->recepcion_checklist_item_id]["valor"]) && $form['checklist'][$i->recepcion_checklist_item_id]["valor"] == 'M') <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M873-88 609-352 495-238 269-464l56-58 170 170 56-56-414-414 56-58 736 736-56 56ZM269-238 43-464l56-56 170 170 56 56-56 56Zm452-226-56-56 196-196 58 54-198 198ZM607-578l-56-56 86-86 56 56-86 86Z"/></svg> @endif</td>
                    <td width="1%">@if (isset($form['checklist'][$i->recepcion_checklist_item_id]["valor"]) && $form['checklist'][$i->recepcion_checklist_item_id]["valor"] == 'N/A') <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M818-28 686-160H160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800v114L26-820l57-57L875-85l-57 57ZM160-240h446L206-640h-46v400Zm711 37-71-71v-366H434L274-800h526q33 0 56.5 23.5T880-720v480q0 10-2 19.5t-7 17.5ZM607-467l-58-58 57-57 58 58-57 57Zm-57 57L438-298 296-440l58-58 84 84 54-54 58 58Z"/></svg> @endif</td>
                    <td width="1%">
                        @if (isset($form['checklist'][$i->recepcion_checklist_item_id]["valor"]))

                        <button type="button" class="btn btn-sm
                        @if ( isset($form['checklist'][$i->recepcion_checklist_item_id]["observacion"]) && $form['checklist'][$i->recepcion_checklist_item_id]["observacion"]!='' )
                            btn-danger
                        @else
                            btn-info
                        @endif" onclick="
                        @if ( isset($form['checklist'][$i->recepcion_checklist_item_id]["checklist_id"]) )
                            showChecklistObervacion('{{$form['checklist'][$i->recepcion_checklist_item_id]["checklist_id"]}}');
                        @endif
                        " title="Observar" ><i class="fa fa-eye"></i></button>

                        @endif
                    </td>
            </tr>
            @endforeach
        </table>
    </div>
    @endforeach
</div>

