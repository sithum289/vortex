<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('css/main.css')}}">
    <link rel="stylesheet" href="{{asset('css/navlg.css')}}">


    <title>Document</title>
</head>
<body >

    @extends('lightlg')


    <div class="container" id="container1">
        @section('content')
        <div class="logo" id="logo">
            <h1><span id="v">V</span>ORTEX</h1>
        </div>

        <div class="nav" id="nav">

            <input type="checkbox" id="check">
           <label for="check" id="bar">
            <i class="fa-solid fa-bars" id="i"></i>
           </label>

           <div class="menu">
            <ul id="list">
                    <li id="dr"><a href="#over" class="active">Over size</a></li>
                    <li id="dr"><a href="#hoodies" class="active">Hoodies</a></li>
                    <li id="dr"><a href="#acid" class="active">Acid wash</a></li>
                    <li id="dr"><a href="#trousers" class="active">Trousers</a></li>
                    <li id="dr"><a href="#bottles" class="active">Vortex bottles</a></li>
                <li><a href="#down" class="active">About Us</a></li>
            </ul>
           </div>
        </div>

    </div>

    @endsection

</body>
</html>
