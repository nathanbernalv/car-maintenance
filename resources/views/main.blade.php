@include('inc/header-include')

<body class="dark-edition">
  <div class="wrapper ">

    @include('inc/menu')

    <div class="main-panel">

      @include('inc/navbar')

      <div class="content">

        @include('inner/inner-dashboard')

      </div>
      <footer class="footer">

        @include('inc/html-footer')

      </footer>
      <script>
        const x = new Date().getFullYear();
        let date = document.getElementById('date');
        date.innerHTML = '&copy; ' + x + date.innerHTML;
      </script>
    </div>
  </div>

  <!--
  @include('inc/panel-float')
  -->

  @include('inc/footer-include')

  @include('js/scripts')


</body>

</html>