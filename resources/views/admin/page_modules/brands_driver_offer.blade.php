<li id="experience">
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">

            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#driver_offerCollapse" role="button" aria-expanded="false"
                        aria-controls="driver_offerCollapse">Driver Offer</span>

                </div>
                <div class="col-sm-2">
                    <input id="driver_offer_switch_btn" class="float-right"
                        @if (isset($driver_offer['is_show'])) {{ $driver_offer['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[driver_offer][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>
        <div class="card-body collapse" id="driver_offerCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">

                            <div class="form-group row mb-3">

                                <div class="col-sm-12">
                                    <label for="example-text-input"
                                    class="col-form-label">{{ __('Header') }}</label>
                                    <input class="form-control" name="contents[driver_offer][header]" type="text"
                                        value="{{ old('driver_offer.header') ?? $driver_offer['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">

                                </div>
                            </div>
                            {{-- <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Sub Header') }}</label>
                                            <textarea name="contents[driver_offer][sub_header]" class="form-control"  rows="4" placeholder="{{ __(' Enter Sub Header') }}">{{ $item_data['sub_header'] ?? '' }}</textarea>
                                </div>
                            </div> --}}

                            <div class="box-body mb-3">
                                <h5>Add Offer</h5>

                                <div id="driver_offer_module_group">
                                    @if (isset($driver_offer['items']) && is_array($driver_offer['items']))
                                        @php($sl = 0)
                                        @foreach ($driver_offer['items'] as $item_data)
                                            <div class ="driver_offer_module">
                                                {{-- <div class="row form-group mb-3 ">
                                                    <div class="col-sm-8"><label class="d-block">Logo</label>
                                                        <input name="contents[driver_offer][items][{{ $sl }}][logo]"
                                                            class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">

                                                        @if (isset($item_data['logo']))
                                                            <input
                                                                name="contents[driver_offer][items][{{ $sl }}][old_logo]"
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
                                                                <input name="contents[driver_offer][items][{{$sl}}][title]" class="form-control" value="{{ $item_data['title'] ?? '' }}" type="text" placeholder="Enter Title">



                                                </div>

                                                </div>
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12"><label class="d-block">Description</label>
                                                                <textarea name="contents[driver_offer][items][{{$sl}}][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ $item_data['description'] ?? '' }}</textarea>
                                                    </div>
                                                </div>

                                                <div class="row mb-3  form-group">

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
                                    <button type="button" id="driver_offer_module" class="btn btn-sm btn-success"><i
                                            class="fa fa-plus-circle"></i> Add Item
                                    </button>
                                </div>
                            </div>

                            {{-- <div class="row mb-3">
                                <label for="example-text-input"
                                    class="col-sm-3 col-form-label">{{ __('First Button Text') }}</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="contents[driver_offer][first_button_txt]" type="text"
                                        value="{{ old('driver_offer.first_button_txt') ?? $driver_offer['first_button_txt'] ?? '' }}"
                                        placeholder="{{ __('Enter First Button Texxt') }}">

                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="example-text-input"
                                    class="col-sm-3 col-form-label">{{ __('First Button Link') }}</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="contents[driver_offer][first_button_link]"
                                        type="text" value="{{ old('driver_offer.first_button_link') ?? $driver_offer['first_button_link'] ?? '' }}"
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
        $('#driver_offer_switch_btn').bootstrapToggle();
        $('#driver_offer_module').click(function() {
                let recentCounter = $('.driver_offer_module').length;
                let data = `
          <div class ="driver_offer_module">

                <div class="row mb-3 form-group">


                            <div class="col-sm-12">
                                <label class="w-100">Title</label>
                                <input name="contents[driver_offer][items][${recentCounter}][title]" class="form-control"  type="text"  placeholder="Enter Title">



                            </div>


                 </div>
                <div class="row mb-3 form-group">
                    <div class="col-sm-12"><label class="d-block">Description</label>
                                <textarea name="contents[driver_offer][items][${recentCounter}][description]" class="form-control"  rows="4" placeholder="Enter Description"></textarea>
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

                $('#driver_offer_module_group').append(data);
            });
    })
</script>
