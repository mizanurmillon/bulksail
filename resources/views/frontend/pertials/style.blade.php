    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/plugins/bootstrap.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/plugins/nice-select.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/fontawesome.min.css') }}">
    <link href="{{ asset('vendor/flasher/flasher.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- All custom CSS Links -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/commons.css') }}" />
    <style>
        .menu-container {
            position: relative;
        }

        .menu-trigger {
            padding: 10px 20px;
            color: white;
            text-align: center;
            cursor: pointer;
            display: inline-block;
            margin: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            transition: background-color 0.3s;
            color: #222;
            font-family: Inter;
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: 28px;
            display: none;
            align-items: center;
            gap: 12px;
        }


        .home-categories-list-container {
            display: none;
            flex-direction: column;
            width: 400px;
            background-color: #fff;
            /* border: 1px solid #ddd; */
            padding: 10px;
            position: absolute;
            /* Position relative to the button */
            top: 50px;
            /* Adjust based on button location */
            left: 10px;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .menu-trigger:hover+.home-categories-list-container,
        .home-categories-list-container:hover {
            display: flex;
        }

        .menu-container .category {
            position: relative;
        }

        .menu-container .title {
            padding: 10px;
            background-color: #f8f8f8;
            cursor: pointer;
            /* border: 1px solid #ddd; */
            transition: background-color 0.3s;
        }

        .menu-container .title:hover {
            background-color: #e0e0e0;
        }

        .menu-container .items {
            display: none;
            /* Initially hide the items */
            position: absolute;
            top: 0;
            left: 100%;
            /* Position items to the right of the title */
            background-color: #fff;
            /* border: 1px solid #ddd; */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 400px;
            z-index: 1000;
        }

        .menu-container .items a {
            display: block;
            padding: 10px;
            text-decoration: none;
            color: #333;
            transition: background-color 0.3s;
        }

        .menu-container .items a:hover {
            background-color: #f0f0f0;
        }

        .menu-container .category:hover .items {
            display: block;
            /* Show items when hovering over the category */
        }

        .menu-container:hover .home-categories-list {
            display: flex;
        }

        .categories-sidebar-title {
            font-size: 24px;
        }

        .accordion-item {
            border: none;
            background-color: transparent;
        }

        .accordion-button {
            border: none;
            box-shadow: none !important;
            background-color: transparent;
            font-size: 18px;
            padding-left: 8px;
        }

        .accordion-button:focus {
            box-shadow: none !important;
        }

        /* Adjust subcategory links */
        .subcategory-link {
            text-decoration: none;
            color: #000;
            display: block;
            padding: 5px 0;
            padding-bottom: 12px;
            border-bottom: 1px solid #f8f8f8;
        }

        .subcategory-link:hover {
            color: #007bff;
            text-decoration: underline;
        }

        .category-icon {
            margin-right: 10px;
        }


        @media screen and (min-width: 1300px) {
            .menu-trigger {
                display: flex;
            }
        }


        .list-group {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            max-height: 200px;
            overflow-y: auto;
            position: absolute;
            z-index: 1000;
        }

        .list-group-item {
            padding: 10px 15px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .list-group-item:hover {
            background: #f7f7f7;
        }

        .header-search-bar {
            position: relative;
        }

        .list-group {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .list-group {
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .list-group {
                width: 100%;
            }
        }
    </style>
    @stack('styles')
    <style>
        .skiptranslate {
            display: none !important;
        }
    </style>
