<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FreightCharge;
use App\Models\Locations;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FreightChargesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = FreightCharge::latest();
            return DataTables::of($data)
             ->addIndexColumn()
             ->editColumn('bvi_charge', function ($data) {
                return '$'.number_format($data->bvi_charge, 2);
             })
            ->editColumn('st_maarten', function ($data) {
                return '$'.number_format($data->st_maarten, 2);
            })
            ->editColumn('usvi_charge', function ($data) {
                return '$'.number_format($data->usvi_charge, 2);
            })
            ->addColumn('action', function ($data) {
                return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <a href="' . route('freightCharges.edit', $data->id) . '" type="button" class="btn btn-primary text-white" title="Edit"><i class="bx bx-pencil"></i></a>
                    <a href="javaScript:void(0)" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete"><i class="bx bx-trash"></i></a></div>';
            })
            ->rawColumns(['action'])
            ->make(true);
        }
        return view('backend.layouts.freight_charge.index');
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
            'size_category' => 'required|string|unique:freight_charges,size_category',
            'usvi_charge' => 'required|numeric',
            'bvi_charge' => 'required|numeric',
            'st_maarten' => 'required|numeric',
        ]);
        try {
            FreightCharge::create([
                'size_category' => $request->size_category,
                'usvi_charge' => $request->usvi_charge,
                'bvi_charge' => $request->bvi_charge,
                'st_maarten' => $request->st_maarten,
            ]);
            flash()->success('freight charge created successfully');
            return redirect()->back();
        } catch (\Exception $e) {
            flash()->error($e->getMessage());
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
        $freightCharge = FreightCharge::find($id);
        $locations = Locations::all();
        if (!$freightCharge) {
            flash()->error('freight charge not found');
            return redirect()->back();
        }
        return view('backend.layouts.freight_charge.edit', compact('freightCharge', 'locations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'size_category' => 'required|string|unique:freight_charges,size_category,' . $id,
            'usvi_charge' => 'required|numeric',
            'bvi_charge' => 'required|numeric',
            'st_maarten' => 'required|numeric',
        ]);
        try {
            FreightCharge::find($id)->update([
                'size_category' => $request->size_category,
                'usvi_charge' => $request->usvi_charge,
                'bvi_charge' => $request->bvi_charge,
                'st_maarten' => $request->st_maarten,
            ]);
            flash()->success('freight charge updated successfully');
            return redirect()->route('freightCharges.index');
        } catch (\Exception $e) {
            flash()->error($e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            FreightCharge::find($id)->delete();
            return response()->json([
                'success' => true,
                'message' => 'freight charge deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}


