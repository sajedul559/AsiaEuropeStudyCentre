@extends('admin.layouts.app')

@section('content')
<div class="card" x-data="menuBuilder">
    <div class="card-header">
        <h4 class="card-title">{{ $menu->name }} - Menu Builder</h4>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-sm-12">
                <div class="float-start">
                    <menu id="nestable-menu">
                        <button class="btn btn-info btn-sm me-2" type="button" @click="expandAll">
                            <i class="fa fa-expand me-1"></i> Expand All
                        </button>
                        <button class="btn btn-primary btn-sm" type="button" @click="collapseAll">
                            <i class="fa fa-compress me-1"></i> Collapse All
                        </button>
                    </menu>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card border shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fa fa-sitemap me-2"></i>Frontend Menu Structure</h5>
                    </div>
                    <div class="card-body">
                        <div class="dd" id="nestable">
                            <ol class="dd-list menu-item-drag-left">
                                @if ($menu_menu_items)
                                @foreach ($menu_menu_items as $item1)
                                <li class="dd-item" data-id="{{ $item1->item->id }}">
                                    <div class="dd-handle d-flex justify-content-between">
                                        <span>{{ $item1->item->name }}</span>
                                        <span class="badge bg-primary text-white">{{ $item1->item->menu_type }}</span>
                                    </div>
                                    @if ($item1->childs && $item1->childs->count() > 0)
                                    <ol class="dd-list">
                                        @foreach ($item1->childs as $item2)
                                        <li class="dd-item" data-id="{{ $item2->item->id }}">
                                            <div class="dd-handle d-flex justify-content-between">
                                                <span>{{ $item2->item->name }}</span>
                                                <span class="badge bg-primary text-white">{{ $item2->item->menu_type }}</span>
                                            </div>
                                            @if ($item2->childs && $item2->childs->count() > 0)
                                            <ol class="dd-list">
                                                @foreach ($item2->childs as $item3)
                                                <li class="dd-item" data-id="{{ $item3->item->id }}">
                                                    <div class="dd-handle d-flex justify-content-between">
                                                        <span>{{ $item3->item->name }}</span>
                                                        <span class="badge bg-primary text-white">{{ $item3->item->menu_type }}</span>
                                                    </div>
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
                                @endif
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fa fa-list me-2"></i>Available Menu Items</h5>
                    </div>
                    <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                        <div class="dd" id="nestable2">
                            <div class="card bg-light mb-3">
                                <div class="card-body py-2 px-3">
                                    <small class="text-muted"><i class="fa fa-info-circle me-1"></i> Drag items from here to the menu structure on the left</small>
                                </div>
                            </div>
                            <ol class="dd-list">
                                @if ($menu_items)
                                @foreach ($menu_items as $item)
                                <li class="dd-item" data-id="{{ $item->id }}">
                                    <div class="dd-handle d-flex justify-content-between">
                                        <span>{{ $item->name }}</span>
                                        <span class="badge bg-info text-white">{{ $item->menu_type }}</span>
                                    </div>
                                </li>
                                @endforeach
                                @endif
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <form class="mt-4" action="{{ route('admin.add-menu-items.store', $menu->id) }}" method="POST">
            @csrf
            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
            <input type="hidden" name="menu_items" id="menu_item" x-model="serializedMenuItems">
            <div class="form-group">
                <div class="d-flex">
                    <button type="submit" class="btn btn-primary waves-effect waves-light me-2">
                        <i class="fa fa-save me-1"></i> Save Menu Structure
                    </button>
                    <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back to Menus
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('style')
<style>
    .dd-handle {
        cursor: grab;
        padding: 10px 15px;
        border: 1px solid #e0e0e0;
        background: #f9f9f9;
        border-radius: 3px;
        margin-bottom: 5px;
        transition: all 0.2s ease;
    }

    .dd-item > .dd-handle:hover {
        background: #f0f0f0;
        border-color: #5b73e8;
        box-shadow: 0 2px 4px rgba(91, 115, 232, 0.2);
    }

    .menu-item-drag-left .dd-item {
        border-left: 3px solid #5b73e8;
        margin-bottom: 10px;
        padding-left: 5px;
    }

    .dd-dragel {
        position: absolute;
        pointer-events: none;
        z-index: 9999;
        opacity: 0.8;
    }

    .dd-dragel > .dd-item .dd-handle {
        background: #5b73e8 !important;
        color: white;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
    }

    .dd-placeholder {
        background: rgba(91, 115, 232, 0.1);
        border: 1px dashed #5b73e8;
        border-radius: 3px;
        margin-bottom: 5px;
        min-height: 40px;
    }

    /* Visual indicator for drag destinations */
    #nestable ol.dd-list {
        min-height: 40px;
        padding: 5px;
        background: rgba(245, 247, 250, 0.5);
        border-radius: 3px;
    }

    .draggable-item {
        position: relative;
    }

    .draggable-item::after {
        content: "⋮⋮";
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 14px;
        color: #aaa;
    }
</style>
@endpush
@push('script')
<!-- Make sure jQuery is loaded before Nestable -->
{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
<script src="{{ asset('libs/nestable/jquery.nestable.js') }}"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    // Make sure jQuery is properly loaded
    if (typeof jQuery === 'undefined') {
        console.error('jQuery is not loaded! Nestable requires jQuery to work.');
    }

    document.addEventListener('alpine:init', () => {
        Alpine.data('menuBuilder', () => ({
            serializedMenuItems: '',

            init() {
                // Wait for both jQuery and Alpine to be ready
                this.$nextTick(() => {
                    // Make sure jQuery and Nestable are loaded before initialization
                    if (typeof $.fn.nestable !== 'function') {
                        console.error('Nestable plugin is not loaded! Check the path to jquery.nestable.js');
                        return;
                    }

                    // Short delay to ensure DOM is fully rendered
                    setTimeout(() => {
                        this.initNestable();
                    }, 100);
                });
            },

            initNestable() {
                const self = this;

                try {
                    // activate Nestable for the "Frontend Menu Structure" list
                    $('#nestable').nestable({
                        group: 'menuGroup',
                        maxDepth: 3,
                        callback: function(l, e) {
                            // This fires when item moved
                            self.updateOutput();
                        }
                    });

                    // activate Nestable for the "Available Menu Items" list
                    $('#nestable2').nestable({
                        group: 'menuGroup',
                        callback: function(l, e) {
                            // This fires when item moved
                            self.updateOutput();
                        }
                    });

                    // Initialize the output
                    this.updateOutput();

                    // Add a class to make dragging more visible
                    $('.dd-handle').addClass('draggable-item');

                    // This adds a visual feedback when dragging
                    $(document).on('mousedown', '.dd-handle', function() {
                        $(this).css('cursor', 'grabbing');
                    }).on('mouseup', function() {
                        $('.dd-handle').css('cursor', 'grab');
                    });

                    console.log('Nestable initialized successfully');
                } catch (error) {
                    console.error('Error initializing Nestable:', error);
                }
            },

            updateOutput() {
                try {
                    const list = $('#nestable');
                    if (window.JSON && list.length) {
                        let serialized = list.nestable('serialize');

                        // Check if serialized is valid
                        if (serialized && Array.isArray(serialized)) {
                            // Process the data to correctly structure it for backend
                            serialized = this.processSerializedData(serialized);

                            // Update the Alpine model
                            this.serializedMenuItems = JSON.stringify(serialized);

                            // Also update the hidden form field directly (as a fallback)
                            document.getElementById('menu_item').value = JSON.stringify(serialized);

                            console.log('Menu structure updated:', this.serializedMenuItems);
                        } else {
                            console.error('Failed to serialize nestable list. Output:', serialized);
                        }
                    } else {
                        console.error('JSON not available or nestable list not found');
                    }
                } catch (error) {
                    console.error('Error updating output:', error);
                }
            },

            processSerializedData(items) {
                // If items is undefined or null, return an empty array
                if (!items) return [];

                return items.map(item => {
                    const processedItem = {
                        id: item.id
                    };

                    if (item.children && item.children.length > 0) {
                        processedItem.children = this.processSerializedData(item.children);
                    }

                    return processedItem;
                });
            },

            expandAll() {
                try {
                    $('.dd').nestable('expandAll');
                } catch (error) {
                    console.error('Error expanding all:', error);
                }
            },

            collapseAll() {
                try {
                    $('.dd').nestable('collapseAll');
                } catch (error) {
                    console.error('Error collapsing all:', error);
                }
            }
        }));
    });

    // Additional fallback initialization in case Alpine has issues
    $(document).ready(function() {
        // Check if Alpine initialized properly
        if (!window.Alpine) {
            console.warn('Alpine.js not initialized. Using jQuery fallback initialization');

            try {
                // Fallback initialization using jQuery
                $('#nestable').nestable({
                    group: 'menuGroup',
                    maxDepth: 3
                }).on('change', function() {
                    const serialized = $('#nestable').nestable('serialize');
                    document.getElementById('menu_item').value = JSON.stringify(serialized);
                });

                $('#nestable2').nestable({
                    group: 'menuGroup'
                });

                // Add expand/collapse functionality
                $('#nestable-menu').on('click', function(e) {
                    const target = $(e.target);
                    if (target.closest('.btn-info').length) {
                        $('.dd').nestable('expandAll');
                    } else if (target.closest('.btn-primary').length) {
                        $('.dd').nestable('collapseAll');
                    }
                });
            } catch (error) {
                console.error('Error in jQuery fallback initialization:', error);
            }
        }
    });
</script>
@endpush
