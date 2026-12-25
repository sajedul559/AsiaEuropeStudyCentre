@extends('admin.layouts.app')

@section('content')
    <div x-data="pageBuilder()" class="col-lg-12 p-0">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">{{ __('Create Page') }}</h4>
                <x-forms.form action="{{ route('admin.pages.store') }}">
                    {{-- <div id="templateContainer">
                    {!! $selectedTemplateData !!}
                </div> --}}
                    <!-- Loader -->
                    <div x-show="isLoading" class="loader-container justify-content-center align-items-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <div id="templateContainer" x-html="templateHtml" x-show="!isLoading"></div>
                    <x-forms.form-submit-buttons :cancel_url="route('admin.pages.index')" />
                </x-forms.form>
            </div>
        </div>
    </div> <!-- end col -->
    {{-- @dd($selectedTemplateData) --}}
@endsection

@push('style')
    <style>
        .footer_resource,
        .footer_social_section {
            border: 0.5px solid lightgray;
            padding: 0.3rem 1rem;
            margin-bottom: 1rem;
            border-radius: 7px;
        }

        .footer-hyperlinks {
            background: #ffffd4;
            padding: 1.2rem;
            border-radius: 7px;
            border: 0.8px solid #efefc1;
            margin-bottom: 0.4rem;
        }

        /* Loader Styles */
        .loader-container {
            position: relative;
            display: flex;
            height: 200px;
            /* Adjust height as needed */
        }

        .spinner-border {
            width: 4rem;
            height: 4rem;
            border-width: 0.5em;
        }
    </style>
@endpush
@push('script')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script src="/js/page_modules/page.js"></script>
    <script>
        // let rcMedia = $('.packages_module').length; // Declare rcMedia here to initialize it globally

        $(document).ready(function() {

            // Triggered when a file is selected
            $('.image_pick').on('change', function(e) {
                var file = e.target.files[0];
                const targetPreview = $(this).attr("data-image-for");

                // Check if a file was selected
                if (file) {
                    var reader = new FileReader();

                    // Closure to capture the file information
                    reader.onload = function(e) {
                        // Set the image source to the uploaded file
                        $(`#${targetPreview}`).attr('src', e.target.result);
                    };

                    // Read the file as a URL
                    reader.readAsDataURL(file);
                }
            });
        });
       function generateSlug(event) {

            const title = $(event).val();
            const slug = title
                .toLowerCase()
                .trim()
                .replace(/[\s\W-]+/g, '-')     // Replace spaces and non-word characters with hyphens
                .replace(/^-+|-+$/g, '');

            const slugInput = $('input[name="slug"]');
            if (!slugInput.prop('readonly')) {
                slugInput.val(slug);
            }
        }
        function getInTouch() {
            let recentCounter = $('.get_in_touch').length;

            let data = `
            <div class="get_in_touch_module">
                <div class="row mb-3 form-group">
                    <div class="col-sm-8">
                        <label class="d-block">{{ __('Icon') }}</label>
                        <input name="sections[get_in_touch][items][${recentCounter}][img]" class="" type="file">
                    </div>
                </div>

                <div class="col-sm-4">
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeGetInTouch(this)">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
                <hr>
            </div>`;

            $('#get_in_touch_module_group').append(data);
        }

        function removeGetInTouch(element) {
            if (confirm('Are You Sure ?')) {
                $(element).closest('.get_in_touch_module').remove();
            }
        }

        function trustedBy() {
    let recentCounter = $('.trusted_by_module').length;
    let data = `
    <div class="trusted_by_module border rounded p-3 mb-3">
        <!-- Delete Button Top Right -->
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeTrustedBy(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>

        <!-- Image Upload -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">{{ __('Image') }}</label>
                <input name="sections[trusted_by][items][${recentCounter}][img]" class="" type="file">
            </div>
        </div>
    </div>`;

    $('#trusted_by_module_group').append(data);
}


        function removeTrustedBy(element) {
            if (confirm('Are You Sure ?')) {
                $(element).closest('.trusted_by_module').remove();
            }
        }

        function financialOverview() {
    let recentCounter = $(".financial_overview_module").length;
    let data = `
    <div class="financial_overview_module border rounded p-3 mb-3">
        <!-- Delete Button Top Right -->
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeFinancialOverview(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>

        <!-- User Image Field -->
        <div class="row mb-3 form-group">
            <div class="col-sm-8">
                <label class="d-block">User Image</label>
                <input name="sections[financial_overview][items][${recentCounter}][img]" class="" type="file">
            </div>
        </div>
    </div>`;

    $("#financial_overview_module_group").append(data);
}

    function removeFinancialOverview(element) {
            if (confirm('Are You Sure ?')) {
                $(element).closest('.financial_overview_module').remove();
            }
        }

function getStarted() {
    let recentCounter = $('.get_started_module').length;

    let data = `
    <div class="get_started_module border rounded p-3 mb-3">
        <!-- Delete Button Top Right -->
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeGetStarted(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>

        <!-- Icon Upload -->
        <div class="row mb-3 form-group">
            <div class="col-sm-8">
                <label class="d-block">Icon</label>
                <input name="sections[get_started][items][${recentCounter}][img]" class="" type="file">
            </div>
        </div>

        <!-- Background Color with Default Checkbox -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="w-100">Background Color
                    <span class="float-end">
                        <input type="checkbox" class="use-default-bg" data-target="bg_color_${recentCounter}"
                            name="sections[get_started][items][${recentCounter}][bg_color_default]" checked> Default
                    </span>
                </label>
                <input name="sections[get_started][items][${recentCounter}][bg_color]"
                    id="bg_color_${recentCounter}" class="form-control" type="color" value="">
            </div>
        </div>

        <!-- Name -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Name</label>
                <input type="text" name="sections[get_started][items][${recentCounter}][name]" class="form-control" placeholder="Enter Name">
            </div>
        </div>

        <!-- Description -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Description</label>
                <textarea name="sections[get_started][items][${recentCounter}][description]" class="form-control" rows="4" placeholder="Enter Description"></textarea>
            </div>
        </div>
    </div>`;

    $('#get_started_module_group').append(data);
}


        function removeGetStarted(element) {
            if (confirm('Are You Sure ?')) {
                $(element).closest('.get_started_module').remove();
            }
        }


    function gatherFeature() {
    let recentCounter = $('.gather_features_module').length;
    let data = `
    <div class="gather_features_module border rounded p-3 mb-3">
        <!-- Delete Button Top Right -->
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeGatherFeature(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>

        <!-- Icon Upload -->
        <div class="row mb-3 form-group">
            <div class="col-sm-8">
                <label class="d-block">Icon</label>
                <input name="sections[gather_features][items][${recentCounter}][img]" class="" type="file">
            </div>
        </div>

        <!-- Name -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Name</label>
                <input type="text" name="sections[gather_features][items][${recentCounter}][name]" class="form-control" placeholder="Enter Name">
            </div>
        </div>

        <!-- Description -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Description</label>
                <textarea name="sections[gather_features][items][${recentCounter}][description]" class="form-control" rows="4" placeholder="Enter Description"></textarea>
            </div>
        </div>
    </div>`;

    $('#gather_features_module_group').append(data);
}


        // Function to remove a feature module
        function removeGatherFeature(element) {
            if (confirm('Are You Sure ?')) {
                $(element).closest('.gather_features_module').remove();
            }
        }

     function gatherData() {
    console.log('gather data you');
    let recentCounter = $('.gather_data_module').length;
    let data = `
    <div class="gather_data_module border rounded p-3 mb-3">
        <!-- Delete Button Top Right -->
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeGatherData(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>

        <!-- Data -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Data</label>
                <input type="text" name="sections[gather_data][items][${recentCounter}][data]" class="form-control" placeholder="Enter Data">
            </div>
        </div>

        <!-- Name -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Name</label>
                <input type="text" name="sections[gather_data][items][${recentCounter}][name]" class="form-control" placeholder="Enter Name">
            </div>
        </div>
    </div>`;

    $('#gather_data_module_group').append(data);
}


        function removeGatherData(element) {
            if (confirm('Are You Sure ?')) {
                $(element).closest('.gather_data_module').remove();
            }
        }




        function pageBuilder() {
            return {
                templateHtml: @json($selectedTemplateData),
                template: @json($template_name),
                isLoading: false,
                sections: {
                    gather:{
                        contents: {
                            features: [],
                        },
                    },
                    card:{
                        contents: {
                            items: [{
                                card_title: '',
                                description: '',
                                img: ''
                            }],
                        },
                    },
                    faqs:{
                        contents: {
                            cards: [
                                {
                                    title: '',
                                    description: '',
                                }
                            ]
                        },
                    }
                },


                init() {
                    this.$watch('templateHtml', value => {
                        // Re-initialize any needed functionality after template changes
                        this.$nextTick(() => {
                            this.initImagePreviews();
                            this.initSummernote();
                        });
                    });

                    // Initialize image previews for initial load
                    this.initImagePreviews();
                    this.initSummernote(); // Add this line
                },

                // Load a new template via AJAX
                loadTemplate(templateName) {
                    this.isLoading = true;
                    fetch(`/pages/template-data/${templateName}`)
                        .then(response => response.text())
                        .then(html => {
                            this.templateHtml = html;
                            this.isLoading = false;
                        })
                        .catch(error => {
                            this.isLoading = false;
                            console.error('Error loading template:', error);
                        });
                },

                // Initialize image preview functionality
                initImagePreviews() {
            
                    document.querySelectorAll('.image_pick').forEach(input => {
                        input.addEventListener('change', function() {
                            const file = this.files[0];
                            const targetPreview = this.getAttribute('data-image-for');

                            if (file) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    document.getElementById(targetPreview).src = e.target.result;
                                };
                                reader.readAsDataURL(file);
                            }
                        });
                    });
                },
                handleChangeTemplate(templateName) {
                    this.loadTemplate(this.template)
                    // console.log('templateName:', this.template)
                },

                initSummernote() {
                    document.querySelectorAll('.ic_summernote').forEach(editor => {
                        if ($(editor).summernote) { // Check if summernote is available
                            // Destroy if already initialized
                            try {
                                $(editor).summernote('destroy');
                            } catch (e) {
                                // Ignore if not initialized
                            }

                            // Re-initialize with your desired options
                            $(editor).summernote({
                                height: 300,
                                minHeight: 150,
                                toolbar: [
                                    ['style', ['style']],
                                    ['font', ['bold', 'underline', 'clear']],
                                    ['color', ['color']],
                                    ['para', ['ul', 'ol', 'paragraph']],
                                    ['table', ['table']],
                                    ['insert', ['link', 'picture']],
                                    ['view', ['fullscreen', 'codeview', 'help']]
                                ]
                            });
                        }
                    });
                },

                addFeature() {
                    // new empty feature in existing
                    // const existing = [...this.sections?.gather?.contents.features];
                    // existing.push('');
                    // console.log('existing:', existing)
                    this.sections?.gather?.contents?.features.push("");

                    // this.sections?.gather?.contents.features = existing;
                },

                removeFeature(index) {
                    this.sections?.gather?.contents?.features.splice(index, 1);
                },
                addNewCard() {
                    this.sections.card?.contents.items.push({
                        title: '',
                        description: '',
                        img: ''
                    });
                },
                removeCardItem(index) {
                    this.sections.card?.contents.items.splice(index, 1);
                },
                handleFileInput(path, event) {
                    const file = event.target.files[0];
                    if (!file || !file.type.startsWith('image/')) {
                        this.setNestedValue(path, null);
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = (e) => this.setNestedValue(path, e.target.result);
                    reader.onerror = (error) => {
                        console.error('Error reading file:', error);
                        this.setNestedValue(path, null);
                    };
                    reader.readAsDataURL(file);
                },

                setNestedValue(path, value) {
                    const parts = path.split('.');
                    const key = parts.pop();

                    const target = parts.reduce((acc, part) => {
                        if (!acc[part]) {
                            acc[part] = isNaN(part) ? {} : [];
                        }
                        return acc[part];
                    }, this);
                    target[key] = value;
                },
                getImagePreview(path) {
                    return this.getNestedValue(this, path);
                },

                getNestedValue(obj, path) {
                    return path.split('.').reduce((acc, part) =>
                        acc ? acc[part] : null, obj
                    );
                },

                addNewAboutFaq() {
                    this.sections.faqs.contents.cards.push({
                        title: '',
                        description: ''
                    });
                },
                removeAboutFaq(index) {
                    this.sections.faqs.contents.cards.splice(index, 1);
                },

            }
        }
    </script>
@endpush
