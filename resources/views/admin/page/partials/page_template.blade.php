<div class="card p-2">
    <div class="form-group pb-4">
        <label>{{ __('Page template') }} <span class="error">*</span></label>


        <select id="page_template_selector" name="template_id" class="form-control" x-model="template"
        x-on:change="handleChangeTemplate" @if ($page?->id) disabled @endif>
            <option >Select template</option>
            @foreach ($templates as $template)
                <option @if (old('template_id', optional($selected_template)->slug) == $template?->slug) selected @endif value="{{ $template->slug }}">
                    {{ ucfirst($template->name) }}</option>
            @endforeach
        </select>
        @error('template_id')
            <p class="error">{{ $message }}</p>
        @enderror
        @if($page?->id)
        <input type="hidden" name="template_id" value="{{ old('template_id', optional($selected_template)->slug)}}" />
        @endif
        <button class="btn btn-primary mt-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
            Preview Template
        </button>

        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasExampleLabel">Preview Template</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <img src="{{$templateImageUrls??''}}" alt="" id="canvas_img" class="img-fluid">
            </div>
        </div>
    </div>
    <div class="form-group pb-4">
        <label>{{ __('Status') }} <span class="error">*</span></label>
        {{-- <input type="hidden" value="active" /> --}}
        <select name="status" class="form-control">
            <option value="">Select status</option>
            <option @if (old('statue',optional($page)->status) == \App\Models\Page::PUBLISH_PAGE) selected @endif value="{{ \App\Models\Page::PUBLISH_PAGE }}">Published</option>
            <option value="{{ \App\Models\Page::PUBLISH_PAGE }}" @if (old('statue',optional($page)->status) == \App\Models\Page::DRAFT_PAGE) selected @endif>Draft
            </option>
        </select>
        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
</div>
