@extends('admin.layouts.app')

@section('content')
    <div class="col-lg-6 p-0">
        <div class="card">
            <div class="card-body">
                <form class="form-validate" action="{{route('admin.menu-items.store')}}" method="POST"
                enctype="multipart/form-data"
                data-parsley-validate>
                    @csrf
                    {{-- <div class="row">
                        <div class="col-lg-6"></div>
                        <div class="col-lg-6">
                            <div class="form-group ic-white-bg">
                                <select class="form-control" id="locale" name="locale">
                                    <option value="en" selected="">English</option>
                                    <option value="bn">Bangla</option>
                                    <option value="sn">spain</option>
                                </select>
                            </div>
                        </div>
                    </div> --}}

                    <div class="form-group mb-2">
                        <label class="form-label">Menu Name <span class="text-danger">*</span></label>
                        <div>
                            <input type="text" name="name" class="form-control" placeholder="Menu name" value=""
                                required>
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label class="form-label">Menu Text</label>
                        <div>
                            <input type="text" name="text" class="form-control" placeholder="Menu content" value="{{old('text')}}" />
                        </div>
                    </div>

                    <label class="d-block mb-1">Menu Type</label>
                    <div class="form-group d-flex gap-3 mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <input type="radio" id="page-menu" value="{{TYPE_PAGE}}" name="menu_type" class="custom-control-input"
                                checked>
                            <label class="custom-control-label" for="page-menu">Page Menu</label>
                        </div>
                       <div class="d-flex align-items-center gap-2">
                            <input type="radio" id="link-menu" value="{{TYPE_LINK}}" name="menu_type" class="custom-control-input"
                                >
                            <label class="custom-control-label" for="link-menu">Link Menu</label>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <input type="radio" id="button-menu" value="{{TYPE_BUTTON_MENU}}" name="menu_type" class="custom-control-input"
                                >
                            <label class="custom-control-label" for="button-menu">Button Menu</label>
                        </div>
                       <div class="d-flex align-items-center gap-2">
                            <input type="radio" id="main-menu" value="{{TYPE_MAIN_MENU}}" name="menu_type" class="custom-control-input">
                            <label class="custom-control-label" for="main-menu">Main Menu</label>
                        </div>

                    </div>

                    <div class="form-group mb-2" id="page-box">
                        <label class="form-label">Select Page</label>
                        <div>
                            <select class="form-control form-select" name="page_id">
                                @foreach ($pages as $page )
                                <option value="{{$page->id}}">
                                    {{$page?->title}}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                    <div id="link-box" style="display: none;">
                        <div class="form-group mb-2" >
                           <label class="form-label">Link URL</label>
                            <div>
                                <input type="text" name="link_url" value="" class="form-control" placeholder="Custom link">
                            </div>
                        </div>
                        <div class="form-group mb-2" >
                            <label class="form-label">Is External URL</label>
                            <div>
                                <input id="is_external_url" class="float-right"
                                data-height="1" type="checkbox" name="is_external" data-toggle="toggle" checked
                                data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                            </div>
                        </div>
                        <div class="form-group mb-2" >
                            <label class="form-label">Is Target Blank</label>
                            <div>
                                <input id="is_target_blank" class="float-right"

                                data-height="1" type="checkbox" name="is_target_blank" data-toggle="toggle" checked
                                data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-2" >
                        <label class="form-label">Is Mega Menu</label>
                        <div>
                            <input id="is_mega_menu" class="float-right"

                            data-height="1" type="checkbox" name="is_mega_menu" data-toggle="toggle"
                            data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off" />
                        </div>
                    </div>

                    <x-forms.image-upload class="mb-2" name="image" label="Menu Icon" />

                    <div class="form-group col-md-6  mb-2">
                        <div class="row">
                            <label class="d-block col-md-12 form-label">{{ __('Status') }} <span class="error">*</span></label>
                            <div class="d-flex align-items-center gap-2 col-md-6">
                                <input type="radio" id="status_yes" value="{{ INACTIVE }}"
                                       name="status" class="custom-control-input" checked="">
                                <label class="custom-control-label" for="status_yes">{{ __('Active') }}</label>
                            </div>
                           <div class="d-flex align-items-center gap-2 col-md-6">
                                <input type="radio" id="status_no" value="{{ INACTIVE }}"
                                       name="status" class="custom-control-input">
                                <label class="custom-control-label" for="status_no">{{ __('Inactive') }}</label>
                            </div>
                        </div>
                        @error('status')
                        <p class="error">{{ $message }}</p>
                        @enderror
                    </div>



                    <div class="form-group mb-0">
                        <div>
                            <button type="submit" class="btn btn-primary waves-effect waves-light me-2">
                                <i class="fa fa-save"></i> Submit
                            </button>
                            <a href="{{route('admin.menu-items.index')}}" class="btn btn-secondary"><i
                                    class="fa fa-arrow-left"></i> Back</a>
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
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

<script>
    $(document).ready(function(){

        $('#is_external_url').bootstrapToggle();
        $('#is_target_blank').bootstrapToggle();
        function handleMenuTypeChange() {
    if ($("#page-menu").is(":checked")) {
        $("#page-box").show().find('input, select').prop('disabled', false);
        $("#link-box").hide().find('input, select').prop('disabled', true);
    } else if ($("#link-menu").is(":checked") || $("#button-menu").is(":checked")) {
        $("#page-box").hide().find('input, select').prop('disabled', true);
        $("#link-box").show().find('input, select').prop('disabled', false);
    } else if ($("#main-menu").is(":checked")) {
        $("#page-box").hide().find('input, select').prop('disabled', true);
        $("#link-box").hide().find('input, select').prop('disabled', true);
    }
}

        // Attach the change event to the radio buttons
        $(document).on('change', "input[name='menu_type']", handleMenuTypeChange);
        // Initial call to set the correct visibility on page load
        handleMenuTypeChange();
    });
</script>
@endpush
