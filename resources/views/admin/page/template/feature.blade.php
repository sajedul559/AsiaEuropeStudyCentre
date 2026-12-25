@php
    $banner = ($page?->page_modules && $sections?->banner) ? $sections?->banner?->contents : null;
    $card = ($page?->page_modules && $sections?->card) ? $sections?->card?->contents : null;
    $explore = ($page?->page_modules && $sections?->explore) ? $sections?->explore?->contents : null;
    $contact = ($page?->page_modules && $sections?->contact) ? $sections?->contact?->contents : null;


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
                                    value="{{ old('sections.banner.title',$banner['title']?? '') }}" class="form-control"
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
                                    value="{{ old('sections.banner.sub_title',$banner['sub_title']?? '') }}" class="form-control"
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
                                            <input type="hidden" name="sections[banner][img]"
                                            value="{{ $banner['img'] ?? '' }}" />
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
                @include('admin.page.partials.card_section')

                {{-- gather section section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="gatherHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#gather" aria-expanded="false"
                            aria-controls="gather">
                            {{ __('Explore Section') }}
                        </button>
                    </h2>
                    <div id="gather" class="accordion-collapse collapse" aria-labelledby="gatherHeading"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">

                            <x-forms.form-group groupClass="form-group pb-4" label="Title"
                                name="sections[explore][title]" value="{{ old('sections.explore.title', $explore['title'] ?? '') }}"
                                placeholder="title" />



                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[explore][status]"
                                    {{ old('sections.explore.status', $explore['status'] ?? '') == 'active' ? 'checked' : '' }}
                                    class="form-check form-switch" type="checkbox" id="switch3" switch="none"
                                    value="active">
                                <label class="form-label" for="switch3" data-on-label="On"
                                    data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- gather section section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="contactHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#contact" aria-expanded="false"
                            aria-controls="contact">
                            {{ __('Contact Section') }}
                        </button>
                    </h2>
                    <div id="contact" class="accordion-collapse collapse" aria-labelledby="contactHeading"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">

                            <x-forms.form-group groupClass="form-group pb-4" label="Title"
                                name="sections[contact][title]" value="{{ old('sections.contact.title', $contact['title'] ?? '') }}"
                                placeholder="contact title" />



                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[contact][status]"
                                    {{ old('sections.contact.status', $contact['status'] ?? '') == 'active' ? 'checked' : '' }}
                                    class="form-check form-switch" type="checkbox" id="switch4" switch="none"
                                    value="active">
                                <label class="form-label" for="switch4" data-on-label="On"
                                    data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- <div class="form-group col-xl-12 col-lg-12">
                <label>{{ __('Description') }}</label>
                <textarea name="content[data]" class="form-control ic_summernote">{{ simple_trans('content.data') ?? '' }}</textarea>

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
