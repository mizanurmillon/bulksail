<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SpecialCart;
use App\Models\SpecialCartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminCartController extends Controller
{
    public function addCart(Request $request)
    {
        // dd(json_encode($request->value));
        $request->validate([
            'customer_price' => 'required|numeric',
            'quantity' => 'required|integer|min:1',
            'value' => 'nullable|array',
            'special_order_id' => 'required|exists:special_orders,id',
            'product_id' => 'required|exists:products,id',
        ]);
        try {
            $cart = SpecialCart::create([
                'special_order_id' => $request->special_order_id,
                'quantity' => $request->quantity,
                'price' => $request->customer_price,
            ]);
            // dd($cart);

            $item= SpecialCartItem::create([
                'special_cart_id' => $cart->id,
                'product_id' => $request->product_id,
                'value' => json_encode($request->value),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully'
            ]);

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json(['error' => 'Failed to add product to cart'], 500);
        }
    }

    public function remove(Request $request)
    {
        $cart_id = $request->input('cart_id');

        SpecialCart::where('id', $cart_id)->delete();
        // SpecialCartItem::where('id', $cart_id)->delete();

        flash()->success('Product removed successfully');
        return redirect()->back();
    }
}
