<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Locations;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        // dd($data);
        if ($request->ajax()) {
            $data = Country::with('location')->latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('location', function ($data) {
                    return $data->location->location_name;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                        <a href="'.route('countries.edit', $data->id).'" type="button" class="btn btn-primary text-white" title="Edit">
                        <i class="bx bx-pencil"></i>
                        </a>
                        <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                        <i class="bx bx-trash"></i>
                        </a>
                        </div>';
                })
                ->rawColumns(['location','action'])
                ->make(true);
        }
        $locations = Locations::all();
        return view('backend.layouts.country.index',compact('locations'));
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
        $request->validate([
            'name' =>'required|max:255|string',
            'location_id' =>'required|exists:locations,id',
        ]);
        try {
            $country = new Country();
            $country->name = $request->name;
            $country->location_id = $request->location_id;
            $country->save();
           flash()->success('Country added successfully');
            return redirect()->back();
        } catch (\Throwable $th) {
            flash()->error('Something went wrong');
            return redirect()->back();
        }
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
        $country = Country::find($id);
        $locations = Locations::all();
        return view('backend.layouts.country.edit',compact('country','locations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' =>'required|max:255|string',
            'location_id' =>'required|exists:locations,id',
        ]);
        try {
            $country = Country::find($id);
            $country->name = $request->name;
            $country->location_id = $request->location_id;
            $country->save();
            flash()->success('Country updated successfully');
            return redirect()->route('countries.index');
        } catch (\Throwable $th) {
            flash()->error('Something went wrong');
            return redirect()->route('countries.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $country = Country::find($id);
        $country->delete();
        return response()->json(['success' => true, 'message' => 'Country deleted successfully']);
    }
}
