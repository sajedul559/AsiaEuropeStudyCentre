<li>
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#packagesDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="packagesDetailsCollapse">Packages</span>
                </div>
                <div class="col-sm-2">
                    <input id="packages_switch_btn" class="float-right"
                        @if (isset($packages['is_show'])) {{ $packages['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[packages][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                </div>
            </div>
        </div>

        <div class="card-body collapse" id="packagesDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Header') }}</label>
                                    <input class="form-control" name="contents[packages][header]" type="text"
                                        value="{{ old('packages.header') ?? $packages['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">
                                </div>
                            </div>
                            <div class="box-body mb-3">
                                <h5>Add Category</h5>

                                <div id="packages_module_group">
                                    {{-- @dd($packages) --}}
                                    @if (isset($packages['items']) && is_array($packages['items']))
                                        @php($sl = 0)
                                        @foreach ($packages['items'] as $item_data)
                                            <div class ="packages_module">
                                                <div class="row mb-3  form-group">
                                                    <div class="col-sm-12" ><label class="d-block">Name</label>
                                                        <input name="contents[packages][items][{{$sl}}][name]" class="form-control" value="{{ $item_data['name'] ?? '' }}"  type="text" placeholder="Enter Category Name">
                                                    </div>
                                                </div>
                                                <div class="row mb-3 form-group">
                                                    <div class="form-group col-sm-12 p-0 pull-left">
                                                        <button type="button" class="mx-3 btn btn-sm btn-success add_image"><i class="fa fa-plus-circle"></i> Add Image</button>
                                                    </div>
                                                    <div class="image_module">

                                                        @if(isset($item_data['logo']))
                                                            @foreach ($item_data['logo'] as $logo )
                                                                <div class="row form-group mb-3 ">
                                                                    <div class="col-sm-6"><label class="d-block">Image</label>
                                                                        <input name="contents[packages][items][{{ $sl }}][logo][{{ $loop->index }}]"
                                                                             type="file">
                                                                    </div>
                                                                    <div class="col-sm-4 p-0">
                                                                        <input name="contents[packages][items][{{ $sl }}][old_logo][{{ $loop->index }}]"
                                                                            value="{{ $logo }}"
                                                                            type="hidden">
                                                                        <img width="32" height="32"
                                                                            src="{{ getPageBuilderImage($logo) }}"
                                                                            alt="image">
                                                                    </div>
                                                                    <div class="col-sm-2 p-0">
                                                                    <button type="button" class="btn btn-sm btn-danger remove_image" onclick="if (confirm('Are You Sure ?')){$(this).parent().parent().remove();}"><i class="fa fa-trash"></i></button>
                                                                </div>
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row mb-3  form-group">
                                                    <div class="col-sm-12" ><label class="d-block">Tag</label>
                                                        <input name="contents[packages][items][{{$sl}}][tag]" class="form-control" value="{{ $item_data['tag'] ?? '' }}"  type="text" placeholder="Enter Category Tag">
                                                    </div>
                                                </div>
                                                <div class="row mb-3  form-group">
                                                    <div class="col-sm-6 my-4">
                                                        <button type="button" class="btn btn-sm btn-danger" onclick="if (confirm('Are You Sure ?')){ $(this).closest('.packages_module').remove();}"><i class="fa fa-trash"></i></button>
                                                    </div>
                                                </div>
                                                <hr>
                                            </div>
                                            @php($sl++)
                                        @endforeach
                                    @endif
                                </div>
                                <div class="form-group col-sm-12 p-0 pull-left">
                                    <button type="button" id="packages_module" class="btn btn-sm btn-success"><i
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
        let recentCounter = $('.packages_module').length; // Declare recentCounter here to initialize it globally

        $('#packages_switch_btn').bootstrapToggle();

        // Event handler for adding new package modules
        $('#packages_module').click(function() {
            let data = `
                <div class="packages_module">
                    <div class="row mb-3 form-group">
                        <div class="col-sm-12">
                            <label class="d-block">Name</label>
                            <input name="contents[packages][items][${recentCounter}][name]" class="form-control" type="text" placeholder="Enter Category Name">
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <div class="form-group col-sm-12 p-0 pull-left">
                            <button type="button" class="mx-3 btn btn-sm btn-success add_image"><i class="fa fa-plus-circle"></i> Add Image</button>
                        </div>
                        <div class="image_module"></div>
                    </div>
                    <div class="row mb-3 form-group">
                        <div class="col-sm-12">
                            <label class="d-block">Tag</label>
                            <input name="contents[packages][items][${recentCounter}][tag]" class="form-control" type="text" placeholder="Enter Category Tag">
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <div class="col-sm-6 my-4">
                            <button type="button" class="btn btn-sm btn-danger remove_package" onclick="if (confirm('Are You Sure ?')){ $(this).closest('.packages_module').remove();}"><i class="fa fa-trash"></i></button>
                        </div>
                    </div>
                    <hr>
                </div>`;
            $('#packages_module_group').append(data);
            recentCounter++; // Increment recentCounter after adding a new package module
        });

        // Event delegation for adding images
        $(document).on('click', '.add_image', function() {
            let parentModule = $(this).closest('.packages_module');
            let recentCounter2 = parentModule.find('.image_module input[type="file"]').length;
            let data = `
                <div class="col-sm-12 mb-3">
                    <label class="d-block">Image</label>
                    <input name="contents[packages][items][${parentModule.index()}][logo][${recentCounter2}]" type="file">
                    <button type="button" class="btn btn-sm btn-danger remove_image" onclick="if (confirm('Are You Sure ?')){$(this).parent().remove();}"><i class="fa fa-trash"></i></button>
                </div>`;
            parentModule.find('.image_module').append(data);
        });
    });
</script>

