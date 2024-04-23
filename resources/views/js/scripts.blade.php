<script>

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
      console.log(data);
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
      console.log(data.status);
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

      console.log(data);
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

  console.log(data);

  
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

  console.log('Form cleaning 2.');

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
      console.log(data);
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

  console.log("turno "+$('#turnoId').val());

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

function getSelectList(entity, id, objId) {

  $('#'+objId).prop('disabled', true);
  $.post(
    '{{url('/options-list')}}/'+entity,
    {
      region_id : id,
      _token : $('input[name="_token"]').val(),
    },
    function (data) {
      if (data.count > 0) {
        $('#'+objId).html(data.options);
        $('#'+objId).prop('disabled', false);
      } else {
        $('#'+objId).html('<option>SELECCIONE REGIÓN</option>');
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
  $('#modalMessage').modal('show');

}

function showConfirm(msg, operationIn) {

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

  console.log(faenaId);

  if (faenaId == '0') {
    $('#btnTurnoIniciar').prop('disabled', true);
    $('#divTurnoIniciar').css('display', 'none')
    $('#btnTurnoFinalizar').prop('disabled', true);
    $('#divTurnoFinalizar').css('display', 'none')
    return;
  }

  console.log('Recuperando faenas');

  $.post(
    "{{url('/faena-turno-produccion')}}",
    {
      faena_id : faenaId,
      _token : $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      var rec=JSON.parse(data);

      if (rec.status == "success") {
        $('#turnoId').val(rec.faena_turno_id);
        $('#btnTurnoIniciar').prop('disabled', true);
        $('#divTurnoIniciar').css('display', 'none')
        $('#btnTurnoFinalizar').prop('disabled', false);
        $('#divTurnoFinalizar').css('display', 'block')

        console.log('Refrescando tabla');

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

  console.log(faenaId);

  if (faenaId == '0') {
    $("#temporeros-produccion-table").html('');
  }

  var ids = faenaId.split('-');

  console.log(ids);

  $.post(
    "{{url('/faena-turno-produccion-form')}}/"+ids[0]+"/"+ids[1],
    {
      _token : $('input[name="_token"]').val(),
    },
    function (data) {

      console.log(data);
      if (data.status == "success") {
        $("#temporeros-produccion-table").html(data.html);
        $.each(
          data.temporero,
          function (i, t) {
            console.log("Temporero ("+i+") "+t);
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

  console.log('Iniciando turno '+$('#faenaId').val());

  $.post(
    "{{url('/faena-turno-iniciar')}}",
    {
      faena_id : $('#faenaId').val(),
      _token : $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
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

  console.log('finalizar turno '+$('#faenaId').val());

  $.post(
    "{{url('/faena-turno-finalizar')}}",
    {
      turno_id : $('#turnoId').val(),
      faena_id : $('#faenaId').val(),
      _token : $('input[name="_token"]').val(),
    },
    function (data) {
      console.log(data);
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
      console.log(data);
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
      console.log(data);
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

  console.log($("#faenaId").val()+" "+$("#turnoId").val());

  $.post(
    "{{url('/temporero-busqueda')}}",
    {
      txt: txt,
      turno_id: $("#turnoId").val(),
      _token: $("input[name='_token']").val(),
    },
    function (data) {
      console.log(data);
      $("#modalAsistenciaSugerencia").html(data.html);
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

      console.log(data);

      if (data.status == 'success') {
        
        $("#modalAsistenciaSugerencia").html("");
        $("#modalAsistenciaTxt").val("");
        
        $("#modalAsistencia").modal("hide");

        temporeroTable.ajax.reload();

      }

    }
  );


}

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

      console.log(data);
      if (data.status == "success") {
        temporeroTable.ajax.reload();        
      }
 
    }
  );


}

function setProduccionDesactivar(temporeroId) {

  console.log('Desactivando produccion '+$("#produccion_"+temporeroId+"_id").val());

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

      console.log("Produccion "+data.produccion_id);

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

  console.log('Activando');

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

      console.log(data);
      if (data.status == "success") {
        modalFaenaEditDetalle(data.faena);
        $("#modalFaenaEdit").modal('show');
      }

    }
  );

}

function showFaenaNuevo(faenaId) {

    modalFaenaEditClear();
    $('#modalFaenaEdit').modal({'backdrop':false, 'keyboard':false});

  }

function modalFaenaEditDetalle(faena) {

  console.log(faena);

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

      console.log(data);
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

</script>
