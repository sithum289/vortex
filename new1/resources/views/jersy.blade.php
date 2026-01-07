 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/jersy.css')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

</head>
<body>
    @extends('light')

    @section('content')
    <div class="container">

        @include('logo')
        <div class="image" id="image"><img src="{{asset('images/jersy.png')}}" alt="" id="img1"></div>

       <div class="row" id="row"> <div class="about" id="about">
        <p><b>Discription : </b>Quality jersy made by china / Free delivery for your order</p>
        <p><b>Payment methods :</b> cash on delivey / card peyment</p>
        <p><b>Delivery charge  :</b> Free</p>
        <p>LKR.2000</p>
    </div>

   <div class="cart" id="cart"> @include('cart')</div></div>
    </div>

    @endsection



</body>
</html>
