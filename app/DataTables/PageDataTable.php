<?php

namespace App\DataTables;

use App\Models\Page;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Exceptions\Exception;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use PDF;

class PageDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     * @return EloquentDataTable
     * @throws Exception
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('action', function ($page) {
                $buttons = '';
                if (auth()->user()->can('Edit Page')) {
                    $buttons .= '<li><a class="dropdown-item" href="' . route('admin.pages.edit', $page->id) . '" title="Edit"><i class="mdi mdi-square-edit-outline"></i>' . __('Edit') . '</a></li>';
                }
                $not_edited_slug = ['home', 'course-list'];
                if (auth()->user()->can('Delete Page') && !in_array($page->slug, $not_edited_slug)) {
                    $buttons .= '<form action="' . route('admin.pages.destroy', $page->id) . '"  id="delete-form-' . $page->id . '" method="post">
              <input type="hidden" name="_token" value="' . csrf_token() . '">
              <input type="hidden" name="_method" value="DELETE">
              <button class="dropdown-item text-danger delete-list-data" onclick="return makeDeleteRequest(event, ' . $page->id . ')" data-from-name="' . $page->slug . '" data-from-id="' . $page->id . '"   type="button" title="Delete"><i class="mdi mdi-trash-can-outline"></i> ' . __('Delete') . '</button></form>
              ';
                }

                return '<div class="btn-group dropstart">
                    <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu">
                      '   . $buttons . '
                    </ul>
                  </div>';
            })
            ->escapeColumns([])
            ->editColumn('template', function ($page) {
                return $page?->page_template?->name ?? '';
            })
            ->editColumn('status', function ($page) {

                $id         = $page->id;
                $model      = Page::class;
                $column     = "status";
                $checked    = ($page->status == Page::PUBLISH_PAGE || $page == null) ? "checked" : "";
                $route      = route('common.status-change', $id);
                $value      = ($page->status == Page::PUBLISH_PAGE || $page == null) ? Page::DRAFT_PAGE : Page::PUBLISH_PAGE;
                $altValue   = ($page->status == Page::PUBLISH_PAGE || $page == null) ? Page::PUBLISH_PAGE : Page::DRAFT_PAGE;
                $disabled   = auth()->user()->can('Edit Page') && $page?->slug != 'home' ? '' : 'disabled';

                return toggleClass($disabled, $checked, $model, $column, $id, $route, $value, $altValue);
            })->editColumn('bulk_select', function ($page) {
                $input = '';
                if ($page?->slug != 'home') {
                    $input = '<input class="form-check-input ic-item-select-checkbox" type="checkbox" data-id="' . $page->id . '"/>';
                }

                return $input;
            })
            ->editColumn('created_at', function ($page) {
                return $page->created_at->format('d M Y h:i A');
            })->rawColumns(['template', 'created_at', 'bulk_select', 'action'])->addIndexColumn();
    }

    /**
     * Get query source of dataTable.
     *
     * @param Page $model
     * @return QueryBuilder
     */
    public function query(Page $model): QueryBuilder
    {
        return $model->with(['page_template'])->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        $actionUrl  = route('common.bulk-status-change');


        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction(['width' => '55px', 'class' => 'text-center', 'printable' => false, 'exportable' => false, 'title' => 'ACTION'])
            ->parameters($this->getBuilderParameters())
            ->buttons([
                Button::make('create')->text('Create'),
                Button::make('excel')->text('Excel'),
                Button::make('csv')->text('CSV'),
                Button::make('pdf')->text('PDF'),
                Button::make('print')->text('Print'),
                // Add the new button for changing status
                [
                    'text' => 'Change Status',
                    "extend" => 'collection',
                    'className' => 'buttons-reload',
                    "buttons" => [
                        [
                            'text' => 'Make Active',
                            'className' => 'buttons-print',
                            'action' => "function() { changeBulkStatus(event, '$actionUrl', 'active'); }",
                        ],
                        [
                            'text' => 'Make InActive',
                            'className' => 'buttons-pdf',
                            'action' => "function() { changeBulkStatus(event, '$actionUrl', 'inactive'); }",
                        ],
                    ],

                ],
            ]);
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            [
                'title' => 'ID',
                'name' => 'id',
                'data' => 'id',
                'visible' => false,
                'exportable' => false,
                'printable' => false,
            ],
            [
                'title' => '<input class="form-check-input select-all-checkbox" type="checkbox"/>',
                'name' => 'bulk_select',
                'data' => 'bulk_select',
                'defaultContent' => '',
                'orderable' => false,
                'exportable' => false,
                'printable' => false,
                'searchable' => false,
            ],
            [
                'defaultContent' => '',
                'data' => 'DT_RowIndex',
                'name' => 'DT_RowIndex',
                'title' => 'SL#',
                'render' => null,
                'orderable' => false,
                'searchable' => false,
                'exportable' => false,
                'printable' => true,
                'footer' => '',
            ],
            [
                'data' => 'title',
                'name' => 'title',
                'title' => __('TITLE'),
            ],
            [
                'data' => 'slug',
                'name' => 'slug',
                'title' => __('SLUG'),
            ],
            [
                'data' => 'status',
                'name' => 'status',
                'title' => __('STATUS'),
            ],
            [
                'data' => 'template',
                'name' => 'template',
                'title' => __('TEMPLATE'),
            ],
            [
                'data' => 'created_at',
                'name' => 'created_at',
                'title' => __('CREATED AT'),
            ],
        ];
    }


    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'page_' . date('YmdHis');
    }

    public function pdf()
    {
        $data = $this->getDataForExport();

        $pdf = PDF::loadView('vendor.datatables.print', [
            'data' => $data
        ]);
        return $pdf->download($this->getFilename() . '.pdf');
    }
}
