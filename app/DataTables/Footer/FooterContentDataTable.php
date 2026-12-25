<?php

namespace App\DataTables\Footer;

use PDF;
use Carbon\Carbon;
use App\Models\Page;
use App\Models\Event;
use App\Models\Branch;
use App\Models\MenuItem;
use Illuminate\Support\Str;
use App\Models\FooterLabelContent;
use Yajra\DataTables\Services\DataTable;

class FooterContentDataTable extends DataTable
{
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
            ->editColumn('status', function ($item) {
                $badge = $item->status == STATUS_ACTIVE ? "bg-success" : "bg-danger";
                return '<span class="badge ' . $badge . '">' . Str::upper($item->status) . '</span>';
            })
            ->editColumn('menu_type', function ($item) {
                $badge = $item->menu_type == TYPE_PAGE ? "bg-success" : ( $item->menu_type == TYPE_LINK ? 'bg-primary' : 'bg-info');
                return '<span class="badge ' . $badge . '">' . Str::upper(str_replace('_'," ",$item->menu_type)) . '</span>';
            })
            ->editColumn('is_external', function ($item) {
                $badge = $item->is_external == 1 ? "bg-success" : "bg-info";
                $text = $item->is_external == 1 ? 'Yes' : 'No';
                return '<span class="badge ' . $badge . '">' . $text . '</span>';
            })
            ->editColumn('is_target_blank', function ($item) {
                $badge = $item->is_target_blank == 1 ? "bg-success" : "bg-info";
                $text = $item->is_target_blank == 1 ? 'Yes' : 'No';
                return '<span class="badge ' . $badge . '">' . $text . '</span>';
            })

            ->editColumn('name', function ($item) {
                return $item->name;
            })
            ->editColumn('footer_label.name', function ($item) {
                return $item?->footer_label->name ?? '';
            })
            ->addColumn('page_link', function ($item) {
                return $item->menu_type == TYPE_MAIN_MENU ? 'N\A' : (!is_null($item->page) ? $item->page->name : $item->link_url);
            })

            ->addColumn('action', function ($item) {
                $buttons = '';
                if (auth()->user()->can('Edit Footer Content')) {
                    $buttons .= '<li><a class="dropdown-item" href="' . route('admin.footer-contents.edit', $item->id) . '" title="Edit"><i class="mdi mdi-square-edit-outline"></i>' . __('Edit') . '</a></li>';
                }
                if (auth()->user()->can('Delete Footer Content') ) {
                    $buttons .= '<form action="' . route('admin.footer-contents.destroy', $item->id) . '"  id="delete-form-' . $item->id . '" method="post">
                    <input type="hidden" name="_token" value="' . csrf_token() . '">
                    <input type="hidden" name="_method" value="DELETE">
                    <button class="dropdown-item text-danger delete-list-data" onclick="return makeDeleteRequest(event, ' . $item->id . ')" data-from-name="'. $item->name.'" data-from-id="' . $item->id . '"   type="button" title="Delete"><i class="mdi mdi-trash-can-outline"></i> ' . __('Delete') . '</button></form>
                    ';
                }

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
    public function query(FooterLabelContent $model)
    {
        return $model->latest()
        ->select(
            [
            'footer_label_contents.id',
            'footer_label_contents.footer_label_id',
            'footer_label_contents.name',
            'footer_label_contents.link_url',
            'footer_label_contents.is_external',
            'footer_label_contents.is_target_blank',
            'footer_label_contents.menu_type',
            'footer_label_contents.page_id',
            'footer_label_contents.status']
            )
        ->with(['footer_label:id,name','page:id,name'])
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
                    ['extend' => 'create', 'text' => 'Create'],
                    ['extend' => 'excel', 'text' => 'Excel'],
                    ['extend' => 'csv', 'text' => 'CSV'],
                    ['extend' => 'pdf', 'text' => 'PDF'],
                    ['extend' => 'print', 'text' => 'Print'],

                ],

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
                'title' => 'Label',
                'name' => 'footer_label.name',
                'data' => 'footer_label.name'
            ],
            [
                'title' => 'Name',
                'name' => 'name',
                'data' => 'name'
            ],
            [
                'title' => 'Type',
                'name' => 'menu_type',
                'data' => 'menu_type'
            ],
            [
                'title' => 'Page/Link',
                'name' => 'page_link',
                'data' => 'page_link'
            ],
            [
                'title' => 'Is External',
                'name' => 'is_external',
                'data' => 'is_external'
            ],

            [
                'title' => 'Is Target Blank',
                'name' => 'is_target_blank',
                'data' => 'is_target_blank'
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
        return 'MenuItems_' . date('YmdHis');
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
