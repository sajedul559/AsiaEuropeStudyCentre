<li>
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#galleryDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="galleryDetailsCollapse">Gallery</span>

                    {{-- <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button"
                        aria-expanded="false" aria-controls="collapseExample">
                        Link with href
                    </a> --}}
                </div>
                <div class="col-sm-2">
                    <input id="gallery_switch_btn" class="float-right"
                        @if (isset($gallery['is_show'])) {{ $gallery['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[gallery][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>

        <div class="card-body collapse" id="galleryDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">


                            <div class="form-group row mb-3">
                                <label>First Image (312 X 266)</label>
                                <div>
                                    <input type="file" name="contents[gallery][img_1]" class="" />
                                    @if (isset($gallery['img_1']))
                                        <input type="hidden" name="contents[gallery][old_img_1]"
                                            value="{{ $gallery['img_1'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($gallery['img_1']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label>Second Image (312 X 379)</label>
                                <div>
                                    <input type="file" name="contents[gallery][img_2]" class="" />
                                    @if (isset($gallery['img_2']))
                                        <input type="hidden" name="contents[gallery][old_img_2]"
                                            value="{{ $gallery['img_2'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($gallery['img_2']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label>Third Image (312 X 288)</label>
                                <div>
                                    <input type="file" name="contents[gallery][img_3]" class="" />
                                    @if (isset($gallery['img_3']))
                                        <input type="hidden" name="contents[gallery][old_img_3]"
                                            value="{{ $gallery['img_3'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($gallery['img_3']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label>Fourth Image (312 X 379)</label>
                                <div>
                                    <input type="file" name="contents[gallery][img_4]" class="" />
                                    @if (isset($gallery['img_4']))
                                        <input type="hidden" name="contents[gallery][old_img_4]"
                                            value="{{ $gallery['img_4'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($gallery['img_4']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Header') }}</label>
                                            <textarea name="contents[gallery][header]" class="form-control"  rows="4" placeholder="Enter Header">{{ $gallery['header'] ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Sub Header') }}</label>
                                            <textarea name="contents[gallery][sub_header]" class="form-control"  rows="4" placeholder="Enter Sub Header">{{ $gallery['sub_header'] ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">{{ __('Button Text') }}</label>
                                    <input class="form-control" name="contents[gallery][button_txt]" type="text"
                                        value="{{ old('gallery.button_txt') ?? $gallery['button_txt'] ?? '' }}"
                                        placeholder="{{ __('Enter Button Text') }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">{{ __('Button Link') }}</label>
                                    <input class="form-control" name="contents[gallery][button_link]" type="text"
                                        value="{{ old('gallery.button_link') ?? $gallery['button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter Button Link') }}">
                                </div>
                            </div>
                            <div class="box-body mb-3">
                                <h5>Add Item</h5>

                                <div id="gallery_module_group">
                                    @if (isset($gallery['items']) && is_array($gallery['items']))
                                        @php($sl = 0)
                                        @foreach ($gallery['items'] as $item_data)
                                            <div class ="gallery_module">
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
                                                                <input name="contents[gallery][items][{{$sl}}][title]" class="form-control" value="{{ $item_data['title'] ?? '' }}" type="text" placeholder="Enter Title<">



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
                                    <button type="button" id="gallery_module" class="btn btn-sm btn-success"><i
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
        $('#gallery_switch_btn').bootstrapToggle();
        $('#gallery_module').click(function() {
                let recentCounter = $('.gallery_module').length;
                let data = `
          <div class ="gallery_module">

                    <div class="row mb-3 form-group">


                    <div class="col-sm-12">
                                    <label class="w-100">Title</label>
                                    <input name="contents[gallery][items][${recentCounter}][title]" class="form-control" type="text" placeholder="Enter Title">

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

                $('#gallery_module_group').append(data);
            });
    })

</script>
