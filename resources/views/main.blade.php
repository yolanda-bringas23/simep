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
      @include('partials.header')

      <div class="guarantee">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage text_align_center">
                     <h2>Bienvenido <span class="blue_light">{{ $user->nombre_completo }}</span></h2>
                     <br>
                     <a href="{{ route('logout') }}" class="btn btn-warning">Salir</a>
                     <br><br>
                     <p>Eres responsable de los siguientes proyectos</p>
                  </div>
               </div>
            </div>

            <div class="row">
               @forelse ($proyectos as $proyecto)
                  <div class="col-lg-3 col-md-6">
                     <div id="ho_co" class="guarantee-box_main">
                        <div class="guarantee-box text_align_center">
                           <i>
                              <a href="{{ route('proyecto.show', $proyecto->id) }}">
                                 <img src="{{ asset('images/proyectos.png') }}" width="150px" alt="Proyecto">
                              </a>
                           </i>
                           <h3>
                              <a href="{{ route('proyecto.show', $proyecto->id) }}">{{ $proyecto->titulo }}</a>
                           </h3>
                        </div>
                        <a class="read_more" href="{{ route('proyecto.show', $proyecto->id) }}">Ver mas</a>
                     </div>
                  </div>
               @empty
                  <div class="col-md-12 text_align_center">
                     <p>No tienes proyectos asignados actualmente.</p>
                  </div>
               @endforelse
            </div>
         </div>
      </div>

      @include('partials.footer')

      <script src="{{ asset('js/jquery.min.js') }}"></script>
      <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
      <script src="{{ asset('js/custom.js') }}"></script>
   </body>
</html>