<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/login.css')}}">
</head>
<body  style="background-image: url('images/1.1.jpeg')" id="bdy">
    <div class="container" id="container">
        @include('logo1')

        <div class="reg" id="reg">
            <form action="{{route('login.post')}}" method="POST" id="frm">
                @csrf
                @if (session('erorr'))
                <p style="color: black" id="err">{{session('erorr')}}</p>
                @endif
                @if (session('sucsess'))
                <p style="color: black" id="scs">{{session('sucsess')}}</p>
                @endif
                <label for=""  id="lbl"> Login</label>
                <div class="in" id="in"><input type="text" id="t" placeholder="Email" name="Email" required></div>
                <div class="in" id="in"><input type="password" id="t" placeholder="Password" name="Password" required></div>

               <div class="b" id="b">
                <button type="submit" id="btn">Login</button>
               </div>
            </form>
        </div>
    </div>
</body>
</html>
