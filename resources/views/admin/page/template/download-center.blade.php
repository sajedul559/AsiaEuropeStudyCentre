@php
 $download = (isset($page->page_modules) && isset($sections->download)) ? $sections->download->contents : null;

 $client = (isset($page->page_modules) && isset($sections->client)) ? $sections->client->contents : null;
@endphp
<div class="row">
    <div class="col-lg-8 mr-2">
        <div class="card p-4">

            @include('admin.page.partials.page_info')

            <div class="accordion" id="accordionExample">





                 {{-- NY state exam section --}}
                 <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="mediaHelpsSectionHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#mediaHelpsSection" aria-expanded="false"
                                aria-controls="mediaHelpsSection">
                            {{ __('Download Center Section') }}
                        </button>
                    </h2>
                    <div id="mediaHelpsSection" class="accordion-collapse collapse"
                         aria-labelledby="mediaHelpsSectionHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="box-body mb-3">
                                <h5>Sections</h5>
                              {{-- @dd($download['items']) --}}
                               <div id="download_module_group">
                                @if (isset($download['sliders']) && is_array($download['sliders']))
                                        @php($sl = 0)


                                    @foreach($download['sliders'] as $sliderIndex => $slider)
                                        <div class="download_module download-sliders-sec" data-download-index="{{ $sliderIndex }}">
                                            <h3>Section {{ $loop->iteration }}</h3>

                                            <div class="form-group pb-4">
                                                <label>Title <span class="error"></span></label>
                                                <input type="text" name="sections[download][sliders][{{ $sliderIndex }}][title]" value="{{ $slider['title'] ?? '' }}" class="form-control" placeholder="Title...">
                                            </div>


                                            <div class="row form-group mb-3">
                                                                    <div class="col-sm-6">
                                                                        <label class="d-block">Image</label>
                                                                        <input type="file"
                                                                            name="sections[download][sliders][{{ $sliderIndex }}][img]"
                                                                            accept="image/*"  onchange="previewImage(this)">
                                                                    </div>
                                                                    <div class="col-sm-4 p-0">
                                                                        <img class="image-preview" width="32" height="32"
                                                                            src="{{ getFileUrl($slider['img'] ?? '') }}"
                                                                            alt="image">
                                                                    </div>
                                            </div>

                                            <div class="row mb-3 form-group">
                                                <div class="pdf_module" data-inner-counter="{{ count($slider['items'] ?? []) }}">
                                                    @foreach($slider['items'] ?? [] as $itemIndex => $item)
                                                        <div class="col-sm-12 mb-3 position-relative border p-3 rounded download-sliders-items" data-item-index="{{ $itemIndex }}">
                                                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 remove_image"
                                                                    onclick="if (confirm('Are You Sure ?')){$(this).closest('.download-sliders-items').remove();}">
                                                                <i class="fa fa-trash"></i>
                                                            </button>

                                                            <div class="row mb-3 form-group">
                                                                <div class="col-sm-12">
                                                                    <label>Sub Title</label>
                                                                    <input type="text" name="sections[download][sliders][{{ $sliderIndex }}][items][{{ $itemIndex }}][sub_title]"
                                                                        value="{{ $item['sub_title'] ?? '' }}" class="form-control" placeholder="Enter Sub Title">
                                                                </div>
                                                            </div>
	                                                        @php($selectedType = $item['type'] === 'link' ? 'link' : 'pdf')

																<!-- Type Selector -->
																<div class="row form-group mb-3">
																	<div class="col-sm-12">
																		<label class="d-block">Type</label>
																		<select class="form-control toggle-type"
																			name="sections[download][sliders][{{ $sliderIndex }}][items][{{ $itemIndex }}][type]"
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
																			name="sections[download][sliders][{{ $sliderIndex }}][items][{{ $itemIndex }}][link]"
																			value="{{ old('sections.download.sliders.' . $sliderIndex . '.items.' . $itemIndex . '.link', $item['link'] ?? '') }}"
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
																			name="sections[download][sliders][{{ $sliderIndex }}][items][{{ $itemIndex }}][pdf]"
																			class="form-control"
																			accept="application/pdf">
																	</div>
																</div>

																<!-- Hidden Old PDF & View Link -->
																@if (!empty($item['pdf']))
																	<div class="col-sm-4 p-0 old-pdf-wrapper">
																		<a href="{{ getFileUrl($item['pdf']) }}"
																			target="_blank"
																			class="btn btn-sm btn-outline-primary">
																			View PDF
																		</a>
																	</div>
																@endif
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <div class="form-group col-sm-12 p-0 pull-left">
                                                    <button type="button" class="mx-3 btn btn-sm btn-success add_image" onclick="addPdf(this)">
                                                        <i class="fa fa-plus-circle"></i> Add Item to this section
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="row mb-3 form-group">
                                                <div class="col-sm-6 my-4">
                                                    <button type="button" class="btn btn-sm btn-danger remove_download"
                                                            onclick="if (confirm('Are You Sure ?')) { $(this).closest('.download_module').remove();  reindexSectionsForDownload();}">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <hr>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                                <div class="form-group col-sm-12 p-0 pull-left">
                                    <button type="button" id="download_module" onclick="addDownloadItem()" class="btn btn-sm btn-success"><i
                                            class="fa fa-plus-circle"></i> Add Section
                                    </button>
                                </div>
                            </div>
                            <input type="hidden" name="sections[download][default_key]" value="null">

                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[download][status]"
                                       {{ old('sections.download.status', $download['status'] ?? '') == 'active' ? 'checked' : '' }}

                                       class="form-check form-switch" type="checkbox" id="gather_helps_switch" switch="none" value="active">
                                <label class="form-label" for="gather_helps_switch" data-on-label="On" data-off-label="Off"></label>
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
                            {{ __('Client section') }}
                        </button>
                    </h2>
                    <div id="trustedBySection" class="accordion-collapse collapse"
                        aria-labelledby="trustedBySectionHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[client][title]"
                                    value="{{ old('sections.client.title', $client['title']??'') }}" class="form-control"
                                    placeholder="Title...">
                                @error('sections.client.title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="client_module_group">
                                    @if (isset($client['items']) && is_array($client['items']))
                                        @php($sl = 0)
                                        @foreach ($client['items'] as $item_data)
                                            <div class="client_module border rounded p-3 mb-3">

                                                {{-- Delete Button --}}
                                                <div class="d-flex justify-content-end">
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="if (confirm('Are You Sure?')) { $(this).closest('.client_module').remove(); }">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>

                                                {{-- Image Field --}}
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-6">
                                                        <label class="d-block">Image</label>
                                                        <input name="sections[client][items][{{ $sl }}][img]" class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">
                                                        @if (isset($item_data['img']))
                                                            <input name="sections[client][items][{{ $sl }}][old_img]"
                                                                value="{{ $item_data['img'] }}" class="form-control" type="hidden">
                                                            <img width="32" height="32"
                                                                src="{{ getFileUrl(old('sections.client.items.'.$sl.'.img', $item_data['img'] ?? '')) }}"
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
                                    <button type="button" id="client_module" onclick="addClientItem()" class="btn btn-sm btn-success">
                                        <i class="fa fa-plus-circle"></i> Add Item
                                    </button>
                                </div>
                            </div>

                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[client][status]"
                                    {{ old('sections.client.status', $client['status']??'') == 'active' ? 'checked' : '' }}
                                    class="form-check form-switch" type="checkbox" id="client_switch" switch="none" value="active">
                                <label class="form-label" for="client_switch" data-on-label="On" data-off-label="Off"></label>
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
