<x-admin.layouts.app :title="getbreadcumb()">
    <x-slot name="topStyle">
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link href="{{ URL::asset('assets/admin/bootstrap-toggle/bootstrap-toggle.min.css') }}" rel="stylesheet"/>


    </x-slot>
    <div class="container-fluid">


        <form class="form-validate" action="{{ route('admin.page-builders.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            <div class="row">
                {{-- @include('admin.includes.page_builders.page_module_adder') --}}
                <div class="col-lg-8">
                    @include('admin.includes.errors.validation_error_message')
                    <div class="col-lg-12 p-0">
                        <div class="card">
                            <div class="card-header bg-white">
                                Page Attributes
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label>Page Name <span class="required">*</span></label>
                                    <div class="mt-2">
                                        <input type="text" name="name" value="{{ old('name') }}"
                                            placeholder="Page name. Ex: Home" class="form-control" required />
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Page Title <span class="required">*</span></label>
                                    <div class="mt-2">
                                        <input type="text" name="title" value="{{ old('title') }}"
                                            placeholder="Page title. Ex: This is a title" class="form-control" required />
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Page Slug</label>
                                    <div class="form-group row">
                                        <div class="col-sm-8">
                                            <p class="mt-2">{{ config('app.url') . '' ?? '' }}</p>
                                            <div class="pl-0">
                                                <input type="text" name="slug" value="{{ old('slug') }}"
                                                    placeholder="Ex: /home" class="form-control" />
                                            </div>
                                        </div>

                                        {{-- <div class="col-sm-3">
                                        <p class="mt-2">Index Page</p>
                                        <div class="pl-0">

                                            <input type="checkbox" name="index_page" data-toggle="toggle"
                                                data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                                        </div>
                                    </div> --}}
                                    </div>
                                </div>

                                {{-- <div class="form-group">
                                <button class="btn btn-sm btn-secondary" type="submit" name="preview_page"
                                    value="preview_page">Preview Page & Save</button>
                            </div> --}}
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12 p-0">
                        <label>Page Contents</label>
                        <ol class='sort_module p-0' id="module_wrapper">
                            <span class="text-muted">Please select a template</span>
                        </ol>
                        <button id="create_page" type="submit" class="btn btn-primary" style="display: none">Create
                            Page</button>
                        <a href="{{ route('admin.page-builders.index') }}" class="btn btn-secondary"><i
                                class="fa fa-arrow-left"></i> Back</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="col-sm-12 p-0 d-none">
                        <div class="card">
                            <div class="card-header bg-white">
                                Language <span class="required">*</span>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <select class="form-control" id="locale" name="locale" required>
                                        @foreach (config('app.languages') as $code => $language)
                                            <option value="{{ $code }}">{{ $language ?? '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 p-0">
                        <div class="card">
                            <div class="card-header bg-white">
                                Template <span class="required">*</span>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <div>
                                        <select id="template" class="form-control" name="template" required>
                                            <option value="">Select Template</option>
                                            @if ($templates)
                                                @foreach ($templates as $template)
                                                    <option value="{{ $template->slug }}">{{ $template->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 p-0">
                        <div class="card">
                            <div class="card-header bg-white">
                                Visibility <span class="required">*</span>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <div>
                                        <select id="visibility" class="form-control" name="visibility" required>
                                            <option value="{{ \App\Models\Page::PUBLIC_PAGE }}">Public</option>
                                            {{-- <option value="{{ \App\Models\Page::PRIVATE_PAGE }}">Private</option> --}}
                                            <option value="{{ \App\Models\Page::DRAFT_PAGE }}">Draft</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{--
                <div class="col-sm-12 p-0">
                    <div class="card">
                        <div class="card-header bg-white">
                            Feature Image
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <div class="ic-feature-image-wrapper">
                                    <input type="file" id="imgupload" name="feature_image" style="display:none" />
                                    <button class="ic-feature-image-btn" type="button" id="OpenImgUpload">
                                        <img class="img-fluid ic-feature-image" id="feature_image_preview"
                                            src="{{ getDefaultImage() }}">
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                </div>
            </div>
        </form>
    </div>



<x-slot name="bottomScript">
    @include('admin.includes.modules.scripts.parsley')
    @include('admin.includes.page_builders.script')
    <script src="{{ URL::asset('assets/admin/bootstrap-toggle/bootstrap-toggle.min.js') }}"></script>

    <script>
        {{-- Change locale --}}
        $(function() {
            // $('#locale').on('change', function() {
            //     const code = $(this).val(); // get selected value
            //     if (code) {
            //         window.location = "{{ route('admin.page-builders.create') }}?lang=" + code;
            //     }
            //     return false;
            // });

            $('.js-example-basic-multiple').select2();
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</x-slot>
</x-admin.layouts.app>

