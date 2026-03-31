<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'S&S Elite Rent - Accueil')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
</head>
<body class="bg-brand-black">

    @include('components.navbar')
    @include('components.whatsapp')


    <main class="content">
        @include('components.section1')
        @include('components.section2')
        @include('components.section3')
        @include('components.section4')

        {{-- 
        @include('components.sectionvideo')

        @include('components.Services')
        @include('components.Contact')
        @include('components.Feedback') --}}
    </main>

    @include('components.footer')

    
    

</body>
</html>
