@extends('admin.layouts.app')

@section('content')
    <div x-data="pageBuilder()" class="col-lg-12 p-0">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">{{ __('Edit Page') }}</h4>
                <x-forms.form method="PUT" action="{{ route('admin.pages.update', $page->id) }}">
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
        function pageBuilder() {
            return {
                templateHtml: @json($selectedTemplateData),
                template: @json($template_name),
                isLoading: false,
                sections: @json($sections),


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
                    const contents = { ...this.sections.gather.contents };
                    if(contents.features === undefined) {
                        contents.features = [];
                        this.sections.gather.contents = contents;
                    }
                    const features = [...contents.features];
                    features.push("");
                    this.sections.gather.contents.features = features;
                },

                removeFeature(index) {
                    this.sections?.gather?.contents?.features.splice(index, 1);
                },
                addNewCard() {
                    this.sections.card?.contents?.items.push({
                        title: '',
                        description: '',
                        img: ''
                    });
                },
                removeCardItem(index) {
                    this.sections.card?.contents?.items.splice(index, 1);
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
