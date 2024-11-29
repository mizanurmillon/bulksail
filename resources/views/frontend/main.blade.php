<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1 , maximum-scale=1" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ !empty($system_settings) && $system_settings->favicon ? asset($system_settings->favicon) : asset('backend/assets/img/avatars/1.png') }}" />
    <title>{{ $system_settings->system_name ?? 'DH CHALAK' }}</title>

    <!-- ==== All Css Links ==== -->
    @include('frontend.pertials.style')
</head>

<body class="top-0">
    @include('frontend.pertials.header')
    @yield('content')
    <!-- footer area starts -->
    @include('frontend.pertials.footer')
    <!-- footer area ends -->
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Choose your location</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <select class="nice-select mt-4 w-100 ">
                        <option value="St Thomas">St Thomas</option>
                        <option value="Tortola">Tortola</option>
                        <option value="St. Maarten">St. Maarten</option>
                        <option value="St. Croix">St. Croix</option>
                    </select>
                </div>
                <div class="modal-footer mt-3">
                    <button data-bs-dismiss="modal" type="button" class="section-btn py-2 px-4 ">Apply</button>
                </div>
            </div>
        </div>
    </div>
    <div id="google_translate_element2"></div>
    <!-- ==== All Js Links ==== -->
    @include('frontend.pertials.script')
</body>

</html>
