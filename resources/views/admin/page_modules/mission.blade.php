<li>
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#missionDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="missionDetailsCollapse">Mission</span>

                    {{-- <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button"
                        aria-expanded="false" aria-controls="collapseExample">
                        Link with href
                    </a> --}}
                </div>
                <div class="col-sm-2">
                    <input id="mission_switch_btn" class="float-right"
                        @if (isset($mission['is_show'])) {{ $mission['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[mission][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>

        <div class="card-body collapse" id="missionDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">

                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Header') }}</label>
                                    <input class="form-control" name="contents[mission][header]" type="text"
                                    value="{{ old('mission.header') ?? $mission['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">
                                </div>
                            </div>
                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Description') }}</label>
                                            <textarea name="contents[mission][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ $mission['description'] ?? '' }}</textarea>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label>Image (614 X 360)</label>
                                <div>
                                    <input type="file" name="contents[mission][image]" class="" />
                                    @if (isset($mission['image']))
                                        <input type="hidden" name="contents[mission][old_image]"
                                            value="{{ $mission['image'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($mission['image']) }}" alt="image">
                                    @endif
                                </div>
                            </div>


                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="mission_module_group">
                                    @if (isset($mission['items']) && is_array($mission['items']))
                                        @php($sl = 0)
                                        @foreach ($mission['items'] as $item_data)
                                            <div class ="mission_module">
                                                {{-- <div class="row form-group mb-3 ">
                                                    <div class="col-sm-8"><label class="d-block">Logo</label>
                                                        <input name="contents[why_choose_us][items][{{ $sl }}][logo]"
                                                            class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">

                                                        @if (isset($item_data['logo']))
                                                            <input
                                                                name="contents[why_choose_us][items][{{ $sl }}][old_logo]"
                                                                value="{{ $item_data['logo'] }}" class="form-control"
                                                                type="hidden">
                                                            <img width="32" height="32"
                                                                src="{{ getPageBuilderImage($item_data['logo']) }}"
                                                                alt="image">
                                                        @endif
                                                    </div>


                                                </div> --}}


                                                <div class="row mb-3 form-group">


                                                <div class="col-sm-12">
                                                                <label class="w-100">Title</label>
                                                                <input name="contents[mission][items][{{$sl}}][title]" class="form-control" value="{{ $item_data['title'] ?? '' }}" type="text" placeholder="Enter Title">



                                                </div>

                                                </div>


                                                <div class="row mb-3  form-group">
                                                    {{-- <div class="col-sm-6" ><label class="d-block">Button Text</label>
                                                    <input name="contents[why_choose_us][items][{{$sl}}][btn_text]" class="form-control" value="{{ $item_data['btn_text'] ?? '' }}"  type="text" placeholder="Enter Button Text">
                                                    </div>
                                                    <div class="col-sm-6"><label class="d-block">Button Link</label>
                                                        <input name="contents[why_choose_us][items][{{$sl}}][btn_link]" class="form-control"  value="{{ $item_data['btn_link'] ?? '' }}"type="text" placeholder="Enter Button Link">
                                                    </div> --}}
                                                    <div class="col-sm-2 my-4">
                                                        <button type="button" class="btn btn-sm btn-danger" onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().remove();}"><i class="fa fa-trash"></i></button>
                                                    </div>
                                               </div>

                                                <hr>
                                            </div>
                                            @php($sl++)
                                        @endforeach
                                    @endif
                                </div>
                                <div class="form-group col-sm-12 p-0 pull-left">
                                    <button type="button" id="mission_module" class="btn btn-sm btn-success"><i
                                            class="fa fa-plus-circle"></i> Add Item
                                    </button>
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
        $('#mission_switch_btn').bootstrapToggle();
        $('#mission_module').click(function() {
                let recentCounter = $('.mission_module').length;
                let data = `
          <div class ="mission_module">

                    <div class="row mb-3 form-group">


                    <div class="col-sm-12">
                                    <label class="w-100">Title</label>
                                    <input name="contents[mission][items][${recentCounter}][title]" class="form-control" type="text" placeholder="Enter Title">

                    </div>

                    </div>


                <div class="row mb-3  form-group">

                            <div class="col-sm-2 my-4">
                                <button type="button" class="btn btn-sm btn-danger" onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().remove();}"><i class="fa fa-trash"></i></button>
                            </div>
                 </div>

           <hr>

          </div>


                    `;

                $('#mission_module_group').append(data);
            });
    })

</script>
