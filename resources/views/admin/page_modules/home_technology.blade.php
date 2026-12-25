<li id="experience">
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">

            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#technologyCollapse" role="button" aria-expanded="false"
                        aria-controls="technologyCollapse">Technology<i class="ri-add-line open-icon"></i>
                        <i class="ri-subtract-line close-icon d-none"></i></span>

                </div>
                <div class="col-sm-2">
                    <input id="technology_switch_btn" class="float-right"
                        @if (isset($technology['is_show'])) {{ $technology['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[technology][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>
        <div class="card-body collapse" id="technologyCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">

                            <div class="form-group row mb-3">

                                <div class="col-sm-12">
                                    <label for="example-text-input"
                                    class="col-form-label">{{ __('Header') }}</label>
                                    <input class="form-control" name="contents[technology][header]" type="text"
                                        value="{{ old('technology.header') ?? $technology['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">

                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label>Large Image (1320 X 415)</label>
                                <div>
                                    <input type="file" name="contents[technology][large_image]" class="" />
                                    @if (isset($technology['large_image']))
                                        <input type="hidden" name="contents[technology][old_large_image]"
                                            value="{{ $technology['large_image'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($technology['large_image']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="service_item_module_group">
                                    @if (isset($technology['items']) && is_array($technology['items']))
                                        @php($sl = 0)
                                        @foreach ($technology['items'] as $item_data)
                                            <div class ="service_item_module">
                                                {{-- <div class="row form-group mb-3 ">
                                                    <div class="col-sm-8"><label class="d-block">Logo</label>
                                                        <input name="contents[technology][items][{{ $sl }}][logo]"
                                                            class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">

                                                        @if (isset($item_data['logo']))
                                                            <input
                                                                name="contents[technology][items][{{ $sl }}][old_logo]"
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
                                                                <input name="contents[technology][items][{{$sl}}][title]" class="form-control" value="{{ $item_data['title'] ?? '' }}" type="text" placeholder="Enter Title">



                                                </div>

                                                </div>
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12"><label class="d-block">Description</label>
                                                                <textarea name="contents[technology][items][{{$sl}}][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ $item_data['description'] ?? '' }}</textarea>
                                                    </div>
                                                </div>

                                                <div class="row mb-3  form-group">
                                                    <div class="col-sm-6" ><label class="d-block">Button Text</label>
                                                    <input name="contents[technology][items][{{$sl}}][btn_text]" class="form-control" value="{{ $item_data['btn_text'] ?? '' }}"  type="text" placeholder="Enter Button Text">
                                                    </div>
                                                    <div class="col-sm-6"><label class="d-block">Button Link</label>
                                                        <input name="contents[technology][items][{{$sl}}][btn_link]" class="form-control"  value="{{ $item_data['btn_link'] ?? '' }}"type="text" placeholder="Enter Button Link">
                                                    </div>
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
                                    <button type="button" id="service_item_module" class="btn btn-sm btn-success"><i
                                            class="fa fa-plus-circle"></i> Add Item
                                    </button>
                                </div>
                            </div>

                            {{-- <div class="row mb-3">
                                <label for="example-text-input"
                                    class="col-sm-3 col-form-label">{{ __('First Button Text') }}</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="contents[technology][first_button_txt]" type="text"
                                        value="{{ old('technology.first_button_txt') ?? $technology['first_button_txt'] ?? '' }}"
                                        placeholder="{{ __('Enter First Button Texxt') }}">

                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="example-text-input"
                                    class="col-sm-3 col-form-label">{{ __('First Button Link') }}</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="contents[technology][first_button_link]"
                                        type="text" value="{{ old('technology.first_button_link') ?? $technology['first_button_link'] ?? '' }}"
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
        $('#technology_switch_btn').bootstrapToggle();
        $('#service_item_module').click(function() {
                let recentCounter = $('.service_item_module').length;
                let data = `
          <div class ="service_item_module">

                <div class="row mb-3 form-group">


                            <div class="col-sm-12">
                                <label class="w-100">Title</label>
                                <input name="contents[technology][items][${recentCounter}][title]" class="form-control"  type="text"  placeholder="Enter Title">



                            </div>


                 </div>
                <div class="row mb-3 form-group">
                    <div class="col-sm-12"><label class="d-block">Description</label>
                                <textarea name="contents[technology][items][${recentCounter}][description]" class="form-control"  rows="4" placeholder="Enter Description"></textarea>
                    </div>
                </div>


                <div class="row mb-3  form-group">
                            <div class="col-sm-6" ><label class="d-block">Button Text</label>
                            <input name="contents[technology][items][${recentCounter}][btn_text]" class="form-control" type="text" placeholder="Enter Button Text">
                            </div>
                            <div class="col-sm-6"><label class="d-block">Button Link</label>
                                <input name="contents[technology][items][${recentCounter}][btn_link]" class="form-control" type="text" placeholder="Enter Button Link">
                            </div>
                            <div class="col-sm-2 my-4">
                                <button type="button" class="btn btn-sm btn-danger" onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().remove();}"><i class="fa fa-trash"></i></button>
                            </div>
                 </div>

           <hr>

          </div>


                    `;

                $('#service_item_module_group').append(data);
            });
    })
</script>
