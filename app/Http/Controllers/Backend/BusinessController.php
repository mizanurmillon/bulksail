<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Mail\AccountApprove;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\DataTables;

class BusinessController extends Controller
{
    public function index(Request $request)
    {


        if ($request->ajax()) {
            $data = User::with('business_user')->where('role', 'business')->where('account_type', 'business')->get();
            return DataTables::of($data)
             ->addIndexColumn()
             ->addColumn('business_name', function ($data) {
                return $data->business_user ? $data->business_user->business_name : '';
             })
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
             ->addColumn('trade_license', function ($data) {
                 $url = asset($data->business_user->trade_license);
                 if(empty($data->business_user->trade_license)) {
                     $url = asset('backend/images/placeholder/image_placeholder.png');
                 }
                 return '<img class="rounded" style="width: 50px; height: 50px;" src="'.$url.'">';
             })
             ->addColumn('status', function ($data) {
                if ($data->status == "active") {
                    return '<span class="badge bg-label-success me-1">Approved</span>';
                }else{
                    return '<span class="badge bg-label-danger me-1">Pending</span>';
                }
             })
            ->addColumn('approve_status', function ($data) {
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
                    <a href="' . route('business.show', $data->id) . '" type="button" class="btn btn-primary text-white" title="view"><i class="bx bx-show"></i></a></div>';
             })
            ->rawColumns(['action','status','photo','business_name','approve_status','trade_license'])
            ->make(true);
        }
        return view('backend.layouts.business.index');
    }

    public function show($id)
    {
        $data = User::with('business_user')->find($id);
        return view('backend.layouts.business.show', compact('data'));
    }

    public function approve($id)
    {
        // Find the blog by ID or return 404 if not found
        $data = User::find($id);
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
            Mail::to($data->email)->send(new AccountApprove($data));
        }

        $data->save();
        return response()->json([
            'success' => true,
            'message' => 'Product status changed successfully.'
        ]);
    }
}
