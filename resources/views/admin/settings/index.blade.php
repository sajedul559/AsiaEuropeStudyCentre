@extends('admin.layouts.app')

@section('content')
    <div class="row">
        <form action="{{ route('settings.store') }}" method="post" class="custom-validation" enctype="multipart/form-data">
            @csrf
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label" for="site_title">Site Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="site_title" id="site_title" required
                                placeholder="Enter site title" value="{{ config('settings.site_title') }}">
                            @error('site_title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="site_title">Contact Us Phone <span
                                    class="text-danger">*</span></label>
                            <input type="mail" class="form-control" name="contact_phone" id="contact_phone" required
                                placeholder="Enter site title" value="{{ config('settings.contact_phone') }}">
                            @error('contact_phone')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="site_title">Contact Us Mail <span
                                    class="text-danger">*</span></label>
                            <input type="mail" class="form-control" name="contact_mail" id="contact_mail" required
                                placeholder="Enter site title" value="{{ config('settings.contact_mail') }}">
                            @error('contact_mail')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="site_title">Header Text <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="header_content" id="header_content" required
                                placeholder="Enter site title" value="{{ config('settings.header_content') }}">
                            @error('header_content')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="site_title">Footer Text <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="footer_content" id="footer_content" required
                                placeholder="Enter site title" value="{{ config('settings.footer_content') }}">
                            @error('footer_content')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                            <label class="mb-1 me-3">{{ __('Cookie Policy') }} <span
                                class="text-danger">*</span></label>
                            <input name="cookie_policy" {{ old('cookie_policy', config('settings.cookie_policy')) === 'active' ? 'checked' : '' }}

                                   class="form-check form-switch" type="checkbox" id="gather_helps_switch" switch="none" value="active">
                            <label class="form-label" for="gather_helps_switch" data-on-label="On" data-off-label="Off"></label>
                        </div>
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="mb-3">
                                    <label class="form-label">Site Logo <span class="text-danger">*</span></label><br>
                                    <label for="imgInp">
                                        <img src="{{ config('settings.site_logo') ? getStorageImage(config('settings.site_logo'), false, 'logo') : getDefaultLogo() }}"
                                            class="img-thumbnail img-64" id="site_logo_preview" />
                                    </label>
                                    <input type="file" name="site_logo" {{ config('settings.site_logo') ? '' : 'required' }}
                                        class="hdn-uploder image d-none" data-preview="site_logo_preview" id="imgInp"
                                        accept="image/*" />
                                    @error('site_logo')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="mb-3">
                                    <label class="form-label">Small Site Logo <span class="text-danger">*</span></label><br>
                                    <label for="small_site_logo">
                                        <img src="{{ config('settings.small_site_logo') ? getStorageImage(config('settings.small_site_logo'), false, 'wide_logo') : getDefaultWideLogo() }}"
                                            class="img-thumbnail img-64" id="small_site_logo_preview" />
                                    </label>
                                    <input type="file" name="small_site_logo"
                                        {{ config('settings.small_site_logo') ? '' : 'required' }} class="hdn-uploder image d-none"
                                        data-preview="small_site_logo_preview" id="small_site_logo" accept="image/*" />
                                    @error('small_site_logo')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="mb-3">
                                    <label class="form-label">Site Favicon <span class="text-danger">*</span></label><br>
                                    <label for="imgInpFavicom">
                                        <img src="{{ config('settings.site_favicon') ? getStorageImage(config('settings.site_favicon'), false, 'favicon') : getDefaultFavicon() }}"
                                            class="img-thumbnail img-64" id="site_favicon_preview" />
                                    </label>
                                    <input type="file" name="site_favicon"
                                        {{ config('settings.site_favicon') ? '' : 'required' }} class="hdn-uploder image d-none"
                                        data-preview="site_favicon_preview" id="imgInpFavicom" accept="image/*" />
                                    @error('site_favicon')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="mb-3">
                                    <label class="form-label">Default Logo <span class="text-danger">*</span></label><br>
                                    <label for="default_logo">
                                        <img src="{{ config('settings.default_logo') ? getStorageImage(config('settings.default_logo'), false, 'logo') : getDefaultLogo() }}"
                                            class="img-thumbnail img-64" id="default_logo_preview" />
                                    </label>
                                    <input type="file" name="default_logo"
                                        {{ config('settings.default_logo') ? '' : 'required' }} class="hdn-uploder image d-none"
                                        data-preview="default_logo_preview" id="default_logo" accept="image/*" />
                                    @error('default_logo')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>





                        <div class="card">
                            <div class="card-header">
                                <h5>Connect with us</h5>
                            </div>
                            <div class="card-body">
                                <!--- Contact Us -------->
                                <div class="col-sm-12">
                                    <div class="box-body mb-3">

                                        <div id="contact_with_module_group">
                                            <div class=" contact_with_module col-md-12 p-2">
                                                {{-- <div class="row">

                                                    <div class="form-group col-md-12 mb-2">
                                                        <label>Twitter </label>
                                                        <div>
                                                            <input type="text"
                                                                name="footer_section[socials][twitter][url]"
                                                                value="{{ config('settings.footer_section.socials.twitter.url') ?? '' }}" class="form-control"
                                                                placeholder="ex: https://www.twitter.com" />
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-12 mb-2">
                                                        <label>Facebook </label>
                                                        <div>
                                                            <input type="text"
                                                                name="footer_section[socials][facebook][url]"
                                                                value="{{ config('settings.footer_section.socials.facebook.url') ?? ''  }}" class="form-control"
                                                                placeholder="ex: https://www.facebook.com" />
                                                        </div>

                                                    </div>
                                                    <div class="form-group col-md-12 mb-2">
                                                        <label>Instagram </label>
                                                        <div>
                                                            <input type="text"
                                                                name="footer_section[socials][instagram][url]"
                                                                value="{{ config('settings.footer_section.socials.instagram.url') ?? ''  }}" class="form-control"
                                                                placeholder="ex: https://www.instagram.com" />
                                                        </div>

                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label>Youtube </label>
                                                        <div>
                                                            <input type="text"
                                                                name="footer_section[socials][youtube][url]"
                                                                value="{{ config('settings.footer_section.socials.youtube.url') ?? ''  }}" class="form-control"
                                                                placeholder="ex: https://www.youtube.com" />
                                                        </div>

                                                    </div>
                                                </div> --}}
                                 <div class="row">
                                    @php
                                        $socials = ['twitter', 'facebook', 'instagram', 'youtube'];
                                    @endphp

                                    @foreach ($socials as $social)
                                        @php
                                            $isActive = config('settings.footer_section.socials.' . $social . '.active') ?? false;
                                        @endphp

                                        <div class="form-group col-md-12 mb-3">
                                            <label class="form-label text-capitalize" for="toggle_{{ $social }}">
                                                {{ $social }}
                                            </label>

                                            <div class="d-flex align-items-center gap-3">
                                                <div class="form-check form-switch">
                                                    <input type="hidden" name="footer_section[socials][{{ $social }}][active]" value="0">
                                                    <input type="checkbox"
                                                        class="form-check-input toggle-social"
                                                        id="toggle_{{ $social }}"
                                                        data-label="#label_{{ $social }}"
                                                        name="footer_section[socials][{{ $social }}][active]"
                                                        value="1"
                                                        {{ $isActive ? 'checked' : '' }}>
                                                    <label class="form-check-label" id="label_{{ $social }}" for="toggle_{{ $social }}">
                                                        {{ $isActive ? 'Active' : 'Deactive' }}
                                                    </label>
                                                </div>

                                                <input type="text"
                                                    name="footer_section[socials][{{ $social }}][url]"
                                                    id="{{ $social }}_url"
                                                    class="form-control social-url-field"
                                                    value="{{ config('settings.footer_section.socials.' . $social . '.url') ?? '' }}"
                                                    placeholder="ex: https://www.{{ $social }}.com">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="form-group mt-1 mb-0">
                            <div>
                                <button type="submit" class="btn btn-primary waves-effect waves-light mr-1">
                                    <i class="fa fa-save"></i> Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('script')
    <script src="/libs/parsleyjs/parsley.min.js"></script>
    <script src="/js/pages/form-validation.init.js"></script>
    <script>
        $(function() {
            //image
            $(".image").change(function() {
                var preview = $(this).data('preview');
                readURL(this, preview);
            });
             $('.toggle-social').on('change', function () {
                const labelSelector = $(this).data('label');
                if ($(this).is(':checked')) {
                    $(labelSelector).text('Active');
                } else {
                    $(labelSelector).text('Deactive');
                }
            });

            $(document).on('click', '#office_location_module_add', function(e) {
                e.preventDefault()
                let recentCounter = $(".office_location_module").length;
                console.log('recentCounter', recentCounter)
                let html = `
                        <div class="office_location_module col-md-12 border border-primary p-2 mt-2">
                            <div class="row">
                                <div class="col-md-6">

                                    <div class="mb-3 row">
                                        <div class="col-md-10">
                                            <label for="image" class="form-label"> Image  (30
                                                x 30)</label>
                                            <input type="file" class="form-control image"
                                                name="footer_section[office_location][${recentCounter}][image]"
                                                accept="image/*">
                                        </div>

                                    </div>

                                </div>

                                <div class="form-group col-md-6">
                                    <label>location Name <span class="text-danger">*</span></label>
                                    <div>
                                        <input type="text" name="footer_section[office_location][${recentCounter}][location_name]" value="" class="form-control" placeholder="Location Name" >
                                    </div>

                                </div>

                            </div>
                            <div class="col-md-12 text-end">
                                <button class="btn btn-danger removeSliderItem"
                                onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().remove();}">Remove</button>
                            </div>
                        </div>
                    `;
                // console.log('data', html)
                $("#office_location_module_group").append(html);

            })

            $(document).on('click', '#contact_with_module_add', function(e) {
                e.preventDefault()
                let recentCounter = $(".contact_with_module").length;
                console.log('recentCounter', recentCounter)
                let html = `
                    <div class=" contact_with_module col-md-12 border border-primary p-2 mt-2">
                        <div class="row">
                            <div class="col-md-6">

                                <div class="mb-3 row">
                                    <div class="col-md-10">
                                        <label for="image" class="form-label"> Image  (30
                                            x 30)</label>
                                        <input type="file" class="form-control image"
                                            name="footer_section[contact_us][${recentCounter}][image]"
                                            accept="image/*">
                                    </div>
                                </div>

                            </div>

                            <div class="form-group col-md-6">
                                <label>Link URL <span class="text-danger">*</span></label>
                                <div>
                                    <input type="text" name="footer_section[contact_us][${recentCounter}][link_url]" value="" class="form-control" placeholder="Custom link" required>
                                </div>

                            </div>
                            <div class="form-group col-md-6">
                                <label>Is External URL <span class="text-danger">*</span></label>
                                <div>
                                    <input  class="is_external_url float-right" data-height="1" type="checkbox" name="footer_section[contact_us][${recentCounter}][is_external]" data-toggle="toggle" checked data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                                </div>
                            </div>
                            <div class="form-group col-md-6"">
                                <label>Is Target Blank <span class="text-danger">*</span></label>
                                <div>
                                    <input class="is_target_blank" class="float-right" data-height="1" type="checkbox"
                                    name="footer_section[contact_us][${recentCounter}][is_target_blank]" data-toggle="toggle" checked data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                                </div>
                            </div>


                        </div>
                        <div class="col-md-12 text-end">
                            <button class="btn btn-danger removeSliderItem"
                            onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().remove();}">Remove</button>
                        </div>
                    </div>
                    `;
                console.log('data', html)
                $("#contact_with_module_group").append(html);
                $('.is_external_url').bootstrapToggle();
                $('.is_target_blank').bootstrapToggle();
            })
        });

        function readURL(input, preview) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#' + preview).attr('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush
