@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-sm-12">
                <div class="float-start">
                    <menu id="nestable-menu">
                        <button class="btn btn-info btn-sm me-2" type="button" data-action="expand-all">Expand All</button>
                        <button class="btn btn-primary btn-sm" type="button" data-action="collapse-all">Collapse All</button>
                    </menu>
                </div>
            </div>
        </div>
        <div class="cf nestable-lists">

            <div class="dd" id="nestable">
                <label>Build Frontend Menu</label>
                <ol class="dd-list menu-item-drag-left">

                    @if ($menu_menu_items && count($menu_menu_items) > 0)
                    @foreach ($menu_menu_items as $item1)
                    {{-- <li class="dd-item" data-id="{{ $item1->item->id }}">
                        <div class="dd-handle">{{ $item1->item->name }}</div>
                        @if ($item1->childs)
                        <ol class="dd-list">
                            @foreach ($item1->childs as $item2)
                            <li class="dd-item" data-id="{{ $item2->item->id }}">
                                <div class="dd-handle">{{ $item2->item->name }}</div>
                                @if ($item2->childs)
                                <ol class="dd-list">
                                    @foreach ($item2->childs as $item3)
                                    <li class="dd-item" data-id="{{ $item3->item->id }}">
                                        <div class="dd-handle">{{ $item3->item->name }}</div>
                                    </li>
                                    @endforeach
                                </ol>
                                @endif
                            </li>
                            @endforeach
                        </ol>
                        @endif
                    </li> --}}
                    <li class="dd-item" data-id="{{ $item1->item->id }}">
                        <div class="dd-handle">{{ $item1->item->name }}</div>
                        @if ($item1->childs->count())
                        <ol class="dd-list">
                            @foreach ($item1->childs as $item2)
                            <li class="dd-item" data-id="{{ $item2->item->id }}">
                                <div class="dd-handle">{{ $item2->item->name }}</div>
                                @if ($item2->childs->count())
                                <ol class="dd-list">
                                    @foreach ($item2->childs as $item3)
                                    <li class="dd-item" data-id="{{ $item3->item->id }}">
                                        <div class="dd-handle">{{ $item3->item->name }}</div>
                                    </li>
                                    @endforeach
                                </ol>
                                @endif
                            </li>
                            @endforeach
                        </ol>
                        @endif
                    </li>
                    @endforeach
                    @else
                    <li class="dd-item">
                        <div class="dd-handle" ></div>
                    </li>
                    @endif

                    <!-- Removed the placeholder item with null ID -->

                </ol>
            </div>

            <div class="dd" id="nestable2">
                <label>All Menu items</label>
                <ol class="dd-list">
                    @if ($menu_items)
                    @foreach ($menu_items as $item)
                    <li class="dd-item" data-id="{{ $item->id }}">
                        <div class="dd-handle">{{ $item->name }}</div>
                    </li>
                    @endforeach
                    @endif
                </ol>
            </div>

        </div>

        <form class="mt-3" action="{{ route('admin.add-menu-items.store', $menu->id) }}" method="POST">
            @csrf
            <input type="hidden" name="menu_items" id="menu_item" width="100%">
            <div class="form-group mb-0">
                <div>
                    <button type="submit" class="btn btn-primary waves-effect waves-light me-2">
                        <i class="fa fa-save"></i> Submit
                    </button>
                    <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary"><i
                            class="fa fa-arrow-left"></i> Back</a>
                </div>
            </div>
        </form>

    </div>
</div>
@endsection

@push('style')
@include('admin.includes.modules.styles.nested-dragable')
@endpush
@push('script')
<script src="{{asset('libs/nestable/jquery.nestable.js')}}"></script>
<script>
    {{-- Change locale--}}
    $(function(){
        $('#locale').on('change', function () {
            const code = $(this).val(); // get selected value
            if (code) {
                window.location.href ="{{$menu->id}}?lang="+code;
            }
            return false;
        });

    });
</script>
<script>
    $(document).ready(function()
    {
        var updateOutput = function(e)
        {
            var list   = e.length ? e : $(e.target),
                output = list.data('output');
            if (window.JSON) {
                // Get serialized data
                let serialized = list.nestable('serialize');

                // Filter out any items with id of null
                let filtered = serialized.filter(function(item) {
                    return item && item.id !== null && item.id !== "null";
                });

                // Update the hidden input with the filtered data
                $('#menu_item').val(window.JSON.stringify(filtered));
                console.log('filtered', filtered);
            } else {
                output.val('JSON browser support required for this demo.');
            }
        };

        // activate Nestable for list 1
        $('#nestable').nestable({
            group: 1,
            maxDepth: 3
        })
        .on('change', updateOutput);

        // activate Nestable for list 2
        $('#nestable2').nestable({
            group: 1,
            //maxDepth: 1
        })
        $('#nestable-menu').on('click', function(e)
        {
            var target = $(e.target),
                action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
    });
</script>
@endpush
