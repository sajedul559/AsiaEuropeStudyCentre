<li>
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#work_togetherDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="work_togetherDetailsCollapse">Let's Work Together</span>

                    {{-- <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button"
                        aria-expanded="false" aria-controls="collapseExample">
                        Link with href
                    </a> --}}
                </div>
                <div class="col-sm-2">
                    <input id="work_together_switch_btn" class="float-right"
                        @if (isset($work_together['is_show'])) {{ $work_together['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[work_together][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>

        <div class="card-body collapse" id="work_togetherDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group row mb-3">
                                <label>Image (300 X 284)</label>
                                <div>
                                    <input type="file" name="contents[work_together][image]" class="" />
                                    @if (isset($work_together['image']))
                                        <input type="hidden" name="contents[work_together][old_image]"
                                            value="{{ $work_together['image'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($work_together['image']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Header') }}</label>
                                    <input class="form-control" name="contents[work_together][header]" type="text"
                                    value="{{ old('work_together.header') ?? $work_together['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">
                                </div>
                            </div>
                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Description') }}</label>
                                            <textarea name="contents[work_together][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ $work_together['description'] ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('Button Text') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[work_together][button_txt]"
                                        type="text" value="{{ old('work_together.button_txt') ?? $work_together['button_txt'] ?? ''}}"
                                        placeholder="{{ __('Enter Button Text') }}">

                                </div>
                            </div>
                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('Button Link') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[work_together][button_link]"
                                        type="text" value="{{ old('work_together.button_link') ?? $work_together['button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter Button Link') }}">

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
        $('#work_together_switch_btn').bootstrapToggle();

    })

</script>
