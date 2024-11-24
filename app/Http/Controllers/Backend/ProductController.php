<?php

namespace App\Http\Controllers\Backend;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\FreightCharge;
use App\Models\Product;
use App\Models\ProductAttributeValue;
use App\Models\ProductImage;
use App\Models\SubCategory;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        if ($request->ajax()) {
            $data = Product::latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('thumbnail', function ($data) {
                    $url = asset($data->thumbnail);
                    if(empty($data->thumbnail)) {
                        $url = asset('backend/images/placeholder/image_placeholder.png');
                    }
                    return '<img class="rounded" style="width: 50px; height: 50px;" src="'.$url.'">';
                    })
                ->addColumn('category', function ($data) {
                    return $data->category->name;
                })
                ->addColumn('subcategory', function ($data) {
                    return $data->subcategory->name;
                })
                ->editColumn('price', function ($data) {
                    return '$'.$data->customer_price;
                })
                ->addColumn('supplier', function ($data) {
                    return $data->supplier->name;
                })
                ->editColumn('stock', function ($data) {
                    if($data->quantity > 0){
                        return '<span class="badge bg-success">Stock</span>';
                    }else{
                        return '<span class="badge bg-danger">Stock Out</span>';
                    }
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
                                <a href="' . route('products.edit', $data->id) . '" type="button" class="btn btn-primary text-white" title="Edit">
                                  <i class="bx bx-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                                  <i class="bx bx-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['status','category','thumbnail','subcategory','stock','action','supplier','price'])
                ->make(true);
        }
        return view('backend.layouts.product.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $attributes =Attribute::all();
        $freight_charges = FreightCharge::all();
        $suppliers = Supplier::all();
        return view('backend.layouts.product.create', compact('categories', 'attributes','freight_charges','suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255|string',
            'slug' => 'required|max:255|string',
            'category_id' => 'required',
            'subcategory_id' => 'required',
            'freight_charges' => 'required',
            'supplier_id' => 'required',
            'customer_price' => 'required|numeric',
            'business_price' => 'required|numeric',
            'quantity' => 'required|numeric',
            'thumbnail' => 'required|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
            'description' => 'required|string',
            'short_description' => 'nullable|max:500|string',
            'additional_information' => 'nullable|string',
        ]);
        try {
            if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
                $thumbnail_path = Helper::fileUpload($request->file('thumbnail'), 'products/thumbnail', getFileName($request->file('thumbnail')));
            } else {
                $thumbnail_path = 'backend/images/placeholder/image_placeholder.png';
            }
            $product = Product::create([
                'title' => $request->title,
                'slug' => $request->slug,
                'sku' => $request->sku,
                'barcode' => $request->barcode,
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
                'freight_charge_id' => $request->freight_charges,
                'supplier_id' => $request->supplier_id,
                'customer_price' => $request->customer_price,
                'business_price' => $request->business_price,
                'quantity' => $request->quantity,
                'thumbnail' => $thumbnail_path,
                'description' => $request->description,
                'short_description' => $request->short_description,
                'additional_information' => $request->additional_information,

            ]);
            if ($request->product_attribute && is_array($request->product_attribute)) {

                if (isset($product_attribute['attribute_id']) && isset($product_attribute['attribute_value_id'])) {
                    $attribute_value_ids = (array) $product_attribute['attribute_value_id'];
                    foreach ($attribute_value_ids as $attribute_value_id) {
                        ProductAttributeValue::create([
                            'product_id' => $product->id,
                            'attribute_id' => $product_attribute['attribute_id'],
                            'attribute_value_id' => $attribute_value_id,
                        ]);
                    }
                }

            }

            if ($request->hasFile('gallery_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    try {
                        $imagePath = Helper::fileUpload($image, 'products/images', getFileName($image));
                        ProductImage::create([
                            'product_id' => $product->id,
                            'image_url' => $imagePath
                        ]);
                    } catch (\Exception $e) {
                        // Handle any exceptions (e.g., log error, show error message)
                        return redirect()->back()->with('error', 'Failed to upload image.');
                    }
                }
            }
            if($request->product_attribute && is_array($request->product_attribute)){
                foreach ($request->product_attribute as $attribute) {
                    if (isset($attribute['attribute_id']) && isset($attribute['attribute_value_id'])) {
                        $attributeValues = is_array($attribute['attribute_value_id'])
                            ? $attribute['attribute_value_id']
                            : [$attribute['attribute_value_id']];
                        // Save each value
                        foreach ($attributeValues as $valueId) {
                            ProductAttributeValue::create([
                                'product_id' => $product->id,
                                'attribute_id' => $attribute['attribute_id'],
                                'attribute_value_id' => $valueId,
                            ]);
                        }
                    }
                }
            }
            flash()->success(__('Product created successfully.'));
            return redirect()->route('products.index');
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


        $product = Product::with(['images','productAttributeValues.attribute', 'productAttributeValues.attributeValue'])->find($id);
        // dd($product);
        if (!$product) {
            flash()->error(__('Product not found.'));
            return redirect()->back();
        }
        // Group the attributes by their name and format the output to return only the value and value_id
        $groupedAttributes = $product->productAttributeValues->groupBy(function ($productAttributeValue) {
            return $productAttributeValue->attribute->name; // Group by attribute name (e.g., 'color', 'size')
        })->map(function ($attributeValues) {
            // For each group, return only the value and value_id of the attribute_value
            return $attributeValues->map(function ($productAttributeValue) {
                return [
                    'value' => $productAttributeValue->attributeValue->value,
                    'value_id' => $productAttributeValue->attributeValue->id
                ];
            });
        });
        $categories = Category::all();
        $subcategories = SubCategory::all();
        $attributes = Attribute::all();
        $attributeValues = AttributeValue::all();
        $freight_charges = FreightCharge::all();
        $suppliers = Supplier::all();

       return view('backend.layouts.product.edit', compact('product', 'categories', 'attributes','subcategories','attributeValues','freight_charges','suppliers','groupedAttributes'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     // dd($request->all());
    //     $request->validate([
    //         'title' => 'required|max:255|string',
    //         'slug' => 'required|max:255|string',
    //         'category_id' => 'required',
    //         'subcategory_id' => 'required',
    //         'freight_charges' => 'required',
    //         'supplier_id' => 'required',
    //         'customer_price' => 'required|numeric',
    //         'business_price' => 'required|numeric',
    //         'quantity' => 'required|numeric',
    //         'thumbnail' => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
    //         'description' => 'required|string',
    //         'short_description' => 'nullable|max:500|string',
    //         'additional_information' => 'nullable|string',
    //         'gallery_images' => 'nullable|array',
    //         'gallery_images.*' => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
    //         'product_attribute.*.attribute_id' => 'nullable|exists:attributes,id',
    //         'product_attribute.*.value_id' => 'nullable|exists:attribute_values,id',
    //     ]);
    //     $product = Product::with('images')->findOrFail($id);
    //     if (!$product) {
    //         flash()->error(__('Product not found.'));
    //         return redirect()->back();
    //     }
    //     if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
    //         Helper::fileDelete(public_path($product->thumbnail));
    //         $thumbnail_path = Helper::fileUpload($request->file('thumbnail'), 'products/thumbnail', getFileName($request->file('thumbnail')));
    //     }else{
    //         $thumbnail_path = $product->thumbnail;
    //     }
    //     try {
    //         $product->update([
    //             'title' => $request->title,
    //             'slug' => $request->slug,
    //             'category_id' => $request->category_id,
    //             'subcategory_id' => $request->subcategory_id,
    //             'freight_charge_id' => $request->freight_charges,
    //             'supplier_id' => $request->supplier_id,
    //             'customer_price' => $request->customer_price,
    //             'business_price' => $request->business_price,
    //             'quantity' => $request->quantity,
    //             'thumbnail' => $thumbnail_path,
    //             'description' => $request->description,
    //             'short_description' => $request->short_description,
    //             'additional_information' => $request->additional_information
    //         ]);
    //         if ($request->hasFile('gallery_images')) {

    //             foreach ($request->file('gallery_images') as $key=>$image) {
    //                 try {
    //                     $imagePath = Helper::fileUpload($image, 'products/images', getFileName($image));
    //                     ProductImage::create([
    //                         'id' => $key,
    //                         'product_id' => $product->id,
    //                         'image_url' => $imagePath
    //                     ]);
    //                 } catch (\Exception $e) {
    //                     // Handle any exceptions (e.g., log error, show error message)
    //                     return redirect()->back()->with('error', 'Failed to upload image.');
    //                 }
    //             }
    //         }

    //         foreach ($request->product_attribute as $attributeData) {
    //             if (!empty($attributeData['value_id'])) {
    //                 foreach ($attributeData['value_id'] as $valueId) {
    //                     ProductAttributeValue::create([
    //                         'product_id' => $product->id,
    //                         'attribute_id' => $attributeData['attribute_id'],
    //                         'attribute_value_id' => $valueId,
    //                     ]);
    //                 }
    //             }
    //         }
    //         flash()->success(__('Product updated successfully.'));
    //         return redirect()->route('products.index');
    //     } catch (\Exception $e) {
    //         // Handle any exceptions (e.g., log error, show error message)
    //         flash()->error($e->getMessage());
    //         return redirect()->back();
    //     }
    // }
    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required|max:255|string',
            'slug' => 'required|max:255|string',
            'category_id' => 'required',
            'subcategory_id' => 'required',
            'freight_charges' => 'required',
            'supplier_id' => 'required',
            'customer_price' => 'required|numeric',
            'business_price' => 'required|numeric',
            'quantity' => 'required|numeric',
            'thumbnail' => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
            'description' => 'required|string',
            'short_description' => 'nullable|max:500|string',
            'additional_information' => 'nullable|string',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
            'product_attribute.*.attribute_id' => 'nullable|exists:attributes,id',
            'product_attribute.*.value_id' => 'nullable|exists:attribute_values,id',
        ]);

        $product = Product::findOrFail($id);

        if (!$product) {
            return redirect()->back()->with('error', __('Product not found.'));
        }
        $thumbnail_path = $product->thumbnail;
        if ($request->hasFile('thumbnail')) {
            Helper::fileDelete(public_path($product->thumbnail));
            $thumbnail_path = Helper::fileUpload($request->file('thumbnail'), 'products/thumbnail', getFileName($request->file('thumbnail')));
        }
        $product->update([
            'title' => $request->title,
            'slug' => $request->slug,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'freight_charge_id' => $request->freight_charges,
            'supplier_id' => $request->supplier_id,
            'customer_price' => $request->customer_price,
            'business_price' => $request->business_price,
            'quantity' => $request->quantity,
            'thumbnail' => $thumbnail_path,
            'description' => $request->description,
            'short_description' => $request->short_description,
            'additional_information' => $request->additional_information,
        ]);
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $imagePath = Helper::fileUpload($image, 'products/images', getFileName($image));
                ProductImage::create(['product_id' => $product->id, 'image_url' => $imagePath]);
            }
        }

        // Update product attributes
        foreach ($request->product_attribute as $attributeData) {
            if (!empty($attributeData['attribute_id']) && !empty($attributeData['value_id'])) {
                foreach ($attributeData['value_id'] as $valueId) {
                    ProductAttributeValue::create([
                        'product_id' => $product->id,
                        'attribute_id' => $attributeData['attribute_id'],
                        'attribute_value_id' => $valueId,
                    ]);
                }
            }
        }
        return redirect()->route('products.index')->with('success', __('Product updated successfully.'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Product::findOrFail($id);
        $product_images = ProductImage::where('product_id', $id)->get();
        $product_attributes = ProductAttributeValue::where('product_id', $id)->get();
        // Delete product attributes
        foreach ($product_attributes as $attribute) {
            $attribute->delete();
        }
        // Delete product images
        foreach ($product_images as $image) {
            Helper::fileDelete(public_path($image->image_url));
            $image->delete();
        }
        // Delete gallery images
        foreach ($product_images as $image) {
            Helper::fileDelete(public_path($image->image_url));
            $image->delete();
        }
        if (!$data) {
            return response()->json([
                "success" => false,
                "message" => "Product not found."
            ]);
        }
        if (! empty($data->thumbnail)) {
            Helper::fileDelete(public_path($data->thumbnail));
        }
        $data->delete();
        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully.'
        ]);
    }

    public function getSubcategory($id)
    {
        $data = SubCategory::where('category_id', $id)->get();
        return response()->json($data);

    }

    public function Status($id)
    {
        // Find the blog by ID or return 404 if not found
        $data = Product::find($id);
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
            'message' => 'Product status changed successfully.'
        ]);
    }
    public function imageDelete(Request $request, $id)
    {
        $data = ProductImage::find($id);

        if (empty($data)) {
            return response()->json([
                "success" => false,
                "message" => "Item not found."
            ], 404);
        }

        // Delete the image file from storage
        if (file_exists(public_path($data->image_url))) {
            Helper::fileDelete(public_path($data->image_url));
        }

        // Delete the record from the database
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully.'
        ]);
    }

}
