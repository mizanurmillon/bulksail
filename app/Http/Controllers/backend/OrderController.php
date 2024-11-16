<?php

namespace App\Http\Controllers\backend;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Order::latest()->when($request->status,function ($query,$status){$query->where('status',$status);})->with('user')->with('payment')->withSum('orderItems','price')->withSum('orderItems','quantity');
            $status = $request->status;
            if(in_array($status,OrderStatus::keys())){
                $data->where('status',$status);
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('order_id', function ($data) {
                   return '#' . $data->order_number;
                })
                ->filter(function ($query) use ($request) {
                    // Handle searching on related model fields
                    if ($request->has('search') && !empty($request->search['value'])) {
                        $search = $request->search['value'];

                        $query->whereHas('user', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        })->orWhere('order_number', 'like', "%{$search}%");
                    }
                })
                ->addColumn('customer_name', function($row) {
                    return $row->user?->first_name.' '.$row->user?->last_name;
                })
                ->addColumn('created_at', function($row) {
                   return $row->created_at->format('d/m/Y');
                })
                ->addColumn('quantity', function($row) {
                   return $row->order_items_sum_quantity;
                })
                ->addColumn('payment_type', function($row) {
                    return ucfirst($row->payment?->payment_method);
                })
                ->addColumn('paymentStatus', function($row) {
                    $badgeClass = $row->payment?->status == 'paid' ? 'badge-success' : 'badge-danger';
                    $paymentStatus = $row->payment?->status == 'paid' ? 'paid' : 'unpaid';
                    return '<span class="badge ' . $badgeClass . '">' . $paymentStatus . '</span>';
                })
                ->editColumn('total_amount', function($row) {
                    return '$'.$row->total_amount;
                })
                ->addColumn('status', function ($row) {
                    $statusColors = OrderStatus::map();
                    $currentColor = $statusColors[$row->status] ?? 'gray-500';
                    $status = '<select onchange="changeStatus('.$row->id.',this)" id="order_status" class="bg-gray border border-' . $currentColor . '-500 text-' . $currentColor . '-500 text-sm form-select">';

                    foreach ($statusColors as $key => $color) {
                        $selected = ($key == $row->status) ? 'selected' : '';
                        $status .= '<option class="text-' . $color.'" ' . $selected . ' value="' . $key . '">' . ucfirst($key) . '</option>';
                    }
                    $status .= '</select>';
                    return $status;
                })

                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="#" type="button" class="btn btn-success text-white" title="Edit">
                                  <i class="bx bxs-show"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['thumbnail','order_id','paymentStatus','quantity','payment_type','created_at', 'status','total_amount','action'])
                ->make(true);
        }
        return view('backend.layouts.order.index');
    }
}
