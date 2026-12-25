@php
    $header = $sections?->header?->contents ?? [];
    $statistics = $sections?->statistics?->contents ?? [];
    $success = $sections?->success?->contents ?? [];
    $challenge = $sections?->challenge?->contents ?? [];
    $faqs = $sections?->faqs?->contents ?? [];
    $statistics['sub_title'] = isset($statistics['sub_title'])
    ? $statistics['sub_title'] = htmlToTextarea($statistics['sub_title'])
    : '';

// Remove any extra blank lines that might have been created
$statistics['sub_title'] = preg_replace("/\n+/", "\n", $statistics['sub_title']);
$statistics['sub_title'] = trim($statistics['sub_title']);

@endphp

<div class="row">
    <div class="col-lg-8 mr-2">
        <div class="card p-4">
            @include('admin.page.partials.page_info')

            <div class="accordion" id="accordionExample">
                {{-- Header section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="headerSection">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#header" aria-expanded="false"
                            aria-controls="header">
                            {{ __('Header') }}
                        </button>
                    </h2>
                    <div id="header" class="accordion-collapse collapse" aria-labelledby="headerSection"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[header][title]"
                                    value="{{ old('sections.header.title', $header['title'] ?? '') }}" class="form-control"
                                    placeholder="Title...">
                                @error('sections.header.title]')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Sub Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[header][sub_title]"
                                    value="{{ old('sections.header.sub_title', $header['sub_title'] ?? '') }}" class="form-control"
                                    placeholder="Sub Title...">
                                @error('sections.header.sub_title]')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[header][status]"
                                    {{ old('sections.header.status', $header['status'] ?? '') == 'active' ? 'checked' : '' }}
                                    class="form-check form-switch" type="checkbox" id="headerStatus" switch="none"
                                    value="active">
                                <label class="form-label" for="headerStatus" data-on-label="On"
                                    data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Statistics section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-statistics" id="statisticsSection">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#statistics" aria-expanded="false"
                            aria-controls="statistics">
                            {{ __('Statistics') }}
                        </button>
                    </h2>
                    <div id="statistics" class="accordion-collapse collapse" aria-labelledby="statisticsSection"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[statistics][title]"
                                    value="{{ old('sections.statistics.title', $statistics['title'] ?? '') }}" class="form-control"
                                    placeholder="Title...">
                                @error('sections.statistics.title]')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Description') }} <span class="error"></span>
                                </label>

                                <textarea name="sections[statistics][sub_title]" class="form-control "  rows="11" placeholder="Enter Description...">{{ old('sections.statistics.sub_title', $statistics['sub_title'] ?? '') }}</textarea>

                                @error('sections.statistics.sub_title]')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group p-2">
                                <label>{{ __('Image') }}</label>
                                <small>{{ __('(Image size(280x202))') }}</small>
                                @for ($i = 0; $i < 4; $i++)
                                    <div class="row mb-2">
                                        <div class="col-lg-6 col-md-12 col p-0">
                                            <div class="ic-form-group position-relative">
                                                <input type="file" class="f-input form-control image_pick"
                                                    name="sections[statistics][items][{{ $i }}][img]"
                                                    accept="image/*"
                                                    data-image-for="sections_statistics_items_{{ $i }}_img">
                                                <input type="hidden" name="sections[statistics][items][{{ $i }}][img]" value="{{ $statistics['items'][$i]['img'] ?? null }}">
                                            </div>
                                            @error("sections.statistics.items.{$i}.img")
                                                <p class="error">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <img class="img-64 mt-0 mt-md-0"
                                                src="{{ $statistics['items'][$i]['img'] ?? getDefaultImage() }}"
                                                id="sections_statistics_items_{{ $i }}_img"
                                                alt="sections_statistics_items_{{ $i }}_img">
                                        </div>
                                    </div>
                                @endfor
                            </div>
                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[statistics][status]"
                                    {{ old('sections.statistics.status', $statistics['status'] ?? '') == 'active' ? 'checked' : '' }}
                                    class="form-check form-switch" type="checkbox" id="statisticsStatus" switch="none"
                                    value="active">
                                <label class="form-label" for="statisticsStatus" data-on-label="On"
                                    data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Statistics Happer User Section  --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-statistics-user" id="statisticsUserSection">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#statisticsUser" aria-expanded="false"
                            aria-controls="statisticsUser">
                            {{ __('Happy User') }}
                        </button>
                    </h2>
                    <div id="statisticsUser" class="accordion-collapse collapse" aria-labelledby="statisticsUserSection"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group p-2">
                                <label>{{ __('Happy User Image') }}</label>
                                <small>{{ __('(Image size(50x50))') }}</small>
                                @for ($i = 0; $i < 3; $i++)
                                    <div class="row mb-2">
                                        <div class="col-lg-6 col-md-12 col p-0">
                                            <div class="ic-form-group position-relative">
                                                <input type="file" class="f-input form-control image_pick"
                                                    name="sections[statistics][user][items][{{ $i }}][img]"
                                                    accept="image/*"
                                                    data-image-for="sections_statistics_user_items_{{ $i }}_img">
                                                <input type="hidden" name="sections[statistics][user][items][{{ $i }}][img]" value="{{ $statistics['user']['items'][$i]['img'] ?? null }}">
                                            </div>
                                            @error("sections.statistics.user.items.{$i}.img")
                                                <p class="error">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <img class="img-64 mt-0 mt-md-0"
                                                src="{{ $statistics['user']['items'][$i]['img'] ?? getDefaultImage() }}"
                                                id="sections_statistics_user_items_{{ $i }}_img"
                                                alt="sections_statistics_user_items_{{ $i }}_img">
                                        </div>
                                    </div>
                                @endfor
                            </div>
                            <div class="form-group pb-2">
                                <label>
                                    {{ __('Total Happy Users') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[statistics][user][total]"
                                    value="{{ old('sections.statistics.user.total', $statistics['user']['total'] ?? '') }}"
                                    class="form-control" placeholder="20K">
                                @error('sections.statistics.user.total')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group pb-2">
                                <label>
                                    {{ __('Happy User Text') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[statistics][user][sub_text]"
                                    value="{{ old('sections.statistics.user.sub_text', $statistics['user']['sub_text'] ?? '') }}"
                                    class="form-control" placeholder="Happy Users">
                                @error('sections.statistics.user.sub_text')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[statistics][user][status]"
                                    {{ old('sections.statistics.user.status', $statistics['status'] ?? '') == 'active' ? 'checked' : '' }}
                                    class="form-check form-switch" type="checkbox" id="userStatus" switch="none"
                                    value="active">
                                <label class="form-label" for="userStatus" data-on-label="On"
                                    data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Success Section  --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-success-section" id="successSection">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#successContent" aria-expanded="false"
                            aria-controls="successContent">
                            {{ __('Success Section') }}
                        </button>
                    </h2>
                    <div id="successContent" class="accordion-collapse collapse" aria-labelledby="successSection"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-2">
                                <label>
                                    {{ __('Success Text') }} <span class="error"></span>
                                </label>

                                <input type="text" name="sections[success][text]"
                                    value="{{ old('sections.success.text', $success['text'] ?? '') }}" class="form-control"
                                    placeholder="Type Here...">
                                @error('sections.success.text')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group p-2">
                                <label>{{ __('Image') }}</label>
                                <small>{{ __('(Image size(1320x500))') }}</small>
                                <div class="row">
                                    <div class="col-lg-8 col-md-12 col p-0">
                                        <div class="ic-form-group position-relative">
                                            <input type="file" class="f-input form-control image_pick"
                                                data-image-for="sections_success_img" name="sections[success][img]"
                                                accept="image/*">
                                            <input type="hidden" name="sections[success][img]" value="{{ $success['img'] ?? null }}">
                                        </div>
                                        @error('sections.success.img')
                                            <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <img class="img-64 mt-0 mt-md-0"
                                            src="{{ $success['img'] ?? getDefaultImage() }}"
                                            id="sections_success_img" alt="sections_success_img">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <label>
                                    {{ __('Success Keys') }} <span class="error"></span>
                                </label>
                                @for ($i = 0; $i < 4; $i++)
                                    <div class="col-6">
                                        <div class="form-group pb-4">
                                            <textarea name="sections[success][keys][{{ $i }}]" class="form-control" rows="2"
                                                placeholder="Enter Features">{{ old("sections.success.keys.{$i}", $success['keys'][$i] ?? '') }}</textarea>

                                            @error("sections.success.keys.{$i}")
                                                <p class="error">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                @endfor
                            </div>
                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[success][status]"
                                    {{ old('sections.success.status', $success['status'] ?? '') == 'active' ? 'checked' : '' }}
                                    class="form-check form-switch" type="checkbox" id="successStatus" switch="none"
                                    value="active">
                                <label class="form-label" for="successStatus" data-on-label="On"
                                    data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Challenges Section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-challenges-section" id="challengesSection">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#challengesContent" aria-expanded="false"
                            aria-controls="challengesContent">
                            {{ __('Challenges Section') }}
                        </button>
                    </h2>
                    <div id="challengesContent" class="accordion-collapse collapse"
                        aria-labelledby="challengesSection" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group p-2">
                                <label>{{ __('Image') }}</label>
                                <small>{{ __('(Image size(1320x424))') }}</small>
                                <div class="row">
                                    <div class="col-lg-8 col-md-12 col p-0">
                                        <div class="ic-form-group position-relative">
                                            <input type="file" class="f-input form-control image_pick"
                                                data-image-for="sections_challenge_img"
                                                name="sections[challenge][img]" accept="image/*">
                                            <input type="hidden" name="sections[challenge][img]" value="{{ $challenge['img'] ?? null }}">
                                        </div>
                                        @error('sections.challenge.img')
                                            <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <img class="img-64 mt-0 mt-md-0"
                                            src="{{ $challenge['img'] ?? getDefaultImage() }}"
                                            id="sections_challenge_img" alt="sections_challenge_img">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group pb-2">
                                <label>
                                    {{ __('Top Text') }} <span class="error"></span>
                                </label>
                                <input type="text" name="sections[challenge][top_text]"
                                    value="{{ old('sections.challenge.top_text', $challenge['top_text'] ?? '') }}" class="form-control"
                                    placeholder="Type Here...">
                                @error('sections.challenge.top_text')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group pb-2">
                                <label>
                                    {{ __('Title') }} <span class="error"></span>
                                </label>
                                <input type="text" name="sections[challenge][title]"
                                    value="{{ old('sections.challenge.title', $challenge['title'] ?? '') }}" class="form-control"
                                    placeholder="Type Here...">
                                @error('sections.challenge.title')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group pb-2">
                                <label>
                                    {{ __('Button Text') }} <span class="error"></span>
                                </label>
                                <input type="text" name="sections[challenge][button][text]"
                                    value="{{ old('sections.challenge.button.text', $challenge['button']['text'] ?? '') }}" class="form-control"
                                    placeholder="Type Here...">
                                @error('sections.challenge.button.text')
                                    <p class="error">{{ $message }}</p>
                                @enderror

                                <label>
                                    {{ __('Button Link') }} <span class="error"></span>
                                </label>
                                <input type="text" name="sections[challenge][button][link]"
                                    value="{{ old('sections.challenge.button.link', $challenge['button']['link'] ?? '') }}" class="form-control"
                                    placeholder="Type Here...">
                                @error('sections.challenge.button.link')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[challenge][status]"
                                    {{ old('sections.challenge.status', $challenge['status'] ?? '') == 'active' ? 'checked' : '' }}
                                    class="form-check form-switch" type="checkbox" id="challengeStatus" switch="none"
                                    value="active">
                                <label class="form-label" for="challengeStatus" data-on-label="On"
                                    data-off-label="Off"></label>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- FAQ Section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-faq-section" id="faqSection">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faqContent" aria-expanded="false"
                            aria-controls="faqContent">
                            {{ __('FAQ Section') }}
                        </button>
                    </h2>

                    <div id="faqContent" class="accordion-collapse collapse" aria-labelledby="faqSection"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group p-2">
                                <label>{{ __('Image') }}</label>
                                <small>{{ __('(Image size(672x632))') }}</small>
                                <div class="row">
                                    <div class="col-lg-8 col-md-12 col p-0">
                                        <div class="ic-form-group position-relative">
                                            <input type="file" class="f-input form-control image_pick"
                                                data-image-for="sections_faqs_img" name="sections[faqs][img]"
                                                accept="image/*">
                                            <input type="hidden" name="sections[faqs][img]" value="{{  $faqs['img'] ?? null }}">
                                        </div>
                                        @error('sections.faqs.img')
                                            <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <img class="img-64 mt-0 mt-md-0"
                                            src="{{ $faqs['img'] ?? getDefaultImage() }}"
                                            id="sections_faqs_img" alt="sections_faqs_img">
                                    </div>
                                </div>
                            </div>
                            <template x-for="(faq, faqIndex) in sections.faqs?.contents.cards" :key="faqIndex">
                                <div class="faq-section  border rounded p-3 mb-3">

                                    <span>FAQ <span x-text="faqIndex + 1"></span></span>
                                    <button class="btn btn-sm btn-danger float-end m-2" type="button"
                                        @click="removeAboutFaq(faqIndex)"><i class="fa fa-trash"></i></button>
                                    <!-- Card Title -->
                                    <div class="form-group mb-3">
                                        <label>FAQ Title</label>
                                        <input type="text" x-model="sections.faqs.contents.cards[faqIndex].title"
                                            :name="`sections[faqs][cards][${faqIndex}][title]`" class="form-control"
                                            placeholder="Enter title" />
                                    </div>
                                    <!-- Card Description -->
                                    <div class="form-group mb-3">
                                        <label>FAQ Description</label>
                                        <textarea x-model="sections.faqs.contents.cards[faqIndex].description"
                                            :name="`sections[faqs][cards][${faqIndex}][description]`" class="form-control" rows="3"
                                            placeholder="Enter description"></textarea>
                                    </div>
                                </div>
                            </template>

                            <div class="form-group col-sm-12 p-0 pull-left mb-2">
                                <button @click="addNewAboutFaq()" type="button"
                                    class="btn btn-sm btn-success partner_module_btn">
                                    <i class="fa fa-plus-circle"></i> Add FAQ
                                </button>
                            </div>
                            <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                                <p class="mb-1 me-3">{{ __('Status') }}</p>
                                <input name="sections[faqs][status]"
                                    {{ old('sections.faqs.status', $faqs['status'] ?? '') == 'active' ? 'checked' : '' }}
                                    class="form-check form-switch" type="checkbox" id="faqsStatus" switch="none"
                                    value="active">
                                <label class="form-label" for="faqsStatus" data-on-label="On"
                                    data-off-label="Off"></label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
