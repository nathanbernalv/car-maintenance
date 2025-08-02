<script>

  var car_checklist = new Array();

  $(document).ready(function() {
    $().ready(function() {
      $sidebar = $('.sidebar');

      $sidebar_img_container = $sidebar.find('.sidebar-background');

      $full_page = $('.full-page');

      $sidebar_responsive = $('body > .navbar-collapse');

      window_width = $(window).width();

      $('.fixed-plugin a').click(function(event) {
        // Alex if we click on switch, stop propagation of the event, so the dropdown will not be hide, otherwise we set the  section active
        if ($(this).hasClass('switch-trigger')) {
          if (event.stopPropagation) {
            event.stopPropagation();
          } else if (window.event) {
            window.event.cancelBubble = true;
          }
        }
      });

      $('.fixed-plugin .active-color span').click(function() {
        $full_page_background = $('.full-page-background');

        $(this).siblings().removeClass('active');
        $(this).addClass('active');

        var new_color = $(this).data('color');

        if ($sidebar.length != 0) {
          $sidebar.attr('data-color', new_color);
        }

        if ($full_page.length != 0) {
          $full_page.attr('filter-color', new_color);
        }

        if ($sidebar_responsive.length != 0) {
          $sidebar_responsive.attr('data-color', new_color);
        }
      });

      $('.fixed-plugin .background-color .badge').click(function() {
        $(this).siblings().removeClass('active');
        $(this).addClass('active');

        var new_color = $(this).data('background-color');

        if ($sidebar.length != 0) {
          $sidebar.attr('data-background-color', new_color);
        }
      });

      $('.fixed-plugin .img-holder').click(function() {
        $full_page_background = $('.full-page-background');

        $(this).parent('li').siblings().removeClass('active');
        $(this).parent('li').addClass('active');


        var new_image = $(this).find("img").attr('src');

        if ($sidebar_img_container.length != 0 && $('.switch-sidebar-image input:checked').length != 0) {
          $sidebar_img_container.fadeOut('fast', function() {
            $sidebar_img_container.css('background-image', 'url("' + new_image + '")');
            $sidebar_img_container.fadeIn('fast');
          });
        }

        if ($full_page_background.length != 0 && $('.switch-sidebar-image input:checked').length != 0) {
          var new_image_full_page = $('.fixed-plugin li.active .img-holder').find('img').data('src');

          $full_page_background.fadeOut('fast', function() {
            $full_page_background.css('background-image', 'url("' + new_image_full_page + '")');
            $full_page_background.fadeIn('fast');
          });
        }

        if ($('.switch-sidebar-image input:checked').length == 0) {
          var new_image = $('.fixed-plugin li.active .img-holder').find("img").attr('src');
          var new_image_full_page = $('.fixed-plugin li.active .img-holder').find('img').data('src');

          $sidebar_img_container.css('background-image', 'url("' + new_image + '")');
          $full_page_background.css('background-image', 'url("' + new_image_full_page + '")');
        }

        if ($sidebar_responsive.length != 0) {
          $sidebar_responsive.css('background-image', 'url("' + new_image + '")');
        }
      });

      $('.switch-sidebar-image input').change(function() {
        $full_page_background = $('.full-page-background');

        $input = $(this);

        if ($input.is(':checked')) {
          if ($sidebar_img_container.length != 0) {
            $sidebar_img_container.fadeIn('fast');
            $sidebar.attr('data-image', '#');
          }

          if ($full_page_background.length != 0) {
            $full_page_background.fadeIn('fast');
            $full_page.attr('data-image', '#');
          }

          background_image = true;
        } else {
          if ($sidebar_img_container.length != 0) {
            $sidebar.removeAttr('data-image');
            $sidebar_img_container.fadeOut('fast');
          }

          if ($full_page_background.length != 0) {
            $full_page.removeAttr('data-image', '#');
            $full_page_background.fadeOut('fast');
          }

          background_image = false;
        }
      });

      $('.switch-sidebar-mini input').change(function() {
        $body = $('body');

        $input = $(this);

        if (md.misc.sidebar_mini_active == true) {
          $('body').removeClass('sidebar-mini');
          md.misc.sidebar_mini_active = false;

          $('.sidebar .sidebar-wrapper, .main-panel').perfectScrollbar();

        } else {

          $('.sidebar .sidebar-wrapper, .main-panel').perfectScrollbar('destroy');

          setTimeout(function() {
            $('body').addClass('sidebar-mini');

            md.misc.sidebar_mini_active = true;
          }, 300);
        }

        // we simulate the window Resize so the charts will get updated in realtime.
        var simulateWindowResize = setInterval(function() {
          window.dispatchEvent(new Event('resize'));
        }, 180);

        // we stop the simulation of Window Resize after the animations are completed
        setTimeout(function() {
          clearInterval(simulateWindowResize);
        }, 1000);

      });
    });
  });

</script>

<script>
$(document).ready(function() {
  // Javascript method's body can be found in assets/js/demos.js
  md.initDashboardPageCharts();

});
</script>

<script>
function setFaena(formId) {

  if ($.trim($('#modalFaenaEditNombre').val()) == '' ||
    $.trim($('#modalFaenaEditMandanteId').val()) == '0' ||
    $.trim($('#modalFaenaEditComisionUnidadMedida').val()) == '' ||
    $.trim($('#modalFaenaEditComisionValor').val()) == '0' || $.trim($('#modalFaenaEditComisionValor').val()) == '' ||
    $('#modalFaenaEditComunaId').val() == '0') {

      $("#modalFaenaEditMsg").html('Los datos marcados (*) son obligatorios.');
      $("#modalFaenaEditMsg").fadeIn('slow').delay(3000).fadeOut('slow');
      return false;

  }

  console.log("Faena Id "+$("#modalFaenaEditFaenaId").val());
  console.log($('#'+formId).serializeArray());

  var faenaIn = $('#'+formId).serializeArray();
  
  var keys = Object.keys(faenaIn);
  console.log(keys);
  for(i=0; i<keys.length; i++) {
    console.log('Key '+keys[i]);
  }

  $.post(
    '{{ url('/faena-set') }}',
    {
      faena_id: parseInt($("#modalFaenaEditFaenaId").val()),
      faena : faenaIn,
      _token : $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        getFaenaList();
        $('#modalFaenaEdit').modal('hide');
      } else {
        $("#modalFaenaEditMsg").html('Se ha producido un problema al intentar guardar la nueva faena.');
        $("#modalFaenaEditMsg").fadeIn('slow').delay(3000).fadeOut('slow');
      }

    }
  );

}

function setMandante(formId) {

  if ($.trim($('#modalMandanteEditNombre').val()) == '' ||
    $.trim($('#modalMandanteEditRazonSocial').val()) == '' ||
    $.trim($('#modalMandanteEditDireccion').val()) == '' ||
    $('#modalMandanteEditComunaId').val() == '0') {

      $("#modalMandanteEditMsg").html('Los datos marcados (*) son obligatorios.');
      $("#modalMandanteEditMsg").fadeIn('slow').delay(3000).fadeOut('slow');
      return false;

  }

  $.post(
    '{{ url('/mandante-set') }}',
    {
      mandante : $('#'+formId).serializeArray(),
      _token : $('input[name="_token"]').val(),
    },
    function (data) {


      if (data.status == 'success') {
        getMandanteList();
        $('#modalMandanteEdit').modal('hide');
      } else {
        $("#modalMandanteEditMsg").html('Se ha producido un problema al intentar guardar el nuevo mandante.');
        $("#modalMandanteEditMsg").fadeIn('slow').delay(3000).fadeOut('slow');
      }
    }
  );

}

function showTemporeroEdit(temporeroId) {

  $.post(
    "{{url('/temporero-get')}}/"+temporeroId,
    {
      _token : $('input[name="_token"]').val(),
    },
    function (data) {

      if (data.status == 'success') {
        setTemporeroModalData(data.temporero);
        $('#modalTemporeroEditBtnEliminar').prop('disabled', false);
        $('#modalTemporeroEditBtnEliminar').css('display', 'block');
        $('#modalTemporeroEdit').modal(
          {
            backdrop: false,
            keyboard: false
          }
        );
      } else {
        showMessage('Se ha producido un problema al intentar recuperar los datos del temporero seleccionado.');
      }
    }
  );
}

function showTemporeroEdit2(temporeroId) {

  $("#modalAsistencia").modal('hide');

  $.post(
    "{{url('/temporero-get')}}/"+temporeroId,
    {
      _token : $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data.status);
      if (data.status == 'success') {
        setTemporeroModalData2(data.temporero);
        $('#modalTemporeroEdit2BtnEliminar').prop('disabled', false);
        $('#modalTemporeroEdit2BtnEliminar').css('display', 'block');
        $('#modalTemporeroEdit2').modal(
          {
            backdrop: false,
            keyboard: false
          }
        );
      } else {
        showMessage('Se ha producido un problema al intentar recuperar los datos del temporero seleccionado.');
      }
    }
  );
}

function showAsistencia(faenaId) {

  if (faenaId == "0") {
    showMessage("Para proceder con la asistencia se requiere la selección de una faena.");
    return;
  }

  console.log('Verificando turno para asistencia.');

  $.post(
    "{{url('/faena-turno-produccion')}}",
    {
      faena_id : faenaId,
      _token : $('input[name="_token"]').val(),
    },
    function (data) {

      var rec = JSON.parse(data);
      if (rec.status == "success") {
        $('#modalAsistencia').modal(
          {
            backdrop: false,
            keyboard: false
          }
        );
      } else {
        showMessage('La faena seleccionada no tiene turno activo.');
      }

    }
  );

}

function setTemporeroModalData(data) {

  $("#modalTemporeroEditTemporeroId").val(data.persona_id);
  $("#modalTemporeroEditId").val("#"+data.persona_id);
  $("#modalTemporeroEditNombres").val(data.nombres).change();
  $("#modalTemporeroEditPaterno").val(data.paterno).change();
  $("#modalTemporeroEditMaterno").val(data.materno).change();
  if (data.sexo_id) {
    $("#modalTemporeroEditSexoId option[value='"+data.sexo_id+"']").prop('selected', true);
  }
  $("#modalTemporeroEditDocumentoId").val(data.documento_id).change();
  if (data.nacionalidad_id) {
    $('#modalTemporeroEditNacionalidadId option[value="'+data.nacionalidad_id+'"]').prop('selected', true);
  }

}

function clearTemporeroModalData() {

  console.log('Form cleaning.');

  $("#modalTemporeroEditTemporeroId").val('');
  $("#modalTemporeroEditId").val('NUEVO');
  $("#modalTemporeroEditNombres").val('').change();
  $("#modalTemporeroEditPaterno").val('').change();
  $("#modalTemporeroEditMaterno").val('').change();
  $("#modalTemporeroEditSexoId").val(0).change();
  $("#modalTemporeroEditDocumentoId").val(null).change();
  $("#modalTemporeroEditNacionalidadId").val(0).change();

}

function clearTemporeroModalData2() {

  $("#modalTemporeroEditTemporeroId").val('');
  $("#modalTemporeroEditId").val('NUEVO');
  $("#modalTemporeroEditNombres").val('').change();
  $("#modalTemporeroEditPaterno").val('').change();
  $("#modalTemporeroEditMaterno").val('').change();
  $("#modalTemporeroEditSexoId").val(0).change();
  $("#modalTemporeroEditDocumentoId").val(null).change();
  $("#modalTemporeroEditNacionalidadId").val(0).change();

}

function setTemporero(formId) {

  if ($.trim($('#modalTemporeroEditNombres').val()) == '' ||
    $.trim($('#modalTemporeroEditPaterno').val()) == '') {

      $("#modalTemporeroEditMsg").html('Los datos marcados (*) son obligatorios.');
      $("#modalTemporeroEditMsg").fadeIn('slow').delay(3000).fadeOut('slow');
      return false;

  }

  console.log("turno "+$('#turno_id').val());

  $.post(
    '{{ url('/temporero-set') }}',
    {
      temporero : $('#'+formId).serializeArray(),
      faena_id : $('#faenaId').val(),
      turno_id : $('#turno_id').val(),
      _token : $('input[name="_token"]').val(),
    },
    function (data) {

      if (data.status == 'success') {
        getTemporeroList();
        $('#modalTemporeroEdit').modal('hide');
      } else {
        $("#modalTemporeroEditMsg").html('Se ha producido un problema al intentar guardar el nuevo temporero.');
        $("#modalTemporeroEditMsg").fadeIn('slow').delay(3000).fadeOut('slow');
      }
    }
  );

}

function setTemporero2(formId) {

  if ($.trim($('#modalTemporeroEdit2Nombres').val()) == '' ||
    $.trim($('#modalTemporeroEdit2Paterno').val()) == '') {

      $("#modalTemporeroEdit2Msg").html('Los datos marcados (*) son obligatorios.');
      $("#modalTemporeroEdit2Msg").fadeIn('slow').delay(3000).fadeOut('slow');
      return false;

  }

  $.post(
    '{{ url('/temporero-set') }}',
    {
      temporero : $('#'+formId).serializeArray(),
      faena_id : $('#faenaId').val(),
      turno_id : $('#turnoId').val(),
      _token : $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        getTemporeroList();
        $('#modalTemporeroEdit2').modal('hide');
      } else {
        $("#modalTemporeroEdit2Msg").html('Se ha producido un problema al intentar guardar el nuevo temporero.');
        $("#modalTemporeroEdit2Msg").fadeIn('slow').delay(3000).fadeOut('slow');
      }
    }
  );

}

function getSelectList(entity, id, objId, itemId) {

  $('#'+objId).prop('disabled', true);

  $.post(
    '{{url('/options-list')}}/'+entity,
    {
      id : id,
      _token : $('input[name="_token"]').val(),
    },
    function (data) {

      if (data.count > 0) {

        $('#'+objId).html(data.options);
        if (itemId != '') {
          $('#'+objId).val(itemId).change();
        }
        $('#'+objId).prop('disabled', false);

      } else {

        $('#'+objId).html('<option>SIN DATOS</option>');
        $('#'+objId).prop('disabled', true);

      }

    }
  );

}

function getMandanteList(objId) {

  $.get(
    '{{url('/mandante-list')}}',
    {
      _token : $('input[name="_token"]').val(),
    },
    function (data) {
      mandanteTable.ajax.reload();
    }
  );
}

function getFaenaList(objId) {

  $.get(
    '{{url('/faena-list')}}',
    {
      _token : $('input[name="_token"]').val(),
    },
    function (data) {
      faenaTable.ajax.reload();
    }
  );
}

function getTemporeroList(objId) {

  temporeroTable.ajax.reload();

}

function showMessage(msg) {

  $('#modalMessageMsg').html(msg);
  setTimeout("$('#modalMessage').modal('show');", 300);

}

function showProcessAlert(msg) {

  $('#modalProcessMsg').html('<i class="fa fa-cog fa-spin"></i>'+ msg);
  setTimeout("$('#modalProcess').modal('show');", 300);

}

function hideProcessAlert() {

  $('#modalProcessMsg').html('');
  $('#modalProcess').modal('hide');

}

var objHtml = '';

function showProcess(objId) {

  objHtml = $("#"+objId).html();
  $('#'+objId).prop('disabled', true);
  $('#'+objId).html(objHtml+' <i class="fa fa-cog fa-spin"></i>');

}

function hideProcess(objId) {
  console.log("OBJ HTML "+objHtml);
  $('#'+objId).html(objHtml);
  $('#'+objId).prop('disabled', false);

}

function showProcessDialog(msg) {

  $('#modalProcesoMsg').html(msg);
  $('#modalProceso').modal(
    {
      backdrop: false,
      keyboard: false
    }
  );

}

function hideProcessDialog() {

  $('#modalProceso').modal('hide');

}

function showConfirm(msg, operationIn, bodyHtml) {

  console.log(operationIn);

  if (bodyHtml!='') {
    $("#modalConfirmBody").html(bodyHtml);
  }
  $('#modalConfirmAceptar').bind(
    'click',
    function () {
      eval(operationIn);
      $('#modalConfirmAceptar').unbind();

    }
  );
  $('#modalConfirmMsg').html(msg);
  $('#modalConfirm').modal('show');

}

function hideConfirm() {

  $('#modalConfirmAceptar').unbind();
  $('#modalConfirmMsg').html(msg);
  $('#modalConfirm').modal('hide');

}

function showProduccionRegistro(id) {

  console.log(id);

}

function showTemporeroTurnoProduccion(faenaId) {

  if (faenaId == '0') {
    $('#btnTurnoIniciar').prop('disabled', true);
    $('#divTurnoIniciar').css('display', 'none')
    $('#btnTurnoFinalizar').prop('disabled', true);
    $('#divTurnoFinalizar').css('display', 'none')
    return;
  }

  $.post(
    "{{url('/faena-turno-produccion')}}",
    {
      faena_id : faenaId,
      _token : $('input[name="_token"]').val(),
    },
    function (data) {

      var rec=JSON.parse(data);

      if (rec.status == "success") {
        $('#turnoId').val(rec.faena_turno_id);
        $('#btnTurnoIniciar').prop('disabled', true);
        $('#divTurnoIniciar').css('display', 'none')
        $('#btnTurnoFinalizar').prop('disabled', false);
        $('#divTurnoFinalizar').css('display', 'block')

      } else {

        $('#btnTurnoIniciar').prop('disabled', false);
        $('#divTurnoIniciar').css('display', 'block')
        $('#btnTurnoFinalizar').prop('disabled', true);
        $('#divTurnoFinalizar').css('display', 'none');
        
      }

      temporeroTable.ajax.reload();

    }
  );
  
}

function showTemporeroTurnoProduccionForm(faenaId) {

  if (faenaId == '0') {
    $("#temporeros-produccion-table").html('');
  }

  var ids = faenaId.split('-');

  $.post(
    "{{url('/faena-turno-produccion-form')}}/"+ids[0]+"/"+ids[1],
    {
      _token : $('input[name="_token"]').val(),
    },
    function (data) {

      if (data.status == "success") {
        $("#temporeros-produccion-table").html(data.html);
        $.each(
          data.temporero,
          function (i, t) {
            $("#btn_produccion_desactivar_"+t).prop('disabled', false);
            $("#btn_produccion_desactivar_"+t).css('display', 'block');
          }
        );
        
      }

    }
  );

}

function showTurnoIniciar(faenaId) {

  if (faenaId == "0") {
    showMessage('Para proceder debe seleccionar una faena');
    return;
  }

  showConfirm('Iniciar turno para la faena seleccionada?', 'faenaTurnoIniciar()');

}

function faenaTurnoIniciar() {

  $.post(
    "{{url('/faena-turno-iniciar')}}",
    {
      faena_id : $('#faenaId').val(),
      _token : $('input[name="_token"]').val(),
    },
    function (data) {
      showTemporeroTurnoProduccion($('#faenaId').val());
    }
  );
}

function showTurnoFinalizar(faenaId) {

  if (faenaId == "0") {
    showMessage('Para proceder debe seleccionar una faena');
    return;
  }

  showConfirm('Finalizar turno para la faena seleccionada?', 'faenaTurnoFinalizar()');

}

function faenaTurnoFinalizar() {

  $.post(
    "{{url('/faena-turno-finalizar')}}",
    {
      turno_id : $('#turnoId').val(),
      faena_id : $('#faenaId').val(),
      _token : $('input[name="_token"]').val(),
    },
    function (data) {
      $("#turnoId").val(null);
      showTemporeroTurnoProduccion($('#faenaId').val());
    }
  );
}

function unsetTemporero() {

  $('#btnTurnoFinalizar').prop('disabled', true);

  $.post(
    "{{url('/temporero-unset')}}/"+$('#modalTemporeroEditTemporeroId').val(),
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      if (data.status == 'success') {
        temporeroTable.ajax.reload();
        $('#modalTemporeroEdit').modal('hide');
      } else {
        showMessage(data.msg);
      }
    }
  );

}

function unsetFaena(faenaId) {

  $('#modalFaenaEditBtnEliminar').prop('disabled', true);

  $.post(
    "{{url('/faena-unset')}}/"+$('#modalFaenaEditFaenaId').val(),
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      if (data.status == 'success') {
        faenaTable.ajax.reload();
        $('#modalFaenaEdit').modal('hide');
      } else {
        $("#modalFaenaEditMsg").html(data.msg);
        $("#modalFaenaEditMsg").fadeIn('slow').delay(3000).fadeOut('slow');
      }

      $('#modalFaenaEditBtnEliminar').prop('disabled', false);

    }
  );

}

function getTemporeroFiltro(txt) {

  if ($.trim(txt) == '') {
    $("#modalAsistenciaSugerencia").html("");
    return;
  }

  $.post(
    "{{url('/temporero-busqueda')}}",
    {
      txt: txt,
      turno_id: $("#turnoId").val(),
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      $("#modalAsistenciaSugerencia").html(data.html);
    }
  );

}

function getSupervisorFiltro(txt) {

  if ($.trim(txt) == '' && txt.length <= 2) {
    $("#modalFaenaSupervisorSugerencia").html("");
    return;
  }

  $.post(
    "{{url('/supervisor-busqueda')}}",
    {
      txt: txt,
      turno_id: $("#turnoId").val(),
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      $("#modalFaenaSupervisorSugerencia").html(data.html);
    }
  );

}

function addTemporeroFaena(personaId) {

  if ($('#faenaId').val() == '0') {
    $('#modalAsistenciaSugerenciaMsg').html('<span class="text text-danger">Para proceder se requiere la selección de una faena con turno activo.</span>');
    return;
  }

  $.post(
    '{{url("/temporero-turno-set")}}',
    {
      persona_id: personaId,
      faena_id: $("#faenaId").val(),
      turno_id: $("#turnoId").val(),
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      if (data.status == 'success') {
        
        $("#modalAsistenciaSugerencia").html("");
        $("#modalAsistenciaTxt").val("");
        
        $("#modalAsistencia").modal("hide");

        temporeroTable.ajax.reload();

      }

    }
  );


}

  function addFaenaSupervisor(personaId) {

  if ($('#faenaId').val() == '0') {
    $('#modalFaenaSupervisorMsg').html('<span class="text text-danger">Para proceder se requiere la selección de una faena con turno activo.</span>');
    return;
  }

  $.post(
    '{{url("/faena-supervisor-set")}}',
    {
      persona_id: personaId,
      faena_id: $("#faenaId").val(),
      turno_id: $("#turnoId").val(),
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      if (data.status == 'success') {
        
        $("#modalFaenaSupervisorSugerencia").html("");
        $("#modalFaenaSupervisorTxt").val("");

        getFaenaSupervisor($("#faenaId").val());

      }

    }
  );


}

/*function addTemporeroFaena(personaId) {

  if ($('#faenaId').val() == '0') {
    $('#modalFaenaAnotadorEditMsg').html('<span class="text text-danger">Para proceder se requiere la selección de una faena con turno activo.</span>');
    return;
  }

  $.post(
    '{{url("/temporero-turno-set")}}',
    {
      persona_id: personaId,
      faena_id: $("#faenaId").val(),
      turno_id: $("#turnoId").val(),
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      console.log(data);

      if (data.status == 'success') {
        
        $("#modalAsistenciaSugerencia").html("");
        $("#modalAsistenciaTxt").val("");
        
        $("#modalAsistencia").modal("hide");

        temporeroTable.ajax.reload();

      }

    }
  );


} */

function unsetFaenaTemporero(temporeroId) {

  if ($("#faenaId").val() == '0') {
    showMessage("Para proceder se requiere la selección de una faena.");
    return;
  }

  $.post(
    "{{url('/temporero-turno-unset')}}",
    {
      faena_id: $("#faenaId").val(),
      temporero_id: temporeroId,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      if (data.status == "success") {
        temporeroTable.ajax.reload();        
      }
 
    }
  );


}

function setProduccionDesactivar(temporeroId) {

  $("#btn_produccion_"+temporeroId).prop('disabled', true);

  $.post(
    "{{url('produccion-temporero-send')}}",
    {
      ids: $("#faenaId").val(),
      temporero_id: temporeroId,
      produccion_id: $("#produccion_"+temporeroId+"_id").val(),
      produccion_tarro: $("#produccion_tarro_"+temporeroId).val(),
      produccion_kilo: $("#produccion_kilo_"+temporeroId).val(),
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      if (data.status == "success") {

        $("#btn_produccion_activar_"+temporeroId).prop('disabled', false);
        $("#btn_produccion_activar_"+temporeroId).css('display', 'block');

        $("#btn_produccion_desactivar_"+temporeroId).prop('disabled', true);
        $("#btn_produccion_desactivar_"+temporeroId).css('display', 'none');

        $("#produccion_tarro_"+temporeroId).prop("disabled", true);
        $("#produccion_kilo_"+temporeroId).prop("disabled", true);

        $("#produccion_"+temporeroId+"_id").val(data.produccion_id);

        $("#btn_produccion_"+temporeroId).prop('disabled', false);

      }
    }
  );

}

function setProduccionActivar(temporeroId) {

  $("#btn_produccion_"+temporeroId).prop('disabled', true);

  $("#btn_produccion_"+temporeroId).removeClass('btn-warning');
  $("#btn_produccion_"+temporeroId).addClass('btn-success');
  $("#btn_produccion_"+temporeroId).html(`<i class="material-icons">check</i>`);

  $("#btn_produccion_activar_"+temporeroId).prop('disabled', true);
  $("#btn_produccion_activar_"+temporeroId).css('display', 'none');

  $("#btn_produccion_desactivar_"+temporeroId).prop('disabled', false);
  $("#btn_produccion_desactivar_"+temporeroId).css('display', 'block');

  $("#produccion_tarro_"+temporeroId).val("0");
  $("#produccion_kilo_"+temporeroId).val("0");
  $("#produccion_tarro_"+temporeroId).prop("disabled", false);
  $("#produccion_kilo_"+temporeroId).prop("disabled", false);

  $("#btn_produccion_"+temporeroId).prop('disabled', false);

  $("#produccion_tarro_"+temporeroId).focus();

}

function showFaenaEdit(faenaId) {

  $.post(
    "{{url('/faena-get')}}/"+faenaId,
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      if (data.status == "success") {
        modalFaenaEditDetalle(data.faena);
        $("#modalFaenaEdit").modal('show');
      }

    }
  );

}

function getFaenaSupervisor(faenaId, objId) {

  $.post(
    "{{url('/faena-supervisor-get')}}/"+faenaId,
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      if (data.status == "success") {
        $("#"+objId).html(data.html);
        return true;
      } else {
        return false;
      }

    }
  );

}

function showFaenaSupervisor(faenaId) {

  "use strict";

  $("#faenaId").val(faenaId);

  getFaenaSupervisor(faenaId, 'modalFaenaSupervisorBody');

  $("#modalFaenaSupervisor").modal(
    {
      backdrop: false,
      keyboard: false
    }
  );

}


function showFaenaNuevo(faenaId) {

    modalFaenaEditClear();
    $('#modalFaenaEdit').modal({'backdrop':false, 'keyboard':false});

  }

function modalFaenaEditDetalle(faena) {

  $("#modalFaenaEditFaenaId").val(faena.faena_id).change();
  $("#modalFaenaEditInicio").val(faena.inicio_fecha).change();
  $("#modalFaenaEditTermino").val(faena.termino_fecha).change();
  $("#modalFaenaEditMandanteId").val(faena.mandante_id).change();
  $("#modalFaenaEditNombre").val(faena.nombre).change();
  $("#modalFaenaEditDescripcion").val(faena.descripcion).change();
  $("#modalFaenaEditRegionId").val(faena.region_id).change();
  if (getSelectList('comuna', faena.region_id, 'modalFaenaEditComunaId')) {
    $("#modalFaenaEditComunaId").val(faena.comuna_id).change();
  }
  $("#modalFaenaEditAclaratoria").val(faena.aclaratoria).change();
  $("#modalFaenaEditAclaratoria").val(faena.aclaratoria).change();
  $("#modalFaemodalFaenaEditMsgnaEdit").val('').change();

  $("#modalFaenaEditComisionUnidadMedida").val(faena.recoleccion_unitaria_medida).change();
  $("#modalFaenaEditComisionValor").val(faena.recoleccion_valor_medida).change();
  $("#modalFaenaEditProduccionUnidadMedida").val(faena.produccion_unitaria_medida).change();
  $("#modalFaenaEditProduccionValor").val(faena.produccion_valor_medida).change();

  if (faena.faena_id) {
    $("#modalFaenaEditBtnEliminar").prop("disabled", false);
    $("#modalFaenaEditBtnEliminar").css("display", "block");
  }

}

function modalFaenaEditClear() {

  $("#modalFaenaEditFaenaId").val('NUEVO').change();
  $("#modalFaenaEditInicio").val('').change();
  $("#modalFaenaEditTermino").val('').change();
  $("#modalFaenaEditMandanteId").val('').change();
  $("#modalFaenaEditNombre").val('').change();
  $("#modalFaenaEditDescripcion").val('').change();
  $("#modalFaenaEditRegionId").val('0').change();
  $("#modalFaenaEditComunaId").val('0').change();
  $("#modalFaenaEditAclaratoria").val('').change();
  $("#modalFaemodalFaenaEditMsgnaEdit").val('').change();

  $("#modalFaenaEditComisionUnidadMedida").val('').change();
  $("#modalFaenaEditComisionValor").val('0').change();
  $("#modalFaenaEditProduccionUnidadMedida").val('').change();
  $("#modalFaenaEditProduccionValor").val('0').change();
  
  $("#modalFaenaEditBtnEliminar").prop("disabled", true);
  $("#modalFaenaEditBtnEliminar").css("display", "none");

}

function genAsistenciaUltima(faenaId) {

  if (faenaId == '0') {
    showMessage('Para proceder se requiere la elección de una faena');
  }

  $.post(
    "{{url('/faena-turno-produccion')}}",
    {
      faena_id : faenaId,
      _token : $('input[name="_token"]').val(),
    },
    function (data) {

      var rec = JSON.parse(data);
      if (rec.status == "success") {
        setFaenaAsistencia(faenaId);
      } else {
        showMessage(rec.msg);
      }

    }
  );

}
  
function setFaenaAsistencia(faenaId) {

  console.log('Replicando turno');  

  $.post(
    "{{url('/faena-assistencia-ultima')}}",
    {
      faena_id: faenaId,
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      console.log(data);
      if (data.status == 'success') {
        temporeroTable.ajax.reload();
      }

    }
  );

}

function showProduccionHistoria(temporeroId, faenaId) {

  console.log('Recuperando historial');
  $.post(
    "{{url('/produccion-temporero-historia')}}",
    {
      temporero_id: temporeroId,
      faena_id: faenaId,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == "success") {

        $("#modalProduccionHistoriaBody").html(data.html);
        $("#modalProduccionHistoria").modal(
          {
            backdrop: false,
            keyboard: false
          }
        );

      } else {
        showMessage("Se ha producido un problema al recuperar el historial de producción.");
      }

    }
  );
}

function unsetTurnoProduccion(turnoProduccionId) {

  console.log(turnoProduccionId);

  $.post(
    "{{url('/produccion-turno-unset')}}",
    {
      turno_produccion_id: turnoProduccionId,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      if (data.status) {
        showProduccionHistoria(data.temporero_id, $("#faenaId").val());
      }
    }
  );

}

function unsetFaenaSupervisor(supervisorId) {

  $.post(
    "{{url('/faena-supervisor-unset')}}/"+supervisorId,
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        getFaenaSupervisor($("#faenaId").val(), 'modalFaenaSupervisorBody');
      } else {
        $("#modalFaenaSupervisorMsg").html(data.msg);
      }
    }
  );

}

function setUsuario(formId, usuarioId) {

  var faenaSel = [];
  $("#modalUsuario"+(usuarioId?'Edit':'')+"FaenaId :selected").map(
    function(i, el) {
      console.log($(el).val());
      faenaSel.push($(el).val());
    }
  ).get();

  if ($.trim($("#modalUsuario"+(usuarioId?'Edit':'')+"Alias").val())=='' ||
    $.trim($("#modalUsuario"+(usuarioId?'Edit':'')+"Nombres").val())=='' ||
    $.trim($("#modalUsuario"+(usuarioId?'Edit':'')+"Paterno").val())=='' ||
    $("#modalUsuario"+(usuarioId?'Edit':'')+"PerfilId").val()=='0' ||
    faenaSel.length == 0) {
      $("#modalUsuario"+(usuarioId?'Edit':'')+"Msg").html("Los datos marcados con asterisco (*) son obligatorios.");
      $("#modalUsuario"+(usuarioId?'Edit':'')+"Msg").fadeIn("slow").delay(3000).fadeOut("slow");
      return;
    }

  console.log(faenaSel);  

  $.post(
    '{{ url('/usuario-set') }}',
    {
      usuario: $('#'+formId).serializeArray(),
      faena_ids: faenaSel,
      usuario_id: usuarioId,
      _token : $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        $('#modalUsuario'+(usuarioId?'Edit':'')).modal('hide');
        usuarioTable.ajax.reload();
      } else {
        $("#modalUsuario"+(usuarioId?'Edit':'')+"Msg").html(data.msg);
        $("#modalUsuario"+(usuarioId?'Edit':'')+"Msg").fadeIn('slow').delay(3000).fadeOut('slow');
      }
    }
  );

}

function showUsuarioEdit(usuarioId) {

  $.post(
    "{{url('/usuario-get')}}/"+usuarioId,
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {
        showModalUsuario(data.usuario);
        $("#modalUsuarioEdit").modal(
          {
            backdrop: false,
            keyboard: false
          }
        );
      }
    }
  );
}

function showModalUsuario(usuario) {

  $("#modalUsuarioEditUsuarioId").val(usuario.usuario_id).change();
  $("#modalUsuarioEditId").val(usuario.usuario_id).change();
  $("#modalUsuarioEditNombres").val(usuario.persona.nombres).change();
  $("#modalUsuarioEditPaterno").val(usuario.persona.paterno).change();
  $("#modalUsuarioEditMaterno").val(usuario.persona.materno).change();
  $("#modalUsuarioEditSexoId").val(usuario.persona.sexo_id).change();
  $("#modalUsuarioEditDocumentoId").val(usuario.persona.documento_id).change();
  $("#modalUsuarioEditNacionalidadId").val(usuario.persona.nacionalidad_id).change();

  if (usuario.supervisor.length>0) {
    $.each(
      usuario.supervisor,
      function (key, item) {
        $("#modalUsuarioEditFaenaId option[value='"+item.faena_id+"']").attr("selected", true).change();
      }
    )
  }

  $("#modalUsuarioEditFaenaId").change();

}

function showFaenaGastos(faenaId) {

  $.post(
    "{{url('/faena-gasto-get')}}/"+faenaId,
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        console.log("data "+data.html);
        $("#modalFaenaGastoList").html(data.html);
        $("#modalFaenaGasto").modal(
          {
            backdrop: false,
            keyboard: false
          }
        );

      } else {
        
      }
    }
  );

}

function showFabricanteModeloNuevo(fabricanteId) {

  console.log($('#fabricante').val());
  if ($('#fabricante').val()=='0') {
    showMessage('Para proceder con el nuevo modelo se requiere la selección de un fabricante.');
    return;
  }

  console.log('Agregando modelos');
  $("#modalFabricanteModeloNuevo").modal(
  );

}

function setFabricanteModelo(modelo) {

  $.post("{{url('/fabricante-modelo-set') }}",
    {
      fabricante: $('#fabricante').val(),
      modelo: $('#modalFabricanteModeloNuevoNombre').val(),
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      if (data.status == 'success') {
        $('#modalFabricanteModeloNuevo').modal('hide');
        getSelectList('modelo', $('#fabricante').val(), 'modelo', data.modelo_id);
      } else {
        $('#modalFabricanteModeloNuevoMsg').html(data.msg);
      }
    }
  );

}

function setRecepcion(formId) {

  showProcess('btn-recepcion-registrar');

  $.post("{{url('/recepcion-set')}}",
    {
      form: $("#"+formId).serializeArray(),
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      console.log(data);
      hideProcess('btn-recepcion-registrar');

      if (data.status == 'success') {

        if (data.redirect) {
          location.href = "{{ url('recepcion-detail') }}/"+data.redirect;
        }

        console.log("Recepcion Id "+data.recepcion_id);

        $('#form-print').prop('action', '{{ url("recepcion-print") }}/'+data.recepcion_id);
        $('#form-print').append("<input type='hidden' name='_token' value='"+$('input[name=_token]').val()+"'>");
        
        $('#form-print').submit();

        recepcionClear();

      } if (data.status == 'closed') {

        window.location.href="./";

      } else {
        
        showMessage(data.msg);

      }
    }
  );
}

function recepcionClear() {

  $("#patente").val('').change();
  $("#fabricante").val('0').change();
  $("#modelo").val('0').change();
  $("#modelo").prop('disabled', true);
  $("#kilometraje").val('0').change();
  $("#telefono").val('').change();

  $("#rut").val('').change();
  $("#nombre").val('').change();
  $("#paterno").val('').change();
  $("#materno").val('').change();

  $("#run").val('').change();
  $("#razonSocial").val('').change();

  $("#observacion-cliente").val('').change();
  $("#observacion-mecanico").val('').change();

  $("#checklist-img").html('');

  getObservacion('cliente', 'observacion-cliente-list');
  getObservacion('mecanico', 'observacion-mecanico-list');
  
}

function recepcionClear2() {

  //$("#patente").val('').change();
  $("#fabricante").val('0').change();
  $("#modelo").val('0').change();
  $("#anio").val('0').change();
  $("#combustible").val('').change();
  $("#cilindrada").val('').change();
  $("#color").val('').change();
  $("#faema").val('').change();

  $("#combustible_nivel").val('').change();
  $("#aceite_nivel").val('').change();
  $("#refrigerante_nivel").val('').change();

  $("#rut").val('').change();
  $("#nombre").val('').change();
  $("#paterno").val('').change();
  $("#materno").val('').change();
  $("#direccion").val('').change();
  $("#telefono").val('').change();
  $("#email").val('').change();
  $("#region").val('').change();
  $("#comuna").val('').change();
  $("#aclaratoria").val('').change();

  $("#run").val('').change();
  $("#razonSocial").val('').change();
  $("#giro").val('').change();
  $("#juridicaDireccion").val('').change();
  $("#juridicaRegion").val('').change();
  $("#juridicaComuna").val('').change();
  $("#juridicaAclaratoria").val('').change();

  $("#observacion").val('').change();

}

function checkPatente(patente) {

  showProcessDialog('Buscando patente...');

  $.post(
    "{{url('/movil-patente-check')}}",
    {
      patente: patente,
      _token: $("input[name='_token']").val(), 
    },
    function (data) {
      console.log(data);
      if (data.status == 'founded') {
        recepcionShow(data.recepcionMovil, data.klm);
      } else {
        $("#movilId").val('');
        //recepcionClear();
      }
      $("#fabricante").focus('');
    }
  );

}

function recepcionShow(recepcionMovil, klm) {

  $("#movilId").val(recepcionMovil.movil_id);
  //$("#patente").val(recepcionMovil.patente).change();
  $("#fabricante").val(recepcionMovil.fabricante_id).change();
  getSelectList('modelo', recepcionMovil.fabricante_id, 'modelo', recepcionMovil.fabricante_modelo_id);
  $("#anio").val(recepcionMovil.anio).change();
  $("#combustible").val(recepcionMovil.combustible_tipo_id).change();
  $("#cilindrada").val(recepcionMovil.cilindrada).change();
  $("#color").val(recepcionMovil.recepcion.color).change();
  console.log("Combustible nivel "+recepcionMovil.recepcion.combustible_nivel);
  $("input:radio[name='combustible_nivel']").filter('[value="'+recepcionMovil.recepcion.combustible_nivel+'"]').attr('checked', true);
  $("input:radio[name='aceite_nivel']").filter('[value="'+recepcionMovil.recepcion.aceite_nivel+'"]').attr('checked', true);
  $("input:radio[name='refrigerante_nivel']").filter('[value="'+recepcionMovil.recepcion.refrigerante_nivel+'"]').attr('checked', true);
  $("#kilometraje").val(klm).change();

}

function checkRutPersona(documentoId, personaJuridicaFlag) {

  $.post(
    "{{url('/persona-rut-check')}}",
    {
      documentoId: documentoId,
      personaJuridicaFlag: personaJuridicaFlag,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'founded') {
        recepcionPersonShow(data.persona);
      }
    }
  )

}

function checkRutMandante(documentoId, personaJuridicaFlag) {

  $.post(
    "{{url('/persona-rut-check')}}",
    {
      documentoId: documentoId,
      personaJuridicaFlag: personaJuridicaFlag,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'founded') {
        recepcionMandanteShow(data.persona);
      }
    }
  )

}

function recepcionPersonShow(persona) {

  console.log(persona);

  $("#nombre").val(persona.nombres);
  $("#paterno").val(persona.paterno);
  $("#materno").val(persona.materno);
  $("#domicilio").val(persona.contacto.domicilio);
  $("#telefono").val(persona.contacto.telefonos);
  $("#email").val(persona.contacto.email);
  $("#region").val(persona.contacto.region_id);
  getSelectList('comuna', persona.contacto.region_id, 'comuna', persona.contacto.comuna_id);
  //$("#comuna").val(persona.contacto.comuna_id);
  $("#aclaratoria").val(persona.contacto.aclaratoria);

}

function recepcionMandanteShow(persona) {

  console.log(persona);

  $("#razonSocial").val(persona.nombres);

}

function setResponsableDatos() {

  $('#run').val($('#rut').val());
  $('#razonSocial').val($.trim($('#nombre').val())+" "+$.trim($('#paterno').val()));
  $('#juridicaDireccion').val($.trim($('#direccion').val()));
  $('#juridicaRegion').val($('#region').val()).change();
  getSelectList('comuna', $('#juridicaRegion').val(), 'juridicaComuna', $('#comuna').val());
  $('#juridicaAclaratoria').val($('#aclaratoria').val()).change();
  return false;

}

function genPresupuesto(recepcionId, presupuestoId, borradorFlag, formId) {

  $.post(
    '{{url("/presupuesto-nuevo-gen")}}/'+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(formId);
      console.log(data);

      if (data.status == 'success') {
        console.log(data.presupuesto_id);
        $('#'+formId).prop('action', '{{ url("presupuesto-edit") }}/'+data.presupuesto_id);
        $('#'+formId).submit();
        //setTimeout("showPresupuestoNuevo('"+recepcionId+"', '"+presupuestoId+"', '"+borradorFlag+"');", 500);
      } else {
        //setTimeout("showMessage('"+data.msg+"');", 500);
      }
    }
  );

}

function showPresupuestoNuevo(recepcionId, presupuestoId, borradorFlag) {

  getPresupuestoItem(presupuestoId, (presupuestoId!=''?0:1), 'modalPresupestoServicio', null);
  getFileImg('presupuesto', 'modalPresupuestoImagelist');
  $('#modalPresupuesto').modal(
    {
      backdrop: false,
      keyboard: false
    }
  );

}

function getPresupuestoFiltro(txt, objId) {

  console.log("Length "+txt.length);
  if (txt.length < 3) {
    getPresupuestoItem(null, 0, 'modalPresupestoServicio');
    return false;
  }

  $.post(
    "{{url('/servicio-producto-filtro')}}",
    {
      filtro: txt,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        $('#'+objId).html(data.html);
      } else {
        $('#'+objId).html('<tr>'+data.msg+'</tr>');
      }
    }
  )

}

function getPresupuestoBuscar(txt, objId, presupuestoFlag) {

  console.log("Length "+txt.length);
  if (txt.length < 3) {
    $('#'+objId).html('');
    return false;
  }

  $.post(
    "{{url('/servicio-producto-busqueda')}}",
    {
      txt: txt,
      presupuestoFlag: presupuestoFlag,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        $('#'+objId).html(data.html);
      } else {
        $('#'+objId).html('<tr>'+data.msg+'</tr>');
      }
    }
  )

}

function getPresupuestoBuscar2(txt, objId) {

  console.log("Length "+txt.length);
  if (txt.length < 3) {
    $('#'+objId).html('');
    return false;
  }

  $.post(
    "{{url('/presupuesto-servicio-producto-busqueda')}}",
    {
      txt: txt,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        $('#'+objId).html(data.html);
      } else {
        $('#'+objId).html('<tr>'+data.msg+'</tr>');
      }
    }
  )

}

function addPresupuestoItem(itemId, qty) {

  if ($.trim(qty) == '' || $.trim(qty) == '0') {
    $('#presupuesto_cantidad_'+itemId).focus();
    return false;
  }

  $.post(
    "{{url('/presupuesto-item-add')}}/"+itemId+"/"+qty,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == 'success') {

        getPresupuestoItem(null, 1, 'modalPresupestoServicio');

      }

    }
  );

}


function setPresupuestoItemFlag(presupuestoItemId, flag, check) {

  $('#componente_'+presupuestoItemId).prop('disabled', true);

  $.post(
    "{{url('/presupuesto-item-flag-set')}}",
    {
      presupuesto_item_id: presupuestoItemId,
      flag: flag,
      check: check,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == 'success') {

        getPresupuestoItem(data.presupuesto_id, 1, 'tblPresupestoServicio');

      }

    }
  );

}


function addPresupuestoItem2(presupuestoId, itemId, qty) {

  if ($.trim(qty) == '' || qty == 0 ) {
    $('#presupuesto_cantidad_'+itemId).focus();
    return false;
  }

  $.post(
    "{{url('/presupuesto-item-set')}}",
    {
      presupuesto_id: presupuestoId,
      item_id: itemId,
      cantidad: qty,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == 'closed') {
        location.replace('{{url('/')}}');
      } else if (data.status == 'success') {
        getPresupuestoItem(data.presupuesto_id, 1, 'tblPresupestoServicio');
        location.reload();
      }

    }
  );

}

function unsetPresupuestoItem(itemId, index) {

  console.log("ItemId "+itemId+" / "+index);

  $.post(
    "{{url('/presupuesto-item-unset')}}/"+itemId+"/"+index,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == 'success') {

        getPresupuestoItem(null, 1, 'modalPresupestoServicio');

      }

    }
  );

}

function unsetPresupuestoItem2(presupuestoId, presupuestoItemId) {

  console.log('Presupuesto id '+presupuestoId+" / "+presupuestoItemId);

  $.post(
    "{{url('/presupuesto-item-unset')}}/"+presupuestoItemId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == 'success') {

        getPresupuestoItem(presupuestoId, null, 'tblPresupestoServicio', '');

      }

    }
  );

}

function onPresupuestoItem2(presupuestoId, presupuestoItemId) {

  console.log('Presupuesto id '+presupuestoId+" / "+presupuestoItemId);

  $.post(
    "{{url('/presupuesto-item-on')}}/"+presupuestoItemId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == 'success') {

        getPresupuestoItem(presupuestoId, null, 'tblPresupestoServicio', '');

      }

    }
  );

}

function setPresupuesto(recepcionId, formId) {

  $.post(
    "{{url('/presupuesto-set')}}",
    {
      recepcionId: recepcionId,
      presupuesto: $("#"+formId).serializeArray(),
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == 'success') {

        $('#modalPresupuesto').modal('hide');
        getPresupuestoList(recepcionId, 'presupuesto-list');
        
      } else if (data.statis == 'closed') {

        location.reload();

      } else {

        $('#modalPresupuestoMsg').html('<h5>'+data.msg+'</h5>');
        $('#modalPresupuestoMsg').fadeIn('slow').delay(3000).fadeOut('slow');

      }

    }
  );

}

function getPresupuestoList(recepcionId, objId) {

  $.post(
    "{{url('/presupuesto-list')}}/"+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      if (data.status == 'success') {
        $("#"+objId).html(data.html);
      }
    }
  );
}

function getPresupuestoItem(presupuestoId, borradorFlag, objId, txt) {

  console.log("Presupuesto "+presupuestoId);

  if (txt !=null && txt.length < 3) {
    txt = '';
  }

  console.log('Borrador '+borradorFlag);
  console.log('Obj '+objId);

  console.log("{{url('/presupuesto-item-list')}}/"+presupuestoId+(borradorFlag != null ? "/"+borradorFlag:""));

  $.post(
    "{{url('/presupuesto-item-list')}}/"+presupuestoId+(borradorFlag!=null ? "/"+borradorFlag:""),
    {
      txt: (txt == null?'':txt),
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        $("#"+objId).html(data.html);
      }

    }
  );

}

function checkItemDetalle(objId, servObjId, callObjId) {

  $.post(
    '{{url("/item-set")}}',
    {
      item: $("#"+objId).serializeArray(),
      servicio: $("#"+servObjId).serializeArray(),
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      
      console.log(data);

      if (data.status == 'success') {

        $("#modal-producto-nuevo").modal('hide');
        //showMessage('Producto/Servicio almacenado correctamente.');
        console.log(callObjId);
        if (callObjId != '') {
          
          setTimeout('$("#'+callObjId+'").modal("show"); getPresupuestoBuscar($("#item-txt").val(), "modalServicioItemList");', 500);
          
        } else {
          $('#form-item').prop('action', "{{url('/option/admin')}}");
          $('#form-item').submit();
        }

      } else if (data.status == 'closed') {
        location.reload();
      } else {

        showMessage(data.msg);

      }

    }
  )

}

function unsetItem(itemId) {

  $.post(
    "{{url('/item-unset')}}/"+itemId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        $("#form-item").prop('action', '{{url('/option/admin')}}');
        $("#form-item").submit();
      }
    }
  );

}

function showEntrega(recepcionId) {

  console.log("Modal recepcion id "+$('#recepcion_id').val());

  $("#modalEntrega").modal(
    {
      backdrop: false,
      keyboard: false
    }
  );

}

function showBitacora(recepcionId) {

  $.post(
    '{{url("/presupuesto-select")}}/'+recepcionId,
    {
      _token: $("input[name='_token']").val()
    },
    function (data) {
      console.log(data);
      $('#modalBitacoraPresupuesto').html(data.html);
      $("#modalBitacora").modal(
        {
          backdrop: false,
          keyboard: false
        }
      );

    }
  );


}

function setEntrega(recepcionId) {

  if ($.trim(recepcionId) == '') {
    $("#modalEntrega").modal('hide');
    showMessage('No es posible proceder con la entrega.');
    return;
  }

  $.post(
    "{{url('/recepcion-entrega')}}/"+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      $("#modalEntrega").modal('hide');
      var icon = '<svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M240-160q-50 0-85-35t-35-85H40v-440q0-33 23.5-56.5T120-800h560v160h120l120 160v200h-80q0 50-35 85t-85 35q-50 0-85-35t-35-85H360q0 50-35 85t-85 35Zm0-80q17 0 28.5-11.5T280-280q0-17-11.5-28.5T240-320q-17 0-28.5 11.5T200-280q0 17 11.5 28.5T240-240ZM120-360h32q17-18 39-29t49-11q27 0 49 11t39 29h272v-360H120v360Zm600 120q17 0 28.5-11.5T760-280q0-17-11.5-28.5T720-320q-17 0-28.5 11.5T680-280q0 17 11.5 28.5T720-240Zm-40-200h170l-90-120h-80v120ZM360-540Z"/></svg>';
      $('#btn-entrega').html(data.entrega == 0?icon+' Entregar':icon+' Anular entrega');
      if (data.entrega == 0) {
        $('#btn-entrega').removeClass('btn-warning');
        $('#btn-entrega').addClass('btn-success');
      } else {
        $('#btn-entrega').removeClass('btn-success');
        $('#btn-entrega').addClass('btn-warning');
      }

    }
  );

}

function uploadPresupuestoImagen(entity, id, formId) {

  var file_data = $('#modalPresupuestoImagenFile').prop('files')[0];
  var form_data = new FormData();
  form_data.append('file', file_data);
  form_data.append('_token', $('input[name="_token"]').val());

  $.ajax({
    url: "{{url('/upload-file')}}/"+entity+"/"+id,
    dataType: 'text',
    cache: false,
    contentType: false,
    processData: false,
    data: form_data,                         
    type: 'POST',
    success:
      function(res) {

        var data = JSON.parse(res);
        console.log(data.success);

        if (data.status == 'success') {

          console.log('Recuperando archivos '+entity);
          getFileImg('presupuesto', 'modalPresupuestoImagelist');

        } else {

          console.log('Error');

          $('#modalPresupuestoImagenMsg').css('display', 'none');
          $('#modalPresupuestoImagenMsg').html("<h3>"+data.msg+"</h3>");
          $('#modalPresupuestoImagenMsg').fadeIn('slow').delay(3000).fadeOut('slow');

        }
      }
  });

}

function uploadImagen(entity, id, objId, formId, tbl) {

  var file_data = $('#'+objId).prop('files')[0];
  var form_data = new FormData();
  form_data.append('file', file_data);
  form_data.append('_token', $('input[name="_token"]').val());

  $.ajax({
    url: "{{url('/upload-file')}}/"+entity+"/"+id,
    dataType: 'text',
    cache: false,
    contentType: false,
    processData: false,
    data: form_data,                         
    type: 'POST',
    success:
      function(res) {

        var data = JSON.parse(res);
        console.log(data.success);

        if (data.status == 'success') {

          console.log('Recuperando archivos '+entity);
          getFileImg(entity, tbl);

        } else {

          console.log('Error');
          showMessage(data.msg);
          
        }
      }
  });

}

function getFileImgPresupuesto(presupuestoId, objId) {

  $.post(
    '{{ url('/presupuesto-img-list') }}/'+presupuestoId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == 'success') {
        $('#'+objId).html(data.html);
      }

    }
  );

}

function removePresupuestoImg(presupuestoImagenId) {

  $.post(
    "{{url('/presupuesto-img-remove')}}/"+presupuestoImagenId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      getFileImgPresupuesto(data.presupuesto_id, 'presupuestoImagelist');

    }
  );

}

function getFileImg(entity, objId, recepcionId) {

  $('#'+objId).load(
    '{{url("/list-file")}}/'+entity,
    {
      recepcionId: recepcionId,
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      console.log("GetFileImg");
      console.log(data);
    }
  );

}

function checkRut(rut) {
    var valor = rut.value.replace('.','');
    valor = valor.replace('-','');
    cuerpo = valor.slice(0,-1);
    dv = valor.slice(-1).toUpperCase();
    rut.value = cuerpo + '-'+ dv
    if(cuerpo.length < 7) {
      return false;
    }
    suma = 0;
    multiplo = 2;
    for(i=1;i<=cuerpo.length;i++) {
        index = multiplo * valor.charAt(cuerpo.length - i);
        suma = suma + index;
        if(multiplo < 7) {
          multiplo = multiplo + 1;
        } else {
          multiplo = 2;
        }
    }
    dvEsperado = 11 - (suma % 11);
    dv = (dv == 'K')?10:dv;
    dv = (dv == 0)?11:dv;
    console.log(dv);
    if(dvEsperado != dv) {
      showMessage("RUT Inválido");
      $("#rut").focus();
      return false;
   }
    //rut.setCustomValidity('');
}

function addObservacion(entity, comment) {

  if ($.trim(comment) == '') {

    showMessage('La observación no puede estar vacía.');
    return;

  }

  console.log('@if (isset($recepcion->recepcion_id) == 1){{$recepcion->recepcion_id}}@endif');
  $.post(
    "{{url('/recepcion-comentario-set')}}/"+entity,
    {
      comentario: comment,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      $("#observacion-"+entity).val('');
      getObservacion(entity, "observacion-"+entity+"-list", '@if (isset($recepcion->recepcion_id) == 1){{$recepcion->recepcion_id}}@endif');
    }
  );
  
}

function removeObservacion(entity, commentId) {

  $.post(
    "{{url('/recepcion-comentario-unset')}}/"+entity,
    {
      id: commentId,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      getObservacion(entity, "observacion-"+entity+"-list");
    }
  );

}

function getObservacion(entity, objId, recepcionId) {

  $("#"+objId).html('<i class="fa fa-cog fa-spin"></i>');

  $.post(
    "{{url('/recepcion-comentario-list')}}/"+entity,
    {
      recepcionId: recepcionId,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {
        $("#"+objId).html(data.html);
      }
    }
  );
  
}

function go(section, itemId) {

  $.post("{{url('/section-go')}}/"+section+"/"+itemId, 
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      console.log(data);
      $("#form-item").prop('action', data.action);
      $("#form-item").sbumit();
    }
  );

}

function checklistShowSel(objId) {

  console.log(objId);
  console.log("Coords "+$('#'+objId).prop('coords'));
  console.log('Pintando');
  var c = $('#'+objId).data('xy');
  var coordenadas = c.split(',');
  console.log(coordenadas);
  if (car_checklist[objId] != 1 || true) {
    //Draw(coordenadas[0], coordenadas[1], car_checklist[objId] != 1);
    car_checklist[objId] = 1;
  } else {
    car_checklist[objId] = 0;
  }


}

function Draw(x, y, flag){
  var img = document.getElementById("car-layout");
  var cnvs = document.getElementById("myCanvas");
  
  cnvs.style.position = "absolute";
  cnvs.style.left = img.offsetLeft + "px";
  cnvs.style.top = img.offsetTop + "px";
  
  var ctx = cnvs.getContext("2d");
  ctx.beginPath();
  console.log('x '+x+' / y '+y);
  ctx.arc(x, y, 10, 0, 2 * Math.PI, false);
  ctx.lineWidth = 3;
  ctx.strokeStyle = flag ? 'red':'white';
  ctx.stroke();
}

function removeFile(entity, fileIndex, tbl) {

  if (!confirm('Está seguro de quitar el item seleccionado?')) {
    return false;
  }

  $.post(
    "{{ url('/remove-file') }}/"+entity+"/"+fileIndex,
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      console.log(data);
      getFileImg(entity, tbl);
      return false;
    }
  );

}

function setImagenComentario(entity, itemId) {

  console.log(entity+" "+itemId);

  $.post(
    "{{url('/set-imagen-comment')}}/"+entity+"/"+itemId,
    {
      comentario: $("#observacion_"+itemId).val(),
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      console.log(data);

      if (data.status == 'success') {

        $("#imagen_comentario_"+itemId).css('display', 'none');
        $("#observacion_div_"+itemId).html(data.comentario);
        $("#observacion_div_"+itemId).css('display', 'block');

      }
    }

  );

}

function editImagenComentario(itemId) {

  $("#observacion_div_"+itemId).css('display', 'none');
  $("#observacion_"+itemId).val($("#observacion_div_"+itemId).html());
  
  $("#imagen_comentario_"+itemId).css('display', 'block');
  $("#observacion_"+itemId).focus();

}

function undoImagenComentario(itemId) {

  $("#observacion_div_"+itemId).css('display', 'block');
  $("#imagen_comentario_"+itemId).css('display', 'none');

}

function getChecklistItems(tipo, objId, recepcionId) {

  console.log("Tipo "+tipo+" / Obj "+objId);

  $.post(
    '{{ url("/checklist-list-get") }}',
    {
      recepcionId: recepcionId,
      tipo: tipo,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == "success") {
        $("#"+objId).html(data.html);
      } else {
        showMessage(data.msg);
      }
      
      
    }
  );

}

function getChecklist(objId, recepcionId) {

  console.log(" / Obj "+objId+" "+recepcionId);

  $.post(
    '{{ url("/checklist-get") }}',
    {
      recepcionId: recepcionId,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log('Checklist '+data);
      if (data.status == "success") {
        $("#"+objId).html(data.html);
      } else {
        showMessage(data.msg);
      }
      
      
    }
  );

}

function goItemNuevo() {

  $('#form-item').prop('action', '{{url("/option/item-new")}}');
  $('#form-item').submit();

}

function unsetRecepcion(recepcionId) {

  if (!confirm('¿Está seguro de anular la recepción actual?')) {
    return false;
  }

  $.post(
    "{{url('/recepcion-unset')}}/"+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      showMessage(data.msg);
      $('#form-recepcion-work').prop(data.prop, data.value);
      $('#form-recepcion-work').submit();

    }
  );

}

function startServicio(recepcionId, recepcionServicioId) {

  console.log(recepcionId+" : "+recepcionServicioId);

  $.post(
    "{{url('/recepcion-servicio-check')}}",
    {
      recepcionId: recepcionId,
      recepcionServicioId: recepcionServicioId,
      _token : $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == 'success') {
        getRecepcionServicio(data.recepcion_id, 'recepcion-servicio-list');
      } else {
        showMessage(data.msg);
      }

    }
  );

}

function getRecepcionServicio(recepcionId, objId) {

  console.log(recepcionId+" "+objId);

  $.post(
    "{{url('/recepcion-servicio-interaccion')}}",
    {
      recepcionId: recepcionId,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);

      if (data.status == 'success') {

        $('#'+objId).html(data.html);

      }

    }
  );

}

function showServicioProductoAdd(recepcionServicioId) {

  console.log("Setting recepcion servicio "+recepcionServicioId);

  $.post(
    "{{ url('/recepcion-id') }}",
    {
      recepcionServicioId: recepcionServicioId,
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      console.log(data);

      if (data.status == 'success') {

        console.log("Recepcion servicio Id "+data.recepcion_servicio_id);
        getRecepcionItem(recepcionServicioId);

        $('#modalServicioItem').modal(
          {
            backdrop: false,
            keyboard: false
          }
        );

      } else {

        showMessage(data.msg);
        console.log(data.msg);

      }

    }
  );

}

function getRecepcionItem(recepcionServicioId, servicioId) {

  console.log(recepcionServicioId);

  $('#modalServicioItemSelect').html('<tr><td colspan="5"><i class="fa fa-cog fa-spin"></i></td></tr>');
  $.post(
    "{{url('/recepcion-item-list')}}",
    {
      recepcionServicioId: recepcionServicioId,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      $('#modalServicioItemSelect').html(data.html);
    }
  );

}

function uploadPresupuetoImagen(presupuestoId, objId) {

  var file_data = $('#'+objId).prop('files')[0];
  var form_data = new FormData();
  form_data.append('file', file_data);
  form_data.append('_token', $('input[name="_token"]').val());

  $.ajax({
    url: "{{url('/presupuesto-img-upload')}}/"+presupuestoId,
    dataType: 'text',
    cache: false,
    contentType: false,
    processData: false,
    data: form_data,                         
    type: 'POST',
    success:
      function(res) {

        var data = JSON.parse(res);
        console.log(data.success);

        if (data.status == 'success') {

          console.log('Presupuesto '+presupuestoId);
          getFileImgPresupuesto(presupuestoId, 'presupuestoImagelist');
          //getFileImg('presupuesto', 'modalPresupuestoImagelist');

        } else {

          console.log('Error');

        }
      }
  });

}

function setPresupuestoSancion(presupuestoId, sancionFlag, objId) {
  console.log('Aprobando '+presupuestoId);
  $.post(
    "{{url('/presupuesto-set-sancion')}}/"+presupuestoId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {
        getPresupuestoList(data.recepcion_id, objId);
      } else {
        showMessage(data.msg);
      }
    }
  );
}

function setPresupuestoAttr(presupuestoId, attr, value) {

  $.post(
    "{{url('/presupuesto-edit-att-set')}}/"+presupuestoId,
    {
      attr: attr,
      value: value,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status != "success") {
        showMessage(data.msg);
      }

    }
  );

}

function nextRecepcion(recepcionId) {

  $.post(
    '{{url('/recepcion-next')}}/'+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      location.replace(data.url);
    }
  );

}

function prevRecepcion(recepcionId) {

  $.post(
    '{{url('/recepcion-prev')}}/'+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      location.replace(data.url);
    }
  );

}

function showServicioBuscar(recepcionId) {

  $.post(
    '{{url("/recepcion-set-id")}}/'+recepcionId,
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      console.log(data);
      $('#servicio-txt').val();
      $('#modalServicio').modal(
        {
          backdrop: false,
          keyboard: false
        }
      );
      $('#producto-servicio-txt').focus();

    }
  );

}

function buscarServicio(txt, objId) {

  if (txt.length < 2) {
    $("#"+objId).html('');
    return;
  } 

  $.post(
    "{{url('/servicio-buscar')}}",
    {
      txt: txt,
      _token: $('input[name="_token"]').val()
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {
        $("#"+objId).html(data.html);
      }
    }
  );

}

function buscarProducto(txt, objId) {

  if (txt.length < 3) {
    $("#"+objId).html('');
    return;
  } 

  $.post(
    "{{url('/item-buscar')}}",
    {
      txt: txt,
      _token: $('input[name="_token"]').val()
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {
        $("#"+objId).html(data.html);
      }
    }
  );

}

function addRecepcionServicio(recepcionId, servicioId) {

  $.post(
    "{{url('/recepcion-servicio-add')}}",
    {
      recepcionId: recepcionId,
      servicioId: servicioId,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        getRecepcionServicio(recepcionId, 'recepcion-servicio-list');
      }
    }
  );

}

function addRecepcionItem() {

  $.post(
    "{{url('/recepcion-additem')}}"
  );

}

function addServicioItem(itemId, recepcionId, recepcionServicioId) {

  console.log("Recepcion "+recepcionId);

  $.post(
    '{{url("/recepcion-item-add")}}',
    {
      itemId: itemId,
      recepcionId: recepcionId,
      recepcionServicioId: recepcionServicioId,
      cantidad: $('#presupuesto_cantidad_'+itemId).val(),
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        getRecepcionItem(recepcionServicioId, $('#servicio-id').val());
        getRecepcionServicio(recepcionId, 'recepcion-servicio-list');
      }
    }
  );

}

function unsetRecepcionItem(recepcionItemId) {

  console.log("Recepcion item "+recepcionItemId);

  $.post(
    "{{url('/recepcion-item-unset')}}/"+recepcionItemId,
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      console.log(data);
      getRecepcionItem(data.recepcion_servicio_id);
      getRecepcionServicio(data.recepcion_id, 'recepcion-servicio-list');
    }
  );
}

function showInsumos(recepcionId) {

  $.post(
    "{{url('/recepcion-insumos-get')}}/"+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);

      if (data.status == 'success') {
        $('#modalRecepcionInsumosCheckList').html(data.html);
        $("#modalRecepcionInsumosCheck").modal(
          {
            backdrop: false,
            keyboard: false
          }
        );
      } else {
        showMessage(data.msg);
      }
    }

  );

}

function buscarServicioCheck(txt, objId, listId) {

  if (txt.length < 2 || $.trim(txt) == '') {
    $("#"+objId).html('');
    return;
  } 

  $.post(
    "{{url('/check-servicio-buscar')}}",
    {
      txt: txt,
      listaId: listId,
      _token: $('input[name="_token"]').val()
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {
        $("#"+objId).html(data.html);
      }
    }
  );

}

function addCheckRecepcionItem(recepcionId, itemId, qty) {

  $.post(
    '{{url("/recepcion-item-check-add")}}',
    {
      recepcionId: recepcionId,
      itemId: itemId,
      qty: qty,
      _tokn: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {

      }
    }
  );

}

function getCheckRecepcionItem(recepcionId, objId, listId) {

  $('#'+objId).html('<i class="fa fa-cog fa-spin"></i>');

  $.post(
    '{{url("/recepcion-item-check-list")}}',
    {
      recepcionId: recepcionId,
      _tokn: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        $('#'+objId).html(data.html);
      }
    }
  );

}

function addItemRecepcion(recepcionId, itemId, qty, listId) {

  console.log(recepcionId, itemId, qty, listId);
  $.post(
    '{{url("/recepcion-check-item-add")}}',
    {
      recepcionId: recepcionId,
      itemId: itemId,
      cantidad: qty,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {
        getItemRecepcion(recepcionId, listId);
      }
    }
  );

}

function getItemRecepcion(recepcionId, objId) {

  console.log('RECUPERANDO SERVICIOS');
  console.log('RecepcionId #'+recepcionId+' Obj '+objId);
  $('#'+objId).html('<i class="fa fa-cog fa-spin"></i>');

  $.post(
    '{{url("/recepcion-check-item-get")}}',
    {
      recepcionId: recepcionId,
      listId: objId,
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);

      if (data.status == "success") {

        console.log('Desplegando '+objId);
        $('#'+objId).html(data.html);

      } else {
        console.log('Recepcion '+recepcionId+'\n'+data.msg);
      }
    }
  );

}

function unsetRecepcionItemCheck(recepcionId, recepcionItemId, listId) {

  console.log("Recepcion item "+recepcionItemId);

  $.post(
    "{{url('/recepcion-check-item-unset')}}",
    {
      recepcionId: recepcionId,
      recepcionItemId: recepcionItemId,
      listId: listId,
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      console.log(data);
      getItemRecepcion(recepcionId, listId);
    }
  );

}

function setPresupuestoActualizar(formId, presupuestoId) {

  $("#presupuestoDescripcion").prop('disabled', false);
  $("#presupuestoDescuento").prop('disabled', false);
  $("#presupuestoObservacion").prop('disabled', false);

  $.post(
    '{{url("/presupuesto-actualizar")}}',
    {
      _token: $('input[name="_token"]').val(),
      presupuesto : $("#"+formId).serializeArray(),
      presupuestoId: presupuestoId,
    },
    function (data) {

      console.log(data);

      if (data.status == 'success') {
        $('#'+formId).prop('action', '{{url("/recepcion-detail")}}/@if (isset($form['presupuesto']->recepcion_id)){{$form['presupuesto']->recepcion_id}}@endif');
        $('#'+formId).prop('method', 'GET');
        $('#'+formId).submit();
      }

    }
  );

} 

function uploadCheckFile(entity, id, fileId, formId, tblId) {

  console.log('Cargando imagen...');

  console.log('Servicio: '+$('#servicio-id').val());
  console.log('Check '+$('#recepcion-check-id').val());

  var file_data = $('#'+fileId).prop('files')[0];
  var form_data = new FormData();
  form_data.name = 'form_file_send';
  form_data.append('file', file_data);
  form_data.append('_token', $('input[name="_token"]').val());
  form_data.append('recepcion_id', id);
  form_data.append('servicio_id', $('#servicio-id').val());
  form_data.append('recepcion_check_id', $('#recepcion-check-id').val());

  $.ajax({
    url: "{{url('/upload-file-recepcion-check')}}",
    dataType: 'text',
    cache: false,
    contentType: false,
    processData: false,
    data: form_data,                         
    type: 'POST',
    success:
      function(res) {

        console.log('Recibiendo response...');

        var data = JSON.parse(res);
        console.log("Upload status "+data.status);

        if (data.status == 'closed') {

          location.reload();

        } else if (data.status == 'success') {

          console.log('Recuperando archivos '+entity+' Servicio '+$("#recepcion-id").val());
          getRecepcionServicio($("#recepcion-id").val(), 'recepcion-servicio-list');
          //getItemRecepcion($("#recepcion-id").val(), 'recepcion-servicio-list');
          //          getRecepcionCheckImagen(id, $('#recepcion-check-id').val(), $('#servicio-id').val(), $('#recepcion-check-id').val()+'_imgs');

        } else {

          console.log('Error');
          showMessage(data.msg);

        }
      }
  });

}

function uploadTaskFile(entity, id, fileId, formId) {

  console.log('Servicio: '+$('#presupuesto-item-id').val());

  var file_data = $('#'+fileId).prop('files')[0];
  var form_data = new FormData();
  form_data.name = 'form_file_send';
  form_data.append('file', file_data);
  form_data.append('_token', $('input[name="_token"]').val());
  form_data.append('presupuesto_item_id', id);

  $.ajax({
    url: "{{url('/upload-file-presupuesto-item')}}",
    dataType: 'text',
    cache: false,
    contentType: false,
    processData: false,
    data: form_data,                         
    type: 'POST',
    success:
      function(res) {

        console.log('Recibiendo response...');

        var data = JSON.parse(res);
        console.log("Upload status "+data.status);

        if (data.status == 'closed') {

          location.reload();

        } else if (data.status == 'success') {

          console.log('Recuperando archivos '+entity+' Servicio '+$("#recepcion-id").val()+" "+$("#presupuesto-item-id").val());
          showPresupestoItemImagenEdit($("#presupuesto-item-id").val());

        } else {

          console.log('Error');
          showMessage(data.msg);

        }
      }
  });

}

function getRecepcionCheckImagen(recepcionId, recepcionItemId, servicioId, objId) {

  console.log("RecepcionId "+recepcionId+" recepcionItemId "+recepcionItemId+" servicioId "+servicioId);

  $.post(
    '{{url("/recepcion-servicio-check-img")}}/'+servicioId,
    //'{{url("/recepcion-check-item-img")}}/'+recepcionItemId,
    {
      _token: $("input[name='_token']").val(),
      recepcionId: recepcionId,
      servicioId: servicioId,
    },
    function (data) {

      if (data.status == 'success') {
        $("#"+objId).html(data.html);
      } else {
        $("#"+objId).html('Error!');
      }

    }
  );

}

function getPresupuestoServicioAprobado(recepcionId, objId) {

  $.post(
    '{{url("/presupuesto-servicio-aprobado")}}/'+recepcionId,
    {
      _token: $("input[name='_token']").val(),
      recepcionId: recepcionId,
    },
    function (data) {

      if (data.status == 'success') {
        $("#"+objId).html(data.html);
      } else {
        $("#"+objId).html('Error!');
      }

    }
  );

}

function showPresupuestoAprobacion(recepcionId) {

  $.post(
    "{{ url('/presupuesto-cotizacion-radio-list') }}/"+recepcionId,
    {
      _token: $('input[name="_token"]').val()
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        html = '<table class="table" witdh="100%">'+
          '{body}'+
          '</table>';
        showConfirm("¿Está seguro de aplicar la aprobación de la cotización?", "setPresupuestoSancion($('input[name=presupuesto_sel_id]:checked').val(), true, 'presupuesto-list');", html.replace('{body}', data.html));
      } else {
        showMessage(data.msg);
      }
    }
  );

  //showConfirm("¿Está seguro de aplicar la aprobación de la cotización?", "setAprobación('"+recepcionId+"');");

}

function unsetCheckImagen(id) {

  console.log('unset imagen '+id);

  $.post(
    "{{url('/presupuesto-check-unset')}}/"+id,
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        getRecepcionServicio($("#recepcion-id").val(), 'recepcion-servicio-list');
        //getItemRecepcion($("#recepcion-id").val(), 'recepcion-servicio-list');
        //getItemRecepcion($("#recepcion-id").val(), 'recepcionCheckItemList');
      }
    }
  );

}

function setRecepcionServicioObservacion(recepcionServicioId,  obs) {

  console.log(recepcionServicioId);

  $.post(
    "{{url('/recepcion-servicio-observacion-set')}}/"+recepcionServicioId,
    {
      _token: $('input[name="_token"]').val(),
      observacion: obs
    },
    function (data) {

      console.log(data);
      if (data.status == 'success') {
        $("#modalRecepcionServicioObservacionEditTxt").val('');
        $("#modalRecepcionServicioObservacionEdit").modal('hide');
        getRecepcionServicio($("#recepcion-id").val(), 'recepcion-servicio-list');
      } else {
        $("#modalRecepcionServicioObservacionEditMsg").html(data.msg);
      }
    }

  );
}

function showRecepcionObservacionEdit(recepcionServicioId) {

  console.log('Recepcion servicio id '+recepcionServicioId);

  $.post(
    "{{ url('/recepcion-servicio-observacion-get') }}/"+recepcionServicioId,
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      console.log(data);

      if (data.status == 'success') {
        $("#modalRecepcionServicioObservacionEditId").val(data.recepcion_servicio_id);
        $("#modalRecepcionServicioObservacionEditTxt").val(data.observacion);
        $("#modalRecepcionServicioObservacionEdit").modal(
          {
            backdrop: false,
            keyboard: false
          }
        );
        $("#modalRecepcionServicioObservacionEditTxt").focus();
        
      } else {
        alert(data.msg);
      }

    }
  );

}

function setProcedimientoCheck(presupuestoItemId, action, objId) {

  $.post(
    "{{url('/procedimiento-accion-set')}}/"+presupuestoItemId,
    {
      _token: $("input[name='_token']").val(),
      action: action,
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {
        getPresupuestoServicioAprobado(data.recepcion_id, objId);
      } else {
        showMessage(data.msg);
      }
    }
  );

}

function getProcedimientoTiempo(recepcionId) {

  $.post(
    "{{url('/procedimiento-tiempo-get')}}/"+recepcionId,
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      console.log(data);

      if (data.status == 'success') {
        let presupuestoIds = Object.keys(data.detail);
        for(let i=0; i< presupuestoIds.length; i++){
          let presupuestoId = presupuestoIds[i];
          let horarios = Object.keys(data.detail[presupuestoId]);
          for(let i=0; i< horarios.length; i++){
            $("#presupuesto_item_progreso_"+horarios[i]).html(data.detail[presupuestoId][horarios[i]]);
          }
        }
      }
    }
  )

}

function showPresupestoItemObservacionEdit(presupuestoItemId) {
  console.log(presupuestoItemId);
  $.post(
    "{{url('/presupuesto-item-observacion-list')}}/"+presupuestoItemId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {

        $('#btn-comment-'+presupuestoItemId).html(data.count);

        $('#modalPresupuestoItemObservacionList').html(data.html);
        $('#modalPresupuestoItemObservacion').modal(
          {
            backdrop: false,
            keyboard: false
          }
        );

      }
    }
  );

}

function setPresupuestoItemObservacion(obs) {

  $.post(
    "{{url('/presupuesto-item-observacion-set')}}",
    {
      _token: $('input[name="_token"]').val(),
      observacion: obs,
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        $('#modalPresupuestoItemObservacionObservacion').val("");
        showPresupestoItemObservacionEdit(data.presupuesto_item_id);
        $('#modalPresupuestoItemObservacionObservacion').focus();
      } else {
        alert(data.msg);
      }
    }
  );

}

function showPresupestoItemImagenEdit(presupuestoItemId) {

  console.log("showPresupestoItemImagenEdit "+presupuestoItemId);

  $.post(
    "{{url('/presupuesto-item-imagen-list')}}/"+presupuestoItemId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {

        $('#btn-image-'+presupuestoItemId).html(data.count);

        $("#presupuesto-item-id").val(presupuestoItemId);
        $('#modalPresupuestoItemImagenList').html(data.html);
        $('#modalPresupuestoItemImagen').modal(
          {
            backdrop: false,
            keyboard: false
          }
        );

      }
    }
  );

}

function unsetPresupuestoItemImg(presupuestoItemId, presupuestoItemImagenId) {

  console.log("presupuestoItemId unset "+presupuestoItemImagenId);

  $.post(
    '{{ url("/presupuesto-item-imagen-unset") }}/'+presupuestoItemImagenId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        console.log("presupuestoItemId "+presupuestoItemId);
        showPresupestoItemImagenEdit(presupuestoItemId);
      } else {
        alert(data.msg);
      }
    }
  );

}

function unsetPresupuestoItemObservacion(presupuestoItemId, presupuestoItemObservacionId) {

  console.log("presupuestoItemId unset "+presupuestoItemObservacionId);

  $.post(
    '{{ url("/presupuesto-item-observacion-unset") }}/'+presupuestoItemObservacionId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        console.log("presupuestoItemId "+presupuestoItemId);
        showPresupestoItemObservacionEdit(presupuestoItemId);
      } else {
        alert(data.msg);
      }
    }
  );

}

function showRecepcionCierre(recepcionId) {

  console.log('Recepcion id '+recepcionId);

  $.post(
    "{{url('/recepcion-cierre')}}/"+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);

      if (data.status == "success") {

        $("#modal-recepcion-cierre-id").val(data.recepcionId);
        $("#modal-recepcion-cierre-list").html(data.cierre_tipo);
        $("#modal-recepcion-cierre").modal('show');

      } else {

        showMessage(data.msg);

      }

    }
  );

}

function setRecepcionCierre(recepcionId, sancionId) {

  console.log("Sancion "+sancionId);

  $.post(
    "{{url('/recepcion-cierre-apply')}}/"+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
      sancionId: sancionId,
    },
    function (data) {

      console.log(data);

      if (data.status == "success") {

        showMessage(data.msg);
        location.reload();

      } else {

        showMessage(data.msg);

      }

    }

  );

}

function showProductoNuevo(callobjId, recepcionServicioId) {

  $("#servicio-producto-edit").html('');
  console.log("Recepcion servicio Id "+recepcionServicioId);
  $.post(
    '{{url("/recepcion-servicio-get-id")}}/'+recepcionServicioId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {

        $("#"+callobjId).modal('hide');
        $("#servicio-producto-edit").html(data.servicio_list);
        setTimeout('$("#modal-producto-nuevo").modal("show")', 500);

      } else {
        showMessage(data.msg);
      }
    }
  );

}

function showChecklistObervacion(checklistId) {

  console.log(checklistId);
  $.post(
    "{{url('/recepcion-checklist-observacion')}}/"+checklistId,
    {
      _token: $("input[name='_token']").val()
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        $('#modal-checklist-observacion-id').val(data.recepcion_checklist_id);
        $('#modal-checklist-observacion-item').html("<b>"+data.checklist_item+"</b>");
        $('#modal-recepcion-checklist-observacion').html(data.observacion);
        $('#modal-checklist-observacion').modal('show');
        //modal-recepcion-checklist-observacion
      } else {
        showMessage(data.msg);
      }
    }
  );

}

function setRecepcionChecklistObservacion(recepcionChecklistId, obs) {

  console.log("Check "+recepcionChecklistId);
  $.post(
    "{{url('/recepcion-checklist-observacion-set')}}/"+recepcionChecklistId,
    {
      _token: $('input[name="_token"]').val(),
      observacion: obs,
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {

        $("#modal-checklist-observacion-item").val('');
        $("#modal-recepcion-checklist-observacion").val('');
        $("#modal-checklist-observacion-id").val('');
        $("#modal-checklist-observacion").modal('hide');

        console.log('Cargando check '+$('#home').html());
        $('#home').load(
          "{{ url('/recepcion-checklist-observacion-get') }}",
          {
            _token: $('input[name="_token"]').val(),
            @if (isset($form['recepcion']->recepcion_tipo_id))
            tipo: '{{$form['recepcion']->recepcion_tipo_id}}',
            @endif
            @if (isset($form['recepcion']->recepcion_id))
            recepcionId: '{{ $form['recepcion']->recepcion_id }}',
            @endif
          },
          function (data) {
            console.log(data);
          }
        );

      } else {

        showMessage(data.msg);

      }
    }
  );

}

function listRecepcionAsignar(recepcionId, objId) {

  $('#'+objId).html('<i class="fa fa-cog fa-spin"></i>');

  $.post(
    "{{url('/recepcion-asignacion-list')}}/"+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data.asignacion_list);
      console.log($('#'+objId).html());
      if (data.status == "success") {
        $('#'+objId).html(data.asignacion_list);
      }
    }
  );
}

function showAsignar(recepcionId) {

  $("#modalRecepcionAsignacionResultado").html('');

  $.post(
    "{{url('/recepcion-asignacion-list')}}/"+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);

      if (data.status == "success") {

        listRecepcionAsignar(data.recepcion_id, 'modalRecepcionAsignacionList');

        $("#modal-recepcion-asignacion-id").val(data.recepcion_id);
        $('#modalRecepcionAsignacion').modal('show');

      }

    }
  );
} 

function buscarUsuarioAsignar(recepcionId, txt) {

  $.post(
    "{{url('/buscar-usuario-asignar')}}",
    {
      _token: $('input[name="_token"]').val(),
      txt : txt,
      recepcionId: recepcionId,
    },
    function (data) {
      console.log(data);

      if (data.status == "success") {
        $("#modalRecepcionAsignacionResultado").html(data.html);
      }

    }
  );

}

function setRecepcionResponsable(recepcionId, usuarioId) {

  $.post(
    "{{ url('/recepcion-usuario-set') }}/"+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
      usuarioId: usuarioId,
    },
    function (data) {

      console.log(data);
      if (data.status == "success") {
        listRecepcionAsignar(data.recepcion_id, 'modalRecepcionAsignacionList');
        //$("#modalRecepcionAsignacionLista").html(data.html);
      }

    }
  );


}

function unsetRecepcionUsuario(recepcionId, usuarioId) {

  $.post(
    "{{url('/recepcion-usuario-unset')}}/"+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
      usuarioId: usuarioId,
    },
    function (data) {
      console.log(data);
      if (data.status == "success") {
        listRecepcionAsignar(data.recepcion_id, 'modalRecepcionAsignacionList');
      }
    }
  );

}

function setPresupuestoItemPrice(itemId, price) {

  $('#price_'+itemId+'').html('<i class="fa fa-cog fa-spin"></i>');

  $.post(
    "{{url('/presupuesto-item-price-set')}}/"+itemId,
    {
      _token: $('input[name="_token"]').val(),
      price: price,
    },
    function (data) {
      
      console.log(data);

      if (data.status != "success") {
        showMessage(data.msg);
      }

      getRecepcionItemPrice(itemId, 'price_'+itemId);

    }
  );

}

function getRecepcionItemPrice(itemId, objId) {

  console.log("Item id "+itemId);
  console.log("Obj Id "+objId);

  $.post(
    "{{url('/presupuesto-item-price-get')}}/"+itemId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
      if (data.status == 'success') {
        console.log("DATA ("+objId+")"+$('input[name="'+objId+'"]').data("type"));
        if ($('#'+objId).data('type') == "1") {
          $('#'+objId).html("$"+data.price);
        } else {
          $('input[name="'+objId+'"]').val(data.price);
        }
      } else {
        showMessage(data.msg);
      }
    }
  );
}

function setRevision(recepcionId, status) {

  $.post(
    '{{url("/recepcion-status")}}/'+recepcionId,
    {
      status: status,
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      console.log(data);
      console.log(data.status);
      if (data.status == "success") {
        $('#btnRevisionFin').prop('disabled', true);
      } else {
        showMessage('Se ha producido un problema al intentar cambiar el estado de la recepción.');
      }
    }
  );

}

function showObservacionesAddModal(recepcionId) {

  $.post(
    "{{url('/recepcion-observaciones-edit')}}/"+recepcionId,
    {
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == "success") {
        $('#recepcion-observaciones-mecanido-modal').modal('show');
      }

    }
  );

} 

function showObservacionesRevisionModal(recepcionId) {

  console.log('Recepcion Id '+recepcionId);

  $('#recepcion-observaciones-mecanido-modal-id').val(recepcionId);

  getRecepcionObservacion(recepcionId, 'recepcion-observaciones-mecanido-modal-list')
  getRecepcionObservacion(recepcionId, 'recepcion-revision-comentarios');

  $('#recepcion-observaciones-mecanido-modal').modal('show');

} 

function setRevisionComentario(recepcionId) {

  console.log('Recepcion Id '+recepcionId);

  $.post(
    "{{ url('/recepcion-observaciones-add') }}/"+recepcionId,
    {
      comentario: $('#recepcion-observaciones-mecanido-modal-txt').val(),
      _token: $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == "success") {
        $('#recepcion-observaciones-mecanido-modal-txt').val('');
        getRecepcionObservacion(recepcionId, 'recepcion-observaciones-mecanido-modal-list');
        getRecepcionObservacion(recepcionId, 'recepcion-revision-comentarios');
        $('#recepcion-observaciones-mecanido-modal-txt').focus();
      }

    }
  );

} 

function getRecepcionObservacion(recepcionId, objId) {

  console.log("Recuperando comentarios "+recepcionId);

  $.post(
    "{{url('/recepcion-observaciones-edit')}}/"+recepcionId,
    {
      _token: $("input[name='_token']").val(),
    },
    function (data) {

      console.log(data);
      if (data.status == "success") {
       $('#'+objId).html(data.html);
      } else {
        $('#'+objId).html("<tr><td>'+data.msg+'</td></tr>");
      }

    }
  );

}

</script>
