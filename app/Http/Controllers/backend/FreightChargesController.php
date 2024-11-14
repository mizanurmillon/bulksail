<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FreightCharge;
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
             ->editColumn('charge', function ($data) {
                return '$'.$data->charge;
             })
            ->addColumn('action', function ($data) {
                return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <a href="#" type="button" class="btn btn-primary text-white" title="Edit"><i class="bx bx-pencil"></i></a>
                    <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete"><i class="bx bx-trash"></i></a></div>';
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
            'size_category' => 'required',
            'destination' => 'required',
            'charge' => 'required|numeric'
        ]);
        try {
            FreightCharge::create([
                'size_category' => $request->size_category,
                'destination' => $request->destination,
                'charge' => $request->charge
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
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
