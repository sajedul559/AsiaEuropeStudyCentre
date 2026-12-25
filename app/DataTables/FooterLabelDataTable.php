<?php

namespace App\DataTables;

use App\Models\FooterLabel;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Illuminate\Support\Str;

use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class FooterLabelDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<FooterLabel> $query Results from query() method.
     */
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('status', function ($item) {
                $badge = $item->status == STATUS_ACTIVE ? "bg-success" : "bg-danger";
                return '<span class="badge ' . $badge . '">' . Str::upper($item->status) . '</span>';
            })


            ->addColumn('action', function ($item) {
                $buttons = '';
                if (auth()->user()->can('Edit Footer Content')) {
                    $buttons .= '<li><a class="dropdown-item" href="' . route('admin.footer-labels.edit', $item->id) . '" title="Edit"><i class="mdi mdi-square-edit-outline"></i>' . __('Edit') . '</a></li>';
                }
                // if (auth()->user()->can('Delete Footer Content') ) {
                //     $buttons .= '<form action="' . route('admin.footer-labels.destroy', $item->id) . '"  id="delete-form-' . $item->id . '" method="post">
                //     <input type="hidden" name="_token" value="' . csrf_token() . '">
                //     <input type="hidden" name="_method" value="DELETE">
                //     <button class="dropdown-item text-danger delete-list-data" onclick="return makeDeleteRequest(event, ' . $item->id . ')" data-from-name="'. $item->name.'" data-from-id="' . $item->id . '"   type="button" title="Delete"><i class="mdi mdi-trash-can-outline"></i> ' . __('Delete') . '</button></form>
                //     ';
                // }

                return '<div class="dropdown">
                              <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i>
                              </button>
                              <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                              '. $buttons .'
                              </ul>
                        </div>';
            })
            // ->editColumn('created_at', function ($role) {
            //     return $role->created_at->format('d M Y');
            // })
            ->rawColumns(['action','status','is_external','is_target_blank','menu_type'])
            ->addIndexColumn();
    }

    /**
     * Get query source of dataTable.
     *
     * @param Page $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(FooterLabel $model)
    {
        return $model->latest()
        ->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
{
    return $this->builder()
        ->columns($this->getColumns())
        ->minifiedAjax()
        ->addAction(['width' => 'auto', 'printable' => false, 'title' => 'Action'])
        ->parameters([
            'dom' => 'Bfrtip',
            'buttons' => [
                ['extend' => 'excel', 'text' => 'excel'],
                ['extend' => 'csv', 'text' => 'CSV'],
                ['extend' => 'pdf', 'text' => 'PDF'],
                ['extend' => 'print', 'text' => 'Print'],

            ],
            'order' => [[1, 'asc']],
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
            [
                'defaultContent' => '',
                'data' => 'DT_RowIndex',
                'name' => 'DT_RowIndex',
                'title' => '#SL',
                'render' => null,
                'orderable' => false,
                'searchable' => false,
                'exportable' => false,
                'printable' => false,
                'footer' => '',
            ],


            [
                'title' => 'Name',
                'name' => 'name',
                'data' => 'name'
            ],
            [
                'title' => 'Slug',
                'name' => 'slug',
                'data' => 'slug'
            ],


            [
                'title' => 'STATUS',
                'name' => 'status',
                'data' => 'status'
            ],

        ];

    }

    protected function getCustomFilename()
    {
        return 'Footer_labels_' . date('YmdHis');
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
