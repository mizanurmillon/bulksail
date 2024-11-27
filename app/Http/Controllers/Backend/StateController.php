<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class StateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = State::with('country')->latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('country', function ($data) {
                    return $data->country->name;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                        <a href="'.route('states.edit', $data->id).'" type="button" class="btn btn-primary text-white" title="Edit">
                        <i class="bx bx-pencil"></i>
                        </a>
                        <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                        <i class="bx bx-trash"></i>
                        </a>
                        </div>';
                })
                ->rawColumns(['country','action'])
                ->make(true);
        }
        $country = Country::all();
        return view('backend.layouts.state.index',compact('country'));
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
            'country_id' => 'required|numeric',
        ]);
        try{
            State::create([
                'name' => $request->name,
                'country_id' => $request->country_id,
            ]);
            flash()->success('State added successfully');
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
        $state = State::find($id);
        $country = Country::all();
        return view('backend.layouts.state.edit',compact('state','country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|max:255|string',
            'country_id' => 'required|numeric',
        ]);
        try{
            State::find($id)->update([
                'name' => $request->name,
                'country_id' => $request->country_id,
            ]);
            flash()->success('State updated successfully');
            return redirect()->route('states.index');
        }catch(\Exception $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $state = State::find($id);
        $state->delete();
        return response()->json(['success' => true, 'message' => 'State deleted successfully']);
    }
}
