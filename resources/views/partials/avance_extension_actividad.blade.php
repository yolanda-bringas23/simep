@if($actividad)
   <div class="form-group">
      <label>Fecha de inicio según cronograma</label>
      <input type="text" class="form-control" value="{{ $actividad->inicio2_humano }}" readonly>
      <label>Fecha de finalización según cronograma</label>
      <input type="text" class="form-control" value="{{ $actividad->fin2_humano }}" readonly>
   </div>
@endif
