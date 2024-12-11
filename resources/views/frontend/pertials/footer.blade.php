<footer>
    <div class="footer-container section-padding-x">
        <div class="footer-col">
            <a href="{{ route('home') }}" class="footer-logo">
            {{--  <img src="{{ $system_settings->logo ? asset($system_settings->logo) : asset('frontend/assets/images/bulksail-01.png') }}">  --}}
            <img src="{{ asset(isset($system_settings->logo) ? $system_settings->logo : 'frontend/assets/images/bulksail-01 [Converted] 2.png') }}" alt="">
            </a>
            <p class="common-para footer-para">{{ $system_settings->description ?? '' }}</p>
        </div>
        <div class="footer-col">
            <h3>Quick links</h3>
            <ul>
                <li><a href="{{ route('products') }}">Products</a></li>
                <li><a href="{{ route('specialOrders') }}">Special orders</a></li>
                <li><a href="{{ route('howWorks') }}">How it works</a></li>
                <li><a href="{{ route('deliveryDetails') }}">Delivery Schedule</a></li>
                <li><a href="{{ route('pickupLocations') }}">Pickup location</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>About us</h3>
            <ul>
                @if($pages->count() > 0)
                @foreach($pages as $page)
                <li><a href="{{ route('dynamicPages.show', $page->page_slug ?? '') }}">{{ $page->page_title }}</a></li>
                @endforeach
                @endif
            </ul>
        </div>
        <div class="footer-col">
            <h3>Follow Us on</h3>
            <div class="footer-social-icons">
                @if($social_links->count() > 0)
                @foreach($social_links as $social_link)
                <a href="{{ $social_link->link ?? '' }}"><img src="{{ $social_link->icon ? asset($social_link->icon) : asset('frontend/assets/images/placeholder/image_placeholder.png') }}" alt
                        srcset></a>
                @endforeach
                @endif
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>{{ $system_settings->copyright_text ?? '' }}</p>
    </div>
</footer>
