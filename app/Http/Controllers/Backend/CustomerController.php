<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::where('role', 'user')->latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('name', function ($data) {
                    return $data->first_name . ' ' . $data->last_name;
                })
                ->addColumn('photo', function ($data) {
                    $url = asset($data->avatar);
                    if(empty($data->avatar)) {
                        $url = asset('backend/images/user.png');
                    }
                    return '<img class="rounded" style="width: 50px; height: 50px;" src="'.$url.'">';

                })
                ->addColumn('order', function ($data) {
                    return $data->orders->count();
                })
                ->addColumn('payment', function ($data) {
                    return $data->payments->sum('amount');
                })
                ->editColumn('address', function ($data) {
                    if($data->address) {
                        return $data->address;
                    } else {
                        return 'N/A';
                    }
                })
                ->editColumn('phone', function ($data) {
                    if($data->phone) {
                        return $data->phone;
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example"><a href="' . route('customer.show', $data->id) . '" type="button" class="btn text-white" style="background-color: #696cff;" title="Edit">
                    <i class="bx bxs-show"></i></a></div>';
                })
                ->rawColumns(['photo','order','payment','action','name','address','phone'])
                ->make(true);
        }
        return view('backend.layouts.customer.index');
    }

    public function show(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = Order::where('user_id', $id)->withSum('orderItems','price')->withSum('orderItems','quantity');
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
                         });
                     }
                 })
                ->addColumn('customer_name', function($data) {
                    return $data->user?->first_name . ' ' . $data->user?->last_name;
                })
                ->addColumn('created_at', function($data) {
                   return $data->created_at->format('d/m/Y');
                })
                ->addColumn('quantity', function($data) {
                   return $data->order_items_sum_quantity;
                })
                ->addColumn('payment_type', function($data) {
                    return ucfirst($data->payment?->payment_method);
                })
                ->addColumn('total_amount', function($data) {
                   return '$'.$data->total_amount;
                })
                ->addColumn('paymentStatus', function($data) {
                    $badgeClass = $data->payment?->status == 'paid' ? 'badge-success bg-success' : 'badge-danger bg-danger';
                    $paymentStatus = $data->payment?->status == 'paid' ? 'paid' : 'unpaid';
                    return '<span class="py-1 px-2 rounded text-white ' . $badgeClass . '">' . $paymentStatus . '</span>';
                })
                ->addColumn('status', function ($data) {
                    $status = '<span class="badge badge-danger bg-danger">Unknown</span>';
                   if($data->status == 'pending'){
                        $status = '<span class="badge badge-warning bg-warning">Pending</span>';
                    }
                    elseif($data->status == 'confirmed'){
                            $status = '<span class="badge badge-info bg-info">Confirmed</span>';
                    }
                    elseif($data->status == 'processing'){
                        $status = '<span class="badge badge-primary bg-primary">Processing</span>';
                   }elseif($data->status == 'delivered'){
                        $status = '<span class="badge badge-success bg-success">Delivered</span>';
                   }elseif($data->status == 'shipped'){
                        $status = '<span class="badge badge-info bg-info">Shipped</span>';
                   }elseif($data->status == 'canceled'){
                        $status = '<span class="badge badge-danger bg-danger">Canceled</span>';
                   }
                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example"><a href="' . route('orders.show', $data->id) . '" type="button" class="btn text-white" style="background-color: #696cff;" title="view">
                    <i class="bx bxs-show"></i></a></div>';
                })
                ->rawColumns(['status','action','customer_name','payment_type','created_at','paymentStatus','quantity','order_id','total_amount'])
                ->make(true);
        }
        $customer = User::find($id);
        return view('backend.layouts.customer.show', compact('customer'));
    }
}
