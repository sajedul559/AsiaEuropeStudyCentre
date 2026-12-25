<li id="experience">
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">

            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#financialCollapse" role="button" aria-expanded="false"
                        aria-controls="financialCollapse">Financial Overview
                        <i class="ri-add-line open-icon"></i>
                    <i class="ri-subtract-line close-icon d-none"></i>
                    </span>

                </div>
                <div class="col-sm-2">
                    <input id="financial_overview_switch_btn" class="float-right"
                        @if (isset($financial_overview['is_show'])) {{ $financial_overview['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[financial_overview][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>
        <div class="card-body collapse" id="financialCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group row mb-3">
                                <label>Image (621 X 463)</label>
                                <div>
                                    <input type="file" name="contents[banner][img]" class="" />
                                    @if (isset($banner['img']))
                                        <input type="hidden" name="contents[banner][old_img]"
                                            value="{{ $banner['img'] }}" />
                                        <img class="float-right" width="64" height="64"
                                            src="{{ getPageBuilderImage($banner['img']) }}" alt="image">
                                    @endif
                                </div>
                            </div>
                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('Header') }}</label>
                                    <input class="form-control" name="contents[financial_overview][header]" type="text"
                                        value="{{ old('financial_overview.header') ?? $financial_overview['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">Description</label>
                                            <textarea name="contents[financial_overview][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ $financial_overview['description'] ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('First Button Text') }}</label>
                                    <input class="form-control" name="contents[financial_overview][first_button_txt]" type="text"
                                        value="{{ old('financial_overview.first_button_txt') ?? $financial_overview['first_button_txt'] ?? '' }}"
                                        placeholder="{{ __('Enter First Button Text') }}">
                                </div>
                            </div>

                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">{{ __('First Button Link') }}</label>
                                    <input class="form-control" name="contents[financial_overview][first_button_link]" type="text"
                                        value="{{ old('financial_overview.first_button_link') ?? $financial_overview['first_button_link'] ?? '' }}"
                                        placeholder="{{ __('Enter First Button Link') }}">
                                </div>
                            </div>



                        </div>
                    </div>
                </div>


            </div>

        </div>
    </div>
</li>

<script type="text/javascript">
 $(document).ready(function () {
        $('#financial_overview_switch_btn').bootstrapToggle();
    })
</script>
