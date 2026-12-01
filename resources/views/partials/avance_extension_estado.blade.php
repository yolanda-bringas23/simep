@if($elegido === 'Finalizada')
   <div class="form-group">
      <label>Fecha de inicio</label>
      <input type="date" class="form-control" id="inicio" name="inicio">
      <label>Fecha de finalización</label>
      <input type="date" class="form-control" id="fin" name="fin">
   </div>
@elseif($elegido === 'En ejecución')
   <div class="form-group">
      <label>Fecha de inicio</label>
      <input type="date" class="form-control" id="inicio" name="inicio">
   </div>
@elseif($elegido === 'No realizada')
   <div class="form-group">
      <label class="label">Justificación (*)</label>
      <textarea class="login" placeholder="Justificación de porque no fue realizada la actividad" name="just" id="just" required></textarea>
   </div>
   <script>
      document.getElementById("fuenteV").required = false;
      document.getElementById("labelFV").innerHTML = "Fuente de verificación (Archivo jpg, pdf, zip o rar)";
   </script>
@endif
