<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ProductSubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = ProductSubCategory::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('category_name', function ($data) {
                    return $data->product_category->category_name;
                })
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
                        <a href="'.route('product_subcategories.edit', $data->id).'" type="button" class="btn btn-primary text-white" title="Edit">
                        <i class="bx bx-pencil"></i>
                        </a>
                        <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                        <i class="bx bx-trash"></i>
                        </a>
                        </div>';
                })
                ->rawColumns(['status','action','category_name'])
                ->make(true);
        }
        $categories = ProductCategory::all();
        return view('backend.layouts.sub_category.product_subcategory.index',compact('categories'));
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
            'product_category_id' => 'required',
            'subcategory_name' => 'required|max:255|string',
        ]);

        ProductSubCategory::create([
            'product_category_id' => $request->product_category_id,
            'sub_category_name' => $request->subcategory_name,
            'sub_category_slug' => strtolower(str_replace(' ', '-', $request->subcategory_name)),
        ]);

        flash()->success(__('Product sub category created successfully.'));
        return redirect()->back();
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
        $subcategory = ProductSubCategory::find($id);
        $categories = ProductCategory::all();

        return view('backend.layouts.sub_category.product_subcategory.edit', compact('subcategory', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'product_category_id' => 'required',
            'subcategory_name' => 'required|max:255|string',
        ]);

        ProductSubCategory::find($id)->update([
            'product_category_id' => $request->product_category_id,
            'sub_category_name' => $request->subcategory_name,
            'sub_category_slug' => strtolower(str_replace(' ', '-', $request->subcategory_name)),
        ]);

        flash()->success(__('Product sub category updated successfully.'));
        return redirect()->route('product_subcategories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        ProductSubCategory::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'Product sub category deleted successfully.']);
    }

    public function status($id)
    {
        // Find the blog by ID or return 404 if not found
        $data = ProductSubCategory::find($id);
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
            'message' => 'Product sub category status changed successfully.'
        ]);
    }
}
