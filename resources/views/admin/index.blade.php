<!DOCTYPE html>
<html>
  <head> 
    @include('admin.assets.css')
  </head>
  <body>  
      @include('admin.assets.header')
    <div class="d-flex align-items-stretch">
     @include('admin.assets.sidebar')

      @include('admin.assets.body')
    </div>
     @include('admin.assets.footer')
  </body>
</html>