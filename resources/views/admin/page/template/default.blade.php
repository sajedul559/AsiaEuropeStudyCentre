@php
    $banner = ($page?->page_modules && $sections?->banner) ? $sections?->banner?->contents : null;
    $card = ($page?->page_modules && $sections?->card) ? $sections?->card?->contents : null;
    $gather = ($page?->page_modules && $sections?->gather) ? $sections?->gather?->contents : null;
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
                                    {{ __('Banner Text') }} <span class="error"></span>
                                </label>

                                <textarea name="sections[banner][text]" class="form-control" rows="4" placeholder="Enter text">{{ old('sections.banner.text', $banner['text'] ?? '') }}</textarea>
                                @error('sections.banner.text]')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('First Button Text') }}</label>
                                    <input class="form-control" name="sections[banner][first_button_txt]" type="text"
                                        value="{{ old('sections.banner.first_button_txt', $banner['first_button_txt'] ?? '') }}"
                                        placeholder="{{ __('Enter First Button Text') }}">
                                </div>
                            </div>

                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('First Button Link') }}</label>
                                    <input class="form-control" name="sections[banner][first_button_link]"
                                        type="text" value="{{ old('sections.banner.first_button_link', $banner['first_button_link'] ?? '') }}"
                                        placeholder="{{ __('Enter First Button Link') }}">
                                </div>
                            </div>

                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Second Button Text') }}</label>
                                    <input class="form-control" name="sections[banner][second_button_txt]"
                                        type="text" value="{{ old('sections.banner.second_button_txt', $banner['second_button_txt'] ?? '') }}"
                                        placeholder="{{ __('Enter Second Button Text') }}">
                                </div>
                            </div>

                            <div class="form-group pb-4">
                                <div class="col-sm-12"><label class="d-block">{{ __('Second Button Link') }}</label>
                                    <input class="form-control" name="sections[banner][second_button_link]"
                                        type="text" value="{{ old('sections.banner.second_button_link', $banner['second_button_link'] ?? '') }}"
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
                                                class="f-input form-control image_pick" data-image-for="banner_img"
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
                                            src="{{ getFileUrl(old('sections.banner.img', $banner['img'] ?? '')) }}" id="banner_img"
                                            alt="banner_img">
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


                @include('admin.page.partials.card_section')

                {{-- gather section section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="gatherHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#gather" aria-expanded="false"
                            aria-controls="gather">
                            {{ __('Gather Section') }}
                        </button>
                    </h2>
                    <div id="gather" class="accordion-collapse collapse" aria-labelledby="gatherHeading"
                    data-bs-parent="#accordionExample">
                    <div class="accordion-body">

                        <x-forms.form-group groupClass="form-group pb-4" label="Title"
                            name="sections[gather][title]" value="{{ old('sections.gather.title', $gather['title'] ?? '') }}" class="form-control"
                            placeholder="Gather title" />

                        <div>

                            <div class="form-group pb-4">
                                <label class="d-block">{{ __('Features') }}</label>
                                <template x-for="(feature, gatherIndex) in sections.gather?.contents?.features" :key="gatherIndex">
                                    <div class="card-section border rounded p-3 mb-3">
                                        <div class=" d-flex justify-content-between align-items-center">
                                            <span class="fw-bold">Item <span x-text="gatherIndex + 1"></span></span>

                                            <!-- Delete button moved to left -->
                                            <button class="btn btn-sm btn-danger "
                                                type="button" @click="removeFeature(gatherIndex)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                        <div class="col-sm-12">
                                            <input class="form-control mt-1" name="sections[gather][features][]"
                                                type="text" x-model="sections.gather.contents.features[gatherIndex]"
                                                 placeholder="{{ __('Enter Features') }}">
                                        </div>
                                    </div>
                                </template>
                                <div class="form-group col-sm-12 p-0 pull-left">
                                    <button @click="addFeature" type="button"
                                        class="btn btn-sm btn-success partner_module_btn">
                                        <i class="fa fa-plus-circle"></i> Add Features
                                    </button>
                                </div>
                            </div>

                        </div>

                        <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                            <p class="mb-1 me-3">{{ __('Status') }}</p>
                            <input name="sections[gather][status]"
                                {{ old('sections.gather.status', $gather['status'] ?? '') == 'active' ? 'checked' : '' }}
                                class="form-check form-switch" type="checkbox" id="switch3" switch="none"
                                value="active">
                            <label class="form-label" for="switch3" data-on-label="On"
                                data-off-label="Off"></label>
                        </div>
                    </div>
                </div>
                </div>

            </div>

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
