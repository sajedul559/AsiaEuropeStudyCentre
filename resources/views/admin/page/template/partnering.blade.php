@php
    $banner = ($page?->page_modules && $sections?->banner) ? $sections?->banner?->contents : null;
    $card = ($page?->page_modules && $sections?->card) ? $sections?->card?->contents : null;
    $how_gather_helps = ($page?->page_modules && $sections?->how_gather_helps) ? $sections?->how_gather_helps?->contents : null;
    $testimonial = ($page?->page_modules && $sections?->testimonial) ? $sections?->testimonial?->contents : null;
   
@endphp
<div class="row">
    <div class="col-lg-8 mr-2">
        <div class="card p-4">

            @include('admin.page.partials.page_info')

            <div class="accordion" id="accordionExample">

                {{-- Banner section section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="bannerHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#banner" aria-expanded="false"
                            aria-controls="banner">
                            {{ __('Banner') }}
                        </button>
                    </h2>
                    <div id="banner" class="accordion-collapse collapse" aria-labelledby="bannerHeading"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[banner][title]"
                                    value="{{ old('sections.banner.title', $banner['title'] ?? '') }}" class="form-control"
                                    placeholder="Title...">
                                @error('sections.banner.title]')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Sub Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[banner][sub_title]"
                                    value="{{ old('sections.banner.sub_title', $banner['sub_title'] ?? '') }}" class="form-control"
                                    placeholder="sub Title...">
                                @error('sections.banner.sub_title]')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group p-2">
                                <label>{{ __('Image') }}</label>
                                <small>{{ __('(Image size(1320x500))') }}</small>
                                <div class="row">
                                    <div class="col-lg-8 col-md-12 col p-0">
                                        <div class="ic-form-group position-relative">
                                            <input type="file" id="uploadFile"
                                                class="f-input form-control image_pick" data-image-for="feature_img"
                                                name="sections[banner][img]" accept="image/*">

                                        </div>
                                        @error('sections.banner.img')
                                            <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col-lg-4 col-md-6">

                                        <input type="hidden" name="sections[banner][old_img]"
                                        value="{{ $banner['img'] ?? '' }}" />
                                        <img class="img-64 mt-0 mt-md-0"
                                            src="{{ getFileUrl(old('sections.banner.img', $banner['img'] ?? '')) }}" id="feature_img"
                                            alt="feature_img">

                                    </div>
                                </div>
                            </div>

                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[banner][status]"
                                    {{ old('sections.banner.status', $banner['status'] ?? '') == 'active' ? 'checked' : '' }}
                                    class="form-check form-switch" type="checkbox" id="switch1" switch="none"
                                    value="active">
                                <label class="form-label" for="switch1" data-on-label="On"
                                    data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- content card section --}}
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
                                       value="{{ old('sections.how_gather_helps.title', $how_gather_helps['title'] ?? '') }}" class="form-control"
                                       placeholder="Title...">
                                @error('sections.how_gather_helps.title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('First Button Text') }}</label>
                                    <input class="form-control" name="sections[how_gather_helps][first_button_txt]" type="text"
                                        value="{{old('sections.how_gather_helps.first_button_txt', $how_gather_helps['first_button_txt'] ?? '') }}"
                                        placeholder="{{ __('Enter First Button Text') }}">
                                </div>
                            </div>

                           <div class="form-group pb-4">
                                <label class="d-block">{{ __('First Button Type') }}</label>
                                <select class="form-control" name="sections[how_gather_helps][first_button_type]" id="first_button_type">
                                    <option value="link" {{ old('sections.how_gather_helps.first_button_type', $how_gather_helps['first_button_type'] ?? '') == 'link' ? 'selected' : '' }}>
                                        {{ __('Link') }}
                                    </option>
                                    <option value="pdf" {{ old('sections.how_gather_helps.first_button_type', $how_gather_helps['first_button_type'] ?? '') == 'pdf' ? 'selected' : '' }}>
                                        {{ __('PDF Upload') }}
                                    </option>
                                </select>
                            </div>

                            <div class="form-group pb-4" id="first_button_link_group">
                                <label class="d-block">{{ __('First Button Link') }}</label>
                                <input class="form-control" name="sections[how_gather_helps][first_button_link]" type="text"
                                    value="{{ old('sections.how_gather_helps.first_button_link', $how_gather_helps['first_button_link'] ?? '') }}"
                                    placeholder="{{ __('Enter First Button Link') }}">
                            </div>

                            <div class="form-group pb-4 d-none" id="first_button_pdf_group">
                                <label class="d-block">{{ __('First Button PDF') }}</label>
                                <input type="file" name="sections[how_gather_helps][first_button_pdf]" accept="application/pdf" class="form-control">
                                @if (!empty($how_gather_helps['first_button_pdf']))
                                    <a href="{{ getFileUrl($how_gather_helps['first_button_pdf']) }}" target="_blank" class="btn btn-sm btn-info mt-2">
                                        {{ __('View Existing PDF') }}
                                    </a>
                                    <input type="hidden" name="sections[how_gather_helps][old_first_button_pdf]" value="{{ $how_gather_helps['first_button_pdf'] }}">
                                @endif
                            </div>


                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Second Button Text') }}</label>
                                    <input class="form-control" name="sections[how_gather_helps][second_button_txt]" type="text"
                                        value="{{old('sections.how_gather_helps.second_button_txt', $how_gather_helps['second_button_txt'] ?? '')  }}"
                                        placeholder="{{ __('Enter Second Button Text') }}">
                                </div>
                            </div>

                           <div class="form-group pb-4">
                            <label class="d-block">{{ __('Second Button Type') }}</label>
                            <select class="form-control" name="sections[how_gather_helps][second_button_type]" id="second_button_type">
                                <option value="link" {{ old('sections.how_gather_helps.second_button_type', $how_gather_helps['second_button_type'] ?? '') == 'link' ? 'selected' : '' }}>
                                    {{ __('Link') }}
                                </option>
                                <option value="pdf" {{ old('sections.how_gather_helps.second_button_type', $how_gather_helps['second_button_type'] ?? '') == 'pdf' ? 'selected' : '' }}>
                                    {{ __('PDF Upload') }}
                                </option>
                            </select>
                        </div>

                        <div class="form-group pb-4" id="second_button_link_group">
                            <label class="d-block">{{ __('Second Button Link') }}</label>
                            <input class="form-control" name="sections[how_gather_helps][second_button_link]" type="text"
                                value="{{ old('sections.how_gather_helps.second_button_link', $how_gather_helps['second_button_link'] ?? '') }}"
                                placeholder="{{ __('Enter Second Button Link') }}">
                        </div>

                        <div class="form-group pb-4 d-none" id="second_button_pdf_group">
                            <label class="d-block">{{ __('Second Button PDF') }}</label>
                            <input type="file" name="sections[how_gather_helps][second_button_pdf]" accept="application/pdf" class="form-control">
                            @if (!empty($how_gather_helps['second_button_pdf']))
                                <a href="{{ getFileUrl($how_gather_helps['second_button_pdf']) }}" target="_blank" class="btn btn-sm btn-info mt-2">
                                    {{ __('View Existing PDF') }}
                                </a>
                                <input type="hidden" name="sections[how_gather_helps][old_second_button_pdf]" value="{{ $how_gather_helps['second_button_pdf'] }}">
                            @endif
                        </div>

                            <div class="form-group">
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
                                    {{-- <div class="col-lg-4 col-md-6">
                                        <img class="img-64 mt-0 mt-md-0"
                                             src="{{ getFileUrl(old('sections.how_gather_helps.video')) }}"
                                             id="gather_helps_video" alt="gather_helps_video">
                                    </div> --}}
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
                                       {{ old('sections.how_gather_helps.status', $how_gather_helps['status'] ?? '') == 'active' ? 'checked' : '' }}
                                       class="form-check form-switch" type="checkbox" id="gather_helps_switch" switch="none" value="active">
                                <label class="form-label" for="gather_helps_switch" data-on-label="On" data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- content card section --}}
                @include('admin.page.partials.card_section')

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
                                       value="{{ old('sections.testimonial.title', $testimonial['title'] ?? '') }}" class="form-control"
                                       placeholder="Title...">
                                @error('sections.testimonial.title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[testimonial][status]"
                                       {{ old('sections.testimonial.status', $testimonial['status'] ?? '') == 'active' ? 'checked' : '' }}
                                       class="form-check form-switch" type="checkbox" id="testimonial_switch" switch="none" value="active">
                                <label class="form-label" for="testimonial_switch" data-on-label="On" data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- <div class="form-group col-xl-12 col-lg-12">
                <label>{{ __('Description') }}</label>
                <textarea name="content[data]" class="form-control ic_summernote">{{ old('content.data') ?? '' }}</textarea>

                @error('content.data')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div> --}}
        </div>
    </div> <!-- end col -->

    <div class="col-lg-4 p-0">
        @include('admin.page.partials.page_template')

        @include('admin.page.partials.page_meta')
    </div>
</div>

@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.css" />
@endpush

@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote.min.js"></script>
@endpush
