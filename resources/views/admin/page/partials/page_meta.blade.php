<div class="card p-2">
    <h5 class="mb-1">{{ __('SEO section') }}</h5>
    <div class="form-group pb-4">
        <label>
            {{ __('Meta title') }} <span class="error"></span>
        </label>

        <input type="text" name="meta_title" value="{{ old('meta_title', $page?->meta_title) }}"
            class="form-control" placeholder="Meta title...">
        @error('meta_title')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
    <div class="form-group pb-4">
        <label>{{ __('Meta Description') }} <span class="error"></span></label>
        <textarea name="meta_description" class="form-control">{{ old('meta_description', $page?->meta_description) }}</textarea>

        @error('meta_description')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>


</div>
