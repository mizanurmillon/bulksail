<?php

namespace App\Http\Controllers\Frontend\Payment;

use App\Http\Controllers\Controller;
use App\Mail\PaymentHoldMail;
use App\Models\Locations;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\SpecialCart;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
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
            $total = floatval(str_replace(',', '', Cart::total()));
        }
        // dd($total);
        DB::beginTransaction();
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
        $this->processOrderItems($order, $request);
        $paymentStatus = $this->processPaymentTransaction($request, $total, $order);
        if ($paymentStatus['success']) {
            DB::commit();
            Cart::destroy();
            SpecialCart::where('special_order_id', $request->special_order)->delete();
            $systemSetting = SystemSetting::first();
            Mail::to($order->email)->send(new PaymentHoldMail($order, $systemSetting));
            return redirect()->route('home')->with('success', 'Payment authorized successfully! Admin will approve the order.');
        } else {
            DB::rollBack();
            return back()->with('error', 'Payment failed! ' . $paymentStatus['message']);
        }
    }

    private function processPaymentTransaction($request, $total, $order)
    {
        // dd($total);
        // dd($order);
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
        // dd($transactionRequestType);



        // Create transaction request
        $createTransactionRequest = new AnetAPI\CreateTransactionRequest();
        $createTransactionRequest->setMerchantAuthentication($merchantAuthentication);
        $createTransactionRequest->setRefId("ref" . time());
        $createTransactionRequest->setTransactionRequest($transactionRequestType);

        // dd($createTransactionRequest);

        // Execute the transaction
        $controller = new AnetController\CreateTransactionController($createTransactionRequest);
        $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);




        // dd($response);
        // Check if response is valid
        if ($response != null) {
            $tresponse = $response->getTransactionResponse();

            if ($tresponse != null) {
                if ($tresponse->getResponseCode() == "1") {
                    // Save the transaction ID
                    $order->transaction_id = $tresponse->getTransId();  // Save this for later capture
                    $order->save();

                    return ['success' => true, 'message' => 'Payment authorized successfully'];
                } else {
                    $errors = $tresponse->getErrors();
                    $errorMessage = $errors ? $errors[0]->getErrorText() : 'Unknown error occurred';
                    return ['success' => false, 'message' => $errorMessage];
                }
            } else {
                return ['success' => false, 'message' => 'Payment failed: No transaction response returned'];
            }
        } else {
            return ['success' => false, 'message' => 'Payment failed: No response from Authorize.Net'];
        }
    }
    private function processOrderItems($order, $request)
    {
        $carts = SpecialCart::where('special_order_id', $request->special_order)->with(['special_cart_items'])->get();

        if ($carts) {
            foreach ($carts as $cart) {
                foreach ($cart->special_cart_items as $item) {
                    $product = Product::find($item->product_id);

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
