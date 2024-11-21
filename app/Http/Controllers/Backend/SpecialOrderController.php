<?php

namespace App\Http\Controllers\Backend;

use App\Enums\SpecialOrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SpecialOrder;
use Illuminate\Http\Request;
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
                return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <a href="'.route('special_orders.show', $data->id).'" type="button" class="btn btn-primary text-white" title="view"><i class="bx bx-show"></i></a></div>';
             })
            ->rawColumns(['action','status','photo','customer_name','approve_status','category_name','location'])
            ->make(true);
        }
        return view('backend.layouts.order.special_order');
    }

    public function show($id){
        $products = Product::with('productAttributeValues.attribute', 'productAttributeValues.attributeValue')->get();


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

        // dd($groupedAttributes);
        $cart = session()->get('cart', []);

        $specialOrder = SpecialOrder::with('category','location')->find($id);
        return view('backend.layouts.order.special_order_show', compact('specialOrder','products', 'groupedAttributes','cart'));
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
}
