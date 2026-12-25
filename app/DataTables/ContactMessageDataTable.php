<?php

namespace App\DataTables;

use PDF;
use App\Models\ContactMessage;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use App\Models\NewsletterSubscriber;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class ContactMessageDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
        ->addColumn('action', function ($contact_messages) {
            $buttons = '';


            $buttons .= '<form action="' . route('admin.contact-messages.destroy', $contact_messages->id) . '"  id="delete-form-' . $contact_messages->id . '" method="post" style="display: inline-block">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="btn bg-danger text-white btn-circle waves-effect waves-float mx-1" onclick="return makeDeleteRequest(event, ' . $contact_messages->id . ')"  type="submit" title="Delete"><i class="fas fa-trash-alt"></i></form>
                            ';
            return $buttons;
        })

            ->rawColumns(['action'])
            ->addIndexColumn();
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(ContactMessage $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $params             = $this->getBuilderParameters();
        $params['order']    = [[2, 'asc']];

        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction(['width' => '55px', 'class' => 'text-center', 'printable' => false, 'exportable' => false, 'title' => 'Action'])
            ->parameters($params)
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print')->text('Print'),
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex', __('SL'))->width(40),
            Column::make('name', 'name')->title(__('Name'))->width(120),
            Column::make('email', 'email')->title(__('Email'))->width(150),
            Column::make('subject', 'subject')->title(__('Subject'))->width(150),
            Column::make('message', 'message')->title(__('Message'))->width(300),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'ContactMessage_' . date('YmdHis');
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
