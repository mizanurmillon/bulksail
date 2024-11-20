<?php

namespace App\Http\Controllers\Backend\CMS;

use App\Helpers\Helper;
use App\Enums\page;
use App\Enums\section;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class HowItWork2 extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        if($request->ajax()){

            $data = CMS::where('page', page::HowItWorks)->where('section_name', section::HowItWorksSectionDynamic2)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status', function ($data) {
                    $status = '<div class="form-check form-switch">';
                    $status .= '<input onclick="changeStatus(event,' . $data->id . ')" type="checkbox" class="form-check-input" style="border-radius: 25rem;"' . $data->id . '" name="status"';
                    if ($data->status == "active") {
                        $status .= ' checked';
                    }
                    $status .= '>';
                    $status .= '</div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="' . route('howItWorks2.edit', $data->id) . '" type="button" class="btn btn-primary text-white" title="Edit">
                                  <i class="bx bx-pencil"></i>
                                </a>
                                <a href="#" onclick="deleteRecord(event,' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                                  <i class="bx bx-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);

        }

        $data = CMS::where('page', page::HowItWorks)->where('section_name', section::HowItWorksSectionStatic2)->first();

        return view('backend.layouts.cms.how_it_works2.index', compact('data'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('backend.layouts.cms.how_it_works2.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([

            'sub_title' => 'required|string|max:255',
            'description' => 'required|string',

        ]);

        $data = new CMS();

        if ($data) {

            $data->page = page::HowItWorks;
            $data->section_name = section::HowItWorksSectionDynamic2;
            $data->sub_title = $request->sub_title;
            $data->description = $request->description;
            $data->status = 'active';

            $data->save();

            flash()->success('How It works 2 created successfully');
            return redirect()->route('howItWorks2.index');

        }
        flash()->error('Something went wrong. Please try again.');
        return redirect()->route('howItWorks2.index');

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
    public function edit(string $id)
    {

        $data = CMS::find($id);
        return view('backend.layouts.cms.how_it_works2.edit', compact('data'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $request->validate([

            'sub_title' => 'required|string|max:255',
            'description' => 'required|string',

        ]);

        $data = CMS::find($id);

        if ($data) {

            $data->page = page::HowItWorks;
            $data->section_name = section::HowItWorksSectionDynamic2;
            $data->sub_title = $request->sub_title;
            $data->description = $request->description;
            $data->status = 'active';

            $data->save();

            flash()->success('How It works 2 updated successfully');
            return redirect()->route('howItWorks2.index');

        }
        flash()->error('Something went wrong. Please try again.');
        return redirect()->route('howItWorks2.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $data = CMS::find($id);
        if (!$data) {
            flash()->error(__('CMS not found.'));
            return redirect()->back();
        }
        try  {
            $data->delete();
            return response()->json([
                'success' => true,
                'message' => __('CMS deleted successfully.')
            ]);
        } catch (\Exception $e) {
            flash()->error($e->getMessage());
            return redirect()->back();
        }

    }

    public function howItWorks2Update(Request $request)
    {
        $request->validate([

            'title' => 'string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,svg,gif|max:3072',

        ]);



        CMS::updateOrCreate(['page' => page::HowItWorks, 'section_name' => section::HowItWorksSectionStatic2], [

            'page' => page::HowItWorks,
            'section_name' => section::HowItWorksSectionStatic2,
            'title' => $request->title,
            'image' => Helper::fileUpload($request->file('image'), 'cms/how-it-works', getFileName($request->file('image'))),

        ]);

        flash()->success('How It works 2 updated successfully');
        return redirect()->route('howItWorks2.index');
    }

    public function status($id)
    {
        // Find the blog by ID or return 404 if not found
        $data = CMS::find($id);
        if (empty($data)) {
            return response()->json([
                "success" => false,
                "message" => "Item not found."
            ], 404);
        }

        if ($data->status == 'active') {
            $data->status = 'inactive';
        } else {
            $data->status = 'active';
        }

        $data->save();
        return response()->json([
            'success' => true,
            'message' => 'Item status changed successfully.'
        ]);
    }

}
