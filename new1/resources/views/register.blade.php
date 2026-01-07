<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('css/register.css')}}">
    <title>Document</title>
</head>
<body   style="background-image: url('images/1.2.jpeg')" id="bdy">
    <div class="container" id="container">
        @include('logo')

        <div class="reg" id="reg">


            <form action="{{route('register.post')}}" method="POST" id="frm">
                @csrf
                @if(session('sucsess'))
                <p id="scs" style="color: black">{{ session('sucsess') }}</p>
                @endif

                @if(session('erorr'))
                <p id="err" style="color: black">{{ session('erorr') }}</p>
                @endif
                <label for=""  id="lbl"> Register</label>
                <div class="in"  id="in"><input type="text" id="t" placeholder="First name" name="First_name" required></div>
                <div class="in" id="in"><input type="text" id="t" placeholder="Last name" name="Last_name" required required></div>
                <div class="in" id="in"><input type="number" id="t" placeholder="Age" name="Age" minlength="1"></div>
                <div class="in" id="in"> <select name="Gender" id="t" required>
                    <option value="">Select gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select></div>
                <div class="in" id="in"><input type="text" id="t" placeholder="Address" name="Address" minlength="10" required></div>
                <div class="in" id="in"><input type="num" id="t" placeholder="Phone" name="Phone" maxlength="10" required></div>
                <div class="in" id="in"><input type="email" id="t" placeholder="Email" name="Email" required></div>
                <div class="in" id="in"><input type="password" id="t" placeholder="Password" name="Password"  minlength="6" required></div>

               <div class="b" id="b">
                <button type="submit" id="btn">Register</button>
               </div>
            </form>
        </div>
    </div>
</body>
</html>
