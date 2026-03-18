<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>@yield('title') &mdash; CreatioX IT</title>

    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('library/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <!-- Tailwind CSS (for company profile layout) -->
    <script src="https://cdn.tailwindcss.com"></script>

    @stack('style')

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/general.css') }}">
</head>

<body>
    <div id="app">
        <div class="main-wrapper">
            @include('components.header')

            @yield('main')
        </div>
    </div>

    <!-- General JS Scripts -->
    <!-- If you need Bootstrap JS, use CDN or add the file under public/library/bootstrap/dist/js -->
    <!-- <script src="{{ asset('library/bootstrap/dist/js/bootstrap.min.js') }}"></script> -->

    @stack('scripts')
    @stack('customScript')
    @stack('pickerScript')

    <!-- Custom JS (optional): create public/js/custom.js if needed -->
    <!-- <script src="{{ asset('js/custom.js') }}"></script> -->
</body>

</html>
