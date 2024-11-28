<!-- newsletter start -->
     <div class="newsletter section-padding-x m-top m-bottom">
       <div class="section-title text-center">
        {{ $data->title ?? '' }}
       </div>
       <div style="max-width: 803px;" class=" mx-auto w-100 text-center mt-4 section-text">
        {!! $data->short_description ?? '' !!}
       </div>
       <div class="d-flex justify-content-center mt-5" >
        @auth
        @else
        <a href="{{ route('register') }}" class="section-btn mt-4">Sign up</a>
        @endauth
       </div>
     </div>
