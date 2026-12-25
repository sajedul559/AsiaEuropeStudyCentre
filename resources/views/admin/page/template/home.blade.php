@php
    $banner = ($page?->page_modules && $sections?->banner) ? $sections?->banner?->contents : null;
    $financial_overview = ($page?->page_modules && $sections?->financial_overview) ? $sections?->financial_overview?->contents : null;
    $how_gather_helps = ($page?->page_modules && $sections?->how_gather_helps) ? $sections?->how_gather_helps?->contents : null;
    $testimonial = ($page?->page_modules && $sections?->testimonial) ? $sections?->testimonial?->contents : null;
    $get_started = ($page?->page_modules && $sections?->get_started) ? $sections?->get_started?->contents : null;
    $gather_features = ($page?->page_modules && $sections?->gather_features) ? $sections?->gather_features?->contents : null;
    $gather_data = ($page?->page_modules && $sections?->gather_data) ? $sections?->gather_data?->contents : null;
    $trusted_by = ($page?->page_modules && $sections?->trusted_by) ? $sections?->trusted_by?->contents : null;
    $get_in_touch = ($page?->page_modules && $sections?->get_in_touch) ? $sections?->get_in_touch?->contents : null;
@endphp

<div class="row">
    <div class="col-lg-8 mr-2">
        <div class="card p-4">

            @include('admin.page.partials.page_info')
            <div class="form-group pb-2">
              <input type="hidden" name="status" value="{{ optional($page)->status ?? 'active' }}" class="form-control"
                  placeholder="Ex: page-status" />
            </div>

            <div class="accordion" id="accordionExample">

                {{-- Get about us section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="bannerHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#banner" aria-expanded="false"
                                aria-controls="banner">
                            {{ __('Banner') }}
                        </button>
                    </h2>
                    <div id="banner" class="accordion-collapse collapse"
                         aria-labelledby="bannerHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Sub Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[banner][sub_title]"
                                       value="{{ old('sections.banner.sub_title', $banner['sub_title']??'') }}" class="form-control"
                                       placeholder="Sub Title...">
                                @error('sections.banner.sub_title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[banner][title]"
                                       value="{{ old('sections.banner.title', $banner['title']??'') }}" class="form-control"
                                       placeholder="Title...">
                                @error('sections.banner.title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Description') }} <span class="error"></span>
                                </label>

                                <textarea name="sections[banner][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ old('sections.banner.description', $banner['description']??'') }}</textarea>
                                @error('sections.banner.description]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('First Button Text') }}</label>
                                    <input class="form-control" name="sections[banner][first_button_txt]" type="text"
                                        value="{{old('sections.banner.first_button_txt', $banner['first_button_txt']??'') }}"
                                        placeholder="{{ __('Enter First Button Text') }}">
                                </div>
                            </div>

                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('First Button Link') }}</label>
                                    <input class="form-control" name="sections[banner][first_button_link]" type="text"
                                        value="{{ old('sections.banner.first_button_link', $banner['first_button_link']??'') }}"
                                        placeholder="{{ __('Enter First Button Link') }}">
                                </div>
                            </div>

                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Second Button Text') }}</label>
                                    <input class="form-control" name="sections[banner][second_button_txt]" type="text"
                                        value="{{old('sections.banner.second_button_txt', $banner['second_button_txt']??'')  }}"
                                        placeholder="{{ __('Enter Second Button Text') }}">
                                </div>
                            </div>

                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Second Button Link') }}</label>
                                    <input class="form-control" name="sections[banner][second_button_link]" type="text"
                                        value="{{ old('sections.banner.second_button_link', $banner['second_button_link']??'') }}"
                                        placeholder="{{ __('Enter Second Button Link') }}">
                                </div>
                            </div>
                            <div class="form-group p-2">
                                <label>{{ __('Image') }}</label>
                                <small>{{ __('(Image size(648x510))') }}</small>
                                <div class="row">
                                    <div class="col-lg-8 col-md-12 col p-0">
                                        <div class="ic-form-group position-relative">
                                            <input type="file" id="uploadFile"
                                                   class="f-input form-control image_pick"
                                                   data-image-for="banner_img" name="sections[banner][img]"
                                                   accept="image/*">
                                        </div>
                                        @error('sections.banner.img')
                                        <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="col-lg-4 col-md-6">
                                        <input type="hidden" name="sections[banner][old_img]"
                                            value="{{ $banner['img'] ?? '' }}" />
                                        <img class="img-64 mt-0 mt-md-0"
                                             src="{{ getFileUrl(old('sections.banner.img', $banner['img']??'')) }}"
                                             id="banner_img" alt="banner_img">
                                    </div>

                                </div>
                            </div>



                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[banner][status]"
                                       {{ old('sections.banner.status', $banner['status']??'') == 'active' ? 'checked' : '' }}
                                       class="form-check form-switch" type="checkbox" id="banner_switch" switch="none" value="active">
                                <label class="form-label" for="banner_switch" data-on-label="On" data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>
                @php
                if (!empty($financial_overview['user_count_title'])) {
                    $financial_overview['user_count_title'] = preg_replace('/<span>(.*?)<\/span>/', '*$1*', $financial_overview['user_count_title']);
                }
                @endphp

                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="financialOverviewHeading">
                        <button class="accordion-button collapsed bg-light text-dark fw-bold" type="button"
                                data-bs-toggle="collapse" data-bs-target="#financialOverviewSectionCollapse"
                                aria-expanded="false" aria-controls="financialOverviewSectionCollapse">
                            {{ __('Financial overview') }}
                        </button>
                    </h2>
                    <div id="financialOverviewSectionCollapse" class="accordion-collapse collapse"
                         aria-labelledby="financialOverviewHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">

                            <div class="form-group pb-4">
                                <label>{{ __('Image') }}</label>
                                <small>{{ __('(Image size(621 X 463))') }}</small>
                                <div class="row">
                                    <div class="col-lg-8 col-md-12 col p-0">
                                        <div class="ic-form-group position-relative">
                                            <input type="file" id="uploadFile"
                                                   class="f-input form-control image_pick"
                                                   data-image-for="financial_img" name="sections[financial_overview][img]"
                                                   accept="image/*">
                                        </div>
                                        @error('sections.financial_overview.img')
                                        <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    @if(isset($financial_overview['img']))
                                    <div class="col-lg-4 col-md-6">
                                        <input type="hidden" name="sections[financial_overview][old_img]"
                                        value="{{ $financial_overview['img'] }}" />
                                        <img class="img-64 mt-0 mt-md-0"
                                             src="{{ getFileUrl(old('sections.financial_overview.img', $financial_overview['img']??'')) }}"
                                             id="financial_img" alt="financial_img">
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[financial_overview][title]"
                                       value="{{ old('sections.financial_overview.title', $financial_overview['title']??'') }}" class="form-control"
                                       placeholder="Title...">
                                @error('sections.financial_overview.title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Description') }} <span class="error"></span>
                                </label>

                                <textarea name="sections[financial_overview][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ old('sections.financial_overview.description', $financial_overview['description']??'') }}</textarea>
                                @error('sections.financial_overview.description]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>


                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="financial_overview_module_group">
                                    @if (isset($financial_overview['items']) && is_array($financial_overview['items']))
                                        @php($sl = 0)
                                        @foreach ($financial_overview['items'] as $item_data)
                                            <div class="financial_overview_module border rounded p-3 mb-3">

                                                {{-- Delete Button Top Right --}}
                                                <div class="d-flex justify-content-end">
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="if (confirm('Are you sure?')) { $(this).closest('.financial_overview_module').remove(); }">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>

                                                {{-- User Image Field --}}
                                                <div class="row form-group mb-3">
                                                    <div class="col-sm-6">
                                                        <label class="d-block">User Image</label>
                                                        <input name="sections[financial_overview][items][{{ $sl }}][img]" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">
                                                        @if (isset($item_data['img']))
                                                            <input type="hidden" class="form-control"
                                                                name="sections[financial_overview][items][{{ $sl }}][old_img]"
                                                                value="{{ $item_data['img'] }}">
                                                            <img width="32" height="32"
                                                                src="{{ getFileUrl(old('sections.financial_overview.items.'.$sl.'.img', $item_data['img'] ?? '')) }}"
                                                                alt="image">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            @php($sl++)
                                        @endforeach
                                    @endif
                                </div>

                                {{-- Add Button --}}
                                <div class="form-group col-sm-12 p-0">
                                    <button type="button" id="financial_overview_module" onclick="financialOverview()" class="btn btn-sm btn-success">
                                        <i class="fa fa-plus-circle"></i> Add Item
                                    </button>
                                </div>
                            </div>


                            <div class="form-group pb-4">
                                <label>
                                    {{ __('User count title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[financial_overview][user_count_title]"
                                       value="{{ old('sections.financial_overview.user_count_title', $financial_overview['user_count_title']??'') }}" class="form-control"
                                       placeholder="Title...">
                                <small>put as like as *25k+* Happy users</small>
                                @error('sections.financial_overview.user_count_title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Button Text') }}</label>
                                    <input class="form-control" name="sections[financial_overview][first_button_txt]" type="text"
                                        value="{{old('sections.financial_overview.first_button_txt', $financial_overview['first_button_txt']??'') }}"
                                        placeholder="{{ __('Enter Button Text') }}">
                                </div>
                            </div>

                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Button Link') }}</label>
                                    <input class="form-control" name="sections[financial_overview][first_button_link]" type="text"
                                        value="{{ old('sections.financial_overview.first_button_link', $financial_overview['first_button_link']??'') }}"
                                        placeholder="{{ __('Enter Button Link') }}">
                                </div>
                            </div>
                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[financial_overview][status]"
                                       {{ old('sections.financial_overview.status', $financial_overview['status']??'') == 'active' ? 'checked' : '' }}
                                       class="form-check form-switch" type="checkbox" id="financial_switch" switch="none" value="active">
                                <label class="form-label" for="financial_switch" data-on-label="On" data-off-label="Off"></label>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- NY state exam section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="howGatherHelpsSectionHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#howGatherHelpsSection" aria-expanded="false"
                                aria-controls="howGatherHelpsSection">
                            {{ __('How Gather Helps section') }}
                        </button>
                    </h2>
                    <div id="howGatherHelpsSection" class="accordion-collapse collapse"
                         aria-labelledby="howGatherHelpsSectionHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[how_gather_helps][title]"
                                       value="{{ old('sections.how_gather_helps.title', $how_gather_helps['title']??'') }}" class="form-control"
                                       placeholder="Title...">
                                @error('sections.how_gather_helps.title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Sub Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[how_gather_helps][sub_title]"
                                       value="{{ old('sections.how_gather_helps.sub_title', $how_gather_helps['sub_title']??'') }}" class="form-control"
                                       placeholder="Sub Title...">
                                @error('sections.how_gather_helps.sub_title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Description') }} <span class="error"></span>
                                </label>

                                <textarea name="sections[how_gather_helps][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ old('sections.how_gather_helps.description', $how_gather_helps['description']??'') }}</textarea>
                                @error('sections.how_gather_helps.description]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group p-2">
                                <label>{{ __('Thumbnail') }}</label>
                                <small>{{ __('(Thumbnail size(1296x600))') }}</small>
                                <div class="row">
                                    <div class="col-lg-8 col-md-12 col p-0 mt-3">
                                        <div class="ic-form-group position-relative">
                                            <input type="file" id="uploadFile"
                                                   class="f-input form-control image_pick"
                                                   data-image-for="how_gather_helps_img" name="sections[how_gather_helps][img]"
                                                   accept="image/*">
                                        </div>
                                        @error('sections.how_gather_helps.img')
                                        <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="col-lg-4 col-md-6">
                                        <input type="hidden" name="sections[how_gather_helps][old_img]"
                                            value="{{ $how_gather_helps['img'] ?? '' }}" />
                                        <img class="img-64 mt-0 mt-md-0"
                                             src="{{ getFileUrl(old('sections.how_gather_helps.img', $how_gather_helps['img']??'')) }}"
                                             id="how_gather_helps_img" alt="how_gather_helps_img">
                                    </div>

                                </div>
                            </div>
                            <div class="form-group pb-4">
                                <label>{{ __('Video') }}</label>
                                {{-- <small>{{ __('(Image size(621 X 463))') }}</small> --}}
                                <div class="row">
                                    <div class="col-lg-8 col-md-12 col p-0">
                                        <div class="ic-form-group position-relative">
                                            <input type="file" id="uploadFile"
                                                   class="f-input form-control image_pick m-2"
                                                   data-image-for="gather_helps_video" name="sections[how_gather_helps][video]"
                                                   accept="video/*">
                                        </div>
                                        @error('sections.how_gather_helps.video]')
                                        <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <span id="existingFileName" class="text-muted mt-2">
                                        {{ __('Existing file name: ') }}
                                        {{ getOriginalFileName(old('sections.how_gather_helps.video', $how_gather_helps['video'] ?? '')) }}
                                    </span>
                                    @if(isset($how_gather_helps['video']))
                                    <input type="hidden" name="sections[how_gather_helps][old_video]"
                                        value="{{ $how_gather_helps['video'] }}" />
                                    <div class="col-lg-4 col-md-6">
                                        <video width="100%" width="64" height="64" controls>
                                            <source src="{{ getFileUrl(old('sections.how_gather_helps.video', $how_gather_helps['video'] ?? '')) }}"
                                                    type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                   @endif

                                </div>
                            </div>
                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Button Text') }}</label>
                                    <input class="form-control" name="sections[how_gather_helps][button_txt]" type="text"
                                        value="{{old('sections.how_gather_helps.button_txt', $how_gather_helps['button_txt']??'') }}"
                                        placeholder="{{ __('Enter Button Text') }}">
                                </div>
                            </div>

                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Button Link') }}</label>
                                    <input class="form-control" name="sections[how_gather_helps][button_link]" type="text"
                                        value="{{ old('sections.how_gather_helps.button_link', $how_gather_helps['button_link']??'') }}"
                                        placeholder="{{ __('Enter Button Link') }}">
                                </div>
                            </div>
                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[how_gather_helps][status]"
                                       {{ old('sections.how_gather_helps.status', $how_gather_helps['status']??'') == 'active' ? 'checked' : '' }}
                                       class="form-check form-switch" type="checkbox" id="gather_helps_switch" switch="none" value="active">
                                <label class="form-label" for="gather_helps_switch" data-on-label="On" data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SAT exam section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="testimonialSectionHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#testimonialSection" aria-expanded="false"
                                aria-controls="testimonialSection">
                            {{ __('Testimonial section') }}
                        </button>
                    </h2>
                    <div id="testimonialSection" class="accordion-collapse collapse"
                         aria-labelledby="testimonialSectionHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[testimonial][title]"
                                       value="{{ old('sections.testimonial.title', $testimonial['title']??'') }}" class="form-control"
                                       placeholder="Title...">
                                @error('sections.testimonial.title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[testimonial][status]"
                                       {{ old('sections.testimonial.status', $testimonial['status']??'') == 'active' ? 'checked' : '' }}
                                       class="form-check form-switch" type="checkbox" id="testimonial_switch" switch="none" value="active">
                                <label class="form-label" for="testimonial_switch" data-on-label="On" data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SHAT exam section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="getStartedSectionHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#getStartedSection" aria-expanded="false"
                                aria-controls="getStartedSection">
                            {{ __('Get started section') }}
                        </button>
                    </h2>
                    <div id="getStartedSection" class="accordion-collapse collapse"
                         aria-labelledby="getStartedSectionHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[get_started][title]"
                                       value="{{ old('sections.get_started.title', $get_started['title']??'') }}" class="form-control"
                                       placeholder="Title...">
                                @error('sections.get_started.title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Button Text') }}</label>
                                    <input class="form-control" name="sections[get_started][first_button_txt]" type="text"
                                        value="{{old('sections.get_started.first_button_txt', $get_started['first_button_txt']??'') }}"
                                        placeholder="{{ __('Enter Button Text') }}">
                                </div>
                            </div>

                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Button Link') }}</label>
                                    <input class="form-control" name="sections[get_started][first_button_link]" type="text"
                                        value="{{ old('sections.get_started.first_button_link', $get_started['first_button_link']??'') }}"
                                        placeholder="{{ __('Enter Button Link') }}">
                                </div>
                            </div>
                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="get_started_module_group">
                                    @if (isset($get_started['items']) && is_array($get_started['items']))
                                        @php($sl = 0)
                                        @foreach ($get_started['items'] as $item_data)
                                            <div class="get_started_module border rounded p-3 mb-3">

                                                {{-- Delete Button Top Right --}}
                                                <div class="d-flex justify-content-end">
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="if (confirm('Are you sure?')) { $(this).closest('.get_started_module').remove(); }">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>

                                                {{-- Icon --}}
                                                <div class="row form-group mb-3">
                                                    <div class="col-sm-6">
                                                        <label class="d-block">Icon</label>
                                                        <input type="file" name="sections[get_started][items][{{ $sl }}][img]">
                                                    </div>
                                                    <div class="col-sm-4 p-0">
                                                        @if (isset($item_data['img']))
                                                            <input type="hidden" name="sections[get_started][items][{{ $sl }}][old_img]" value="{{ $item_data['img'] }}" />
                                                            <img width="32" height="32"
                                                                src="{{ getFileUrl(old('sections.get_started.items.' . $sl . '.img', $item_data['img'] ?? '')) }}"
                                                                alt="image">
                                                        @endif
                                                    </div>
                                                </div>

                                                {{-- Background Color --}}
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12">
                                                        <label class="w-100">
                                                            Background Color
                                                            <span class="float-right">
                                                                <input type="checkbox"
                                                                    name="sections[get_started][items][{{ $sl }}][bg_color_default]"
                                                                    {{ empty($item_data['bg_color']) ? 'checked' : '' }}> Default
                                                            </span>
                                                        </label>
                                                        <input type="color" name="sections[get_started][items][{{ $sl }}][bg_color]"
                                                            value="{{ $item_data['bg_color'] ?? '' }}"
                                                            class="form-control" placeholder="Enter Color">
                                                    </div>
                                                </div>

                                                {{-- Name --}}
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12">
                                                        <label class="d-block">Name</label>
                                                        <input type="text" name="sections[get_started][items][{{ $sl }}][name]"
                                                            value="{{ $item_data['name'] ?? '' }}"
                                                            class="form-control" placeholder="Enter Name">
                                                    </div>
                                                </div>

                                                {{-- Description --}}
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12">
                                                        <label class="d-block">Description</label>
                                                        <textarea name="sections[get_started][items][{{ $sl }}][description]"
                                                            class="form-control" rows="4"
                                                            placeholder="Enter Description">{{ $item_data['description'] ?? '' }}</textarea>
                                                    </div>
                                                </div>

                                            </div>
                                            @php($sl++)
                                        @endforeach
                                    @endif
                                </div>

                                {{-- Add New Button --}}
                                <div class="form-group col-sm-12 p-0">
                                    <button type="button" id="get_started_module" onclick="getStarted()" class="btn btn-sm btn-success">
                                        <i class="fa fa-plus-circle"></i> Add Item
                                    </button>
                                </div>
                            </div>

                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[get_started][status]"
                                       {{ old('sections.get_started.status', $get_started['status']??'') == 'active' ? 'checked' : '' }}
                                       class="form-check form-switch" type="checkbox" id="get_started_switch" switch="none" value="active">
                                <label class="form-label" for="get_started_switch" data-on-label="On" data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Our Approach section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="gatherFeaturesSectionHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#gatherFeaturesSection" aria-expanded="false"
                                aria-controls="gatherFeaturesSection">
                            {{ __('Gather Features section') }}
                        </button>
                    </h2>
                    <div id="gatherFeaturesSection" class="accordion-collapse collapse"
                         aria-labelledby="gatherFeaturesSectionHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[gather_features][title]"
                                       value="{{ old('sections.gather_features.title', $gather_features['title']??'') }}" class="form-control"
                                       placeholder="Title...">
                                @error('sections.gather_features.title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Sub Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[gather_features][sub_title]"
                                       value="{{ old('sections.gather_features.sub_title', $gather_features['sub_title']??'') }}" class="form-control"
                                       placeholder="Sub Title...">
                                @error('sections.gather_features.sub_title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="gather_features_module_group">
                                    @if (isset($gather_features['items']) && is_array($gather_features['items']))
                                        @php($sl = 0)
                                        @foreach ($gather_features['items'] as $item_data)
                                            <div class="gather_features_module border rounded p-3 mb-3">

                                                {{-- Delete Button Top Right --}}
                                                <div class="d-flex justify-content-end">
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="if (confirm('Are you sure?')) { $(this).closest('.gather_features_module').remove(); }">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>

                                                {{-- Icon --}}
                                                <div class="row form-group mb-3">
                                                    <div class="col-sm-6">
                                                        <label class="d-block">Icon</label>
                                                        <input name="sections[gather_features][items][{{ $sl }}][img]" class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">
                                                        @if (isset($item_data['img']))
                                                            <input type="hidden" name="sections[gather_features][items][{{ $sl }}][old_img]"
                                                                value="{{ $item_data['img'] }}" />
                                                            <img width="32" height="32"
                                                                src="{{ getFileUrl(old('sections.gather_features.items.' . $sl . '.img', $item_data['img'] ?? '')) }}"
                                                                alt="image">
                                                        @endif
                                                    </div>
                                                </div>

                                                {{-- Name --}}
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12">
                                                        <label class="d-block">Name</label>
                                                        <input name="sections[gather_features][items][{{ $sl }}][name]"
                                                            class="form-control" type="text"
                                                            value="{{ old('sections.gather_features.items.'.$sl.'.name', $item_data['name'] ?? '') }}"
                                                            placeholder="Enter Name">
                                                    </div>
                                                </div>

                                                {{-- Description --}}
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12">
                                                        <label class="d-block">Description</label>
                                                        <textarea name="sections[gather_features][items][{{ $sl }}][description]" class="form-control"
                                                            rows="4"
                                                            placeholder="Enter Description">{{ old('sections.gather_features.items.' . $sl . '.description', $item_data['description'] ?? '') }}</textarea>
                                                    </div>
                                                </div>

                                            </div>
                                            @php($sl++)
                                        @endforeach
                                    @endif
                                </div>

                                {{-- Add New Button --}}
                                <div class="form-group col-sm-12 p-0">
                                    <button type="button" id="gather_features_module" onclick="gatherFeature()" class="btn btn-sm btn-success">
                                        <i class="fa fa-plus-circle"></i> Add Item
                                    </button>
                                </div>
                            </div>

                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[gather_features][status]"
                                       {{ old('sections.gather_features.status', $gather_features['status']??'') == 'active' ? 'checked' : '' }}
                                       class="form-check form-switch" type="checkbox" id="gather_feature_switch" switch="none" value="active">
                                <label class="form-label" for="gather_feature_switch" data-on-label="On" data-off-label="Off"></label>
                            </div>


                        </div>
                    </div>
                </div>

                {{-- Our Approach section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="gatherDataSectionHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#gatherDataSection" aria-expanded="false"
                                aria-controls="gatherDataSection">
                            {{ __('Gather Data section') }}
                        </button>
                    </h2>
                    <div id="gatherDataSection" class="accordion-collapse collapse"
                         aria-labelledby="gatherDataSectionHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[gather_data][title]"
                                       value="{{ old('sections.gather_data.title', $gather_data['title']??'') }}" class="form-control"
                                       placeholder="Title...">
                                @error('sections.gather_data.title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="gather_data_module_group">
                                    @if (isset($gather_data['items']) && is_array($gather_data['items']))
                                        @php($sl = 0)
                                        @foreach ($gather_data['items'] as $item_data)
                                            <div class="gather_data_module border rounded p-3 mb-3">

                                                {{-- Delete Button --}}
                                                <div class="d-flex justify-content-end">
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="if (confirm('Are You Sure?')) { $(this).closest('.gather_data_module').remove(); }">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>

                                                {{-- Data Field --}}
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12">
                                                        <label class="d-block">Data</label>
                                                        <input name="sections[gather_data][items][{{ $sl }}][data]"
                                                            value="{{ old('sections.gather_data.items.'.$sl.'.data', $item_data['data'] ?? '') }}"
                                                            class="form-control" type="text" placeholder="Enter Data">
                                                    </div>
                                                </div>

                                                {{-- Name Field --}}
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12">
                                                        <label class="d-block">Name</label>
                                                        <input name="sections[gather_data][items][{{ $sl }}][name]"
                                                            value="{{ old('sections.gather_data.items.'.$sl.'.name', $item_data['name'] ?? '') }}"
                                                            class="form-control" type="text" placeholder="Enter Name">
                                                    </div>
                                                </div>
                                            </div>
                                            @php($sl++)
                                        @endforeach
                                    @endif
                                </div>

                                {{-- Add New Button --}}
                                <div class="form-group col-sm-12 p-0">
                                    <button type="button" id="gather_data_module" onclick="gatherData()" class="btn btn-sm btn-success">
                                        <i class="fa fa-plus-circle"></i> Add Item
                                    </button>
                                </div>
                            </div>

                            <div class="form-group pb-4">


                                <div class="form-group pb-4">
                                    <label>{{ __('Logo') }}</label>
                                    <small>{{ __('(Image size(208 X 61))') }}</small>
                                    <div class="row">
                                        <div class="col-lg-8 col-md-12 col p-0">
                                            <div class="ic-form-group position-relative">
                                                <input type="file" id="uploadFile"
                                                       class="f-input form-control image_pick"
                                                       data-image-for="gather_data_img" name="sections[gather_data][img]"
                                                       accept="image/*">
                                            </div>
                                            @error('sections.gather_data.img')
                                            <p class="error">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        @if(isset($gather_data['img']))
                                        <div class="col-lg-4 col-md-6">
                                            <input type="hidden" name="sections[gather_data][old_img]"
                                                   value="{{ $gather_data['img'] }}" />
                                            <img class="img-64 mt-0 mt-md-0"
                                                 src="{{ getFileUrl(old('sections.gather_data.img', $gather_data['img']??'')) }}"
                                                 id="gather_data_img" alt="gather_data_img">
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[gather_data][status]"
                                       {{ old('sections.gather_data.status', $gather_data['status']??'') == 'active' ? 'checked' : '' }}
                                       class="form-check form-switch" type="checkbox" id="gather_data_switch" switch="none" value="active">
                                <label class="form-label" for="gather_data_switch" data-on-label="On" data-off-label="Off"></label>
                            </div>


                        </div>
                    </div>
                </div>

                {{-- Our deliver section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="trustedBySectionHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#trustedBySection" aria-expanded="false"
                                aria-controls="trustedBySection">
                            {{ __('Trusted by section') }}
                        </button>
                    </h2>
                    <div id="trustedBySection" class="accordion-collapse collapse"
                         aria-labelledby="trustedBySectionHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[trusted_by][title]"
                                       value="{{ old('sections.trusted_by.title', $trusted_by['title']??'') }}" class="form-control"
                                       placeholder="Title...">
                                @error('sections.trusted_by.title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="trusted_by_module_group">
                                    @if (isset($trusted_by['items']) && is_array($trusted_by['items']))
                                        @php($sl = 0)
                                        @foreach ($trusted_by['items'] as $item_data)
                                            <div class="trusted_by_module border rounded p-3 mb-3">

                                                {{-- Delete Button --}}
                                                <div class="d-flex justify-content-end">
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="if (confirm('Are You Sure?')) { $(this).closest('.trusted_by_module').remove(); }">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>

                                                {{-- Image Field --}}
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-6">
                                                        <label class="d-block">Image</label>
                                                        <input name="sections[trusted_by][items][{{ $sl }}][img]" class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">
                                                        @if (isset($item_data['img']))
                                                            <input name="sections[trusted_by][items][{{ $sl }}][old_img]"
                                                                value="{{ $item_data['img'] }}" class="form-control" type="hidden">
                                                            <img width="32" height="32"
                                                                src="{{ getFileUrl(old('sections.trusted_by.items.'.$sl.'.img', $item_data['img'] ?? '')) }}"
                                                                alt="image">
                                                        @endif
                                                    </div>
                                                </div>

                                            </div>
                                            @php($sl++)
                                        @endforeach
                                    @endif
                                </div>

                                {{-- Add New Button --}}
                                <div class="form-group col-sm-12 p-0">
                                    <button type="button" id="trusted_by_module" onclick="trustedBy()" class="btn btn-sm btn-success">
                                        <i class="fa fa-plus-circle"></i> Add Item
                                    </button>
                                </div>
                            </div>

                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[trusted_by][status]"
                                       {{ old('sections.trusted_by.status', $trusted_by['status']??'') == 'active' ? 'checked' : '' }}
                                       class="form-check form-switch" type="checkbox" id="trusted_by_switch" switch="none" value="active">
                                <label class="form-label" for="trusted_by_switch" data-on-label="On" data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Faq section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="getInTouchHeading">
                        <button class="accordion-button collapsed bg-light text-dark fw-bold" type="button"
                                data-bs-toggle="collapse" data-bs-target="#getInTouchSectionCollapse" aria-expanded="false"
                                aria-controls="getInTouchSectionCollapse">
                            {{ __('Get In Touch section') }}
                        </button>
                    </h2>
                    <div id="getInTouchSectionCollapse" class="accordion-collapse collapse" aria-labelledby="getInTouchHeading"
                         data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[get_in_touch][title]"
                                       value="{{ old('sections.get_in_touch.title', $get_in_touch['title']??'') }}" class="form-control"
                                       placeholder="Title...">
                                @error('sections.get_in_touch.title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Form Label Name') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[get_in_touch][form_label_name]"
                                       value="{{ old('sections.get_in_touch.form_label_name', $get_in_touch['form_label_name']??'') }}" class="form-control"
                                       placeholder="Sub Title...">
                                @error('sections.get_in_touch.form_label_name]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Address') }} <span class="error"></span>
                                </label>
                                <input type="text" name="sections[get_in_touch][address]"
                                       value="{{ old('sections.get_in_touch.address', $get_in_touch['address']??'') }}" class="form-control"
                                       placeholder="Enter Address...">
                                @error('sections.get_in_touch.address')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Phone') }} <span class="error"></span>
                                </label>
                                <input type="text" name="sections[get_in_touch][phone]"
                                       value="{{ old('sections.get_in_touch.phone', $get_in_touch['phone']??'') }}" class="form-control"
                                       placeholder="Enter Phone Number...">
                                @error('sections.get_in_touch.phone')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Email') }} <span class="error"></span>
                                </label>
                                <input type="email" name="sections[get_in_touch][email]"
                                       value="{{ old('sections.get_in_touch.email', $get_in_touch['email']??'') }}" class="form-control"
                                       placeholder="Enter Email Address...">
                                @error('sections.get_in_touch.email')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Follow icon label name') }} <span class="error"></span>
                                </label>
                                <input type="text" name="sections[get_in_touch][follow_icon_label]"
                                       value="{{ old('sections.get_in_touch.follow_icon_label', $get_in_touch['follow_icon_label']??'') }}" class="form-control"
                                       placeholder="Enter follow icon label name ...">
                                @error('sections.get_in_touch.follow_icon_label')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                     <div class="form-group pb-4">
    <label for="twitter_toggle">Twitter URL</label>
    <div class="form-check form-switch d-flex align-items-center gap-3">
        <input type="hidden" name="sections[get_in_touch][twitter_enabled]" value="0" />
        <input
            type="checkbox"
            id="twitter_toggle"
            class="form-check-input toggle-checkbox"
            data-label="#twitter_status"
            name="sections[get_in_touch][twitter_enabled]"
            value="1"
            {{ old('sections.get_in_touch.twitter_enabled', $get_in_touch['twitter_enabled'] ?? true) ? 'checked' : '' }}
        >
        <label id="twitter_status" class="form-check-label">
            {{ old('sections.get_in_touch.twitter_enabled', $get_in_touch['twitter_enabled'] ?? true) ? 'Active' : 'Deactive' }}
        </label>
        <input
            type="url"
            id="twitter_url"
            name="sections[get_in_touch][twitter_url]"
            value="{{ old('sections.get_in_touch.twitter_url', $get_in_touch['twitter_url'] ?? '') }}"
            class="form-control"
            placeholder="Ex: https://twitter.com"
        >
    </div>
</div>

<div class="form-group pb-4">
    <label for="facebook_toggle">Facebook URL</label>
    <div class="form-check form-switch d-flex align-items-center gap-3">
        <input type="hidden" name="sections[get_in_touch][facebook_enabled]" value="0" />
        <input
            type="checkbox"
            id="facebook_toggle"
            class="form-check-input toggle-checkbox"
            data-label="#facebook_status"
            name="sections[get_in_touch][facebook_enabled]"
            value="1"
            {{ old('sections.get_in_touch.facebook_enabled', $get_in_touch['facebook_enabled'] ?? true) ? 'checked' : '' }}
        >
        <label id="facebook_status" class="form-check-label">
            {{ old('sections.get_in_touch.facebook_enabled', $get_in_touch['facebook_enabled'] ?? true) ? 'Active' : 'Deactive' }}
        </label>
        <input
            type="url"
            id="facebook_url"
            name="sections[get_in_touch][facebook_url]"
            value="{{ old('sections.get_in_touch.facebook_url', $get_in_touch['facebook_url'] ?? '') }}"
            class="form-control"
            placeholder="Ex: https://www.facebook.com"
        >
    </div>
</div>

<div class="form-group pb-4">
    <label for="instagram_toggle">Instagram URL</label>
    <div class="form-check form-switch d-flex align-items-center gap-3">
        <input type="hidden" name="sections[get_in_touch][instagram_enabled]" value="0" />
        <input
            type="checkbox"
            id="instagram_toggle"
            class="form-check-input toggle-checkbox"
            data-label="#instagram_status"
            name="sections[get_in_touch][instagram_enabled]"
            value="1"
            {{ old('sections.get_in_touch.instagram_enabled', $get_in_touch['instagram_enabled'] ?? true) ? 'checked' : '' }}
        >
        <label id="instagram_status" class="form-check-label">
            {{ old('sections.get_in_touch.instagram_enabled', $get_in_touch['instagram_enabled'] ?? true) ? 'Active' : 'Deactive' }}
        </label>
        <input
            type="url"
            id="instagram_url"
            name="sections[get_in_touch][instagram_url]"
            value="{{ old('sections.get_in_touch.instagram_url', $get_in_touch['instagram_url'] ?? '') }}"
            class="form-control"
            placeholder="Ex: https://www.instagram.com"
        >
    </div>
</div>

<div class="form-group pb-4">
    <label for="youtube_toggle">YouTube URL</label>
    <div class="form-check form-switch d-flex align-items-center gap-3">
        <input type="hidden" name="sections[get_in_touch][youtube_enabled]" value="0" />
        <input
            type="checkbox"
            id="youtube_toggle"
            class="form-check-input toggle-checkbox"
            data-label="#youtube_status"
            name="sections[get_in_touch][youtube_enabled]"
            value="1"
            {{ old('sections.get_in_touch.youtube_enabled', $get_in_touch['youtube_enabled'] ?? true) ? 'checked' : '' }}
        >
        <label id="youtube_status" class="form-check-label">
            {{ old('sections.get_in_touch.youtube_enabled', $get_in_touch['youtube_enabled'] ?? true) ? 'Active' : 'Deactive' }}
        </label>
        <input
            type="url"
            id="youtube_url"
            name="sections[get_in_touch][youtube_url]"
            value="{{ old('sections.get_in_touch.youtube_url', $get_in_touch['youtube_url'] ?? '') }}"
            class="form-control"
            placeholder="Ex: https://www.youtube.com"
        >
    </div>
</div>



                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[get_in_touch][status]"
                                       {{ old('sections.get_in_touch.status', $get_in_touch['status']??'') == 'active' ? 'checked' : '' }}
                                       class="form-check form-switch" type="checkbox" id="get_in_touch_switch" switch="none" value="active">
                                <label class="form-label" for="get_in_touch_switch" data-on-label="On" data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div> <!-- end col -->

    <div class="col-lg-4 p-0">
        {{-- @if(isset($page) && $page->template_id !== 1) --}}
            @include('admin.page.partials.page_template')
        {{-- @endif --}}

        @include('admin.page.partials.page_meta')
    </div>
</div>




