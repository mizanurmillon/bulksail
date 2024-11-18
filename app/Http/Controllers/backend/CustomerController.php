<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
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
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example"><a href="#" type="button" class="btn text-white" style="background-color: #696cff;" title="Edit">
                    <i class="bx bxs-show"></i></a></div>';
                })
                ->rawColumns(['photo','order','payment','action','name','address','phone'])
                ->make(true);
        }
        return view('backend.layouts.customer.index');
    }
}
