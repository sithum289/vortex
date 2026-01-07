<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/index.css')}}">
</head>
<body style="background-image: url('images/indexp.jpeg')" id="bdy">
    <div class="container">
        <div class="form_container" id="form_container">


               <form action="" id="form1">
                <div id="head">
                    <h1>welcome to vortex</h1>
                </div>

                <div id="lgbtn">
                    <button id="lg"  type="button">login</button>
                </div>

                <div>
                    <h3 id="sign">Are you want to <a href="{{url('register')}}">sign up?</a></h3>
                </div>

               </form>

        </div>
       </div>

   <script>
    const loginurl = "{{url('login')}}";
   </script>
   <script src="{{asset('js/index.js')}}" ></script>

</body>
</html>
