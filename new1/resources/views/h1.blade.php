<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/h1.css')}}">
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
        <p><b id="price">LKR.3300</p>
    </div>

    <a href="{{ url('order') }}?image={{ $image }}">
        <div class="cart" id="cart"> @include('cart')</div>    </a>
   </div>
    </div>

    <div class="row1" id="row1">
        <div class="mmm" id="mmm"><h3 id="m">Ralavants<div class="mm" id="mm"></div></h3></div>
        <div class="col1" id="col1"><a href="{{url('h1',['image'=>'20.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/20.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('h1',['image'=>'21.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/21.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('h1',['image'=>'22.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/22.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('h1',['image'=>'23.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/23.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
    </div>

    <div class="row1" id="row1">
        <div class="col1" id="col1"><a href="{{url('h1',['image'=>'24.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/24.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('h1',['image'=>'25.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/25.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('h1',['image'=>'26.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/26.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('h1',['image'=>'27.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/27.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
    </div>
    </div>

    <div class="row1" id="row1">
        <div class="col1" id="col1"><a href="{{url('h1',['image'=>'28.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/28.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('h1',['image'=>'29.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/29.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('h1',['image'=>'30.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/30.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
        <div class="col1" id="col1"><a href="{{url('h1',['image'=>'31.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/31.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
    </div>
    </div>

    @endsection
</body>
</html>
