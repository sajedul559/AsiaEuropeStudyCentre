@props(['meta' => null])

<div class="card mb-4">
    <div class="card-header">SEO Settings</div>
    <div class="card-body">
        <x-forms.input name="meta_title" label="Meta Title" value="{{ $meta?->meta_title }}" />
        <x-forms.input name="meta_description" label="Meta Description" type="textarea" value="{{ $meta?->meta_description }}" />
        <x-forms.input name="meta_keywords" label="Meta Keywords" value="{{ $meta?->meta_keywords }}" />
    </div>
</div>
