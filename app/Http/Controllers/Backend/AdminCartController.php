<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminCartController extends Controller
{
    public function addCart(Request $request)
    {
        // Validate request
        $request->validate([
            'product_id' => 'required',
            'title' => 'required',
            'customer_price' => 'required|numeric',
            'quantity' => 'required|integer|min:1',
            'value' => 'nullable|string',
        ]);

        // Get cart from session (or create an empty one)
        $cart = session()->get('cart', []);

        // Check if product already exists in cart
        $productId = $request->product_id;
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $request->quantity; // Update quantity
        } else {
            // Add new product to cart
            $cart[$productId] = [
                'title' => $request->title,
                'customer_price' => $request->customer_price,
                'quantity' => $request->quantity,
                'thumbnail' => $request->thumbnail,
                'value' => $request->value, // Optional attribute value
            ];
        }

        // Save cart to session
        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart!',
             'cart' => $cart
            ]);
    }

    public function remove(Request $request)
    {
        $productId = $request->input('product_id');

        // Retrieve the cart from session
        $cart = session()->get('cart', []);

        // Remove the product from the cart if it exists
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
        }

        // Save the updated cart back to session
        session()->put('cart', $cart);

        flash()->success('Product removed successfully');
        return redirect()->back();
    }
}
