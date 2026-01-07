<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('fontawesome-free-7.0.0-web/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/light.css')}}">

</head>
<body >
    <div class="container">

       <div class="lig" id="lig">
        @include('button')
        <button id="modebtn">
            <i class="fa-solid fa-moon" id="moon"></i>
            <i class="fa-solid fa-sun" id="sun"></i>
           </button>
       </div>

    </div>
    @yield('content')

    <script src="{{ asset('js/light.js') }}"></script>
    <script src="{{ asset('js/nav.js') }}"></script>

</body>
</html>
