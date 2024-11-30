<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\page;
use App\Enums\section;
use App\Http\Controllers\Controller;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\City;
use App\Models\CMS;
use App\Models\Country;
use App\Models\DynamicPage;
use App\Models\Locations;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{

    public function home()
    {
        $products = Product::where('status', 'active')->limit(12)->get();
        $image = CMS::where('page', page::Homepage)->where('section_name', section::HomePageBanner)->get();
        $data = CMS::where('page', page::Homepage)->where('section_name', section::TitleStaticContent)->first();
        $viewdata = [
            'image' => $image,
            'products' => $products,
            'data' => $data
        ];

        return view('frontend.layouts.home', $viewdata);
    }
    public function products(Request $request)
    {
        // dd($request->all());


        $categories = ProductCategory::all();
        $image = CMS::where('page', page::ProductPage)->where('section_name', section::ProductPageBanner)->first();
        $data = CMS::where('page', page::Homepage)->where('section_name', section::TitleStaticContent)->first();
        $get_subcategories = $request->query('subcategory_id', ''); // Default to empty string
        $products = Product::where(function ($query) use ($get_subcategories) {
            if (!empty($get_subcategories)) {
                $query->whereIn('product_subcategory_id', explode(',', $get_subcategories));
            }
        })
        ->where('status', 'active')
        ->get();
        $viewdata = [
            'image' => $image,
            'products' => $products,
            'categories' => $categories,
            'data' => $data,
            'get_subcategories' => $get_subcategories
        ];
        return view('frontend.layouts.products.index', $viewdata);
    }
    public function productDetails($slug)
    {
        $product = Product::with('productAttributeValues.attribute', 'productAttributeValues.attributeValue','images')
            ->where('slug', $slug)
            ->first();
        // dd($product->calculateFinalPrice());

        // Group the attributes by their name and format the output to return only the value and value_id
        $groupedAttributes = $product->productAttributeValues->groupBy(function ($productAttributeValue) {
            return $productAttributeValue->attribute->name; // Group by attribute name (e.g., 'color', 'size')
        })->map(function ($attributeValues) {
            // For each group, return only the value and value_id of the attribute_value
            return $attributeValues->map(function ($productAttributeValue) {
                return [
                    'value' => $productAttributeValue->attributeValue->value,
                    'value_id' => $productAttributeValue->attributeValue->id
                ];
            });
        });

        // Dump and die to inspect the result
        // dd($groupedAttributes);
        $related_products = Product::where('category_id', $product->category_id)->limit(8)->get();
        $data = CMS::where('page', page::Homepage)->where('section_name', section::TitleStaticContent)->first();
        return view('frontend.layouts.product_details.index', compact('product', 'related_products','groupedAttributes','data'));
    }
    public function productsByCategory($id)
    {
        $data = CMS::where('page', page::Homepage)->where('section_name', section::TitleStaticContent)->first();
        $products = Product::where('status', 'active')->where('product_category_id', $id)->get();
        return view('frontend.layouts.products.category_product', compact('products','data'));
    }
    public function productsBySubcategory($id)
    {
        $data = CMS::where('page', page::Homepage)->where('section_name', section::TitleStaticContent)->first();
        $products = Product::where('status', 'active')->where('product_subcategory_id', $id)->get();
        return view('frontend.layouts.products.subcategory_product', compact('products','data'));
    }
    public function specialOrders()
    {

        $dataDynamic = CMS::where('page', page::SpecialOrders)->where('section_name', section::SpecialOrdersSectionDynamic)->limit(4)->get();

        $dataStatic = CMS::where('page', page::SpecialOrders)->where('section_name', section::SpecialOrdersSectionStatic)->first();

        return view('frontend.layouts.special_orders.index', compact('dataDynamic', 'dataStatic'));
    }

    public function specialOrdersForm()
    {

        $categories = ProductCategory::where('status', 'active')->get();
        $locations = Locations::all();
        return view('frontend.layouts.special_orders.form',compact('categories','locations'));
    }

    public function howWorks()
    {

        $dataStatic = CMS::where('page', page::HowItWorks)
            ->where('section_name', section::WhyChooseBulksailSectionStatic)->first();

        $dataDynamic = CMS::where('page', page::HowItWorks)
            ->where('section_name', section::WhyChooseBulksailSectionDynamic)->limit(4)->get();

        $dataStatic2 = CMS::where('page', page::HowItWorks)
        ->where('section_name', section::TitleStaticContent)->first();

        $howWorksStatic1 = CMS::where('page', page::HowItWorks)
            ->where('section_name', section::HowItWorksSectionStatic1)->first();

        $howWorksStatic2 = CMS::where('page', page::HowItWorks)
            ->where('section_name', section::HowItWorksSectionStatic2)->first();

        $howWorksStatic3 = CMS::where('page', page::HowItWorks)
            ->where('section_name', section::HowItWorksSectionStatic3)->first();

        $howWorksStatic4 = CMS::where('page', page::HowItWorks)
            ->where('section_name', section::HowItWorksSectionStatic4)->first();

        $howWorksDynamic1 = CMS::where('page', page::HowItWorks)
            ->where('section_name', section::HowItWorksSectionDynamic1)->limit(2)->get();

        $howWorksDynamic2 = CMS::where('page', page::HowItWorks)
            ->where('section_name', section::HowItWorksSectionDynamic2)->limit(2)->get();

        $howWorksDynamic3 = CMS::where('page', page::HowItWorks)
            ->where('section_name', section::HowItWorksSectionDynamic3)->limit(2)->get();

        $howWorksDynamic4 = CMS::where('page', page::HowItWorks)
            ->where('section_name', section::HowItWorksSectionDynamic4)->limit(2)->get();


        $viewData = [
            'dataStatic' => $dataStatic,
            'dataStatic2' => $dataStatic2,
            'dataDynamic' => $dataDynamic,
            'howWorksStatic1' => $howWorksStatic1,
            'howWorksStatic2' => $howWorksStatic2,
            'howWorksStatic3' => $howWorksStatic3,
            'howWorksStatic4' => $howWorksStatic4,
            'howWorksDynamic1' => $howWorksDynamic1,
            'howWorksDynamic2' => $howWorksDynamic2,
            'howWorksDynamic3' => $howWorksDynamic3,
            'howWorksDynamic4' => $howWorksDynamic4

        ];

        return view('frontend.layouts.how_works.index', $viewData);
    }

    public function handlingGoods()
    {

        $dataDynamic = CMS::where('page', page::HandlingFrozenGoods)
            ->where('section_name', section::HandlingFrozenGoodsDynamic)->limit(4)->get();

        $dataStatic = CMS::where('page', page::HandlingFrozenGoods)
            ->where('section_name', section::HandlingFrozenGoodsStatic)->first();

        return view('frontend.layouts.handling_goods.index', compact('dataDynamic', 'dataStatic'));
    }

    public function deliveryDetails()
    {

        $data1 = CMS::where('page', page::Delivery)
            ->where('section_name', section::HowDeliveryWorksSectionStatic)
            ->first();

        $image1 = CMS::where('page', page::Delivery)
            ->where('section_name', section::HowDeliveryWorksImage1)
            ->first();

        $image2 = CMS::where('page', page::Delivery)
            ->where('section_name', section::HowDeliveryWorksImage2)
            ->first();

        $image3 = CMS::where('page', page::Delivery)
            ->where('section_name', section::HowDeliveryWorksImage3)
            ->first();
        $locations = Locations::all();
        $data = CMS::where('page', page::Homepage)->where('section_name', section::TitleStaticContent)->first();
        $viewData = [
            'data1' => $data1,
            'image1' => $image1,
            'image2' => $image2,
            'image3' => $image3,
            'data' => $data,
            'locations' => $locations
        ];

        return view('frontend.layouts.delivery_details.index', $viewData);
    }

    public function pickupLocations()
    {

        $data1 = CMS::where('page', page::Pickup)
            ->where('section_name', section::PickupInstructionsSectionStatic)
            ->first();

        $image1 = CMS::where('page', page::Pickup)
            ->where('section_name', section::PickupInstructionsImage1)
            ->first();

        $image2 = CMS::where('page', page::Pickup)
            ->where('section_name', section::PickupInstructionsImage2)
            ->first();

        $image3 = CMS::where('page', page::Pickup)
            ->where('section_name', section::PickupInstructionsImage3)
            ->first();
        $data = CMS::where('page', page::Homepage)->where('section_name', section::TitleStaticContent)->first();
        $locations = Locations::all();
        $viewData = [
            'data1' => $data1,
            'image1' => $image1,
            'image2' => $image2,
            'image3' => $image3,
            'data' => $data,
            'locations' => $locations
        ];

        return view('frontend.layouts.pickup_locations.index', $viewData);
    }

    public function dynamicPages($slug)
    {
        $page = DynamicPage::where('page_slug', $slug)->where('status', 'active')->first();
        return view('frontend.layouts.page.index',compact('page'));
    }
    public function orders()
    {
        if(!Auth::check()){
            session()->flash('error', 'Please login first');
            return redirect()->route('login');
        }
        $orders = Order::where('user_id', Auth::user()->id)->withSum('orderItems', 'quantity')->get();
        return view('frontend.layouts.orders.index',compact('orders'));
    }



    // updateLocation
    public function updateLocation(Request $request)
    {
        // dd($request->all());
        $locationId = $request->input('location_id');
        $location = Locations::find($locationId);
        if (!$locationId) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid location ID'
            ]);
        }
        if (Auth::check()) {

            $user = Auth::user();
            $user->island = $location->location_name;
            $user->save();
        } else {
            // Store location in session if user is not logged in
            session(['location_id' => $locationId]);
        }

        return response()->json([
            "success" => true,
            "message" => "Location updated successfully."
        ]);
    }



    public function getCountry($id)
    {
        $data = Country::where('location_id',$id)->get();
        return response()->json($data);
    }

    public function getState($id)
    {
        $data = State::where('country_id',$id)->get();
        return response()->json($data);
    }

    public function getCity($id)
    {
        $data = City::where('state_id',$id)->get();
        return response()->json($data);
    }

}
