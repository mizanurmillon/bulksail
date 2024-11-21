<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Product extends Model
{

    protected $fillable = [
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
        'status'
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
        // Get the authenticated user's location
        $user = Auth::user();
        $destination =  $user->island ? $user->island : 'St. Maarten';

        // Base price of the product
        $productPrice = (auth()->check() && $user->account_type == 'business') ? $this->business_price : $this->customer_price;

        // Calculate based on destination
        switch ($destination) {
            case 'BVI':
                return $this->calculateBVIPrice($productPrice);

            case 'USVI':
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
    // public function calculateFinalPrice()
    // {
    //     $user = Auth::user(); // Current user
    //     $destination = 'St. Maarten'; // Example destination, can be dynamic

    //     // Base product price
    //     $productPrice = $this->customer_price;

    //     // Determine price based on destination
    //     switch ($destination) {
    //         case 'BVI':
    //             return $this->calculateBVIPrice($productPrice);

    //         case 'USVI':
    //             return $this->calculateUSVIPrice($productPrice);

    //         case 'St. Maarten':
    //             return $this->calculateStMaartenPrice($productPrice);

    //         default:
    //             throw new \Exception("Invalid destination: $destination");
    //     }
    // }

    // private function calculateBVIPrice($productPrice)
    // {
    //     $freightCharge = $this->getFreightCharge('BVI') ?? 0;
    //     $insurance = $productPrice * 0.01;
    //     $totalDutyBase = $productPrice + $freightCharge + $insurance;

    //     $dutyRate = $this->getDutyRate('BVI') / 100;
    //     $dutyAmount = $totalDutyBase * $dutyRate;

    //     $wharfageCharge = $productPrice * 0.02;

    //     return $this->calculateFinal($productPrice, $freightCharge, $dutyAmount, $wharfageCharge);
    // }

    // private function calculateUSVIPrice($productPrice)
    // {
    //     $freightCharge = $this->getFreightCharge('USVI') ?? 0;

    //     $dutyAmount = 0;
    //     if ($this->origin != 'USA') {
    //         $dutyAmount = $productPrice * 0.06;
    //     }

    //     return $this->calculateFinal($productPrice, $freightCharge, $dutyAmount);
    // }

    // private function calculateStMaartenPrice($productPrice)
    // {
    //     $freightCharge = $this->getFreightCharge('St. Maarten') ?? 0;

    //     return $this->calculateFinal($productPrice, $freightCharge);
    // }

    // private function getFreightCharge($destination)
    // {
    //     return FreightCharge::where('size_category', $this->size)
    //         ->where('destination', $destination)
    //         ->value('charge') ?? 0; // Default to 0 if not found
    // }

    // private function getDutyRate($destination)
    // {
    //     return SubCategory::where('category_id', $this->category_id)
    //         ->value('rate_of_duty') ?? 0; // Default to 0 if not found
    // }

    // /**
    //  * Helper function to calculate final price with dynamic charges
    //  */
    // private function calculateFinal($basePrice, ...$charges)
    // {
    //     return $basePrice + array_sum($charges);
    // }

}
