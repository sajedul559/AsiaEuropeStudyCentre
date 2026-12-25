@extends('admin.layouts.app')

@section('content')
    <div class="col-lg-6 p-0">
        <div class="card">
            <div class="card-body">
                <form class="form-validate" action="{{ route('admin.footer-labels.update', $footer_label->id) }}"
                    method="POST" enctype="multipart/form-data" data-parsley-validate>
                    @csrf
                    @method('PUT')


                    <div class="form-group mb-2">
                        <label>Name <span class="text-danger">*</span></label>
                        <div>
                            <input type="text" name="name" class="form-control" placeholder="Menu name"
                                value="{{ old('name', $footer_label->name) }}" required>
                        </div>
                        @error('name')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group mb-2">
                        <label>Slug <span class="text-danger">*</span></label>
                        <div>
                            <input type="text" name="slug" class="form-control" placeholder="slug"
                                value="{{ old('slug', $footer_label->slug) }}" required>
                        </div>
                        @error('slug')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>


                    <div class="form-group col-md-6 mb-2">
                        <div class="row">
                            <label class="d-block col-md-12">{{ __('Status') }} <span class="error">*</span></label>
                            <div class="custom-control custom-radio custom-control-inline col-md-6">
                                <input type="radio" id="status_yes" value="{{ STATUS_ACTIVE }}" name="status"
                                    class="custom-control-input"
                                    {{ $footer_label->status == STATUS_ACTIVE ? 'checked' : '' }}>
                                <label class="custom-control-label" for="status_yes">{{ __('Active') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline col-md-6">
                                <input type="radio" id="status_no" value="{{ STATUS_INACTIVE }}" name="status"
                                    class="custom-control-input"
                                    {{ $footer_label->status == STATUS_INACTIVE ? 'checked' : '' }}>
                                <label class="custom-control-label" for="status_no">{{ __('Inactive') }}</label>
                            </div>
                        </div>
                        @error('status')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <div>
                            <button type="submit" class="btn btn-primary waves-effect waves-light mr-1">
                                <i class="fa fa-save"></i> Submit
                            </button>
                            <a href="{{ route('admin.footer-labels.index') }}" class="btn btn-secondary">
                                <i class="fa fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css">
@endpush

@push('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

    <script>
        $(document).ready(function(){

            $('#is_external_url').bootstrapToggle();
            $('#is_target_blank').bootstrapToggle();

            // Function to handle the visibility and disable state of the boxes
            function handleMenuTypeChange() {
                console.log('test');
                if ($("#page-menu").is(":checked")) {
                    $("#page-box").show().find('input, select').prop('disabled', false);
                    $("#link-box").hide().find('input, select').prop('disabled', true);
                } else if ($("#link-menu").is(":checked")) {
                    $("#page-box").hide().find('input, select').prop('disabled', true);
                    $("#link-box").show().find('input, select').prop('disabled', false);
                }
            }

            // Attach the change event to the radio buttons
            $("input[name='menu_type']").change(handleMenuTypeChange);

            // Initial call to set the correct visibility on page load
            handleMenuTypeChange();
            $(document).on('change', '#selected_language', function() {
                var lang = $(this).val();
                window.location.href = "{{ route('admin.footer-labels.edit', $footer_label->id) }}?lang=" + lang
            })
            $('input[name="name"]').on('keyup', function () {
            let slug = $(this).val()
                .toLowerCase()
                .trim()
                .replace(/[\s\W-]+/g, '-') // replace spaces & non-word characters with dashes
                .replace(/^-+|-+$/g, '');  // remove leading/trailing dashes

            $('input[name="slug"]').val(slug);
        });
        });
    </script>
@endpush
