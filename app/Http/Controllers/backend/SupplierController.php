<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Supplier::latest();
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
                    <a href="' . route('suppliers.edit', $data->id) . '" type="button" class="btn btn-primary text-white" title="Edit"><i class="bx bx-pencil"></i></a>
                    <a href="javaScript:void(0)" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete"><i class="bx bx-trash"></i></a></div>';
            })
            ->rawColumns(['action','status'])
            ->make(true);
        }
        return view('backend.layouts.supplier.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.layouts.supplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:suppliers|email',
            'phone' => 'required',
            'address' => 'required',
            'island' => 'required',
            'postal_code' => 'required',
        ],[
            'name.required' => 'Supplier name is required',
            'email.required' => 'Supplier email is required',
            'phone.required' => 'Supplier phone is required',
            'email.unique' => 'Supplier email already exists',
            'phone.phone' => 'invalid phone number',
            'address.required' => 'Supplier address is required',
            'island.required' => 'Supplier island is required',
            'postal_code.required' => 'Supplier postal code is required',
        ]);

        try {
            Supplier::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'island' => $request->island,
                'postal_code' => $request->postal_code,
                'city' => $request->city,
                'country' => $request->country,
                'state' => $request->state,

            ]);
            return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong');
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
        $supplier = Supplier::find($id);
        if (!$supplier) {
            return redirect()->back()->with('error', 'Supplier not found');
        }
        return view('backend.layouts.supplier.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:suppliers,email,' . $id . '|email',
            'phone' => 'required',
            'address' => 'required',
            'island' => 'required',
            'postal_code' => 'required',
        ],[
            'name.required' => 'Supplier name is required',
            'email.required' => 'Supplier email is required',
            'phone.required' => 'Supplier phone is required',
            'email.unique' => 'Supplier email already exists',
            'phone.phone' => 'invalid phone number',
            'address.required' => 'Supplier address is required',
            'island.required' => 'Supplier island is required',
            'postal_code.required' => 'Supplier postal code is required',
        ]);

        try {
            $supplier = Supplier::find($id);
            $supplier->name = $request->name;
            $supplier->email = $request->email;
            $supplier->phone = $request->phone;
            $supplier->address = $request->address;
            $supplier->island = $request->island;
            $supplier->postal_code = $request->postal_code;
            $supplier->city = $request->city;
            $supplier->country = $request->country;
            $supplier->state = $request->state;
            $supplier->save();
            return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $supplier = Supplier::find($id);
        if (!$supplier) {
            return response()->json([
                'success' => false,
                'message' => 'Supplier not found'
            ]);
        }
        try {
            $supplier->delete();
            return response()->json([
                'success' => true,
                'data' => $supplier,
                'message' => 'Supplier deleted successfully'
            ]);
        }catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function changeStatus(Request $request, $id)
    {
         // Find the blog by ID or return 404 if not found
         $data = Supplier::find($id);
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
             'message' => 'supplier status changed successfully.'
         ]);

    }
}
