<li>
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#launchCampaignDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="launchCampaignDetailsCollapse">Launch Campaign<i class="ri-add-line open-icon"></i>
                        <i class="ri-subtract-line close-icon d-none"></i></span>

                    {{-- <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button"
                        aria-expanded="false" aria-controls="collapseExample">
                        Link with href
                    </a> --}}
                </div>
                <div class="col-sm-2">
                    <input id="launch_campaign_switch_btn" class="float-right"
                        @if (isset($launch_campaign['is_show'])) {{ $launch_campaign['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[launch_campaign][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>

        <div class="card-body collapse" id="launchCampaignDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">

                            <div class="form-group row mb-3">

                                <label class="w-100">{{ __('Header') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[launch_campaign][header]" type="text"
                                        value="{{ old('launch_campaign.header') ?? $launch_campaign['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">

                                </div>
                            </div>

                            <div class="row mb-3 form-group">

                                <label class="d-block"> {{ __('Sub Header') }}</label>
                                <div class="col-sm-12">
                                    <textarea name="contents[launch_campaign][description]" class="form-control"  rows="4" placeholder="Enter Sub Header">{{ $launch_campaign['description'] ?? '' }}</textarea>


                                </div>
                            </div>

                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('Button Text') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[launch_campaign][button_txt]"
                                        type="text" value="{{ old('launch_campaign.button_txt') ?? $launch_campaign['button_txt'] ?? ''}}"
                                        placeholder="{{ __('Enter Button Text') }}">

                                </div>
                            </div>
                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('Button Link') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[launch_campaign][button_link]"
                                        type="text" value="{{ old('launch_campaign.button_link') ?? $launch_campaign['button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter Button Link') }}">

                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label>First Image (121 X 167)</label>
                                <div>
                                    <input type="file" name="contents[launch_campaign][img_1]" class="" />
                                    @if (isset($launch_campaign['img_1']))
                                        <input type="hidden" name="contents[launch_campaign][old_img_1]"
                                            value="{{ $launch_campaign['img_1'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($launch_campaign['img_1']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label>Second Image (121 X 167)</label>
                                <div>
                                    <input type="file" name="contents[launch_campaign][img_2]" class="" />
                                    @if (isset($launch_campaign['img_2']))
                                        <input type="hidden" name="contents[launch_campaign][old_img_2]"
                                            value="{{ $launch_campaign['img_2'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($launch_campaign['img_2']) }}" alt="image">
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
        $('#launch_campaign_switch_btn').bootstrapToggle();
    })
</script>
