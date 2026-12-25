<li id="experience">
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">

            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#at_a_galanceCollapse" role="button" aria-expanded="false"
                        aria-controls="at_a_galanceCollapse">At A Galance<i class="ri-add-line open-icon"></i>
                        <i class="ri-subtract-line close-icon d-none"></i></span>

                </div>
                <div class="col-sm-2">
                    <input id="at_a_galance_switch_btn" class="float-right"
                        @if (isset($at_a_galance['is_show'])) {{ $at_a_galance['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[at_a_galance][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>
        {{-- @dd($at_a_galance) --}}
        <div class="card-body collapse" id="at_a_galanceCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">
                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('First Button Text') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[at_a_galance][g_button_txt]"
                                        type="text" value="{{ old('at_a_galance.g_button_txt') ?? $at_a_galance['g_button_txt'] ?? ''}}"
                                        placeholder="{{ __('Enter First Button Text') }}">

                                </div>
                            </div>
                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('First Button Link') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[at_a_galance][button_link]"
                                        type="text" value="{{ old('at_a_galance.button_link') ?? $at_a_galance['button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter First Button Link') }}">

                                </div>
                            </div>
                            <div class="form-group row mb-3">

                                <label class="w-100">{{ __('Header') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[at_a_galance][header]" type="text"
                                        value="{{ old('at_a_galance.header') ?? $at_a_galance['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">

                                </div>
                            </div>
                            <div class="form-group row mb-3">

                                <label class="w-100">{{ __('Sub Header') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[at_a_galance][sub_header]" type="text"
                                        value="{{ old('at_a_galance.sub_header') ?? $at_a_galance['sub_header'] ?? '' }}" placeholder="{{ __('Enter Sub Header') }}">

                                </div>
                            </div>

                            <div class="row mb-3 form-group">

                                <label class="d-block"> {{ __('Description') }}</label>
                                <div class="col-sm-12">
                                    <textarea name="contents[at_a_galance][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ $at_a_galance['description'] ?? '' }}</textarea>


                                </div>
                            </div>

                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('Second Button Text') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[at_a_galance][f_button_txt]"
                                        type="text" value="{{ old('at_a_galance.f_button_txt') ?? $at_a_galance['f_button_txt'] ?? ''}}"
                                        placeholder="{{ __('Enter Second Button Text') }}">

                                </div>
                            </div>
                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('Second ButtonLink') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[at_a_galance][f_button_link]"
                                        type="text" value="{{ old('at_a_galance.f_button_link') ?? $at_a_galance['f_button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter Second ButtonLink') }}">

                                </div>
                            </div>
                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('Third Button Text') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[at_a_galance][s_button_txt]"
                                        type="text" value="{{ old('at_a_galance.s_button_txt') ?? $at_a_galance['s_button_txt'] ?? ''}}"
                                        placeholder="{{ __('Enter Third Button Text') }}">

                                </div>
                            </div>
                            <div class="row form-group mb-3">

                                <label class="d-block"> {{ __('Third Button Link') }}</label>

                                <div class="col-sm-12">
                                    <input class="form-control" name="contents[at_a_galance][s_button_link]"
                                        type="text" value="{{ old('at_a_galance.s_button_link') ?? $at_a_galance['s_button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter Third Button Link') }}">

                                </div>
                            </div>


                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="at_a_galance_module_group">
                                    @if (isset($at_a_galance['items']) && is_array($at_a_galance['items']))
                                        @php($sl = 0)
                                        @foreach ($at_a_galance['items'] as $item_data)
                                            <div class ="at_a_galance_module">
                                                {{-- <div class="row form-group mb-3 ">
                                                    <div class="col-sm-8"><label class="d-block">Logo</label>
                                                        <input name="contents[at_a_galance][items][{{ $sl }}][logo]"
                                                            class="" type="file">
                                                    </div>
                                                    <div class="col-sm-4 p-0">

                                                        @if (isset($item_data['logo']))
                                                            <input
                                                                name="contents[at_a_galance][items][{{ $sl }}][old_logo]"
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
                                                        <label class="w-100">Number Of User</label>
                                                        <input name="contents[at_a_galance][items][{{ $sl }}][number_of_user]" class="form-control" value="{{ $item_data['number_of_user'] ?? '' }}" type="text"  placeholder="Enter Numer Of User">



                                                    </div>

                                                </div>
                                                <div class="row mb-3 form-group">
                                                    <div class="col-sm-12">
                                                        <label class="w-100">Category Name</label>
                                                        <input name="contents[at_a_galance][items][{{ $sl }}][category_name]" class="form-control" value="{{ $item_data['category_name'] ?? '' }}" type="text"  placeholder="Enter Category Name">



                                                    </div>
                                                </div>

                                                <div class="row mb-3  form-group">
                                                    {{-- <div class="col-sm-6" ><label class="d-block">Button Text</label>
                                                    <input name="contents[at_a_galance][items][{{$sl}}][btn_text]" class="form-control" value="{{ $item_data['btn_text'] ?? '' }}"  type="text" placeholder="Enter Button Text">
                                                    </div>
                                                    <div class="col-sm-6"><label class="d-block">Button Link</label>
                                                        <input name="contents[at_a_galance][items][{{$sl}}][btn_link]" class="form-control"  value="{{ $item_data['btn_link'] ?? '' }}"type="text" placeholder="Enter Button Link">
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
                                    <button type="button" id="at_a_galance_module" class="btn btn-sm btn-success"><i
                                            class="fa fa-plus-circle"></i> Add Item
                                    </button>
                                </div>
                            </div>

                            {{-- <div class="row mb-3">
                                <label for="example-text-input"
                                    class="col-sm-3 col-form-label">{{ __('First Button Text') }}</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="contents[at_a_galance][first_button_txt]" type="text"
                                        value="{{ old('at_a_galance.first_button_txt') ?? $at_a_galance['first_button_txt'] ?? '' }}"
                                        placeholder="{{ __('Enter First Button Texxt') }}">

                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="example-text-input"
                                    class="col-sm-3 col-form-label">{{ __('First Button Link') }}</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="contents[at_a_galance][first_button_link]"
                                        type="text" value="{{ old('at_a_galance.first_button_link') ?? $at_a_galance['first_button_link'] ?? '' }}"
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
        $('#at_a_galance_switch_btn').bootstrapToggle();
        $('#at_a_galance_module').click(function() {
                let recentCounter = $('.at_a_galance_module').length;
                let data = `
          <div class ="at_a_galance_module">

                <div class="row mb-3 form-group">


                            <div class="col-sm-12">
                                <label class="w-100">Number Of User</label>
                                <input name="contents[at_a_galance][items][${recentCounter}][number_of_user]" class="form-control"  type="text"  placeholder="Enter Numer Of User">



                            </div>


                 </div>
                 <div class="row mb-3 form-group">


                    <div class="col-sm-12">
                        <label class="w-100">Category Name</label>
                        <input name="contents[at_a_galance][items][${recentCounter}][category_name]" class="form-control"  type="text"  placeholder="Enter Category Name">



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

                $('#at_a_galance_module_group').append(data);
            });
    })
</script>
