<li>
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#trustedbyDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="trustedbyDetailsCollapse">Trusted By Company<i class="ri-add-line open-icon"></i>
                        <i class="ri-subtract-line close-icon d-none"></i></span>

                    {{-- <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button"
                        aria-expanded="false" aria-controls="collapseExample">
                        Link with href
                    </a> --}}
                </div>
                <div class="col-sm-2">
                    <input id="trusted_by_switch_btn" class="float-right"
                        @if (isset($trusted_by['is_show'])) {{ $trusted_by['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[trusted_by][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>

        <div class="card-body collapse" id="trustedbyDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">

                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Header') }}</label>
                                    <input class="form-control" name="contents[trusted_by][header]" type="text"
                                        value="{{ old('trusted_by.header') ?? $trusted_by['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">
                                </div>
                            </div>


                            {{-- <div class="form-group row mb-3">
                                <label>Large Image (1320 X 415)</label>
                                <div>
                                    <input type="file" name="contents[trusted_by][large_image]" class="" />
                                    @if (isset($trusted_by['large_image']))
                                        <input type="hidden" name="contents[trusted_by][old_large_image]"
                                            value="{{ $trusted_by['large_image'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($trusted_by['large_image']) }}" alt="image">
                                    @endif
                                </div>
                            </div> --}}
                            <div class="box-body mb-3">
                                <h5>Add Trusted By Company</h5>

                                <div id="trusted_by_module_group">
                                    {{-- @dd($trusted_by) --}}
                                    @if (isset($trusted_by['items']) && is_array($trusted_by['items']))
                                        @php($sl = 0)
                                        @foreach ($trusted_by['items'] as $item_data)
                                            <div class ="trusted_by_module">
                                                <div class="row form-group mb-3 ">
                                                    <div class="col-sm-6"><label class="d-block">Logo</label>
                                                        <input name="contents[trusted_by][items][{{ $sl }}][logo]"
                                                            class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">

                                                        @if (isset($item_data['logo']))
                                                            <input
                                                                name="contents[trusted_by][items][{{ $sl }}][old_logo]"
                                                                value="{{ $item_data['logo'] }}" class="form-control"
                                                                type="hidden">
                                                            <img width="32" height="32"
                                                                src="{{ getPageBuilderImage($item_data['logo']) }}"
                                                                alt="image">
                                                        @endif
                                                    </div>

                                                    <div class="col-sm-2">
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
                                    <button type="button" id="trusted_by_module" class="btn btn-sm btn-success"><i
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
        $('#trusted_by_switch_btn').bootstrapToggle();
        $('#trusted_by_module').click(function() {
                let recentCounter = $('.trusted_by_module').length;
                let data = `
          <div class ="trusted_by_module">


                     <div class="row mb-3 form-group ">
                            <div class="col-sm-8"><label class="d-block">Logo</label>
                            <input name="contents[trusted_by][items][${recentCounter}][logo]" class="" type="file">
                            </div>
                            <div class="col-sm-4">
                                <button type="button" class="btn btn-sm btn-danger" onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().remove();}"><i class="fa fa-trash"></i></button>
                            </div>

                    </div>

           <hr>

          </div>


                    `;

                $('#trusted_by_module_group').append(data);
            });
    })

</script>
