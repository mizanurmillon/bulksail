@extends('frontend.main')
    @push('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/plugins/aos.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/plugins/owl.carousel.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/plugins/owl.theme.default.min.cs') }}s" />
    <link rel="stylesheet" type="text/css" href="{{ ('frotend/assets/css/plugins/magnific-popup.min.css') }}" />

    <!-- All custom CSS Links -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/helper.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/responsive.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/tarek.css') }}" />
    @endpush
@section('title', 'Login')

@section('content')
<main>
    <section class="common-container log-in-section">
        <div class="login-container">
            {{--  <div class="tm-login-logo">
              <img src="{{ asset('frontend') }}/assets/images/logo-yellow.svg" alt="Bulksail Logo">
            </div>
            <div class="login-heading-para-wrapper">
                <h1 class="common-heading">Welcome to Bulksail!</h1>
            <p class="common-para">
              Log in to easily manage your account, track your orders, and explore a wide range of products from leading distributors.
              Whether you're a business or consumer, we're here to make sourcing and logistics hassle-free.
            </p>
            </div>  --}}

            <form class="login-form" action="{{ route('password.reset.update', ['token' => $token]) }}" method="POST">
                @csrf
              <div class="login-form-common-text">
                <h2 class="common-heading-2">Password Reset From</h2>
              </div>

              <div class="tm-form-main-input-wrapper">
                <div class="tm-input-group mb-3">
                    <label for="password">New Password<span>*</span></label>
                    <input type="password" id="password" name="password" placeholder="Enter your new password" class="{{$errors->has('password') ? 'form-control is-invalid' : ''}}">
                    @error('password')
                    <div class="invalid-feedback d-block">{{$message}}</div>
                    @enderror
                  </div>
              </div>
              <div class="tm-input-group mb-3">
                <label for="c_password">Confirm Password<span>*</span></label>
                <input type="password" id="c_password" name="password_confirmation" placeholder="Enter your confirm password" class="{{$errors->has('password_confirmation') ? 'form-control is-invalid' : ''}}">
                @error('password_confirmation')
                <div class="invalid-feedback d-block">{{$message}}</div>
                @enderror
              </div>
          </div>
              <button type="submit" class="common-btn-2 w-100">Reset Password</button>
            </form>
          </div>
    </section>

</main>
@endsection

@push('scripts')
      <script src="{{ asset('frontend/assets/js/owl.carousel.min.js') }}"></script>
      <script src="{{ asset('frontend/assets/js/tarek.js') }}"></script>
@endpush

