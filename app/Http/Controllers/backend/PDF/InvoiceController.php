<?php

namespace App\Http\Controllers\Backend\PDF;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function invoice($id)
    {
        $systemSetting = SystemSetting::first();
        // dd($systemSetting);
        $order = Order::with(['user','payments','orderItems'])->findOrFail($id);
        if (empty($order)){
            abort(404);
        };
        $data =[
            'title' => "Order Invoice Details",
            'order' => $order,
            'systemSetting' => $systemSetting
        ];
        $pdf = PDF::loadView('backend.layouts.pdf.order-invoice', $data);
        return $pdf->download('order-invoice.pdf');
    }
}
