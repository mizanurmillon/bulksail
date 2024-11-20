<?php

namespace App\Http\Controllers\Backend\CMS;


use App\Enums\page;
use App\Enums\section;
use App\Helpers\Helper;
use App\Models\CMS;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductPageBanner extends Controller
{

    public function index()
    {

        $data = CMS::where('page', page::ProductPage)->where('section_name', section::ProductPageBanner)->first();

        return view('backend.layouts.CMS.product_page_banner.index', compact('data'));
    }

    public function productPageBannerUpdate(Request $request)
    {
        // Update the product page banner data
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,svg,gif|max:2048',
        ]);

        CMS::updateOrCreate(['page' => page::ProductPage, 'section_name' => section::ProductPageBanner], [
            'page' => page::ProductPage,
            'section_name' => section::ProductPageBanner,
            'image' => Helper::fileUpload($request->file('image'), 'cms/product_page_banner', getFileName($request->file('image'))),
        ]);

        flash()->success('Product page banner updated successfully');
        return redirect()->route('productPageBanner');

    }

}
