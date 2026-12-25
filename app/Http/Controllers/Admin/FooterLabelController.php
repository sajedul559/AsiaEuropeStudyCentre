<?php

namespace App\Http\Controllers\Admin;
use App\Models\FooterLabel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\DataTables\FooterLabelDataTable;
use App\Http\Requests\FooterLabelRequest;
use Illuminate\Support\Facades\Cache;

class FooterLabelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(FooterLabelDataTable $dataTable)
    {

        setPageMeta('List Footer Label');
        return $dataTable->render('admin.footer-label.index');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        setPageMeta(" Edit Footer Content");


        $footer_label = FooterLabel::find($id);

        return view('admin.footer-label.edit',
            compact('footer_label')
        );
    }


    public function update(FooterLabelRequest $request, $id)
    {
        $data = $request->validated();

        try {
            $footerLabel = FooterLabel::findOrFail($id);
            $footerLabel->update($data);
            Cache::forget('footer_menu');
            sendFlash('Successfully updated.');
            return redirect()->route('admin.footer-labels.index');
        } catch (\Exception $e) {
            sendFlash($e->getMessage(), 'error');
            return back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
