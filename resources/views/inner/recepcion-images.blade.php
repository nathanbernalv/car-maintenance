<div class="table-responsive">
    <table with="100%" class="table table-bordered">
        @foreach($form['imagen'] as $i)
        <tr>
            <td width="50%" style="vertical-align: top">
                <img src="{{asset('tmp/')}}/{{$i["archivo"]}}" width="100%">
            </td>
            <td valign="top" style="vertical-align: top">
                @if ($i["observacion"]) <h4><b>{{$i["observacion"]}}</b></h4> @else <i>SIN OBSERVACION</i> @endif
            </td>
        </tr>
        @endforeach
    </table>
</div>