<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function searchProducts(Request $request)
    {
        if ($request->ajax()) {
            $query = $request->get('search_value');
            $products = Product::where('title', 'like', '%' . $query . '%')->get();
            $output = '<div class="search-results-container">';

            if ($products->count() > 0) {
                $output .= '<ul class="list-group" style="display:block; position:relative; z-index:1;">';
                foreach ($products as $product) {
                    $output .= '<li class="list-group-item text-center" data-id="'. $product->id .'"><a class="text-dark" href="'. route('productDetails', $product->slug) .'">'. $product->title .'</a></li>';
                }
                $output .= '</ul>';
            } else {
                $output .= '<ul class="list-group" style="display:block; position:relative; z-index:1;">';
                $output .= '<li class="list-group-item text-center">No Result Found</li>';
                $output .= '</ul>';
            }

            $output .= '</div>';
            return $output;
        }
    }
}
