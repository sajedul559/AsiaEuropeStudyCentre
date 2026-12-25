<div class="form-group pb-2">
    <label>{{ __('Page title') }} <span class="error">*</span></label>

    <input type="text" name="title" value="{{ old('title', $page?->title) }}" class="form-control" onkeyup="generateSlug(this)"
        placeholder="Page title...">
    @error('title')
        <p class="error">{{ $message }}</p>
    @enderror
</div>
<div class="form-group pb-2">
    <label>{{ __('Page slug') }} <span class="error">*</span></label>

    <input type="slug" name="slug" value="{{ old('slug', optional($page)->slug) }}" class="form-control"
        placeholder="Ex: page-slug-name" @if ($page?->id) readonly @endif />
    @error('slug')
        <p class="error">{{ $message }}</p>
    @enderror
</div>
