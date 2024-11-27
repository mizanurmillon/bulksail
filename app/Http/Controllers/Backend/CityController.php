<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\State;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = City::with('state')->latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('state', function ($data) {
                    return $data->state->name;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                        <a href="'.route('cities.edit', $data->id).'" type="button" class="btn btn-primary text-white" title="Edit">
                        <i class="bx bx-pencil"></i>
                        </a>
                        <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                        <i class="bx bx-trash"></i>
                        </a>
                        </div>';
                })
                ->rawColumns(['state','action'])
                ->make(true);
        }
        $states = State::all();
        return view('backend.layouts.city.index',compact('states'));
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
            'name' => 'required|max:255|string',
            'state_id' => 'required|exists:states,id',
            'postal_code' => 'nullable|max:6|string',
        ]);
        try{
            City::create([
                'name' => $request->name,
                'code' => $request->postal_code,
                'state_id' => $request->state_id,
            ]);
            flash()->success('City added successfully');
            return redirect()->back();
        }catch(\Exception $e){
            return redirect()->back()->with('error', $e->getMessage());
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
        $city = City::find($id);
        $states = State::all();
        return view('backend.layouts.city.edit',compact('city','states'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|max:255|string',
            'state_id' => 'required|exists:states,id',
            'postal_code' => 'nullable|max:6|string',
        ]);
        try{
            $city = City::find($id);
            $city->name = $request->name;
            $city->code = $request->postal_code;
            $city->state_id = $request->state_id;
            $city->save();
            flash()->success('City updated successfully');
            return redirect()->route('cities.index');
        }catch(\Exception $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $city = City::find($id);
        $city->delete();
        return response()->json(['success' => true, 'message' => 'City deleted successfully']);
    }
}
