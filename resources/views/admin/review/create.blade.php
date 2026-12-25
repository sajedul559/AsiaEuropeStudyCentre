@extends('admin.layouts.app')

@section('content')
    <div class="col-lg-12 p-0">
        <div class="card">
            <div class="card-body">
                <x-forms.form action="{{ route('admin.reviews.store') }}">

                    <h5 class="header-title">{{ __('Review Info') }}</h5>

                    <input type="hidden" name="locale" value="en">

                    <div class="row">
                        <div class="form-group col-xl-6 col-lg-6 p-2">
                            <label>{{ __('Reviewer name') }} <span class="error">*</span></label>
                            <input type="text" name="name" class="form-control"
                                placeholder="{{ __('Enter Reviewer Name') }}" required value="{{ old('name') }}">

                            @error('name')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-xl-6 col-lg-6 p-2">
                            <label>{{ __('Reviewer designation') }} <span class="error">*</span></label>
                            <input type="text" name="designation" id="designation" class="form-control"
                                placeholder="{{ __('Enter Reviewer designation') }}" required value="{{ old('designation') }}">

                            @error('designation')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-xl-6 col-lg-6 p-2">
                            <label>{{ __('Rating') }} <span class="error">*</span></label>
                            <input type="number" name="star_rating" class="form-control"
                                placeholder="{{ __('Rating') }}" required value="{{ old('star_rating') }}"
                                step="any" min="1" max="5">

                            @error('star_rating')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-xl-6 col-lg-6 p-2">
                            <label>{{ __('Review title') }}</label>
                            <input type="text" name="title" class="form-control" placeholder="{{ __('Review title') }}"
                                value="{{ old('title') }}">

                            @error('title')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-xl-6 col-lg-6 p-2">
                            <label>{{ __('Review date') }} </label>
                            <input type="date" name="review_date" class="form-control"
                                placeholder="{{ __('Review date') }}" value="{{ old('review_date') }}">

                            @error('review_date')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-xl-12 col-lg-12 p-2">
                            <label>{{ __('Review Description') }} <span class="error">*</span></label>
                            <textarea name="review_text" class="form-control ic_summernote" required></textarea>

                            @error('review_text')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <x-forms.image-upload label="Reviewer Image" name="reviewer_image" />

                        <div class="form-group col-xl-3 col-lg-3 p-2 mb-2 d-flex align-items">
                            <p class="mb-1 me-3">{{ __('Is Approved') }} </p>

                            <input value="1" name="is_approved" class="form-check form-switch" type="checkbox"
                                id="switch2" checked="" switch="none">
                            <label class="form-label" for="switch2" data-on-label="Yes" data-off-label="No"></label>
                            @error('is_approved')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>


                    <x-forms.form-submit-buttons cancel_url="{{ route('admin.reviews.index') }}"></x-forms.form-submit-buttons>
                </x-forms.form>

            </div>
        </div>
    </div> <!-- end col -->
@endsection

@push('style')
    <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css"
        rel="stylesheet">
@endpush

@push('script')
    <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
    <script>
        //   initiate toggle switch active
        $(document).ready(function() {
            $('.ic_toggle_switch').bootstrapToggle();
        });
    </script>
@endpush
