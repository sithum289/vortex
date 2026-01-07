<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('css/order.css')}}">
    <title>Document</title>
</head>
<body>

    @extends('lightlg')


    <div class="container" id="container">
        @section('content')
        @include('logo')

        @if(isset($image))
        <div class="selected-image" id="select_image">
            <img src="{{ asset('images/' . $image) }}" id="select_image" alt="Selected Jersey" style="width: 200px; display:none;">
            <div class="in" id="in"> <input type="hidden" name="image" value="{{ $image }}"></div>
        </div>
     @endif

        <div class="reg" id="reg">

            <form action="{{route('order.post')}}" method="POST" id="frm">
                @csrf
                @if (session('erorr'))
                <p style="color: black" id="err">{{session('erorr')}}</p>
                @endif
                @if (session('sucsess'))
                <p style="color: black" id="scs">{{session('sucsess')}}</p>
                @endif

                @if(isset($image))
                <input type="hidden" name="image" value="{{ $image }}">
                @endif
                <label for=""  id="lbl"> Order</label>
                <div class="in"  id="in"><input type="text" id="t" placeholder="First name" name="First_name" required></div>
                <div class="in" id="in"><input type="text" id="t" placeholder="Last name" name="Last_name" required ></div>
                <div class="in" id="in"> <select name="Size" id="t" required>
                    <option value="" id="va">Size</option>
                    <option value="Small" id="va">Small</option>
                    <option value="Medium" id="va">Medium</option>
                    <option value="Large" id="va">Large</option>
                    <option value="XL" id="va">XL</option>
                </select></div>
                <div class="in" id="in"><input type="number" id="t" placeholder="Quantity" name="Quantity" required></div>
                <div class="in" id="in"><input type="text" id="t" placeholder="Address" name="Address" required></div>
                <div class="in" id="in"><input type="num" id="t" placeholder="Phone" name="Phone" minlength="10" maxlength="10" required></div>
                <div class="in" id="in"><input type="email" id="t" placeholder="Email" name="Email" required></div>
               <div class="b" id="b">
                <button type="submit" id="btn">Conform</button>
               </div>
            </form>
            <div class="disc" id="disc">@include('disc')</div>
        </div>
    </div>
    @endsection
</body>
</html>
