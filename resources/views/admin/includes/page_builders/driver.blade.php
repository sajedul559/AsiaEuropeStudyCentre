 <label class="form-label" for="driver_id">{{ __('Driver') }}</label>
 <select class="form-control driver-select" name="driver_id[]" id="driver_id" multiple="multiple">
     <option value="">{{ __('Select Driver') }}</option>
     @foreach ($drivers as $driver)
         <option value="{{ $driver->id }}">{{ $driver->full_name }}</option>
     @endforeach
 </select>
