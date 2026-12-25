<x-admin.layouts.app :title="getbreadcumb()">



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


<x-slot  name="topStyle">
    @include('admin.includes.modules.styles.datatable')
</x-slot>

<x-slot  name="bottomScript">
    @include('admin.includes.modules.scripts.datatable')
</x-slot>

</x-admin.layouts.app>
