<?php

namespace App\Http\Controllers\Frontend\Cart;

use App\Enums\page;
use App\Enums\section;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Models\Product;
use App\Models\SpecialCart;
use Illuminate\Http\Request;
use Surfsidemedia\Shoppingcart\Facades\Cart;

class CartController extends Controller
{
    public function index()
    {
        // Display the cart page
        $items = Cart::content();
        // dd($items);
        $products = Product::where('status', 'active')->limit(8)->get();
        $data = CMS::where('page', page::Homepage)->where('section_name', section::TitleStaticContent)->first();
        return view('frontend.layouts.my_cart.index', compact('items','products','data'));
    }

    public function addToCart(Request $request)
    {
        // Retrieve all the form data
        $data = $request->all();


        $attributes = $data['attributes'] ?? [];

        $product = Product::find($data['product_id']);
        if($product->quantity < $data['quantity']) {
            flash()->error('Insufficient quantity. Only '. $product->quantity .' units Product available.');
            return redirect()->back();
        }
        Cart::add([
            'id' => $data['product_id'],
            'name' => $data['title'],
            'qty' => $data['quantity'],
            'price' => $data['customer_price'],
            'options' => [
                'thumbnail' => $data['thumbnail'],
                'attributes' => $attributes,
            ],
        ]);

        // Flash success message and redirect
        flash()->success('Product added to cart successfully!');
        return redirect()->back();
    }



    public function increase_cart_quantity($rowId)
    {
        $product = Cart::get($rowId);
        Cart::update($rowId, $product->qty + 1);
        flash()->success('Product quantity updated successfully');
        return redirect()->back();
    }
    public function decrease_cart_quantity($rowId)
    {
        $product = Cart::get($rowId);
        Cart::update($rowId, $product->qty - 1);
        flash()->success('Product quantity updated successfully');
        return redirect()->back();
    }

    public function remove_item($rowId)
    {
        Cart::remove($rowId);
        flash()->success('Product removed successfully');
        return redirect()->back();
    }

    public function empty_cart()
    {
        if(Cart::count() == 0) {
            flash()->error('Cart is empty');
            return redirect()->back();
        }
        Cart::destroy();
        flash()->success('Cart cleared successfully');
        return redirect()->back();
    }

    public function cart($id)
    {
        $carts = SpecialCart::where('special_order_id', $id)->with(['special_orders', 'special_cart_items.product'])->get();
        // dd($carts);
        $products = Product::where('status', 'active')->limit(8)->get();
        return view('frontend.layouts.my_cart.special_cart', compact('carts','products'));
    }
}
