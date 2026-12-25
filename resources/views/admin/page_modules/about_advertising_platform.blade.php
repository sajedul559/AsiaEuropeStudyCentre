<li>
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#about_advertising_platformDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="about_advertising_platformDetailsCollapse">About Advertising Platform</span>

                    {{-- <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button"
                        aria-expanded="false" aria-controls="collapseExample">
                        Link with href
                    </a> --}}
                </div>
                <div class="col-sm-2">
                    <input id="about_advertising_platform_switch_btn" class="float-right"
                        @if (isset($about_advertising_platform['is_show'])) {{ $about_advertising_platform['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[about_advertising_platform][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>

        <div class="card-body collapse" id="about_advertising_platformDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">

                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Header') }}</label>
                                    <input class="form-control" name="contents[about_advertising_platform][header]" type="text"
                                        value="{{ old('about_advertising_platform.header') ?? $about_advertising_platform['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">
                                </div>
                            </div>
                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Description') }}</label>
                                            <textarea name="contents[about_advertising_platform][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ $about_advertising_platform['description'] ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label>Image (648 X 478)</label>
                                <div>
                                    <input type="file" name="contents[about_advertising_platform][img]" class="" />
                                    @if (isset($about_advertising_platform['img']))
                                        <input type="hidden" name="contents[about_advertising_platform][old_img]"
                                            value="{{ $about_advertising_platform['img'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($about_advertising_platform['img']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">{{ __('First Button Text') }}</label>
                                    <input class="form-control" name="contents[about_advertising_platform][first_button_txt]" type="text"
                                        value="{{ old('about_advertising_platform.first_button_txt') ?? $about_advertising_platform['first_button_txt'] ?? '' }}"
                                        placeholder="{{ __('Enter First Button Text') }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">{{ __('First Button Link') }}</label>
                                    <input class="form-control" name="contents[about_advertising_platform][first_button_link]" type="text"
                                        value="{{ old('about_advertising_platform.first_button_link') ?? $about_advertising_platform['first_button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter First Button Link') }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">{{ __('Second Button Text') }}</label>
                                    <input class="form-control" name="contents[about_advertising_platform][second_button_txt]" type="text"
                                        value="{{ old('about_advertising_platform.second_button_txt') ?? $about_advertising_platform['second_button_txt'] ?? '' }}"
                                        placeholder="{{ __('Enter Second Button Text') }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">{{ __('Second Button Link') }}</label>
                                    <input class="form-control" name="contents[about_advertising_platform][second_button_link]" type="text"
                                        value="{{ old('about_advertising_platform.second_button_link') ?? $about_advertising_platform['second_button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter Second Button Link') }}">
                                </div>
                            </div>


                            {{-- <div class="form-group row mb-3">
                                <label>Large Image (1320 X 415)</label>
                                <div>
                                    <input type="file" name="contents[about_advertising_platform][large_image]" class="" />
                                    @if (isset($about_advertising_platform['large_image']))
                                        <input type="hidden" name="contents[about_advertising_platform][old_large_image]"
                                            value="{{ $about_advertising_platform['large_image'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($about_advertising_platform['large_image']) }}" alt="image">
                                    @endif
                                </div>
                            </div> --}}


                        </div>
                    </div>
                </div>


            </div>

        </div>
    </div>
</li>

<script type="text/javascript">
    $(document).ready(function () {
        $('#about_advertising_platform_switch_btn').bootstrapToggle();

    })

</script>
