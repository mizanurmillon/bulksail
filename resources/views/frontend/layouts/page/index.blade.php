@extends('frontend.main')

@section('title', 'Privacy Statement')

@push('styles')
    <!-- ==== All Css Links ==== -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/tarek.css') }}" />
@endpush

@section('content')
<section class="privacy-terms-section m-bottom">
    <div class="section-padding-x">
        <div class="tm-terms-privacy-statement">
            <h1>{{ $page->page_title }}</h1>
            <div>
                {!! $page->page_content !!}
            </div>
                changes will be posted on the App, and your continued
                use of the App after such changes have been posted will
                constitute your acceptance of the changes.</p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <!-- ==== All Js Links ==== -->
    <script src="{{ asset('frontend/assets/js/tarek.js') }}"></script>
@endpush
