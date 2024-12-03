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
        //    return view('test',compact('CartItems'));
    }

    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function processPayment(Request $request): RedirectResponse
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required'],
            'address' => 'required|string|max:255',
            'location_id' => 'required|string|max:255',
            'postal_code' => 'required|string|max:255',
            'city_id' => 'required|string|max:255',
            'state_id' => 'required|string|max:255',
            'country_id' => 'required|string|max:255',
            'email' => 'required|email',
        ]);
        $items = Cart::content();
        // dd($items);

        $special_cart_total = 0;
        $special_cart_total = SpecialCart::where('special_order_id', $request->special_order)->with(['special_cart_items'])->sum('price');
        // dd($special_carts);

        if ($special_cart_total) {
            $total = $special_cart_total;
        } else {
            $total = (float) Cart::total();
        }

        // dd($total);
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

        $carts = SpecialCart::where('special_order_id', $request->special_order)->with(['special_cart_items'])->get();
        // dd($carts);

        if ($carts) {
            foreach ($carts as $cart) {
                foreach ($cart->special_cart_items as $item) {
                    $product = Product::find($item->product_id);
                    // dd($product);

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

        foreach ($items as $item) {
                $product = Product::find($item->id);
                // dd($product);

                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $item->id;
                $orderItem->supplier_id = $product->supplier_id;
                $orderItem->quantity = $item->qty;
                $orderItem->price = $item->price;
                $orderItem->save();
            }







        // order item table update

        // payment update
        $cardNumber = $request->input('card_number');
        $expirationDate = $request->input('expiration_date');
        $cvv = $request->input('cvv');

        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName(env('AUTHORIZENET_API_LOGIN_ID'));
        $merchantAuthentication->setTransactionKey(env('AUTHORIZENET_TRANSACTION_KEY'));

        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber($cardNumber);
        $creditCard->setExpirationDate($expirationDate);
        $creditCard->setCardCode($cvv);

        $payment = new AnetAPI\PaymentType();
        $payment->setCreditCard($creditCard);

        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("authCaptureTransaction");
        $transactionRequestType->setAmount($total);


        $transactionRequestType->setPayment($payment);

        $request = new AnetAPI\CreateTransactionRequest();
        $request->setMerchantAuthentication($merchantAuthentication);
        $request->setRefId("ref" . time());
        $request->setTransactionRequest($transactionRequestType);

        $controller = new AnetController\CreateTransactionController($request);
        $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);

        if ($response != null) {
            // changes
            $tresponse = $response->getTransactionResponse();

            if ($tresponse != null & $tresponse->getResponseCode() == "1") {
                return back()->with('success', 'Payment  successful!');
            } else {
                return back()->with('error', "Payment failed: ");
            }
        } else {
            return back()->with('error', "Payment failed: " . $response->getMessages()->getMessage()[0]->getText());
        }
    }
}
