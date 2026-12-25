<div x-data="imagePicker()" class="image-picker">
    <input
        type="file"
        class="hidden"
        x-ref="fileInput"
        @change="handleFileSelect"
        accept="image/*"
    >
    <div class="preview-container">
        <img
            :src="imageUrl"
            class="preview-image"
            @click="$refs.fileInput.click()"
        >
        <button
            class="btn btn-primary mt-2"
            @click="$refs.fileInput.click()"
        >
            {{ __('Choose Image') }}
        </button>
    </div>
</div>
