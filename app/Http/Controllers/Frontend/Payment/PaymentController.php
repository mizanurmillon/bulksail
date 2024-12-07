<?php

namespace App\Http\Controllers\Frontend\Payment;

use App\Http\Controllers\Controller;
use App\Models\Locations;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\SpecialCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use net\authorize\api\constants\ANetEnvironment;
use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\controller as AnetController;
use Surfsidemedia\Shoppingcart\Facades\Cart;

class PaymentController extends Controller
{
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function checkout()
    {
        if (!Auth::check()) {
            session()->flash('error', 'Please login first');
            return redirect()->route('login');
        }
        $CartItems = Cart::content();
        foreach ($CartItems as $item) {
            $product = Product::find($item->id);

            if (!$product) {
                session()->flash('error', "Product with ID {$item->id} does not exist.");
                return redirect()->back();
            }

            if ($product->quantity < $item->qty) {
                session()->flash('error', "Only {$product->quantity} units of product with are available.");
                return redirect()->back();
            }
        }
        $location = Locations::all();
        return view('frontend.layouts.checkout.index', compact('CartItems', 'location'));
    }

    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function processPayment(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required',
            'address' => 'required|string|max:255',
            'location_id' => 'required|string|max:255',
            'postal_code' => 'required|string|max:255',
            'city_id' => 'required|string|max:255',
            'state_id' => 'required|string|max:255',
            'country_id' => 'required|string|max:255',
            'email' => 'required|email',
            'card_number' => 'required|numeric|digits:16',
            'expiration_date' => 'required|date_format:m/y|after_or_equal:today',
            'cvv' => 'required|numeric|digits:4'
        ]);
        $special_cart_total = 0;
        $special_cart_total = SpecialCart::where('special_order_id', $request->special_order)->with(['special_cart_items'])->sum('price');
        if ($special_cart_total) {
            $total = $special_cart_total;
        } else {
            $total = Cart::total();
        }
        // order table update
        $order = new Order;
        $order->user_id = Auth::user()->id;
        $order->order_number = generateOrderNumber();
        $order->name = $request->name;
        $order->email = $request->email;
        $order->phone = $request->phone;
        $order->address = $request->address;
        $order->city_id = $request->city_id;
        $order->location_id = $request->location_id;
        $order->state_id = $request->state_id;
        $order->postal_code = $request->postal_code;
        $order->country_id = $request->country_id;
        $order->total_amount = $total;
        $order->status = 'pending';
        $order->save();

        //order history
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'content' => 'Order Created'
        ]);

        // Process order items
        $this->processOrderItems($order, $request);

        // Process payment (authorize only)
        $paymentStatus = $this->processPaymentTransaction($request, $total);

        // Return response based on payment status
        if ($paymentStatus['success']) {
            // Payment is authorized, but not captured. Admin must approve the order.
            return back()->with('success', 'Payment authorized successfully! Admin will approve the order.');
        } else {
            return back()->with('error', 'Payment failed: ' . $paymentStatus['message']);
        }
    }

    private function processPaymentTransaction($request, $total)
    {
        // Merchant authentication setup
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName(env('AUTHORIZENET_API_LOGIN_ID'));
        $merchantAuthentication->setTransactionKey(env('AUTHORIZENET_TRANSACTION_KEY'));

        // Credit card details
        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber($request->input('card_number'));
        $creditCard->setExpirationDate($request->input('expiration_date'));
        $creditCard->setCardCode($request->input('cvv'));

        $payment = new AnetAPI\PaymentType();
        $payment->setCreditCard($creditCard);

        // Create transaction request
        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("authOnlyTransaction");  // Authorization only
        $transactionRequestType->setAmount($total);  // Amount to be authorized
        $transactionRequestType->setPayment($payment);

        // Create transaction request
        $createTransactionRequest = new AnetAPI\CreateTransactionRequest();
        $createTransactionRequest->setMerchantAuthentication($merchantAuthentication);
        $createTransactionRequest->setRefId("ref" . time());
        $createTransactionRequest->setTransactionRequest($transactionRequestType);

        // Execute the transaction
        $controller = new AnetController\CreateTransactionController($createTransactionRequest);
        $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);

        // Check if response is valid
        if ($response != null) {
            $tresponse = $response->getTransactionResponse();

            if ($tresponse != null) {
                // Check if the transaction was successful
                if ($tresponse->getResponseCode() == "1") {
                    return ['success' => true, 'message' => 'Payment authorized successfully'];
                } else {
                    // Handle case where there are errors in the transaction
                    $errors = $tresponse->getErrors();
                    $errorMessage = $errors ? $errors[0]->getErrorText() : 'Unknown error occurred';
                    return ['success' => false, 'message' => 'Payment failed: ' . $errorMessage];
                }
            } else {
                // Handle case when there is no transaction response
                return ['success' => false, 'message' => 'Payment failed: No transaction response returned'];
            }
        } else {
            // Handle case when the response from Authorize.Net is null (no response)
            return ['success' => false, 'message' => 'Payment failed: No response from Authorize.Net'];
        }
    }
    private function processOrderItems($order, $request)
    {
        // Assuming you have special carts and regular carts to process
        $carts = SpecialCart::where('special_order_id', $request->special_order)->with(['special_cart_items'])->get();

        if ($carts) {
            foreach ($carts as $cart) {
                foreach ($cart->special_cart_items as $item) {
                    $product = Product::find($item->product_id);
                    // Create order item for each special cart item
                    $orderItem = new OrderItem();
                    $orderItem->order_id = $order->id;
                    $orderItem->product_id = $product->id;
                    $orderItem->supplier_id = $product->supplier_id;
                    $orderItem->quantity = $cart->quantity;
                    $orderItem->price = $cart->price;
                    $orderItem->save();
                }
            }
        }

        // Process regular cart items
        $items = Cart::content();
        foreach ($items as $item) {
            $product = Product::find($item->id);
            // Create order item for each regular cart item
            $orderItem = new OrderItem();
            $orderItem->order_id = $order->id;
            $orderItem->product_id = $item->id;
            $orderItem->supplier_id = $product->supplier_id;
            $orderItem->quantity = $item->qty;
            $orderItem->price = $item->price;
            $orderItem->save();
        }
    }
}
