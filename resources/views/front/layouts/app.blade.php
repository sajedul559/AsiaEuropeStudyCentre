<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>{{ config('settings.general.site_title') }}</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="electric products, Kolielectricproducts, electrical supplies, electrical equipment, wiring accessories, power distribution, lighting solutions, electrical safety, circuit breakers, electrical connectors, electric cables, electrical installation, industrial electrical products, residential electrical products, commercial electrical products" name="keywords">

        <meta content="Kolielectricproducts offers a wide range of high-quality electrical supplies and equipment, including wiring accessories, power distribution solutions, lighting products, and safety devices for residential, commercial, and industrial applications." name="description">


        <link rel="icon" type="image/png" href="{{ asset('assets') }}/frontend/img/favicon.jpg">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Saira:wght@500;600;700&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        {{-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"> --}}

        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href=" {{ asset('assets') }}/frontend/lib/animate/animate.min.css" rel="stylesheet">
        <link href=" {{ asset('assets') }}/frontend/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

        <!-- Customized Bootstrap Stylesheet -->
        <link href="{{ asset('assets') }}/frontend/css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="{{ asset('assets') }}/frontend/css/style.css" rel="stylesheet">

       
    </head>

    <body>
        <!-- Spinner Start -->
        {{-- <div id="spinner" class="show position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-grow text-primary" role="status"></div>
        </div> --}}
        <!-- Spinner End -->

        <!-- Topbar Start -->
        {{-- <div class="container-fluid  py-2 d-none d-md-flex" style="">
            <div class="container">
                <div class="d-flex justify-content-between topbar">
                    <div class="top-info">
                        <small class="me-3 "><a href="#"><i class="fas fa-map-marker-alt me-2" ></i></a> {{ config('settings.general.store_address') }}</small>
                        <small class="me-3 "><a href="#"><i class="fas fa-envelope me-2" ></i></a>{{ config('settings.general.email') }}</small>
                        <small class="me-3 "><a href="#"><i class="fas fa-phone me-2" ></i></a>{{ config('settings.general.store_mobile') }}</small>
                    </div>
                    <div class="top-link">
                        <a href="{{  config('settings.midea_settings.facebook') }}" target="_blank" class="socialicon-bg nav-fill btn btn-sm-square rounded-circle"><i class="fab fa-facebook-f text-black"></i></a>
                        <a href="{{  config('settings.midea_settings.linkedin') }}" target="_blank" class="socialicon-bg nav-fill btn btn-sm-square rounded-circle"><i class="fab fa-twitter text-black"></i></a>
                        <a href="{{  config('settings.midea_settings.instagram') }}" target="_blank" class="socialicon-bg nav-fill btn btn-sm-square rounded-circle"><i class="fab fa-instagram text-black"></i></a>
                        <a href="{{  config('settings.midea_settings.twitter') }}" target="_blank" class="socialicon-bg nav-fill btn btn-sm-square rounded-circle me-0"><i class="fab fa-linkedin-in text-black"></i></a>
                    </div>
                </div>
            </div>
        </div> --}}
        <!-- Topbar End -->

        <!-- Navbar Start -->
        @include('front.partials._navbar')

        <!-- Navbar End -->

        <!-- Carousel Start -->
        {{-- @include('front.partials._slider') --}}
        @if (Route::currentRouteName() == 'home')
            @include('front.partials._slider')
        @endif

         <!--Main Start-->
         <main>
            @yield('content')

           
        </main>
        <!--Main End-->
        <!-- Carousel End -->

       


        <!-- Footer Start -->
       
        <!-- Footer End -->
        @include('front.partials._footer')

        <!-- Back to Top -->
        {{-- <a href="#" class="btn goto-top-btn btn-square rounded-circle back-to-top"><i class="fa fa-arrow-up text-white"></i></a> --}}

        
        <!-- JavaScript Libraries -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src=" {{ asset('assets') }}/frontend/lib/wow/wow.min.js"></script>
        <script src=" {{ asset('assets') }}/frontend/lib/easing/easing.min.js"></script>
        <script src=" {{ asset('assets') }}/frontend/lib/waypoints/waypoints.min.js"></script>
        <script src=" {{ asset('assets') }}/frontend/lib/owlcarousel/owl.carousel.min.js"></script>

        <!-- Template Javascript -->
        <script src="{{ asset('assets') }}/frontend/js/main.js"></script>



    
    </body>

</html>