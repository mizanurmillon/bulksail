<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    protected $fillable = [
        'type',
        'country_of_origin',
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

    // Relationships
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
        return $this->belongsToMany(AttributeValue::class, 'product_attribute_values', 'product_id', 'attribute_value_id')
            ->withPivot('attribute_id')->groupBy('attribute_id');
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

    // Calculate Final Price

    /**
     * @throws \Exception
     */
    public function calculateFinalPrice()
    {
        // Get location from session or user profile
        $locationId = session('location_id', null);
        $session_location = $locationId ? Locations::find($locationId) : null;
        // Get the authenticated user
        $user = Auth::user();
        // Determine the destination
        $destination = (Auth::check() && $user)
            ? ($user->island ? $user->island : 'St. Thomas')
            : ($session_location ? $session_location->location_name : 'St. Thomas');
        if (Auth::check() && Auth::user()->role === 'business') {
            $productPrice = $this->business_price;
        }else{
            $productPrice = $this->customer_price;
        }

        // Calculate based on destination
        switch ($destination) {
            case 'Tortola':
            case 'St. Thomas':
                return $this->calculateBVIPrice($productPrice, $destination);
            case 'St. Croix':
                return $this->calculateUSVIPrice($productPrice, $destination);
            case 'St. Maarten':
                return $this->calculateStMaartenPrice($productPrice, $destination);
            default:
                throw new \Exception('Invalid destination');
        }
    }

    // Calculate BVI Price
    private function calculateBVIPrice($productPrice, $destination): float
    {
        $freightCharge = $this->getFreightCharge($destination);
        $insurance = $productPrice * 0.01;
        $totalDutyBase = $productPrice + $freightCharge + $insurance;

        $dutyRate = $this->getDutyRate() / 100;
        $dutyAmount = $totalDutyBase * $dutyRate;

        $wharfageCharge = $productPrice * 0.02;

        // Final price calculation for BVI
        return $productPrice + $freightCharge + $dutyAmount + $wharfageCharge;
    }

    // Calculate USVI Price
    private function calculateUSVIPrice($productPrice, $destination)
    {
        $freightCharge = $this->getFreightCharge($destination);

        if ($this->country_of_origin != 'in_usa') {
            $dutyAmount = $productPrice * 0.06;
            return $productPrice + $freightCharge + $dutyAmount;
        }

        return $productPrice + $freightCharge;
    }

    // Calculate St. Maarten Price
    private function calculateStMaartenPrice($productPrice, $destination)
    {
        $freightCharge = $this->getFreightCharge($destination);
        return $productPrice + $freightCharge;
    }


    private function getFreightCharge($destination)
    {
        $freightCharge = FreightCharge::where('size_category', $this->size)
            ->where('destination', $destination)
            ->value('charge');

        if (is_null($freightCharge)) {
            return $freightCharge ? $freightCharge : null;
        }

        return $freightCharge;
    }

    // Get Duty Rate based on category
    private function getDutyRate()
    {
        return SubCategory::where('category_id', $this->category_id)
            ->value('rate_of_duty');
    }
}
