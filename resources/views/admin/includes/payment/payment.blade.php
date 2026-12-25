 <label for="example-text-input" class="col-sm-2 col-form-label">{{ __($payment_type) }}</label>
 <div class="col-sm-10">
     <select class="form-control" name="service_type" id="service_type">
         <option value="">{{ __('Select Service') }}</option>
         @foreach ($datas as $data)
             <option value="{{ $data->id }}">{{ __($data->name) }}</option>
         @endforeach
     </select>
     <x-admin.validation-error-message name="service_type" class="mt-3" />
 </div>
