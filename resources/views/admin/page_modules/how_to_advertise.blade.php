<li>
{{-- @dd($how_to_advertise) --}}
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#how_to_advertiseDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="how_to_advertiseDetailsCollapse">How To Advertise</span>

                    {{-- <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button"
                        aria-expanded="false" aria-controls="collapseExample">
                        Link with href
                    </a> --}}
                </div>
                <div class="col-sm-2">
                    <input id="how_to_advertise_switch_btn" class="float-right"
                        @if (isset($how_to_advertise['is_show'])) {{ $how_to_advertise['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[how_to_advertise][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>

        <div class="card-body collapse" id="how_to_advertiseDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">

                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Header') }}</label>
                                    <input class="form-control" name="contents[how_to_advertise][header]" type="text"
                                        value="{{ old('how_to_advertise.header') ?? $how_to_advertise['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">
                                </div>
                            </div>



                            {{-- <div class="form-group row mb-3">
                                <label>Large Image (1320 X 415)</label>
                                <div>
                                    <input type="file" name="contents[how_to_advertise][large_image]" class="" />
                                    @if (isset($how_to_advertise['large_image']))
                                        <input type="hidden" name="contents[how_to_advertise][old_large_image]"
                                            value="{{ $how_to_advertise['large_image'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($how_to_advertise['large_image']) }}" alt="image">
                                    @endif
                                </div>
                            </div> --}}
                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="how_to_advertise_module_group">
                                    {{-- @dd($how_to_advertise) --}}
                                    @if (isset($how_to_advertise['items']) && is_array($how_to_advertise['items']))
                                        @php($sl = 0)
                                        @foreach ($how_to_advertise['items'] as $item_data)
                                        {{-- @dd($item_data[]) --}}
                                            <div class ="how_to_advertise_module">

                                                <div class="row form-group mb-3 ">
                                                    <div class="col-sm-8"><label class="d-block">Image (247x138)</label>
                                                        <input name="contents[how_to_advertise][items][{{ $sl }}][logo]"
                                                            class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">

                                                        @if (isset($item_data['logo']))
                                                            <input
                                                                name="contents[how_to_advertise][items][{{ $sl }}][old_logo]"
                                                                value="{{ $item_data['logo'] }}" class="form-control"
                                                                type="hidden">
                                                            <img width="32" height="32"
                                                                src="{{ getPageBuilderImage($item_data['logo']) }}"
                                                                alt="image">
                                                        @endif
                                                    </div>


                                                </div>
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12"><label class="d-block">{{ __('Description') }}</label>
                                                                <textarea name="contents[how_to_advertise][items][{{ $sl }}][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ $item_data['description'] ?? 't' }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="row mb-3  form-group">


                                                    <div class="col-sm-6 my-4">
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
                                    <button type="button" id="how_to_advertise_module" class="btn btn-sm btn-success"><i
                                            class="fa fa-plus-circle"></i> Add Item
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


            </div>

        </div>
    </div>
</li>

<script type="text/javascript">
    $(document).ready(function () {
        $('#how_to_advertise_switch_btn').bootstrapToggle();
        $('#how_to_advertise_module').click(function() {
                let recentCounter = $('.how_to_advertise_module').length;
                let data = `
          <div class ="how_to_advertise_module">


                     <div class="row mb-3 form-group ">
                            <div class="col-sm-12"><label class="d-block">Image (247x138)</label>
                            <input name="contents[how_to_advertise][items][${recentCounter}][logo]" class="" type="file">
                            </div>


                    </div>




                    <div class="row mb-3 form-group">
                                                    <div class="col-sm-12"><label class="d-block">{{ __('Description') }}</label>
                                                                <textarea name="contents[how_to_advertise][items][${recentCounter}][description]" class="form-control"  rows="4" placeholder="Enter Description"></textarea>
                                                    </div>
                    </div>

                <div class="row mb-3  form-group">


                            <div class="col-sm-6 my-4">
                                <button type="button" class="btn btn-sm btn-danger" onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().remove();}"><i class="fa fa-trash"></i></button>
                            </div>
                 </div>

           <hr>

          </div>


                    `;

                $('#how_to_advertise_module_group').append(data);
            });
    })

</script>
