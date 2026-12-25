@php
    $banner = isset($page->page_modules) && isset($sections->banner) ? $sections->banner->contents : null;
    $media = isset($page->page_modules) && isset($sections->media) ? $sections->media->contents : null;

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
                                    value="{{ old('sections.banner.title', $banner['title'] ?? '') }}"
                                    class="form-control" placeholder="Title...">
                                @error('sections.banner.title]')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Description') }} <span class="error"></span>
                                </label>

                                <textarea name="sections[banner][description]" class="form-control" rows="4" placeholder="Enter Description">{{ old('sections.banner.description', $banner['description'] ?? '') }}</textarea>
                                @error('sections.banner.description]')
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
                                            src="{{ getFileUrl(old('sections.banner.img', $banner['img'] ?? '')) }}"
                                            id="feature_img" alt="feature_img">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Button Text') }}</label>
                                    <input class="form-control" name="sections[banner][first_button_txt]" type="text"
                                        value="{{ old('sections.banner.first_button_txt', $banner['first_button_txt'] ?? '') }}"
                                        placeholder="{{ __('Enter Button Text') }}">
                                </div>
                            </div>

                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Button Link') }}</label>
                                    <input class="form-control" name="sections[banner][first_button_link]"
                                        type="text"
                                        value="{{ old('sections.banner.first_button_link', $banner['first_button_link'] ?? '') }}"
                                        placeholder="{{ __('Enter Button Link') }}">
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
                    <h2 class="accordion-header" id="mediaHelpsSectionHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#mediaHelpsSection" aria-expanded="false"
                            aria-controls="mediaHelpsSection">
                            {{ __('Media section') }}
                        </button>
                    </h2>
                    <div id="mediaHelpsSection" class="accordion-collapse collapse"
                        aria-labelledby="mediaHelpsSectionHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="box-body mb-3">
                                <h5>Sections</h5>
                                <div id="packages_module_group">

                                    @if (isset($media['sliders']) && is_array($media['sliders']))
                                        @php($sl = 0)

                                        @foreach ($media['sliders'] as $sliderIndex => $slider)
                                            <div class="packages_module media-sliders-sec"
                                                data-slider-index="{{ $sliderIndex }}">
                                             <h3>Section {{ $loop->iteration }}</h3>

                                                <!-- Category Name -->
                                                {{-- <div class="row mb-3 form-group">
                                                    <div class="col-sm-12">
                                                        <label class="d-block">Name</label>
                                                        <input type="text" name="sections[media][sliders][{{ $sliderIndex }}][items][{{ $sl }}][name]" class="form-control"
                                                            value="{{ $item_data['name'] ?? '' }}" placeholder="Enter Category Name">
                                                    </div>
                                                </div> --}}



                                                <!-- Images Section -->
                                                <div class="image_module">
                                                    @if (isset($slider['items']) && is_array($slider['items']))
                                                        @foreach ($slider['items'] as $itemIndex => $slider_item)
                                                            <div class="position-relative border p-3 rounded mb-3 media-sliders-items"
                                                                data-item-index="{{ $itemIndex }}">
                                                                <!-- Delete Button -->
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 remove_image"
                                                                    onclick="if (confirm('Are You Sure ?')) { $(this).closest('.position-relative').remove(); }">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>

                                                                <!-- Image Upload -->
                                                                <div class="row form-group mb-3">
                                                                    <div class="col-sm-6">
                                                                        <label class="d-block">Image</label>
                                                                        <input type="file"
                                                                            name="sections[media][sliders][{{ $sliderIndex }}][items][{{ $itemIndex }}][img]"
                                                                            accept="image/*"   onchange="previewImage(this)">
                                                                    </div>
                                                                    <div class="col-sm-4 p-0">
                                                                        <img class="image-preview" width="32" height="32"
                                                                            src="{{ getFileUrl($slider_item['img'] ?? '') }}"
                                                                            alt="image">
                                                                    </div>
                                                                </div>

                                                                @php($selectedType = $slider_item['type'] === 'link' ? 'link' : 'pdf')

                                                                <!-- Type Selector -->
                                                                <div class="row form-group mb-3">
                                                                    <div class="col-sm-12">
                                                                        <label class="d-block">Type</label>
                                                                        <select class="form-control toggle-type"
                                                                            name="sections[media][sliders][{{ $sliderIndex }}][items][{{ $itemIndex }}][type]"
                                                                            data-index="{{ $sliderIndex }}"
                                                                            data-counter="{{ $itemIndex }}">
                                                                            <option value="link"
                                                                                {{ $selectedType == 'link' ? 'selected' : '' }}>
                                                                                Link</option>
                                                                            <option value="pdf"
                                                                                {{ $selectedType == 'pdf' ? 'selected' : '' }}>
                                                                                PDF Upload</option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <!-- Link Input -->
                                                                <div class="row form-group mb-3 link-input {{ $selectedType == 'pdf' ? 'd-none' : '' }}"
                                                                    id="link-input-{{ $sliderIndex }}-{{ $itemIndex }}">
                                                                    <div class="col-sm-12">
                                                                        <label class="d-block">Link</label>
                                                                        <input type="text"
                                                                            name="sections[media][sliders][{{ $sliderIndex }}][items][{{ $itemIndex }}][link]"
                                                                            value="{{ old('sections.media.sliders.' . $sliderIndex . '.items.' . $itemIndex . '.link', $slider_item['link'] ?? '') }}"
                                                                            class="form-control"
                                                                            placeholder="Enter Link">
                                                                    </div>
                                                                </div>

                                                                <!-- PDF Upload -->
                                                                <div class="row form-group mb-3 pdf-input {{ $selectedType == 'link' ? 'd-none' : '' }}"
                                                                    id="pdf-input-{{ $sliderIndex }}-{{ $itemIndex }}">
                                                                    <div class="col-sm-12">
                                                                        <label class="d-block">PDF Upload</label>
                                                                        <input type="file"
                                                                            name="sections[media][sliders][{{ $sliderIndex }}][items][{{ $itemIndex }}][pdf]"
                                                                            class="form-control"
                                                                            accept="application/pdf">
                                                                    </div>
                                                                </div>

                                                                <!-- Hidden Old PDF & View Link -->
                                                                @if (!empty($slider_item['pdf']))
                                                                    <div class="col-sm-4 p-0 old-pdf-wrapper">
                                                                        <a href="{{ getFileUrl($slider_item['pdf']) }}"
                                                                            target="_blank"
                                                                            class="btn btn-sm btn-outline-primary">
                                                                            View PDF
                                                                        </a>
                                                                    </div>
                                                                @endif



                                                                <!-- Title Input -->
                                                                <div class="row form-group mb-3">
                                                                    <div class="col-sm-12">
                                                                        <label class="d-block">Title</label>
                                                                        <input type="text"
                                                                            name="sections[media][sliders][{{ $sliderIndex }}][items][{{ $itemIndex }}][title]"
                                                                            value="{{ old('sections.media.sliders.' . $sliderIndex . '.items.' . $itemIndex . '.title.', $slider_item['title'] ?? '') }}"
                                                                            class="form-control"
                                                                            placeholder="Enter Title">
                                                                    </div>
                                                                </div>

                                                                <!-- Sub Title Input -->
                                                                <div class="row form-group mb-3">
                                                                    <div class="col-sm-12">
                                                                        <label class="d-block">Sub Title</label>
                                                                        <input type="text"
                                                                            name="sections[media][sliders][{{ $sliderIndex }}][items][{{ $itemIndex }}][sub_title]"
                                                                            value="{{ old('sections.media.sliders.' . $sliderIndex . '.items.' . $itemIndex . '.sub_title', $slider_item['sub_title'] ?? '') }}"
                                                                            class="form-control"
                                                                            placeholder="Enter Sub Title">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>

                                                <!-- Add Image Button -->
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12">
                                                        <button type="button"
                                                            class="mx-3 btn btn-sm btn-success add_image"
                                                            onclick="addImage(this)">
                                                            <i class="fa fa-plus-circle"></i> Add Media Item to this Section
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Remove Category Button -->
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-6 my-4">
                                                        <button type="button" class="btn btn-sm btn-danger"
                                                            onclick="if (confirm('Are You Sure ?')) { $(this).closest('.packages_module').remove();  reindexSections();}">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                                <hr>
                                            </div>
                                            @php($sl++)
                                        @endforeach
                                    @endif
                                </div>

                                <div class="form-group col-sm-12 p-0 pull-left">
                                    <button type="button" id="packages_module" onclick="addMediaItem()"
                                        class="btn btn-sm btn-success"><i class="fa fa-plus-circle"></i> Add Section

                                    </button>
                                </div>
                            </div>
                            <input type="hidden" name="sections[media][default_key]" value="null">

                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[media][status]"
                                    {{ old('sections.media.status', $media['status'] ?? '') == 'active' ? 'checked' : '' }}
                                    class="form-check form-switch" type="checkbox" id="gather_helps_switch"
                                    switch="none" value="active">
                                <label class="form-label" for="gather_helps_switch" data-on-label="On"
                                    data-off-label="Off"></label>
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
