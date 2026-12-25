<li>
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#advertising_journeyDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="advertising_journeyDetailsCollapse">Advertising Journey</span>

                    {{-- <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button"
                        aria-expanded="false" aria-controls="collapseExample">
                        Link with href
                    </a> --}}
                </div>
                <div class="col-sm-2">
                    <input id="advertising_journey_switch_btn" class="float-right"
                        @if (isset($advertising_journey['is_show'])) {{ $advertising_journey['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[advertising_journey][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>

        <div class="card-body collapse" id="advertising_journeyDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">



                            <div class="form-group row mb-3">

                                <label class="w-100">{{ __('Header') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[advertising_journey][header]" type="text"
                                        value="{{ old('advertising_journey.header') ?? $advertising_journey['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">

                                </div>
                            </div>

                            <div class="box-body mb-5">
                                <h5>Add Slider Item</h5>

                                <div id="advertising_journey_module_group">
                                    @if (isset($advertising_journey['galleries']) && is_array($advertising_journey['galleries']))
                                        @php($sl = 0)
                                        @foreach ($advertising_journey['galleries'] as $item_data)
                                            <div class="advertising_journey_module">
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-8">
                                                        <label class="d-block">Thumbnail Image</label>
                                                        <input name="contents[advertising_journey][galleries][{{ $sl }}][thumbnail]" class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">
                                                        @if (isset($item_data['thumbnail']))
                                                            <input name="contents[advertising_journey][galleries][{{ $sl }}][old_thumbnail]" value="{{ $item_data['thumbnail'] }}" class="form-control" type="hidden">
                                                            <img width="32" height="32" src="{{ getPageBuilderImage($item_data['thumbnail']) }}" alt="image">
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-8">
                                                        <label class="d-block">Image</label>
                                                        <input name="contents[advertising_journey][galleries][{{ $sl }}][image]" class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">
                                                        @if (isset($item_data['image']))
                                                            <input name="contents[advertising_journey][galleries][{{ $sl }}][old_image]" value="{{ $item_data['image'] }}" class="form-control" type="hidden">
                                                            <img width="32" height="32" src="{{ getPageBuilderImage($item_data['image']) }}" alt="image">
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-2 my-4">
                                                        <button type="button" class="btn btn-sm btn-danger" onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().remove();}">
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
                                    <button type="button" id="advertising_journey_module" class="btn btn-sm btn-success"><i class="fa fa-plus-circle"></i> Add Item</button>
                                </div>
                            </div>

                            <div class="box-body mb-3">
                                <h5>Add Description Item</h5>

                                <div id="advertising_journey_item_module_group">
                                    @if (isset($advertising_journey['items']) && is_array($advertising_journey['items']))
                                        @php($sl = 0)
                                        @foreach ($advertising_journey['items'] as $item_data)
                                            <div class ="advertising_journey_item_module">



                                                <div class="row mb-3 form-group">


                                                    <div class="col-sm-12">
                                                                    <label class="w-100">Title</label>
                                                                    <input name="contents[advertising_journey][items][{{ $sl }}][title]" value="{{ $item_data['title'] }}" class="form-control" type="text" placeholder="Enter Title">

                                                    </div>

                                                </div>
                                                <div class="row mb-3 form-group">


                                                    <div class="col-sm-12">
                                                                    <label class="w-100"> Sub Title</label>
                                                                    <input name="contents[advertising_journey][items][{{ $sl }}][sub_title]"  value="{{ $item_data['sub_title'] }}" class="form-control" type="text" placeholder="Enter Sub Title">

                                                    </div>

                                                </div>
                                                <div class="row mb-3 form-group">


                                                    <div class="col-sm-12"><label class="d-block">Description</label>
                                                                <textarea name="contents[advertising_journey][items][{{ $sl }}][description]"value="{{ $item_data['description'] }}"  class="form-control"  rows="4" placeholder="Enter Description">{{ $item_data['description'] ?? '' }}</textarea>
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
                                    <button type="button" id="advertising_journey_item_module" class="btn btn-sm btn-success"><i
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
        $('#advertising_journey_switch_btn').bootstrapToggle();
        $('#advertising_journey_module').click(function() {
                let recentCounter = $('.advertising_journey_module').length;
                let data = `
          <div class ="advertising_journey_module">

                    <div class="row mb-3 form-group ">
                            <div class="col-sm-12"><label class="d-block">Thumbnail Image</label>
                            <input name="contents[advertising_journey][galleries][${recentCounter}][thumbnail]" class="" type="file">
                            </div>


                    </div>
                    <div class="row mb-3 form-group ">
                            <div class="col-sm-12"><label class="d-block">Image</label>
                            <input name="contents[advertising_journey][galleries][${recentCounter}][image]" class="" type="file">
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

            $('#advertising_journey_module_group').append(data);
            });

            $('#advertising_journey_item_module').click(function() {
                let recentCounter = $('.advertising_journey_item_module').length;
                let data = `
          <div class ="advertising_journey_item_module">

                    <div class="row mb-3 form-group">


                        <div class="col-sm-12">
                                        <label class="w-100">Title</label>
                                        <input name="contents[advertising_journey][items][${recentCounter}][title]" class="form-control" type="text" placeholder="Enter Title">

                        </div>

                    </div>
                    <div class="row mb-3 form-group">


                        <div class="col-sm-12">
                                        <label class="w-100"> Sub Title</label>
                                        <input name="contents[advertising_journey][items][${recentCounter}][sub_title]" class="form-control" type="text" placeholder="Enter Sub Title">

                        </div>

                    </div>
                    <div class="row mb-3 form-group">


                        <div class="col-sm-12"><label class="d-block">Description</label>
                                    <textarea name="contents[advertising_journey][items][${recentCounter}][description]" class="form-control"  rows="4" placeholder="Enter Description"></textarea>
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

                $('#advertising_journey_item_module_group').append(data);
            });
    })


</script>
