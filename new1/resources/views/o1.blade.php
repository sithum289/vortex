<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/jersy.css')}}">
    <link rel="stylesheet" href="{{asset('css/order.css')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">


</head>
<body>
    @extends('lightlg')

    @section('content')
    <div class="container">

        @include('logo')
        <div class="image" id="image"><img src="{{asset('images/'.$image)}}" alt="" id="img1"></div>

       <div class="row" id="row"> <div class="about" id="about">
        <p><b>Discription : </b>Quality jersy made by china / Free delivery for your order</p>
        <p><b>Payment methods :</b> Pre order only</p>
        <p><b>Delivery charge  :</b> Free</p>
        <p id="price">LKR.2800</p>
    </div>

    <a href="{{ url('order') }}?image={{ $image }}">
        <div class="cart" id="cart"> @include('cart')</div>    </a>
   </div>
    </div>

    <div class="row1" id="row1">
        <div class="mmm" id="mmm"><h3 id="m">Ralavants<div class="mm" id="mm"></div></h3></div>
        <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o1.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o1.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o2.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o2.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o3.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o3.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o4.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o4.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
    </div>

    <div class="row1" id="row1">
        <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o5.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o5.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o6.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o6.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o7.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o7.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
    </div>

    @endsection
</body>
</html>
