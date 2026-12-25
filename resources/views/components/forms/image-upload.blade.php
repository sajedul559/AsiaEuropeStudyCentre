@props([
    'name',
    "id" => null,
    'label' => null,
    'required' => false,
    'errorClass' => 'error',
    'groupClass' => 'form-group col-xl-12 col-lg-12 p-2',
    'previewClass' => 'img-preview mt-2 rounded border',
    'oldImage' => null,
    'acceptTypes' => 'image/*',
    'previewWidth' => '100px',
    'previewHeight' => 'auto',
    'placeholderImage' => '/images/default/noimage.png',
    'isShowPreviewRight' => false
])

@php
    // Generate unique ID if not provided or ensure uniqueness for loops
    $uniqueId = $id ?? ($name . '_' . uniqid());
@endphp

<div class="{{ $groupClass }}">
    <x-forms.label
        :value="$label ?? __($name)"
        :is_required="$required"
        :required_indicator_class="$errorClass"
    />

    <div class="image-upload-container">
        <div class="d-flex {{ $isShowPreviewRight ? 'flex-row' : 'flex-column' }}">
            <div class="image-upload-wrapper {{ $isShowPreviewRight ? 'me-3' : '' }}">
                <!-- File input hidden but accessible -->
                <input
                    type="file"
                    id="{{ $uniqueId }}_upload"
                    name="{{ $name }}"
                    accept="{{ $acceptTypes }}"
                    class="image-upload-input"
                    style="display: none;"
                    {{ $required ? 'required' : '' }}
                    {{ $attributes }}
                >

                <!-- Custom upload button -->
                <div class="d-flex align-items-center mb-3">
                    <button
                        type="button"
                        class="btn btn-primary me-2"
                        onclick="document.getElementById('{{ $uniqueId }}_upload').click();"
                    >
                        <i class="fas fa-upload mr-1"></i> {{ __('Choose Image') }}
                    </button>
                    <span class="selected-file-name-{{ $uniqueId }} text-muted"></span>
                </div>
            </div>

            <!-- Preview area -->
            <div class="image-preview-container {{ $isShowPreviewRight ? 'flex-grow-1' : '' }}">
                <div class="new-image-{{ $uniqueId }} mb-2" style="{{ $oldImage ? '' : 'display: none;' }}">
                    <p class="text-sm text-muted mb-1">{{ $oldImage ? __('Image preview:') : __('New image:') }}</p>
                    <img
                        src="{{ $oldImage ? $oldImage : $placeholderImage }}"
                        id="{{ $uniqueId }}_preview"
                        alt="{{ __('Image preview') }}"
                        class="{{ $previewClass }} new-preview"
                        style="max-width: {{ $previewWidth }}; max-height: {{ $previewHeight }}; {{ !$oldImage ? 'display: none;' : '' }}"
                    >
                </div>
            </div>
        </div>
    </div>

    @error($name)
        <p class="{{ $errorClass }}">{{ $message }}</p>
    @enderror
</div>

<!-- JavaScript for image preview -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        initImageUpload('{{ $uniqueId }}', '{{ $oldImage ? "true" : "false" }}');
    });

    function initImageUpload(uniqueId, hasOldImage) {
        const fileInput = document.getElementById(uniqueId + '_upload');
        const newPreview = document.getElementById(uniqueId + '_preview');
        const newImageContainer = document.querySelector('.new-image-' + uniqueId);
        const fileNameDisplay = document.querySelector('.selected-file-name-' + uniqueId);

        if (!fileInput || !newPreview || !newImageContainer || !fileNameDisplay) {
            console.error('Some elements not found for ' + uniqueId);
            return;
        }

        fileInput.addEventListener('change', function() {
            if (fileInput.files && fileInput.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    newPreview.src = e.target.result;
                    newPreview.style.display = 'block';
                    newImageContainer.style.display = 'block';
                    fileNameDisplay.textContent = fileInput.files[0].name;
                }

                reader.readAsDataURL(fileInput.files[0]);
            } else {
                newPreview.src = '';
                newPreview.style.display = 'none';
                newImageContainer.style.display = hasOldImage === 'true' ? 'block' : 'none';
                fileNameDisplay.textContent = '';
            }
        });
    }
</script>
