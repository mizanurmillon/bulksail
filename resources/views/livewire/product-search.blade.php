
<!-- resources/views/livewire/product-search.blade.php -->
<div class="product-search">
    <div class="header-search-bar d-flex">
        <input type="text" placeholder="Search for products..." wire:model="searchQuery" class="search-input">
        <a href="javascript:void(0)" class="search-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                <path d="M14.5 15L19 19.5M16 10.5C16 13.8137 13.3137 16.5 10 16.5C6.68629 16.5 4 13.8137 4 10.5C4 7.18629 6.68629 4.5 10 4.5C13.3137 4.5 16 7.18629 16 10.5Z"
                    stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </a>
    </div>

    @if($searchQuery)
        <div class="search-results">
            @forelse($products as $product)
                <div class="product-item">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->description }}</p>
                    <span>${{ $product->price }}</span>
                </div>
            @empty
                <p>No products found for "{{ $searchQuery }}"</p>
            @endforelse
        </div>
    @endif
</div>


