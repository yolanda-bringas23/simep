<!DOCTYPE html>
<html lang="es">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <title>SiMEP - Avances Cargados</title>
      <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
      <link rel="stylesheet" href="{{ asset('css/style.css') }}">
      <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
      <link rel="icon" href="{{ asset('images/fevicon.png') }}" type="image/gif" />
      <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
   </head>
   <body class="main-layout">
      @include('partials.header')

      <div class="contact">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage text_align_center">
                     <h2>{{ $proyecto->titulo }}</h2>

                     @if(session('msg'))
                        <div class="{{ session('alert_class', 'alert alert-info') }}" role="alert">
                           {{ session('msg') }}
                        </div>
                     @endif
                  </div>
               </div>

               <div class="col-md-12">
                  <div class="titlepage text_align_center">
                     <a href="{{ route('proyecto.show', $proyecto->id) }}" class="btn btn-primary" style="color: white;">Volver al proyecto</a>
                     <a href="{{ route('avance.carga', $proyecto->id) }}" class="btn btn-primary" style="color: white;">Carga de Avances</a>
                     <a href="{{ route('informes.cargados', $proyecto->id) }}" class="btn btn-primary" style="color: white;">Ver Informes de Avance</a>
                  </div>
               </div>

               <div class="col-md-10 offset-md-1">
                  <form id="request" class="main_form">
                     <div class="row">
                        <div class="col-md-12">
                           <label class="label">
                              {{ $soloLectura ? 'Cargas de avances realizadas' : 'Cargas de avances realizadas (Ordendas por fecha de carga)' }}
                           </label>

                           <table class="table table-bordered">
                              <thead>
                                 <tr>
                                    <th>Fecha</th>
                                    <th>Actividad</th>
                                    <th>Estado</th>
                                    <th>Observaciones</th>
                                    <th>Fuente de Verif.</th>
                                    @unless($soloLectura)
                                       <th>Acción</th>
                                    @endunless
                                 </tr>
                              </thead>
                              <tbody>
                                 @foreach($avances as $av)
                                    @php
                                       $fechaCorta = substr((string) $av->fecha, 2, 8);
                                       $archivo = (string) $av->fuenteValidacion;
                                       $urlArchivo = '';
                                       if ($archivo !== '') {
                                           if (file_exists(public_path('fuenteValidacion/' . $proyecto->id . '/' . $archivo))) {
                                               $urlArchivo = asset('fuenteValidacion/' . $proyecto->id . '/' . $archivo);
                                           } else {
                                               $urlArchivo = asset('fuenteValidacion/' . $archivo);
                                           }
                                       }
                                    @endphp
                                    <tr>
                                       <td>{{ $fechaCorta }}</td>
                                       <td>{{ $av->actividadRel?->nombre }}</td>
                                       <td>{{ $av->estado }}</td>
                                       <td>
                                          {{ $av->observaciones }}
                                          @if($av->estado === 'No realizada' && !empty($av->justificacion))
                                             <br><strong>Justificación:</strong><br> {{ $av->justificacion }}
                                          @endif
                                       </td>
                                       <td>
                                          @if($urlArchivo !== '')
                                             <a href="{{ $urlArchivo }}" target="_blank">Archivo</a>
                                          @endif
                                       </td>
                                       @unless($soloLectura)
                                          <td>
                                             <a href="{{ route('avance.eliminar', ['id' => $proyecto->id, 'idAv' => $av->id]) }}"
                                                onclick="return confirm('¿Seguro que desea eliminar este avance?');">
                                                <img src="{{ asset('images/delete.png') }}" title="Eliminar" width="30px">
                                             </a>
                                          </td>
                                       @endunless
                                    </tr>
                                 @endforeach
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>

      @include('partials.footer')

      <script src="{{ asset('js/jquery.min.js') }}"></script>
      <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
      <script src="{{ asset('js/custom.js') }}"></script>
   </body>
</html>
