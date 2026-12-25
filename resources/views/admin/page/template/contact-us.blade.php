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
                    <h2 class="accordion-header" id="contactDetailsSectionHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#contactDetails" aria-expanded="false"
                                aria-controls="contactDetails">
                            {{ __('Contact Details') }}
                        </button>
                    </h2>
                    <div id="contactDetails" class="accordion-collapse collapse"
                         aria-labelledby="contactDetailsSectionHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Address') }} <span class="error">*</span>
                                </label>

                                <input type="text" name="content[address][address]"
                                       value="{{ simple_trans('content.address.address') }}" class="form-control"
                                       placeholder="Address...">
                                @error('content.address.address]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Phone') }} <span class="error">*</span>
                                </label>

                                <input type="text" name="content[address][phone]"
                                       value="{{ simple_trans('content.address.phone') }}" class="form-control"
                                       placeholder="Enter Phone...">
                                @error('content.address.phone]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Email') }} <span class="error">*</span>
                                </label>

                                <input type="email" name="content[address][email]"
                                       value="{{ simple_trans('content.address.email') }}" class="form-control"
                                       placeholder="Enter Email...">
                                @error('content.address.email]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Get about us section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="socialSectionHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#social" aria-expanded="false"
                                aria-controls="social">
                            {{ __('Social Links') }}
                        </button>
                    </h2>
                    <div id="social" class="accordion-collapse collapse"
                         aria-labelledby="contactDetailsSectionHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Follow us') }} <span class="error">*</span>
                                </label>

                                <input type="text" name="content[social][social_link_title]"
                                       value="{{ simple_trans('content.social.social_link_title') }}" class="form-control"
                                       placeholder="Social Link Title...">
                                @error('content.social.social_link_title]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Facebook url') }}
                                </label>

                                <input type="url" name="content[social][facebook_url]"
                                       value="{{ simple_trans('content.social.facebook_url') }}" class="form-control"
                                       placeholder="Ex: https://www.facebook.com">
                                @error('content.social.facebook_url')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Twitter url') }}
                                </label>

                                <input type="url" name="content[social][twitter_url]"
                                       value="{{ simple_trans('content.social.twitter_url') }}" class="form-control"
                                       placeholder="Ex: https://twitter.com">
                                @error('content.social.twitter_url')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Instagram url') }}
                                </label>

                                <input type="url" name="content[social][instagram_url]"
                                       value="{{ simple_trans('content.social.instagram_url') }}" class="form-control"
                                       placeholder="Ex: https://www.instagram.com">
                                @error('content.social.instagram_url')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Youtube url') }}
                                </label>

                                <input type="url" name="content[social][youtube_url]"
                                       value="{{ simple_trans('content.social.youtube_url') }}" class="form-control"
                                       placeholder="Ex: https://www.youtube.com">
                                @error('content.social.youtube_url')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Get about us section --}}
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header" id="locationSectionHeading">
                        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#location" aria-expanded="false"
                                aria-controls="location">
                            {{ __('Location') }}
                        </button>
                    </h2>
                    <div id="location" class="accordion-collapse collapse"
                         aria-labelledby="socialSectionHeading" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Latitude') }} <span class="error">*</span>
                                </label>

                                <input type="text" name="content[location][latitude]"
                                       value="{{ simple_trans('content.location.latitude') }}" class="form-control"
                                       placeholder="Ex: 23.868057264944575">
                                @error('content.location.latitude]')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group pb-4">
                                <label>
                                    {{ __('Longitude') }}
                                </label>

                                <input type="text" name="content[location][longitude]"
                                       value="{{ simple_trans('content.location.longitude') }}" class="form-control"
                                       placeholder="Ex: 90.41487138372885">
                                @error('content.location.longitude')
                                <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div> <!-- end col -->
</div>
@push('script')
@endpush
