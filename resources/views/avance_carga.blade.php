<!DOCTYPE html>
<html lang="es">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <title>SiMEP - Carga de Avances</title>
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

                     <h3><br><strong>Carga de avance por Actividades</strong></h3><br>
                     <a href="{{ route('proyecto.show', $proyecto->id) }}" class="btn btn-primary" style="color: white;">Volver al proyecto</a>
                     <a href="{{ route('avance.carga.multiple', $proyecto->id) }}" class="btn btn-primary" style="color: white;">Cargar varias actividades juntas</a>
                     <a href="{{ route('informes.cargados', $proyecto->id) }}" class="btn btn-primary" style="color: white;">Ver Informes de Avance</a>
                     <a href="https://drive.google.com/file/d/1sZOy_44toI55ZY4FU8RDuZnIWN2PxwmD/view?usp=sharing" target="_blank" class="btn btn-primary" style="color: white;">Informe 2do Taller</a>
                  </div>
               </div>

               <div class="col-md-10 offset-md-1">
                  <form id="request" class="main_form" action="{{ route('avance.store.simple') }}" method="post" enctype="multipart/form-data">
                     @csrf
                     <input type="hidden" value="{{ $proyecto->id }}" name="idProy" id="idProy">
                     <div class="row">
                        <div class="col-md-12">
                           <label class="label">Seleccione una actividad (*)</label>
                           <select class="form-control" name="actividad" id="actividad" required>
                              @foreach($proyecto->listaActividades as $actItem)
                                 <option value="{{ $actItem->id }}" {{ (string)$actSeleccionada === (string)$actItem->id ? 'selected' : '' }}>
                                    {{ $actItem->nombre }}
                                 </option>
                              @endforeach
                           </select>

                           <div id="extension2" name="extension2"></div>

                           <label class="label">Estado de la Actividad (*)</label>
                           <select class="form-control" name="est" id="est" required>
                              <option value="En ejecución">En ejecución</option>
                              <option value="Finalizada">Finalizada</option>
                              <option value="Continua">Continua</option>
                              <option value="No realizada">No realizada</option>
                           </select>

                           <label class="label">Observaciones (opcional)</label>
                           <textarea class="login" placeholder="Puede agregar mas información sobre el estado de la Actividad" name="obs" id="obs"></textarea>

                           <div id="extension" name="extension"></div>

                           <label class="label" name="labelFV" id="labelFV">Fuente de verificación (Archivo jpg, pdf, zip o rar) (*)</label>
                           <input type="file" class="form-control" id="fuenteV" name="fuenteV" required>
                        </div>

                        <div class="col-md-12">
                           <label class="label label-danger">(*) Datos requeridos</label>
                        </div>

                        <div class="col-md-12">
                           <button type="submit" class="send_btn">Informar</button><br><br>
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
      <script>
         $(document).ready(function () {
            $.ajaxSetup({
               headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
               }
            });

            function cargarExtensionEstado(elegido) {
               if (elegido !== 'No realizada') {
                  document.getElementById("fuenteV").required = true;
                  document.getElementById("labelFV").innerHTML = "Fuente de verificación (Archivo jpg, pdf, zip o rar) (*)";
               }
               $.post("{{ route('avance.ext.estado') }}", { elegido: elegido }, function (data) {
                  $("#extension").html(data);
               });
            }

            function cargarExtensionActividad(elegido2) {
               if (!elegido2) return;
               $.post("{{ route('avance.ext.actividad') }}", { elegido2: elegido2 }, function (data) {
                  $("#extension2").html(data);
               });
            }

            $("#est").on('change', function () {
               cargarExtensionEstado($(this).val());
            });

            $("#actividad").on('change', function () {
               cargarExtensionActividad($(this).val());
            });

            // Cargar extensiones iniciales al abrir la página
            cargarExtensionEstado($("#est").val());
            cargarExtensionActividad($("#actividad").val());
         });
      </script>
   </body>
</html>
