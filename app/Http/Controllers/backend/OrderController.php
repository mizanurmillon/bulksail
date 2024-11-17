<?php

namespace App\Http\Controllers\backend;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Support\Facades\DB;


class OrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Order::latest()->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })->with('user')->with('payment')->withSum('orderItems', 'price')->withSum('orderItems', 'quantity');
            $status = $request->status;
            if (in_array($status, OrderStatus::keys())) {
                $data->where('status', $status);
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
                ->addColumn('customer_name', function ($row) {
                    return $row->user?->first_name . ' ' . $row->user?->last_name;
                })
                ->addColumn('created_at', function ($row) {
                    return $row->created_at->format('d/m/Y');
                })
                ->addColumn('quantity', function ($row) {
                    return $row->order_items_sum_quantity;
                })
                ->addColumn('payment_type', function ($row) {
                    return ucfirst($row->payment?->payment_method);
                })
                ->addColumn('paymentStatus', function ($row) {
                    $badgeClass = $row->payment?->status == 'paid' ? 'badge-success' : 'badge-danger';
                    $paymentStatus = $row->payment?->status == 'paid' ? 'paid' : 'unpaid';
                    return '<span class="badge ' . $badgeClass . '">' . $paymentStatus . '</span>';
                })
                ->addColumn('status', function ($row) {
                    // Map of status to colors
                    $statusColors = OrderStatus::map();


                    $currentColor = $statusColors[$row->status] ?? 'gray';


                    $status = '<select onchange="changeStatus(' . $row->id . ',this)" id="order_status" class="bg-' . $currentColor . '-500 border border-' . $currentColor . '-500 text-' . $currentColor . '-500 text-sm form-select">';


                    foreach ($statusColors as $key => $color) {

                        $selected = ($key == $row->status) ? 'selected' : '';
                        $status .= '<option class="p-1" ' . $selected . ' value="' . $key . '" style="color: #' . hexColorForStatus($color) . ';">' . ucfirst($key) . '</option>';
                    }

                    $status .= '</select>';

                    return $status;
                })





                ->addColumn('action', function ($data) {
                    $edit =  '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="#" type="button" class="btn btn-success text-white" title="Edit">
                                  <i class="bx bxs-show"></i>
                                </a>
                            </div>';


                    $select = '<input type="checkbox" class="order-checkbox ms-3" value="' . $data->id . '">';

                    return $edit . ' ' . $select;
                })








                ->rawColumns(['thumbnail', 'order_id', 'paymentStatus', 'quantity', 'payment_type', 'created_at', 'status', 'action'])


                ->make(true);
        }
        return view('backend.layouts.order.index');
    }







    public function generatePO(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
        ]);

        // Fetch and group items by supplier
        $order_items = OrderItem::select([
            'supplier_id',
            'product_id',
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('SUM(price * quantity) as total_price')
        ])
            ->with(['product', 'supplier'])
            ->whereIn('order_id', $request->order_ids)
            ->groupBy('supplier_id', 'product_id')
            ->get();


        $grouped_by_supplier = $order_items->groupBy('supplier_id');

        $pdf = PDF::loadView('backend.layouts.order.generate_po', compact('grouped_by_supplier'));
        return $pdf->download('purchase_order_' . now()->format('Ymd_His') . '.pdf');
    }
}
