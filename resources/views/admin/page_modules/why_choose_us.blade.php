<li id="experience">
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">

            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#why_choose_usCollapse" role="button" aria-expanded="false"
                        aria-controls="why_choose_usCollapse">Why Choose Us<i class="ri-add-line open-icon"></i>
                        <i class="ri-subtract-line close-icon d-none"></i></span>

                </div>
                <div class="col-sm-2">
                    <input id="why_choose_us_switch_btn" class="float-right"
                        @if (isset($why_choose_us['is_show'])) {{ $why_choose_us['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[why_choose_us][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>
        <div class="card-body collapse" id="why_choose_usCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">

                            <div class="form-group row mb-3">

                                <div class="col-sm-12">
                                    <label for="example-text-input"
                                    class="col-form-label">{{ __('Header') }}</label>
                                    <input class="form-control" name="contents[why_choose_us][header]" type="text"
                                        value="{{ old('why_choose_us.header') ?? $why_choose_us['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">

                                </div>
                                <div class="col-sm-12">
                                    <label for="example-text-input"
                                    class="col-form-label">{{ __('Sub Header') }}</label>
                                    <input class="form-control" name="contents[why_choose_us][sub_header]" type="text"
                                        value="{{ old('why_choose_us.sub_header') ?? $why_choose_us['sub_header'] ?? '' }}" placeholder="{{ __('Enter Sub Header') }}">

                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label>Large Image (507 X 570)</label>
                                <div>
                                    <input type="file" name="contents[why_choose_us][large_image]" class="" />
                                    @if (isset($why_choose_us['large_image']))
                                        <input type="hidden" name="contents[why_choose_us][old_large_image]"
                                            value="{{ $why_choose_us['large_image'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($why_choose_us['large_image']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="why_choose_us_module_group">
                                    @if (isset($why_choose_us['items']) && is_array($why_choose_us['items']))
                                        @php($sl = 0)
                                        @foreach ($why_choose_us['items'] as $item_data)
                                            <div class ="why_choose_us_module">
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
                                                                <label class="w-100">Name</label>
                                                                <input name="contents[why_choose_us][items][{{$sl}}][name]" class="form-control" value="{{ $item_data['name'] ?? '' }}" type="text" placeholder="Enter name">



                                                </div>

                                                </div>
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12"><label class="d-block">Description</label>
                                                                <textarea name="contents[why_choose_us][items][{{$sl}}][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ $item_data['description'] ?? '' }}</textarea>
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
                                    <button type="button" id="why_choose_us_module" class="btn btn-sm btn-success"><i
                                            class="fa fa-plus-circle"></i> Add Item
                                    </button>
                                </div>
                            </div>

                            {{-- <div class="row mb-3">
                                <label for="example-text-input"
                                    class="col-sm-3 col-form-label">{{ __('First Button Text') }}</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="contents[why_choose_us][first_button_txt]" type="text"
                                        value="{{ old('why_choose_us.first_button_txt') ?? $why_choose_us['first_button_txt'] ?? '' }}"
                                        placeholder="{{ __('Enter First Button Texxt') }}">

                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="example-text-input"
                                    class="col-sm-3 col-form-label">{{ __('First Button Link') }}</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="contents[why_choose_us][first_button_link]"
                                        type="text" value="{{ old('why_choose_us.first_button_link') ?? $why_choose_us['first_button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter First Button Link') }}">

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
        $('#why_choose_us_switch_btn').bootstrapToggle();
        $('#why_choose_us_module').click(function() {
                let recentCounter = $('.why_choose_us_module').length;
                let data = `
          <div class ="why_choose_us_module">

                <div class="row mb-3 form-group">


                            <div class="col-sm-12">
                                <label class="w-100">Name</label>
                                <input name="contents[why_choose_us][items][${recentCounter}][name]" class="form-control"  type="text"  placeholder="Enter name">



                            </div>


                 </div>
                <div class="row mb-3 form-group">
                    <div class="col-sm-12"><label class="d-block">Description</label>
                                <textarea name="contents[why_choose_us][items][${recentCounter}][description]" class="form-control"  rows="4" placeholder="Enter Description"></textarea>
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

                $('#why_choose_us_module_group').append(data);
            });
    })
</script>
