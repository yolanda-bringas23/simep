<!DOCTYPE html>
<html lang="es">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <title>SiMEP</title>
      <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
      <link rel="stylesheet" href="{{ asset('css/style.css') }}">
      <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
      <link rel="icon" href="{{ asset('images/fevicon.png') }}" type="image/gif" />
      <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
   </head>
   <body class="main-layout">
      @includeIf('partials.header')

      <div class="contact">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage text_align_center">
                     <h2>Ingrese sus datos de <span class="blue_light">Acceso</span></h2>
                  </div>
               </div>
               <div class="col-md-10 offset-md-1">
                  @if ($errors->any())
                     <div class="alert alert-danger text-center">
                        {{ $errors->first() }}
                     </div>
                  @endif

                  <form id="request" class="main_form" action="{{ route('login.post') }}" method="POST">
                     @csrf
                     <div class="row">
                        <div class="col-md-12">
                           <input class="login" placeholder="Usuario" type="text" name="user" id="user" required><br><br>
                        </div>
                        <div class="col-md-12">
                           <input class="login" placeholder="Contraseña" type="password" name="pass" id="pass" required>
                        </div>
                        <div class="col-md-12">
                           <button type="submit" class="send_btn">Ingresar</button><br><br>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>

      @includeIf('partials.footer')

      <script src="{{ asset('js/jquery.min.js') }}"></script>
      <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
      <script src="{{ asset('js/custom.js') }}"></script>
   </body>
</html>
