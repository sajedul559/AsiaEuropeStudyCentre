@extends('admin.layouts.app')

@section('content')
    <div class="col-lg-12 p-0">
        <div class="card">
            <div class="card-body">
                <a href="{{ route('admin.page-builders.create') }}" class="btn btn-sm btn-primary">
                    <i class="ri-add-line"></i>
                     Add New Page
                </a>
            </div>
            <div class="col-sm-12">
                <table class="datatable table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Template</th>
                            <th>Visibility</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($pages)
                            @foreach ($pages->sortByDesc('id') as $page)
                                <tr>
                                    <td>{{ $page->name }} </td>
                                    <td>{{ $page->slug }}</td>
                                    <td>
                                        @php
                                            $template = \App\Models\Template::where('slug',$page->template)->first();
                                        @endphp
                                        {{$template->name}}</td>
                                    <td>
                                        @if ($page->status == \App\Models\Page::PUBLIC_PAGE)
                                            <span class="badge"
                                                style="background-color: #28a745; color: #fff;">Public</span>
                                        @else
                                            <span class="badge"
                                                style="background-color: #dc3545; color: #fff;">Draft</span>
                                        @endif
                                    </td>


                                    <td class="text-center">
                                        <a href="{{ route('admin.page-builders.edit', $page->id) }}"
                                            class="btn btn-sm btn-info">
                                            <i class="ri-pencil-line"></i>

                                             Edit
                                        </a>
                                        <a href="javascript:;" class="sa-delete btn btn-sm btn-danger"
                                            data-form-id="menu-delete-form-{{ $page->id }}">
                                            <i class="ri-delete-bin-line"></i>
                                           Delete
                                        </a>
                                        <form id="menu-delete-form-{{ $page->id }}"
                                            action="{{ route('admin.page-builders.destroy', $page->id) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@push('style')
    @include('admin.layouts.partials.datatableCss')

    <style>
        .content-header {
            font-size: 17px;
            text-align: center;
            font-weight: 500;
        }
        .content-header p {
            margin: 0
        }
    </style>
@endpush
@push('script')

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>

<script src="{{ asset('vendor') }}/datatables/buttons.server-side.js"></script>
<script>
    !(function($) {
        "use strict";

        // DataTable wrap
        $(document).ready(function() {
            $(".dataTable").wrap("<div class='table-responsive'></div>");
        });

    })(jQuery);
</script>
@endpush
