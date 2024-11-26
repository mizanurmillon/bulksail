<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Product;  // Import the Product model

class ProductSearch extends Component
{
    public $searchQuery = '';  // The property to hold search input
    public $products = [];     // To hold search results

    // Perform the search based on the query
    public function updatedSearchQuery()
    {
        $this->products = Product::where('title', 'like', '%' . $this->searchQuery . '%')
            ->orWhere('description', 'like', '%' . $this->searchQuery . '%')
            ->get();  // You can add more conditions based on your product attributes
    }

    public function render()
    {
        return view('livewire.product-search');
    }
}
