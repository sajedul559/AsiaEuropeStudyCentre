@extends('admin.layouts.app')

@section('content')
    <div class="col-lg-6 p-0">
        <div class="card">
            <div class="card-body">
                <form class="form-validate" action="{{ route('admin.footer-contents.update', $footer_content->id) }}"
                    method="POST" enctype="multipart/form-data" data-parsley-validate>
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-2">
                        <label>Footer Labels <span class="text-danger">*</span></label>
                        <div>
                            <select class="form-control select2" name="footer_label_id" required>
                                @foreach ($footer_labels as $footer_label)
                                    <option value="{{ $footer_label->id }}"
                                        {{ $footer_content->footer_label_id == $footer_label->id ? 'selected' : '' }}>
                                        {{ $footer_label->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('footer_label_id')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group mb-2">
                        <label>Name <span class="text-danger">*</span></label>
                        <div>
                            <input type="text" name="name" class="form-control" placeholder="Menu name"
                                value="{{ old('name', $footer_content->name) }}" required>
                        </div>
                        @error('name')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="d-block mb-1">Menu Type</label>
                    <div class="form-group d-flex gap-3 mb-2">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="page-menu" value="{{ TYPE_PAGE }}" name="menu_type"
                                class="custom-control-input" {{ $footer_content->menu_type == TYPE_PAGE ? 'checked' : '' }}>
                            <label class="custom-control-label" for="page-menu">Page Menu</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="link-menu" value="{{ TYPE_LINK }}" name="menu_type"
                                class="custom-control-input"
                                {{ $footer_content->menu_type == TYPE_LINK ? 'checked' : '' }}>
                            <label class="custom-control-label" for="link-menu">Link Menu</label>
                        </div>

                    </div>

                    <div class="form-group mb-2" id="page-box"
                        {{ $footer_content->menu_type != TYPE_PAGE ? 'style="display: none;"' : '' }}>
                        <label>Select Page</label>
                        <div>
                            <select class="form-control select2" name="page_id">
                                @foreach ($pages as $page)
                                    <option value="{{ $page->id }}"
                                        {{ $footer_content->page_id == $page->id ? 'selected' : '' }}>
                                        {{ $page->title }}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                    <div id="link-box" {{ $footer_content->menu_type != TYPE_LINK ? 'style="display: none;"' : '' }}>
                        <div class="form-group mb-2">
                            <label>Link URL</label>
                            <div>
                                <input type="text" name="link_url"
                                    value="{{ old('link_url', $footer_content->link_url) }}" class="form-control"
                                    placeholder="Custom link">
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <label>Is External URL</label>
                            <div>
                                <input id="is_external_url" class="float-right" data-height="1" type="checkbox"
                                    name="is_external" data-toggle="toggle"
                                    {{ $footer_content->is_external == 1 ? 'checked' : '' }} data-onstyle="success"
                                    data-offstyle="danger" data-on="On" data-off="Off">
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <label>Is Target Blank</label>
                            <div>
                                <input id="is_target_blank" class="float-right" data-height="1" type="checkbox"
                                    name="is_target_blank" data-toggle="toggle"
                                    {{ $footer_content->is_target_blank == 1 ? 'checked' : '' }} data-onstyle="success"
                                    data-offstyle="danger" data-on="On" data-off="Off">
                            </div>
                        </div>


                    </div>

                    <div class="form-group col-md-6 mb-2">
                        <div class="row">
                            <label class="d-block col-md-12">{{ __('Status') }} <span class="error">*</span></label>
                            <div class="custom-control custom-radio custom-control-inline col-md-6">
                                <input type="radio" id="status_yes" value="{{ STATUS_ACTIVE }}" name="status"
                                    class="custom-control-input"
                                    {{ $footer_content->status == STATUS_ACTIVE ? 'checked' : '' }}>
                                <label class="custom-control-label" for="status_yes">{{ __('Active') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline col-md-6">
                                <input type="radio" id="status_no" value="{{ STATUS_INACTIVE }}" name="status"
                                    class="custom-control-input"
                                    {{ $footer_content->status == STATUS_INACTIVE ? 'checked' : '' }}>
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
                            <a href="{{ route('admin.footer-contents.index') }}" class="btn btn-secondary">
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
                window.location.href = "{{ route('admin.footer-contents.edit', $footer_content->id) }}?lang=" + lang
            })
        });
    </script>
@endpush
