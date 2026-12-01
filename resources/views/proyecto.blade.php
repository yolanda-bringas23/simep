<!DOCTYPE html>
<html lang="es">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <title>SiMEP - {{ $proyecto->titulo }}</title>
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
                  </div>
               </div>

               <div class="col-md-12">
                  <div class="titlepage text_align_center">
                     <a href="{{ route('main') }}" class="btn btn-primary" style="color: white;">Volver a Proyectos</a>
                     <a href="{{ route('avance.carga', $proyecto->id) }}" class="btn btn-primary" style="color: white;">Carga de Avances</a>
                     @if($userType === 6)
                        <a href="{{ route('avances.cargados2', $proyecto->id) }}" class="btn btn-primary" style="color: white;">Ver Avances cargados</a>
                     @else
                        <a href="{{ route('avances.cargados', $proyecto->id) }}" class="btn btn-primary" style="color: white;">Ver Avances cargados</a>
                     @endif
                     <a href="{{ route('informes.cargados', $proyecto->id) }}" class="btn btn-primary" style="color: white;">Ver Informes de Avance</a>
                  </div>
               </div>

               <div class="col-md-10 offset-md-1">
                  <form id="request" class="main_form">
                     <div class="row">
                        <div class="col-md-12">
                           <label class="label">Objetivo General</label>
                           <p><strong>{{ $proyecto->objetivoGeneral }}</strong></p>
                        </div>

                        <div class="col-md-12">
                           <label class="label">Objetivos Específicos</label>
                           <div>
                              <ul type="square">
                                 @foreach($proyecto->listaObjetivosEspecificos as $oe)
                                    <li>{{ $oe->nombre }}</li>
                                 @endforeach
                              </ul>
                           </div>
                        </div>

                        <div class="col-md-12">
                           <label class="label">Indicadores</label>
                           <div>
                              <ul type="square">
                                 @foreach($proyecto->listaIndicadores as $ind)
                                    <li>{{ $ind->nombre }}</li>
                                 @endforeach
                              </ul>
                           </div>
                        </div>

                        <div class="col-md-12">
                           <label class="label">Actividades</label>
                           <div>
                              @foreach($proyecto->listaObjetivosEspecificos as $oe)
                                 <h4>{{ $oe->nombre }}</h4>
                                 <ol>
                                    @foreach($oe->actividades as $act)
                                       @php $estado = $act->estado_actual; @endphp
                                       <li>
                                          <strong>{{ $act->nombre }}</strong> [Tipo: {{ $act->tipo }}]<br>
                                          @if($estado === 'Finalizada')
                                             <p style="color: darkgreen;">Estado: {{ $estado }}</p>
                                          @elseif($estado === '')
                                             <p style="color: red;">
                                                Estado: No informado
                                                <a href="{{ route('avance.carga', ['id' => $proyecto->id, 'act' => $act->id]) }}" class="send_btn2" style="display:inline-block; padding: 2px 10px;">Cargar avance</a>
                                             </p>
                                          @else
                                             <p style="color: blue;">
                                                Estado: {{ $estado }}
                                                <a href="{{ route('avance.carga', ['id' => $proyecto->id, 'act' => $act->id]) }}" class="send_btn2" style="display:inline-block; padding: 2px 10px;">Cargar avance</a>
                                             </p>
                                          @endif
                                          Desde: {{ $act->inicio2_humano }} Hasta: {{ $act->fin2_humano }}
                                       </li>
                                    @endforeach
                                 </ol>
                              @endforeach
                           </div>
                        </div>

                        <div class="col-md-12">
                           <label class="label">Recursos Humanos</label>
                           <p>{{ $proyecto->recursosHumanos }}</p>
                        </div>

                        <div class="col-md-12">
                           <label class="label">Responsable</label>
                           <p>{{ $proyecto->responsable }}</p>
                        </div>

                        <div class="col-md-12">
                           <label class="label">Impacto</label>
                           <p>{{ $proyecto->impacto }}</p><br>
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
