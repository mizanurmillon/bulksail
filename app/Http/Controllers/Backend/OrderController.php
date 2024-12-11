<?php

namespace App\Http\Controllers\Backend;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Mail\OrderCancelMail;
use App\Mail\OrderConfirmMail;
use App\Mail\QuantityUpdateMail;
use App\Models\Order;

use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\Supplier;

use App\Models\SystemSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\RedirectResponse;
use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\controller as AnetController;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Order::latest()->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })->with('user')->with('payments')->withSum('orderItems', 'price')->withSum('orderItems', 'quantity');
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
                    return ucfirst($row->payments?->payment_method);
                })
                ->addColumn('paymentStatus', function ($row) {
                    $badgeClass = $row->payments?->status == 'paid' ? 'badge-success' : 'badge-danger';
                    $paymentStatus = $row->payments?->status == 'paid' ? 'paid' : 'unpaid';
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
                                <a href="' . route('orders.show', $data->id) . '" type="button" class="btn text-white" title="view" style="background-color: #696cff;">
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

    public function changeStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', OrderStatus::keys()),
        ]);
        try {
            $statusDescription = match ($request->status) {
                OrderStatus::PENDING => 'Order has been created and is pending.',
                OrderStatus::CONFIRMED => 'Order has been confirmed.',
                OrderStatus::PROCESSING => 'Order is being processed.',
                OrderStatus::SHIPPED => 'Order has been shipped.',
                OrderStatus::DELIVERED => 'Order has been delivered',
                OrderStatus::CANCELED => 'Order has been canceled.',
                default => 'Status updated.',
            };
            $order = Order::with('user', 'orderItems')->findOrFail($id);
            if (empty($order)) return response()->json(['message' => 'Order not found'], 404);
            $order->status = $request->status;
            if ($request->status == OrderStatus::DELIVERED) {
                foreach ($order->orderItems as $orderItem) {
                    $orderItem->product->quantity = $orderItem->product->quantity - $orderItem->quantity;
                    Product::find($orderItem->product_id)->update([
                        'quantity' => $orderItem->product->quantity,
                    ]);
                }
            }
            if ($request->status == OrderStatus::CONFIRMED) {
                $systemSetting = SystemSetting::first();
                $order = Order::with('orderItems')->findOrFail($id);

                if (!$order->transaction_id) {
                    return back()->with('error', 'No transaction ID found for this order.');
                }

                // Merchant authentication setup
                $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
                $merchantAuthentication->setName(env('AUTHORIZENET_API_LOGIN_ID'));
                $merchantAuthentication->setTransactionKey(env('AUTHORIZENET_TRANSACTION_KEY'));

                // Create capture request
                $transactionRequestType = new AnetAPI\TransactionRequestType();
                $transactionRequestType->setTransactionType("priorAuthCaptureTransaction");
                $transactionRequestType->setAmount($order->total_amount);
                $transactionRequestType->setRefTransId($order->transaction_id);

                // Create the transaction request
                $createTransactionRequest = new AnetAPI\CreateTransactionRequest();
                $createTransactionRequest->setMerchantAuthentication($merchantAuthentication);
                $createTransactionRequest->setRefId("ref" . time());
                $createTransactionRequest->setTransactionRequest($transactionRequestType);

                // Execute the transaction
                $controller = new AnetController\CreateTransactionController($createTransactionRequest);
                $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);

                // Check if the response is valid
                if ($response != null) {
                    $tresponse = $response->getTransactionResponse();

                    if ($tresponse != null) {
                        if ($tresponse->getResponseCode() == "1") {
                            // Update order status to 'completed'
                            $order->status = OrderStatus::CONFIRMED;
                            $order->save();
                            Mail::to($order->email)->send(new OrderConfirmMail($order, $systemSetting));
                            OrderStatusHistory::create([
                                'order_id' => $order->id,
                                'content' => 'Order has been confirmed.'
                            ]);
                            return response()->json([
                                'success' => true,
                                'order_status' => $order->status,
                                'message' => 'Order confirmed successfully.'
                            ]);

                        } else {
                            $errors = $tresponse->getErrors();
                            $errorMessage = $errors ? $errors[0]->getErrorText() : 'Unknown error occurred';
                            // return back()->with('error', 'Capture failed! ' . $errorMessage);
                            return response()->json([
                                'success' => false,
                                'error' => 'Capture failed!: ' . $errorMessage
                            ]);
                        }
                    } else {
                        return response()->json([
                            'success' => false,
                            'message' => 'Invalid response from Authorize.Net'
                        ]);
                    }
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid response from Authorize.Net'
                    ]);
                }
            }
            if ($request->status == OrderStatus::CANCELED) {
                $order = Order::findOrFail($id);
                if (!$order->transaction_id) {
                    return back()->with('error', 'No transaction ID found for this order.');
                }
                // Merchant authentication setup
                $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
                $merchantAuthentication->setName(env('AUTHORIZENET_API_LOGIN_ID'));
                $merchantAuthentication->setTransactionKey(env('AUTHORIZENET_TRANSACTION_KEY'));

                // Create void request
                $transactionRequestType = new AnetAPI\TransactionRequestType();
                $transactionRequestType->setTransactionType("voidTransaction");
                $transactionRequestType->setRefTransId($order->transaction_id);

                // Create the transaction request
                $createTransactionRequest = new AnetAPI\CreateTransactionRequest();
                $createTransactionRequest->setMerchantAuthentication($merchantAuthentication);
                $createTransactionRequest->setRefId("ref" . time());
                $createTransactionRequest->setTransactionRequest($transactionRequestType);

                // Execute the transaction
                $controller = new AnetController\CreateTransactionController($createTransactionRequest);
                $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);

                // Check if the response is valid
                if ($response != null) {
                    $tresponse = $response->getTransactionResponse();

                    if ($tresponse != null) {
                        if ($tresponse->getResponseCode() == "1") {
                            // Update order status to 'cancelled'
                            $order->status = OrderStatus::CANCELED;
                            $order->save();

                            // Log order history
                            OrderStatusHistory::create([
                                'order_id' => $order->id,
                                'content' => 'Order has been cancelled. Authorization voided successfully.',
                            ]);

                            Mail::to($order->email)->send(new OrderCancelMail($order));
                            foreach ($order->orderItems as $orderItem) {
                                $orderItem->product->quantity = $orderItem->product->quantity + $orderItem->quantity;
                                Product::find($orderItem->product_id)->update([
                                    'quantity' => $orderItem->product->quantity,
                                ]);
                            }

                            return response()->json([
                                'success' => true,
                                'order_status' => $order->status,
                                'message' => 'Order cancelled and payment voided successfully.'
                            ]);
                            // return back()->with('success', 'Order cancelled and payment voided successfully.');
                        } else {
                            $errors = $tresponse->getErrors();
                            $errorMessage = $errors ? $errors[0]->getErrorText() : 'Unknown error occurred';
                            return response()->json([
                                'success' => false,
                                'error' => 'Void failed: ' . $errorMessage
                            ]);
                        }
                    } else {
                        return response()->json([
                            'success' => false,
                            'error' => 'Void failed: No transaction response received'
                        ]);
                    }
                } else {
                    return response()->json([
                        'success' => false,
                        'error' => 'Void failed: No response from Authorize.Net'
                    ]);
                }
            }
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'content' => $statusDescription
            ]);
            return response()->json([
                'status' => $order->status,
                'message' => 'Status updated successfully.'
            ]);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => $exception->getMessage()
            ], 500);
        }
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

    public function show($id)
    {
        $order = Order::with('user')->with(['payments', 'orderItems', 'orderStatusHistories', 'notes', 'location', 'country_name', 'state_name', 'city_name'])->findOrFail($id);
        // dd($order->country_name);
        if (empty($order)) {
            abort(404);
        }
        return view('backend.layouts.order.show', compact('order'));
    }

    public function note(Request $request, $id)
    {
        $request->validate([
            'note' => 'required|string|max:500',
        ]);

        $order = Order::findOrFail($id);
        $order->notes()->create([
            'description' => $request->note,
        ]);
        flash()->success("Note added successfully");
        return redirect()->back();
    }


    public function updateQuantity(Request $request, $id)
    {
        // dd($request->all());
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            $item = OrderItem::with('order', 'product')->findOrFail($id);
            $item->quantity = $validated['quantity'];
            $item->save();

            $totalPrice = $item->price * $validated['quantity'];

            // update order table total price

            $order = $item->order;
            $order->total_amount = $totalPrice;
            $order->save();

            // Recalculate total price
            $totalQuantity = $order->orderItems->sum('quantity');
            return response()->json([
                'success' => true,
                'message' => 'Quantity updated successfully!',
                'totalPrice' => $totalPrice,
                'totalQuantity' => $totalQuantity
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function sendEmail($id)
    {
        $order = Order::with('orderItems')->findOrFail($id);
        $systemSetting = SystemSetting::first();
        Mail::to($order->email)->send(new QuantityUpdateMail($order, $systemSetting));
        flash()->success('Email sent successfully! and sent updated quantity mail message to customer.');
        return redirect()->back();
    }

    public function cancelOrder($id)
    {
        $order = Order::findOrFail($id);
        if (!$order->transaction_id) {
            return back()->with('error', 'No transaction ID found for this order.');
        }
        // Merchant authentication setup
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName(env('AUTHORIZENET_API_LOGIN_ID'));
        $merchantAuthentication->setTransactionKey(env('AUTHORIZENET_TRANSACTION_KEY'));

        // Create void request
        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("voidTransaction");
        $transactionRequestType->setRefTransId($order->transaction_id);

        // Create the transaction request
        $createTransactionRequest = new AnetAPI\CreateTransactionRequest();
        $createTransactionRequest->setMerchantAuthentication($merchantAuthentication);
        $createTransactionRequest->setRefId("ref" . time());
        $createTransactionRequest->setTransactionRequest($transactionRequestType);

        // Execute the transaction
        $controller = new AnetController\CreateTransactionController($createTransactionRequest);
        $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);

        // Check if the response is valid
        if ($response != null) {
            $tresponse = $response->getTransactionResponse();

            if ($tresponse != null) {
                if ($tresponse->getResponseCode() == "1") {
                    // Update order status to 'cancelled'
                    $order->status = OrderStatus::CANCELED;
                    $order->save();

                    // Log order history
                    OrderStatusHistory::create([
                        'order_id' => $order->id,
                        'content' => 'Order has been cancelled. Authorization voided successfully.',
                    ]);

                    Mail::to($order->email)->send(new OrderCancelMail($order));
                    foreach ($order->orderItems as $orderItem) {
                        $orderItem->product->quantity = $orderItem->product->quantity + $orderItem->quantity;
                        Product::find($orderItem->product_id)->update([
                            'quantity' => $orderItem->product->quantity,
                        ]);
                    }

                    return response()->json([
                        'success' => true,
                        'order_status' => $order->status,
                        'message' => 'Order cancelled and payment voided successfully.'
                    ]);
                    // return back()->with('success', 'Order cancelled and payment voided successfully.');
                } else {
                    $errors = $tresponse->getErrors();
                    $errorMessage = $errors ? $errors[0]->getErrorText() : 'Unknown error occurred';
                    return back()->with('error', 'Void failed! ' . $errorMessage);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'error' => 'Void failed: No transaction response received'
                ]);
            }
        } else {
            return response()->json([
                'success' => false,
                'error' => 'Void failed: No response from Authorize.Net'
            ]);
        }
    }

    public function confirmOrder($id)
    {
        $systemSetting = SystemSetting::first();
        $order = Order::with('orderItems')->findOrFail($id);

        if (!$order->transaction_id) {
            return back()->with('error', 'No transaction ID found for this order.');
        }

        // Merchant authentication setup
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName(env('AUTHORIZENET_API_LOGIN_ID'));
        $merchantAuthentication->setTransactionKey(env('AUTHORIZENET_TRANSACTION_KEY'));

        // Create capture request
        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("priorAuthCaptureTransaction");
        $transactionRequestType->setAmount($order->total_amount);
        $transactionRequestType->setRefTransId($order->transaction_id);

        // Create the transaction request
        $createTransactionRequest = new AnetAPI\CreateTransactionRequest();
        $createTransactionRequest->setMerchantAuthentication($merchantAuthentication);
        $createTransactionRequest->setRefId("ref" . time());
        $createTransactionRequest->setTransactionRequest($transactionRequestType);

        // Execute the transaction
        $controller = new AnetController\CreateTransactionController($createTransactionRequest);
        $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);

        // Check if the response is valid
        if ($response != null) {
            $tresponse = $response->getTransactionResponse();

            if ($tresponse != null) {
                if ($tresponse->getResponseCode() == "1") {
                    // Update order status to 'completed'
                    $order->status = OrderStatus::CONFIRMED;
                    $order->save();
                    Mail::to($order->email)->send(new OrderConfirmMail($order, $systemSetting));
                    OrderStatusHistory::create([
                        'order_id' => $order->id,
                        'content' => 'Order has been confirmed.'
                    ]);
                    flash()->success('Payment captured successfully');
                    return redirect()->back();
                } else {
                    $errors = $tresponse->getErrors();
                    $errorMessage = $errors ? $errors[0]->getErrorText() : 'Unknown error occurred';
                    return back()->with('error', 'Capture failed! ' . $errorMessage);
                }
            } else {
                return back()->with('error', 'Payment failed: No transaction response returned');
            }
        } else {
            return back()->with('error', 'Payment failed: No response from Authorize.Net');
        }
    }






    public function confirmUserOrder($id)
    {
        $systemSetting = SystemSetting::first();
        $order = Order::with('orderItems')->findOrFail($id);

        if (!$order->transaction_id) {
            return back()->with('error', 'No transaction ID found for this order.');
        }

        // Merchant authentication setup
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName(env('AUTHORIZENET_API_LOGIN_ID'));
        $merchantAuthentication->setTransactionKey(env('AUTHORIZENET_TRANSACTION_KEY'));

        // Create capture request
        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("priorAuthCaptureTransaction");
        $transactionRequestType->setAmount($order->total_amount);
        $transactionRequestType->setRefTransId($order->transaction_id);

        // Create the transaction request
        $createTransactionRequest = new AnetAPI\CreateTransactionRequest();
        $createTransactionRequest->setMerchantAuthentication($merchantAuthentication);
        $createTransactionRequest->setRefId("ref" . time());
        $createTransactionRequest->setTransactionRequest($transactionRequestType);

        // Execute the transaction
        $controller = new AnetController\CreateTransactionController($createTransactionRequest);
        $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);

        // Check if the response is valid
        if ($response != null) {
            $tresponse = $response->getTransactionResponse();

            if ($tresponse != null) {
                if ($tresponse->getResponseCode() == "1") {
                    // Update order status to 'completed'
                    $order->status = OrderStatus::CONFIRMED;
                    $order->save();
                    Mail::to($order->email)->send(new OrderConfirmMail($order, $systemSetting));
                    OrderStatusHistory::create([
                        'order_id' => $order->id,
                        'content' => 'Order has been confirmed.'
                    ]);
                    flash()->success('Payment captured successfully');
                    return redirect()->back();
                } else {
                    $errors = $tresponse->getErrors();
                    $errorMessage = $errors ? $errors[0]->getErrorText() : 'Unknown error occurred';
                    return back()->with('error', 'Capture failed! ' . $errorMessage);
                }
            } else {
                return back()->with('error', 'Payment failed: No transaction response returned');
            }
        } else {
            return back()->with('error', 'Payment failed: No response from Authorize.Net');
        }
    }

    public function cancelUserOrder($id)
    {

        $order = Order::findOrFail($id);
        if (!$order->transaction_id) {
            return back()->with('error', 'No transaction ID found for this order.');
        }
        // Merchant authentication setup
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName(env('AUTHORIZENET_API_LOGIN_ID'));
        $merchantAuthentication->setTransactionKey(env('AUTHORIZENET_TRANSACTION_KEY'));

        // Create void request
        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("voidTransaction");
        $transactionRequestType->setRefTransId($order->transaction_id);

        // Create the transaction request
        $createTransactionRequest = new AnetAPI\CreateTransactionRequest();
        $createTransactionRequest->setMerchantAuthentication($merchantAuthentication);
        $createTransactionRequest->setRefId("ref" . time());
        $createTransactionRequest->setTransactionRequest($transactionRequestType);

        // Execute the transaction
        $controller = new AnetController\CreateTransactionController($createTransactionRequest);
        $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);

        // Check if the response is valid
        if ($response != null) {
            $tresponse = $response->getTransactionResponse();

            if ($tresponse != null) {
                if ($tresponse->getResponseCode() == "1") {
                    // Update order status to 'cancelled'
                    $order->status = OrderStatus::CANCELED;
                    $order->save();

                    // Log order history
                    OrderStatusHistory::create([
                        'order_id' => $order->id,
                        'content' => 'Order has been cancelled. Authorization voided successfully.',
                    ]);

                    Mail::to($order->email)->send(new OrderCancelMail($order));
                    foreach ($order->orderItems as $orderItem) {
                        $orderItem->product->quantity = $orderItem->product->quantity + $orderItem->quantity;
                        Product::find($orderItem->product_id)->update([
                            'quantity' => $orderItem->product->quantity,
                        ]);
                    }
                    flash()->success('Order cancelled and payment voided successfully.');
                    return to_route('home');
                    // return back()->with('success', 'Order cancelled and payment voided successfully.');
                } else {
                    $errors = $tresponse->getErrors();
                    $errorMessage = $errors ? $errors[0]->getErrorText() : 'Unknown error occurred';
                    return back()->with('error', 'Void failed! ' . $errorMessage);
                }
            } else {
                return back()->with('error', 'Void failed: No transaction response returned');
            }
        } else {
            return back()->with('error', 'Void failed: No response from Authorize.Net');
        }
    }
}
