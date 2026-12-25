<li>
    <div class="card">
        <div class="card-header ic-page-module-header bg-white">
            <div class="row">
                <div class="col-sm-10 mt-1">
                     <i class="ri-drag-move-2-line"></i>
                    <span class="collapse-btn collapsed" style="cursor: pointer" data-bs-toggle="collapse"
                        href="#about_usDetailsCollapse" role="button" aria-expanded="false"
                        aria-controls="about_usDetailsCollapse">Banner</span>

                    {{-- <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button"
                        aria-expanded="false" aria-controls="collapseExample">
                        Link with href
                    </a> --}}
                </div>
                <div class="col-sm-2">
                    <input id="banner_switch_btn" class="float-right"
                        @if (isset($banner['is_show'])) {{ $banner['is_show'] == \App\Models\PageModule::ACTIVE ? 'checked' : '' }} @else checked @endif
                        data-height="1" type="checkbox" name="contents[banner][is_show]" data-toggle="toggle"
                        data-onstyle="success" data-offstyle="danger" data-on="On" data-off="Off">
                    {{-- <button type="button" class="btn btn-sm btn-danger float-right close-section-btn"
                        onclick="if (confirm('Are You Sure ?')){ $(this).parent().parent().parent().parent().parent().remove();}">x</button> --}}
                </div>
            </div>
        </div>
        {{-- @php
        if(isset($banner['header']))
        {
         $pattern = '/<span>(.*?)<\/span>/';
         $replacement = '`$1`';
         $banner['header'] = preg_replace($pattern, $replacement, $banner['header']);
        }
        @endphp --}}
        <div class="card-body collapse" id="about_usDetailsCollapse">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">

                            <div class="row mb-3">
                                <div class="col-sm-12"><label class="d-block">{{ __('Header') }}</label>
                                    <input class="form-control" name="contents[banner][header]" type="text"
                                        value="{{ old('banner.header') ?? $banner['header'] ?? '' }}" placeholder="{{ __('Enter Header') }}">
                                </div>
                            </div>
                            <div class="row mb-3 form-group">
                                <div class="col-sm-12"><label class="d-block">Description</label>
                                            <textarea name="contents[banner][description]" class="form-control"  rows="4" placeholder="Enter Description">{{ $banner['description'] ?? '' }}</textarea>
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
        $('#banner_switch_btn').bootstrapToggle();
    })
</script>
