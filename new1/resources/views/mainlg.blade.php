<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/mainlg.css')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">


</head>
<body>

    <div class="container fadeup" id="container">
        @include('navlg')

        <div class="banner" id="banner"><p id="bh"><b>RESERVED <br><br> FOR <br><br>THE<br><br>RARE</b></p>
        <div class="in" id="in">
            <img src="images/t1.jpeg" alt="" id="inim6" class="im">
            <img src="images/o1.jpeg" alt="" id="inim"  class="im">
            <img src="images/a1.jpeg" alt="" id="inim1"  class="im">
            <img src="images/28.jpeg" alt="" id="inim2" class="im">
            <img src="images/b1.jpeg" alt="" id="inim3"  class="im">
            <img src="images/23.jpeg" alt="" id="inim4"  class="im">
            <img src="images/5.jpeg" alt="" id="inim5" class="im">
        </div>
        </div>

        <section id="over">
            <div class="mmm" id="mmm"><h3 id="m">Over size<div class="mm" id="mm"></div></h3></div>
        <div class="row1" id="row1">
            <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o1.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o1.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
            <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o2.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o2.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
            <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o3.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o3.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
            <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o4.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o4.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
        </div>
        </section>

        <section id="over">
        <div class="row1" id="row1">
            <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o5.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o5.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
            <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o6.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o6.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 2800.00</b></p></a></div>
            <div class="col1" id="col1"><a href="{{url('o1',['image'=>'o7.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/o7.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price" >LKR . 2800.00</b></p></a></div>
        </div>
        </section>

        <section id="acid">
            <div class="mmm" id="mmm"><h3 id="m">Acid wash<div class="mm" id="mm"></div></h3></div>
            <div class="row1" id="row1">
                <div class="col1" id="col1"><a href="{{url('a1',['image'=>'a1.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/a1.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3200.00</b></p></a></div>
                <div class="col1" id="col1"><a href="{{url('a1',['image'=>'a2.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/a2.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3200.00</b></p></a></div>
                <div class="col1" id="col1"><a href="{{url('a1',['image'=>'a3.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/a3.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3200.00</b></p></a></div>
                <div class="col1" id="col1"><a href="{{url('a1',['image'=>'a4.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/a4.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3200.00</b></p></a></div>
            </div>
        </section>

        <section id="acid">
            <div class="row1" id="row1">
                <div class="col1" id="col1"><a href="{{url('a1',['image'=>'a5.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/a5.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3200.00</b></p></a></div>
            </div>
        </section>

        <section id="hoodies">
            <div class="mmm" id="mmm"><h3 id="m">Hoodies<div class="mm" id="mm"></div></h3></div>
            <div class="row1" id="row1">
                <div class="col1" id="col1"><a href="{{url('h1',['image'=>'20.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/20.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
                <div class="col1" id="col1"><a href="{{url('h1',['image'=>'21.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/21.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
                <div class="col1" id="col1"><a href="{{url('h1',['image'=>'22.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/22.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
                <div class="col1" id="col1"><a href="{{url('h1',['image'=>'23.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/23.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
            </div>
        </section>

        <section id="hoodies">
            <div class="row1" id="row1">
                <div class="col1" id="col1"><a href="{{url('h1',['image'=>'24.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/24.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
                <div class="col1" id="col1"><a href="{{url('h1',['image'=>'25.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/25.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
                <div class="col1" id="col1"><a href="{{url('h1',['image'=>'26.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/26.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
                <div class="col1" id="col1"><a href="{{url('h1',['image'=>'27.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/27.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
            </div>
            </div>
        </section>

        <section id="hoodies">
            <div class="row1" id="row1">
                <div class="col1" id="col1"><a href="{{url('h1',['image'=>'28.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/28.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
                <div class="col1" id="col1"><a href="{{url('h1',['image'=>'29.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/29.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
                <div class="col1" id="col1"><a href="{{url('h1',['image'=>'30.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/30.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
                <div class="col1" id="col1"><a href="{{url('h1',['image'=>'31.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/31.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3300.00</b></p></a></div>
            </div>
            </div>
        </section>

        <section id="trousers">
            <div class="mmm" id="mmm"><h3 id="m">Asthetic trousers<div class="mm" id="mm"></div></h3></div>
            <div class="row1" id="row1">
                <div class="col1" id="col1"><a href="{{url('a1',['image'=>'t1.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/t1.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3200.00</b></p></a></div>
            </div>
            </div>
        </section>

        <section id="bottles">
            <div class="mmm" id="mmm"><h3 id="m">Vortex bottles<div class="mm" id="mm"></div></h3></div>
            <div class="row1" id="row1">
                <div class="col1" id="col1"><a href="{{url('a1',['image'=>'b1.jpeg'])}}"><div class="c1" id="c1"><img src="{{asset('images/b1.jpeg')}}" alt="" id="img"></div> <br><p><b>Sizes :</b> samll / medium / XL <br><b id="price">LKR . 3200.00</b></p></a></div>
            </div>
            </div>
        </section>

    </div>

    <footer>
        <section id="down">
        <p><h4>Contact us: 0740192247  <br> <br>
        Address: 137/1 kothmale road, nawalapitiya.</h4></p>
        </section>
    </footer>

</body>
</html>
