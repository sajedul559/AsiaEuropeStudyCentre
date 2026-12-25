<li>
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#contactDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="contactDetailsCollapse">Contact</span>

                    {{-- <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button"
                        aria-expanded="false" aria-controls="collapseExample">
                        Link with href
                    </a> --}}
                </div>
                <div class="col-sm-2">
                    <input id="contact_switch_btn" class="float-right"
                        @if (isset($contact['is_show'])) {{ $contact['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[contact][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>

        <div class="card-body collapse" id="contactDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">



                            <div class="form-group row mb-3">

                                <label class="w-100">{{ __('Header') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[contact][header]" type="text"
                                        value="{{ old('contact.header') ?? $contact['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">

                                </div>
                            </div>
                            <div class="form-group row mb-3">

                                <label class="w-100">{{ __('Sub Header') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[contact][sub_header]" type="text"
                                        value="{{ old('contact.sub_header') ?? $contact['sub_header'] ?? '' }}" placeholder="{{ __('Enter Sub Header') }}">

                                </div>
                            </div>
                            {{-- <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('Button Text') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[contact][button_txt]"
                                        type="text" value="{{ old('contact.button_txt') ?? $contact['button_txt'] ?? ''}}"
                                        placeholder="{{ __('Enter Button Text') }}">

                                </div>
                            </div>
                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('Button Link') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[contact][button_link]"
                                        type="text" value="{{ old('contact.button_link') ?? $contact['button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter Button Link') }}">

                                </div>
                            </div> --}}

                            {{-- <div class="form-group row mb-3">
                                <label>Large Image (1320 X 415)</label>
                                <div>
                                    <input type="file" name="contents[contact][large_image]" class="" />
                                    @if (isset($contact['large_image']))
                                        <input type="hidden" name="contents[contact][old_large_image]"
                                            value="{{ $contact['large_image'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($contact['large_image']) }}" alt="image">
                                    @endif
                                </div>
                            </div> --}}
                            {{-- <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="contact_module_group">

                                    @if (isset($contact['items']) && is_array($contact['items']))
                                        @php($sl = 0)
                                        @foreach ($contact['items'] as $item_data)
                                            <div class ="contact_module">
                                                <div class="row form-group mb-3 ">
                                                    <div class="col-sm-6"><label class="d-block">Logo</label>
                                                        <input name="contents[contact][items][{{ $sl }}][logo]"
                                                            class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">

                                                        @if (isset($item_data['logo']))
                                                            <input
                                                                name="contents[contact][items][{{ $sl }}][old_logo]"
                                                                value="{{ $item_data['logo'] }}" class="form-control"
                                                                type="hidden">
                                                            <img width="32" height="32"
                                                                src="{{ getPageBuilderImage($item_data['logo']) }}"
                                                                alt="image">
                                                        @endif
                                                    </div>
                                                    <div class="row mb-3 form-group">
                                                        <div class="col-sm-12"><label class="d-block">Description</label>
                                                                    <textarea name="contents[contact][items][{{ $sl }}][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ $item_data['description'] ?? '' }}</textarea>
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
                                    <button type="button" id="contact_module" class="btn btn-sm btn-success"><i
                                            class="fa fa-plus-circle"></i> Add Item
                                    </button>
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
        $('#contact_switch_btn').bootstrapToggle();
        /*
        $('#contact_module').click(function() {
                let recentCounter = $('.contact_module').length;
                let data = `
                <div class="contact_module">
                    <div class="row mb-3 form-group">
                        <div class="col-sm-8">
                            <label class="d-block">Logo</label>
                            <input name="contents[contact][items][${recentCounter}][logo]" class="" type="file">
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <div class="col-sm-12">
                            <label class="d-block">Description</label>
                            <textarea name="contents[contact][items][${recentCounter}][description]" class="form-control" rows="4" placeholder="Enter Description"></textarea>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-sm btn-danger" onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().remove();}"><i class="fa fa-trash"></i></button>
                    </div>
                    <hr>
                </div>



                    `;

                $('#contact_module_group').append(data);
            });
            */
    })

</script>
