<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{

    public function productList(Request $request)
    {
        $products = Product::select('title')->where('status', 'active')->get();
        $data=[];
        foreach ($products as $product) {
            $data[] = $product->title;
        }
        return $data;
    }

    public function search(Request $request)
    {
        $search_value = $request->search_value;
        if ($search_value != '') {
            $products = Product::where('status', 'active')->where('title', 'like', '%' . $request->search_value . '%')->first();

            if ($products) {
                return redirect()->route('productDetails', $products->slug);
            }else{
                flash()->error('Product not found');
                return redirect()->back();
            }
        }
        else{
            flash()->error('Product not found');
            return redirect()->back();
        }


    }

}
