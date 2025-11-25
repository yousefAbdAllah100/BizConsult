<!doctype html>
<html lang="en">
  @include('admin.partials.head')

  <body class="vertical  light @if ( LaravelLocalization::getCurrentLocale() == 'ar') rtl @endif">
    <div class="wrapper">

      @include('admin.partials.nav')

    @include('admin.partials.leftside')
    <main role="main" class="main-content">
      @yield('content')
   @include('admin.partials.scripts')
          <script>
                  function confirmDelete(id){
                    if(confirm('are you want to delete ?'))
                      document.getElementById('deleteform-'+id).submit()
                  }
                  </script>
  </body>
</html>