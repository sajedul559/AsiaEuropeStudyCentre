<?php

namespace App\DataTables;

use App\Models\Review;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use PDF;

class ReviewDataTable extends DataTable
{
    protected array $actions = ['print', 'csv', 'excel', 'pdf', 'delete'];

    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('action', function ($review) {
                return $this->getActionColumn($review);
            })
            ->escapeColumns([])
            ->editColumn('is_approved', function ($review) {
                $id         = $review->id;
                $model      = Review::class;
                $column     = "is_approved";
                $checked    = $review->is_approved == Review::IS_APPROVED ? "checked" : "";
                $route      = route('common.status-change', $id);
                $value      = $review->is_approved == Review::IS_APPROVED ? 0 : Review::IS_APPROVED;
                $altValue   = $review->is_approved == Review::IS_APPROVED ? Review::IS_APPROVED : 0;
                $disabled   = auth()->user()->can('Show Review') ? '' : 'disabled';

                return toggleClass($disabled, $checked, $model, $column, $id, $route, $value, $altValue);
            })
            ->editColumn('review_text', function ($review) {
                return str()->limit($review->review_text, 30);
            })

            ->editColumn('bulk-select', function ($review) {
                return '<input class="form-check-input ic-item-select-checkbox" type="checkbox" data-id="' . $review->id . '"/>';
            })
            ->editColumn('created_at', function ($review) {
                return $review->created_at->format('d M Y h:i A');
            })
            ->rawColumns(['reviewer_image', 'created_at', 'action'])->addIndexColumn();
    }

    /**
     * Get query source of dataTable.
     *
     * @param Review $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Review $model)
    {
        return $model->newQuery()->latest();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */

    public function html()
    {
        $params                 = $this->getBuilderParameters();
        $params['order']        = [[2, 'asc']];
        $params['dom']          = "Bfrtilp";
        $params['lengthChange'] = true;
        $params['info']         = false;
        $params['lengthMenu']   = [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']];

        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction(['width' => '55px', 'class' => 'text-center', 'printable' => false, 'exportable' => false, 'title' => 'Action'])
            ->parameters($params)
            ->buttons([
                Button::make('create')->text('Create'),
                Button::make('excel')->text('Excel'),
                Button::make('csv')->text('CSV'),
                Button::make('pdf')->text('PDF'),
                Button::make('print')->text('Print'),
                Button::make('delete')->text('Delete')->action($this->deleteActionBtn()),

            ]);
    }


    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            Column::computed('bulk-select', '<input class="form-check-input select-all-checkbox" type="checkbox"/>')->width('5px')->orderable(false)->searchable(false)->printable(false)->exportable(false),
            Column::computed('DT_RowIndex', __('SL')),
            Column::make('name', 'name')->title(__('Name')),
            Column::make('review_text')->title(__('Review')),
            Column::make('is_approved')->title(__('Approval Status')),
            Column::make('created_at', 'created_at')->title(__('Created At')),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'review_' . date('YmdHis');
    }

    /**
     * pdf
     *
     * @return void
     */
    public function pdf()
    {
        $data = $this->getDataForExport();

        $pdf = PDF::loadView('vendor.datatables.print', [
            'data' => $data
        ]);
        return $pdf->download($this->getFilename() . '.pdf');
    }


    protected function getActionColumn($review): string
    {
        $editUrl = route('admin.reviews.edit', $review->id);
        $deleteUrl =  route('admin.reviews.destroy', $review->id);
        $buttons = '';

        if (auth()->user()->can('Edit Review')) {
            $buttons .=
                '<li>
                    <a class="dropdown-item" href="' . $editUrl . '" title="Edit">
                        <i class="mdi mdi-square-edit-outline"></i>'
                . __('Edit') .
                '</a>
                </li>';
        }
        if (auth()->user()->can('Delete Review')) {
            $buttons .=
                '<form action="' . $deleteUrl . '"  id="delete-form-' . $review->id . '" method="post">
                    <input type="hidden" name="_token" value="' . csrf_token() . '">
                    <input type="hidden" name="_method" value="DELETE">
                    <button class="dropdown-item text-danger delete-list-data"
                        onclick="return makeDeleteRequest(event, ' . $review->id . ')"
                        data-from-name="' . $review->name . '" data-from-id="' . $review->id . '"   type="button" title="Delete">
                        <i class="mdi mdi-trash-can-outline"></i> '
                . __('Delete') .
                '</button>
                </form>';
        }

        return
            '<div class="btn-group dropstart">
                <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <ul class="dropdown-menu">
                '   . $buttons . '
                </ul>
            </div>';
    }
    protected function deleteActionBtn()
    {
        $actionUrl = route('admin.reviews.bulk-destroy');
        return "makeDeleteBulkRequest(event,'bulk-delete', '" . $actionUrl . "')";
    }
}
