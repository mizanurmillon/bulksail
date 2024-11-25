<?php

namespace App\Http\Controllers\Frontend\SpecialOrder;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Locations;
use App\Models\SpecialOrder;
use Illuminate\Http\Request;

class SpecialOrderController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'first_name' => 'required|max:255|string',
            'email' => 'required|email|max:255',
            'phone' => 'required','string','regex:/^\+?[1-9]\d{1,14}$/',
            'category_id' => 'required',
            'quantity' => 'required',
            'image_url' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx,txt,rtf,odt,xls,xlsx,ppt,pptx|max:3074',
            'location_id' => 'required',
        ],[
            'phone.regex' => 'Please enter a valid phone number.',
        ]);
        try {
        // Validate and upload the image file
        // if ($request->hasFile('image_url') && $request->file('image_url')->isValid()) {
        //     $image_url = Helper::fileUpload($request->file('image_url'), 'special-order/image', getFileName($request->file('image_url')));
        // }


        if ($request->hasFile('image_url')) {
            $image_url = $request->file('image_url')->store('special_orders', 'public'); // Store in the "public/special_orders" directory
        }


        // Store the special order data in the database
            SpecialOrder::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'category_id' => $request->category_id,
                'quantity' => $request->quantity,
                'image_url' => $image_url,
                'location_id' => $request->location_id,
                'description' => $request->description,
                'additional_instructions' => $request->additional_instructions
            ]);
            flash()->success('Special Order Request submitted successfully.');
            return redirect()->back();
        } catch (\Exception $e) {
            flash()->error($e->getMessage());
        }
    }

    public function getLocation($id)
    {
        $location = Locations::find($id);
        if ($location) {
            return response()->json([
                'location_name' => $location->location_name,
                'order_deadline' => $location->order_deadline,
                'pickup_day' => $location->pickup_day,
                'location_address' => $location->location_address,
                'contact_info' => $location->location_phone,
            ]);
        }
        return response()->json([
            'success' => false,
            'message' => 'Delivery details not found.',
        ]);
    }
}
