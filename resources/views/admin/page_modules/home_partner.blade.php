<li>
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#partnerDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="partnerDetailsCollapse">Partners<i class="ri-add-line open-icon"></i>
                        <i class="ri-subtract-line close-icon d-none"></i></span>

                    {{-- <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button"
                        aria-expanded="false" aria-controls="collapseExample">
                        Link with href
                    </a> --}}
                </div>
                <div class="col-sm-2">
                    <input id="partner_switch_btn" class="float-right"
                        @if (isset($partner['is_show'])) {{ $partner['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[partner][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>

        <div class="card-body collapse" id="partnerDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">



                            <div class="form-group row mb-3">

                                <label class="w-100">{{ __('Header') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[partner][header]" type="text"
                                        value="{{ old('partner.header') ?? $partner['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">

                                </div>
                            </div>
                            <div class="form-group row mb-3">

                                <label class="w-100">{{ __('Sub Header') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[partner][sub_header]" type="text"
                                        value="{{ old('partner.sub_header') ?? $partner['sub_header'] ?? '' }}" placeholder="{{ __('Enter Sub Header') }}">

                                </div>
                            </div>
                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('Button Text') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[partner][button_txt]"
                                        type="text" value="{{ old('partner.button_txt') ?? $partner['button_txt'] ?? ''}}"
                                        placeholder="{{ __('Enter Button Text') }}">

                                </div>
                            </div>
                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('Button Link') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[partner][button_link]"
                                        type="text" value="{{ old('partner.button_link') ?? $partner['button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter Button Link') }}">

                                </div>
                            </div>

                            {{-- <div class="form-group row mb-3">
                                <label>Large Image (1320 X 415)</label>
                                <div>
                                    <input type="file" name="contents[partner][large_image]" class="" />
                                    @if (isset($partner['large_image']))
                                        <input type="hidden" name="contents[partner][old_large_image]"
                                            value="{{ $partner['large_image'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($partner['large_image']) }}" alt="image">
                                    @endif
                                </div>
                            </div> --}}
                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="partner_module_group">
                                    {{-- @dd($partner) --}}
                                    @if (isset($partner['items']) && is_array($partner['items']))
                                        @php($sl = 0)
                                        @foreach ($partner['items'] as $item_data)
                                            <div class ="partner_module">
                                                <div class="row form-group mb-3 ">
                                                    <div class="col-sm-6"><label class="d-block">Logo</label>
                                                        <input name="contents[partner][items][{{ $sl }}][logo]"
                                                            class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">

                                                        @if (isset($item_data['logo']))
                                                            <input
                                                                name="contents[partner][items][{{ $sl }}][old_logo]"
                                                                value="{{ $item_data['logo'] }}" class="form-control"
                                                                type="hidden">
                                                            <img width="32" height="32"
                                                                src="{{ getPageBuilderImage($item_data['logo']) }}"
                                                                alt="image">
                                                        @endif
                                                    </div>
                                                    <div class="row mb-3 form-group">
                                                        <div class="col-sm-12"><label class="d-block">Description</label>
                                                                    <textarea name="contents[partner][items][{{ $sl }}][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ $item_data['description'] ?? '' }}</textarea>
                                                        </div>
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
                                    <button type="button" id="partner_module" class="btn btn-sm btn-success"><i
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
        $('#partner_switch_btn').bootstrapToggle();
        $('#partner_module').click(function() {
                let recentCounter = $('.partner_module').length;
                let data = `
                <div class="partner_module">
                    <div class="row mb-3 form-group">
                        <div class="col-sm-8">
                            <label class="d-block">Logo</label>
                            <input name="contents[partner][items][${recentCounter}][logo]" class="" type="file">
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <div class="col-sm-12">
                            <label class="d-block">Description</label>
                            <textarea name="contents[partner][items][${recentCounter}][description]" class="form-control" rows="4" placeholder="Enter Description"></textarea>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-sm btn-danger" onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().remove();}"><i class="fa fa-trash"></i></button>
                    </div>
                    <hr>
                </div>



                    `;

                $('#partner_module_group').append(data);
            });
    })

</script>
