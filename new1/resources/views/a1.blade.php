<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('css/jersy.css')}}">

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
        <p id="price"> LKR.3200</p>
    </div>

    <a href="{{ url('order') }}?image={{ $image }}">
        <div class="cart" id="cart"> @include('cart')</div>    </a>
   </div>
    </div>

    <div class="row1" id="row1">
        <div class="mmm" id="mmm"><h3 id="m">Ralavants<div class="mm" id="mm"></div></h3></div>
        <div class="col1" id="col1"><a href="{{url('a1',['image'=>'a1.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/a1.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3200.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('a1',['image'=>'a2.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/a2.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3200.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('a1',['image'=>'a3.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/a3.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3200.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('a1',['image'=>'a4.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/a4.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3200.00</b></p></a></div>
    </div>

    <div class="row1" id="row1">
        <div class="col1" id="col1"><a href="{{url('a1',['image'=>'a5.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/a5.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3200.00</b></p></a></div>
    </div>

    @endsection
</body>
</html>
