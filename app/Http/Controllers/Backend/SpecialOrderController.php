<?php

namespace App\Http\Controllers\Backend;

use App\Enums\SpecialOrderStatus;
use App\Http\Controllers\Controller;
use App\Mail\SpecialOrderMail;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\FreightCharge;
use App\Models\Product;
use App\Models\SpecialCart;
use App\Models\SpecialOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\DataTables;

class SpecialOrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data =SpecialOrder::latest();
            return DataTables::of($data)
             ->addIndexColumn()
             ->addColumn('customer_name', function ($data) {
                return $data->first_name . ' ' . $data->last_name;
             })
             ->addColumn('category_name', function ($data) {
                return $data->category->name;
             })
             ->addColumn('location', function ($data) {
                return $data->location->location_name;
             })
             ->addColumn('photo', function ($data) {
                $url = asset($data->image_url);
                    if(empty($data->image_url)) {
                        $url = asset('backend/images/placeholder/image_placeholder.png');
                    }
                return '<img class="rounded" style="width: 50px; height: 50px;" src="'.$url.'">';
             })
             ->addColumn('status', function ($data) {
                if ($data->status == "approved") {
                    return '<span class="badge bg-label-success me-1">Approved</span>';
                }elseif($data->status == "pending"){
                    return '<span class="badge bg-label-warning me-1">Pending</span>';
                }elseif($data->status == "cancelled"){
                    return '<span class="badge bg-label-danger me-1">Canceled</span>';
                }
             })
            ->addColumn('approve_status', function ($data) {
               // Map of status to colors
               $statusColors = SpecialOrderStatus::map();
               $currentColor = $statusColors[$data->status] ?? 'gray';
               $status = '<select onchange="changeStatus(' . $data->id . ',this)" id="special_order_status" class="bg-' . $currentColor . '-500 border border-' . $currentColor . '-500 text-' . $currentColor . '-500 text-sm form-select">';
               foreach ($statusColors as $key => $color) {
                   $selected = ($key == $data->status) ? 'selected' : '';
                   $status .= '<option class="p-1" ' . $selected . ' value="' . $key . '" style="color: #' . hexColorForStatus($color) . ';">' . ucfirst($key) . '</option>';
               }
               $status .= '</select>';
               return $status;
            })
             ->addColumn('action', function ($data) {

                $details = '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <a href="'.route('special_orders.details', $data->id).'" type="button" class="btn mx-3 btn-success text-white" title="view">Details</a></div>';
                $show_btn = '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <a href="'.route('special_orders.show', $data->id).'" type="button" class="btn btn-primary text-white" title="view"><i class="bx bx-show"></i></a></div>';



                    return  $details . $show_btn;
             })
            ->rawColumns(['action','status','photo','customer_name','approve_status','category_name','location'])
            ->make(true);
        }
        return view('backend.layouts.order.special_order');
    }

    public function show($id){
        $products = Product::where('type', 'special')->with('productAttributeValues.attribute', 'productAttributeValues.attributeValue')->get();

        foreach ($products as $product) {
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
        }


        $specialOrder = SpecialOrder::with('category','location')->find($id);


        // dd($groupedAttributes);
        $carts = SpecialCart::where('special_order_id', $specialOrder->id)->with(['special_orders', 'special_cart_items.product'])->get();


        return view('backend.layouts.order.special_order_show', compact('specialOrder','products', 'groupedAttributes','carts'));
    }

    public function changeStatus($id, Request $request)
    {

        try {
            $specialOrder = SpecialOrder::findOrFail($id);
            if (empty($specialOrder)) return response()->json(['message'=>'Order not found'],404);
            $specialOrder->status = $request->status;
            $specialOrder->save();
            return response()->json([
                'status' => $specialOrder->status,
                'message'=>'Status updated successfully.'
            ]);
        }catch (\Exception $exception){
            return response()->json([
                'message'=>$exception->getMessage()
            ],500);
        }
    }

    public function sendMail($id){
        $specialOrder = SpecialOrder::with('category','location')->find($id);
        $carts = SpecialCart::where('special_order_id', $specialOrder->id)->with(['special_orders', 'special_cart_items.product'])->get();
        Mail::to($specialOrder->email)->send(new SpecialOrderMail($specialOrder,$carts));
        SpecialOrder::where('id', $id)->update(['status' => 'approved']);
        flash()->success('Mail sent successfully.');
        return redirect()->route('special_orders.index');
    }

<<<<<<< HEAD
    //special product
    public function create(){
        $categories = Category::all();
        $attributes = Attribute::all();
        $freight_charges = FreightCharge::all();
        $suppliers = Supplier::all();
        return view('backend.layouts.order.special_product', compact('categories', 'attributes', 'freight_charges', 'suppliers'));
=======











    public function details($id){

        $specialOrder = SpecialOrder::with('category','location')->find($id);
        $fileType = null;
        if ($specialOrder->image_url) {
            $filePath = storage_path('app/public/' . $specialOrder->image_url);
            $fileType = mime_content_type($filePath); // Get the MIME type
        }
        return view('backend.layouts.order.special_order_details', compact('specialOrder','fileType'));
>>>>>>> 32d8d6c (special order updated)
    }
}
