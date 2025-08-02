

<!--   Core JS Files   -->
  <script src="{{ asset('assets/js/core/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/modal.js') }}"></script>

  <script src="{{ asset('assets/js/plugins/perfect-scrollbar.jquery.min.js') }}"></script>
  <!--  Google Maps Plugin    -->
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE') }}"></script>
  <!-- Chart JS -->
  <script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
  <!--  Notifications Plugin    -->
  <script src="{{ asset('assets/js/plugins/bootstrap-notify.js') }}"></script>
  <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="{{ asset('assets/js/now-ui-dashboard.min.js?v=1.5.0') }}" type="text/javascript"></script><!-- Now Ui Dashboard DEMO methods, don't include it in your project! -->
  <script src="{{ asset('assets/demo/demo.js') }}"></script>
  <script>
    $(document).ready(function() {
      // Javascript method's body can be found in assets/js/demos.js
      demo.initDashboardPageCharts();

    });
  </script>
  
  @if (isset($selection) && $selection != "car-reception-checklist" && $selection != 'work')

  <script src="{{ asset('assets/js/data-table/datatables.min.js') }}"></script>
  <script src="{{ asset('assets/js/data-table/dataTables.buttons.min.js') }}"></script>
  <script src="{{ asset('assets/js/data-table/buttons.flash.min.js') }}"></script>
  <script src="{{ asset('assets/js/data-table/pdfmake.min.js') }}"></script>
  <script src="{{ asset('assets/js/data-table/vfs_fonts.js') }}"></script>
  <script src="{{ asset('assets/js/data-table/buttons.html5.min.js') }}"></script>
  <script src="{{ asset('assets/js/data-table/buttons.print.min.js') }}"></script>
  <script src="{{ asset('assets/js/data-table/datatables-init.js') }}?refresh={{ date('YmdHis') }}"></script>
  <script src="{{ asset('assets/js/tab.js') }}"></script>

  @endif

  <script src="{{ asset('assets/js/material-dashboard.js') }}"></script>

    @include('js/scripts')

    @include('inc/modal')

</script>