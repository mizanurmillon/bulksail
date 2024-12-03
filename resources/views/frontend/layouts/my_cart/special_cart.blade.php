@extends('frontend.main')

@section('title', 'My Cart')

@push('styles')
    <!-- All custom CSS Links -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/product.css') }}" />
@endpush

@section('content')
<div class="section-padding-x m-top">
    <div class="section-title">
        Special Order Cart
    </div>
    <div class="d-flex align-items-center justify-content-between mt-2 mt-lg-4">
        <div class="section-text">There are {{ count($carts) }} products in your cart</div>
    </div>

    <!-- cart table start -->
    <div class="data-table mt-2 mt-lg-5 table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Product</th>
                    <th scope="col">Unit Price</th>
                    <th scope="col">Quantity</th>
                    {{--  <th scope="col">Attributes</th>  --}}
                    <th scope="col">Sub Total</th>
                </tr>
            </thead>
            <tbody>
                @if($carts)
                @php $grandTotal = 0; @endphp
                @foreach ($carts as $cart)
                    @foreach ($cart->special_cart_items as $item)
                    @php
                    $itemTotal = $item->product->calculateFinalPrice() * $cart->quantity;
                    $grandTotal += $itemTotal;
                    @endphp
                        <tr>
                            <td>
                                <div class="table-product-container">
                                    <div class="cart-table-img">
                                        <img src="{{ asset($item->product->thumbnail) }}" alt="{{ $item->product->title }}">
                                    </div>
                                    <div class="cart-product-title">
                                        {{ $item->product->title }}
                                    </div>
                                </div>
                            </td>
                            <td>${{ $item->product->calculateFinalPrice() }}</td>
                            <td>
                                {{ $cart->quantity }}
                            </td>
                            {{--  <td>
                                <ul class="product-attributes">
                                    @if(isset($item->options->items))
                                        @foreach($item->options->items->attributes as $attributeName => $attributeValue)
                                            <li><strong>{{ $attributeName }}:</strong> {{ $attributeValue }}</li>
                                        @endforeach
                                    @else
                                        <li>No attributes selected</li>
                                    @endif
                                </ul>
                            </td>  --}}
                            <td>${{ $item->product->calculateFinalPrice() * $cart->quantity }}</td>

                        </tr>
                    @endforeach
                @endforeach
                @else
                    <tr>
                        <td colspan="6" class="text-center">Cart is empty</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- cart table end -->

    <!-- cart calculation start -->
     <div class="cart-calculation-container ms-auto">
          <div class="cart-calculation">
            <div class="item">
                <span>Sub Total</span>
                <span>${{ $grandTotal }}</span>
            </div>
            <div class="item">
                <span>Dispatch Fee</span>
                <span>$0.0</span>
            </div>
            <div class="item total">
                <span>Total</span>
                <span>${{ $grandTotal }}</span>
            </div>
          </div>
          <div class="d-flex flex-column ">
            @if(auth()->check())

                <a href="{{ route('checkout', ['special_order' =>  request('id') ]) }}" class="section-btn text-center w-100 mt-4">Proceed to checkout</a>
            @else
            <a href="{{ route('login', ['special_order' => 'special_order'] ) }}" class="section-btn text-center w-100 mt-4">Login to checkout</a>
            @endif
            <a style="color: #FB8C00;" href="{{ route('home') }}" class="section-btn bg-white text-center w-100 mt-4">Continue Shopping</a>
          </div>
     </div>
    <!-- cart calculation end -->

 </div>
<!-- cart content end -->

<!-- products container start -->
 <div class="section-padding-x m-top m-bottom">
  <div class="section-sub-title">
    Featured Products
  </div>
  <div class="products-container">
    @if($products->count() > 0)
    @foreach($products as $product)
    <form action="{{ route('add-to-cart') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="title" value="{{ $product->title }}">
        <input type="hidden" name="customer_price" value="{{ $product->calculateFinalPrice() }}">
        <input type="hidden" name="thumbnail" value="{{ $product->thumbnail }}">
        <div class="item">
        <a href="{{ route('productDetails', $product->slug) }}" class="img-content">
            <img src="{{ $product->thumbnail ? asset($product->thumbnail) : asset('frontend/assets/images/placeholder/image_placeholder.png') }}" alt="">
        </a>
        <div class="text-content">
            <div>
            <div class="d-flex align-items-center gap-2 flex-wrap justify-content-between ">
                <div >
                <a class="title" href="{{ route('productDetails', $product->slug) }}">{{ substr($product->title ,0 ,25) ?? '' }}</a>
                </div>
                <div class="price">${{ $product->calculateFinalPrice() }} </div>
            </div>
            <div class="text mt-1">
                {{ substr($product->short_description ,0 ,120) ?? '' }}...
            </div>
            </div>
            <div class="action">
            <div class="product-quantity-container">
                <input value="1" type="hidden" class="product-final-quantity" name="quantity">
                <div class="quantity-btn">
                <span class="product-quantity" >1</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M4 6L8 10L12 6" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                </div>
                <div class="quantity-modal">
                <div class="quantity-number" >1</div>
                <div class="quantity-number" >2</div>
                <div class="quantity-number" >3</div>
                <div class="quantity-number" >4</div>
                <input type="number">
                </div>
            </div>
            <button class="action-btn" type="submit">
                Add to cart
            </button>
            </div>
        </div>
        </div>
    </form>
    @endforeach
    @else
    <div class="text-center">
      <h4>No Products Found</h4>
    </div>
    @endif
  </div>

  <div class="d-flex justify-content-center mt-5" >
    <a href="{{ route('products') }}" class="section-btn mt-5">See More</a>
   </div>
 </div>

<!-- products container end -->

<!-- newsletter start -->
@include('frontend.pertials.newsletter')
<!-- newsletter end -->
@endsection

@push('scripts')
    <!-- ==== All Js Links ==== -->
    <script>
        document.querySelectorAll('.side-products .item').forEach(item => {
            item.addEventListener('click', function() {
                // Remove 'active' class from all items
                document.querySelectorAll('.side-products .item').forEach(i => i.classList.remove(
                'active'));

                // Add 'active' class to the clicked item
                this.classList.add('active');

                // Get the clicked item's image src
                const newSrc = this.querySelector('img').getAttribute('src');

                // Update the main product image
                document.getElementById('main-product-img').setAttribute('src', newSrc);
            });
        });

        // for update product quantity

        // Select the elements
        const plusBtn = document.getElementById("product-details-plus-btn");
        const minusBtn = document.getElementById("product-details-minus-btn");
        const quantityInput = document.getElementById("product-details-quantity-input");

        // Update UI function
        function updateQuantity(value) {
            quantityInput.value = value;
        }

        // Increment function
        plusBtn.addEventListener("click", () => {
            let currentValue = parseInt(quantityInput.value) || 1; // Default to 1 if value is NaN
            currentValue++;
            updateQuantity(currentValue);
        });

        // Decrement function
        minusBtn.addEventListener("click", () => {
            let currentValue = parseInt(quantityInput.value) || 1; // Default to 1 if value is NaN
            if (currentValue > 1) { // Prevent going below 1
                currentValue--;
                updateQuantity(currentValue);
            }
        });

        // Manual input - allow typing freely but validate on blur or Enter key
        quantityInput.addEventListener("input", () => {
            // Allow typing, don't validate immediately to prevent issues like typing "20"
        });

        // Validate input when user leaves the input field (blur event) or presses Enter
        quantityInput.addEventListener("blur", () => {
            validateQuantity();
        });

        quantityInput.addEventListener("keydown", (e) => {
            if (e.key === "Enter") {
                validateQuantity();
            }
        });

        // Function to validate the input and update the UI
        function validateQuantity() {
            let inputValue = parseInt(quantityInput.value);
            if (isNaN(inputValue) || inputValue < 1) { // Default to 1 if input is invalid
                updateQuantity(1);
            } else {
                updateQuantity(inputValue);
            }
        }


        //   update size input
        const sizeElements = document.querySelectorAll('.size');
        const inputElement = document.getElementById('product-size');
        sizeElements.forEach(size => {
            size.addEventListener('click', function() {
                // Remove 'active' class from all sizes
                sizeElements.forEach(s => s.classList.remove('active'));

                // Add 'active' class to clicked size
                this.classList.add('active');

                // Set hidden input value to clicked size's id
                inputElement.value = this.id;
            });
        });
    </script>
    <script>
        $(function() {
            $('.qty-increase').on('click', function() {
                $(this).closest('form').submit();
            });
            $('.qty-decrease').on('click', function() {
                $(this).closest('form').submit();
            });
            $('.remove-item').on('click', function() {
                $(this).closest('form').submit();
            });
            $('.cart-empty').on('click', function() {
                $(this).closest('form').submit();
            });
        })
    </script>
@endpush
