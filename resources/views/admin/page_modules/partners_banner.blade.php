<li>
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#bannerDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="bannerDetailsCollapse">Banner</span>

                    {{-- <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button"
                        aria-expanded="false" aria-controls="collapseExample">
                        Link with href
                    </a> --}}
                </div>
                <div class="col-sm-2">
                    <input id="banner_switch_btn" class="float-right"
                        @if (isset($banner['is_show'])) {{ $banner['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[banner][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>
        @php
        if(isset($banner['header']))
        {
         $pattern = '/<span>(.*?)<\/span>/';
         $replacement = '`$1`';
         $banner['header'] = preg_replace($pattern, $replacement, $banner['header']);
        }
        @endphp
        <div class="card-body collapse" id="bannerDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">

                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">{{ __('Header') }}</label>
                                    <input class="form-control" name="contents[banner][header]" type="text"
                                        value="{{ old('banner.header') ?? $banner['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">{{ __('First Button Text') }}</label>
                                    <input class="form-control" name="contents[banner][first_button_txt]" type="text"
                                        value="{{ old('banner.first_button_txt') ?? $banner['first_button_txt'] ?? '' }}"
                                        placeholder="{{ __('Enter First Button Text') }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">{{ __('First Button Link') }}</label>
                                    <input class="form-control" name="contents[banner][first_button_link]" type="text"
                                        value="{{ old('banner.first_button_link') ?? $banner['first_button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter First Button Link') }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">{{ __('Second Button Text') }}</label>
                                    <input class="form-control" name="contents[banner][second_button_txt]" type="text"
                                        value="{{ old('banner.second_button_txt') ?? $banner['second_button_txt'] ?? '' }}"
                                        placeholder="{{ __('Enter Second Button Text') }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">{{ __('Second Button Link') }}</label>
                                    <input class="form-control" name="contents[banner][second_button_link]" type="text"
                                        value="{{ old('banner.second_button_link') ?? $banner['second_button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter Second Button Link') }}">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label>First Image (440 X 275)</label>
                                <div>
                                    <input type="file" name="contents[banner][img_1]" class="" />
                                    @if (isset($banner['img_1']))
                                        <input type="hidden" name="contents[banner][old_img_1]"
                                            value="{{ $banner['img_1'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($banner['img_1']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label>Second Image (479 X 212)</label>
                                <div>
                                    <input type="file" name="contents[banner][img_2]" class="" />
                                    @if (isset($banner['img_2']))
                                        <input type="hidden" name="contents[banner][old_img_2]"
                                            value="{{ $banner['img_2'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($banner['img_2']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label>Third Image (375 X 267)</label>
                                <div>
                                    <input type="file" name="contents[banner][img_3]" class="" />
                                    @if (isset($banner['img_3']))
                                        <input type="hidden" name="contents[banner][old_img_3]"
                                            value="{{ $banner['img_3'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($banner['img_3']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label>Fourth Image (254 X 266)</label>
                                <div>
                                    <input type="file" name="contents[banner][img_4]" class="" />
                                    @if (isset($banner['img_4']))
                                        <input type="hidden" name="contents[banner][old_img_4]"
                                            value="{{ $banner['img_4'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($banner['img_4']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            {{-- <div class="form-group row mb-3">
                                <label>Fifth Image (79 X 81)</label>
                                <div>
                                    <input type="file" name="contents[banner][img_5]" class="" />
                                    @if (isset($banner['img_5']))
                                        <input type="hidden" name="contents[banner][old_img_5]"
                                            value="{{ $banner['img_5'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($banner['img_5']) }}" alt="image">
                                    @endif
                                </div>
                            </div> --}}
                            <div class="form-group row mb-3">
                                <label>Fifth Image (84 X 350)</label>
                                <div>
                                    <input type="file" name="contents[banner][img_5]" class="" />
                                    @if (isset($banner['img_5']))
                                        <input type="hidden" name="contents[banner][old_img_5]"
                                            value="{{ $banner['img_5'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($banner['img_5']) }}" alt="image">
                                    @endif
                                </div>
                            </div>

                            {{-- <div class="row mb-3">
                                <label for="avatar" class="col-sm-2 col-form-label">{{ __('Avatar') }}
                                    <small>({{ __('Image size max 1MB') }})</small></label>

                                <div class="col-sm-10">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col">
                                            <div class="ic-form-group position-relative">
                                                <input type="file" id="uploadFile"
                                                    class="f-input form-control image_pick" data-image-for="avatar"
                                                    name="avatar" accept="image/*">
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 mt-1">
                                            <img height="64" width="64" class="mt-0 mt-md-0"
                                                src="{{ getPageBuilderImage(\App\Models\User::FILE_STORE_PATH) }}"
                                                id="img_avatar" alt="avatar" />
                                        </div>
                                    </div>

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
        $('#banner_switch_btn').bootstrapToggle();
    })
</script>
