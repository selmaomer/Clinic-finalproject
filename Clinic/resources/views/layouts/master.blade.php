<!DOCTYPE html>
<html lang="en">

<head>
@include('layouts.headlinks')
   <title>@yield('title', 'Clinic')</title>
</head>
<body>
  @include('layouts.navbar')
@yield('content')    
     <footer class="container-fluid bg-blue text-white py-3">
        <div class="row gap-2">

            <div class="col-sm order-sm-1">
                <h1 class="h1">About Us</h1>
                <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ipsa nesciunt repellendus itaque,
                    laborum
                    saepe
                    enim maxime, delectus, dicta cumque error cupiditate nobis officia quam perferendis consequatur
                    cum
                    iure
                    quod facere.</p>
            </div>
     <div class="col-sm order-sm-2">
                <h1 class="h1">Links</h1>
                @include('layouts.footer-Links')
            </div>
        </div>
    </footer>
    @include('layouts.scripts')
    </body>
</html>

