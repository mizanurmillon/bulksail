<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use Searchable;
    protected $fillable = [
        'type',
        'category_id',
        'subcategory_id',
        'freight_charge_id',
        'supplier_id',
        'title',
        'slug',
        'sku',
        'barcode',
        'customer_price',
        'business_price',
        'quantity',
        'description',
        'short_description',
        'additional_information',
        'images',
        'thumbnail',
        'status',
        'product_category_id',
        'product_subcategory_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function subcategory()
    {
        return $this->belongsTo(SubCategory::class, 'subcategory_id');
    }
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    public function attribute_values()
    {
        return $this->belongsToMany(AttributeValue::class, 'product_attribute_values', 'product_id', 'attribute_value_id')->withPivot('attribute_id')->groupBy('attribute_id');
    }

    public function productAttributeValues()
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

    public function attributes()
    {
        return $this->hasManyThrough(Attribute::class, ProductAttributeValue::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function order_items()
    {
        return $this->hasMany(OrderItem::class);
    }


    public  function calculateFinalPrice()
    {

        $locationId = session('location_id', null);


        $session_location = $locationId ? Locations::find($locationId) : null;

        // Get the authenticated user
        $user = Auth::user();


        // Determine the destination
        $destination = (Auth::check() && $user)
            ? ($user->island ? $user->island : 'St. Thomas')
            : ($session_location ? $session_location->location_name : 'St. Thomas');



        $productPrice = $this->customer_price;
        // Calculate based on destination
        switch ($destination) {
            case 'St. Thomas':
                return $this->calculateBVIPrice($productPrice);

            case 'Tortola':
                return $this->calculateBVIPrice($productPrice);


            case 'St. Croix':
                return $this->calculateUSVIPrice($productPrice);

            case 'St. Maarten':
                return $this->calculateStMaartenPrice($productPrice);

            default:
                throw new \Exception("Invalid destination");
        }
    }

    private function calculateBVIPrice($productPrice)
    {
        $freightCharge = $this->getFreightCharge('BVI');
        $insurance = $productPrice * 0.01;
        $totalDutyBase = $productPrice + $freightCharge + $insurance;


        $dutyRate = $this->getDutyRate('BVI') / 100;
        // return $dutyRate;
        $dutyAmount = $totalDutyBase * $dutyRate;


        $wharfageCharge = $productPrice * 0.02;

        // Final price
        return $productPrice + $freightCharge + $dutyAmount + $wharfageCharge;
    }

    private function calculateUSVIPrice($productPrice)
    {
        $freightCharge = $this->getFreightCharge('USVI');

        if ($this->origin != 'USA') {
            $dutyAmount = $productPrice * 0.06;
            return $productPrice + $freightCharge + $dutyAmount;
        } else {
            return $productPrice + $freightCharge;
        }
    }

    private function calculateStMaartenPrice($productPrice)
    {
        $freightCharge = $this->getFreightCharge('St. Maarten');
        return $productPrice + $freightCharge;
    }

    private function getFreightCharge($destination)
    {

        return FreightCharge::where('size_category', $this->size)
            ->where('destination', $destination)
            ->value('charge');
    }

    private function getDutyRate($destination)
    {

        return SubCategory::where('category_id', $this->category_id)
            // ->where('destination', $destination)
            ->value('rate_of_duty');
    }
}
