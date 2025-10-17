<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- ✅ CSS Files (Bootstrap, Tailwind, custom, etc.) --}}
   <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ion.rangeSlider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/master.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/font-awesome-pro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/css2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}">

     <!-- Google Fonts Link Added Here -->
        <link rel="preconnect" href="https://fonts.googleapis.com/">
        <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&amp;family=Rubik:ital,wght@0,300..900;1,300..900&amp;display=swap" rel="stylesheet">

        <link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">

        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />


        <!-- Link Swiper's CSS -->
        <link rel="stylesheet" href="css/swiper-bundle.min.css" /></div>
    @push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    @endpush

    {{-- ✅ Google Fonts --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>

<body>
  <!-- social navbar start-->
  <div class="header_top">
    <div class="no-container">
      <div class="row align-items-center">
        <div class="col-md-10  col-12 mobile-customer">
          <ul class="top-btn list-inline mb-0">
                                      <li class="list-inline-item phone-top">
                <svg xmlns="http://www.w3.org/2000/svg" width="13px" height="13px" viewBox="0 0 512 512">
                  <path d="M497.4 361.8l-112-48a24 24 0 0 0 -28 6.9l-49.6 60.6A370.7 370.7 0 0 1 130.6 204.1l60.6-49.6a23.9 23.9 0 0 0 6.9-28l-48-112A24.2 24.2 0 0 0 122.6 .6l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.3 24.3 0 0 0 -14-27.6z" fill="#fff" />
                </svg>
                <a href="tel:{{ $settings->phone }}">{{ $settings->phone }}</a>
              </li>
              <li class="list-inline-item email-s">
                <i class="fa fa-envelope"></i><a href="mailto:{{ $settings->email }}">
                  {{ $settings->email }}</a>
              </li>
              <li class="list-inline-item">

                <!-- <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
                        <script type="text/javascript">
                            function googleTranslateElementInit() {
                                setCookie('googtrans', '/en/hi', 1);
                                new google.translate.TranslateElement({ pageLanguage: 'EN', includedLanguages: 'en,hi', layout: google.translate.TranslateElement.InlineLayout.SIMPLE }, 'google_translate_element');
                            }
                            function setCookie(key, value, expiry) {
                                var expires = new Date();
                                expires.setTime(expires.getTime() + (expiry*24*60*60*1000));
                                document.cookie = key + '=' + value + ';expires=' + expires.toUTCString();
                            }
                        </script>
                        <div id="google_translate_element"></div>              </li> -->


          </ul>
        </div>
        <div class="col-md-2  col-12">
          <div class="follow_us">
            <ul>
              <li>
                <a target="_blank" href="https://www.facebook.com/AnandaDairy"><i class="fab fa-facebook-f"></i></a>
              </li>

              <li>
                <a target="_blank" href="https://www.instagram.com/anandadairy/"><i class="fab fa-instagram"></i></a>
              </li>

              <li>
                <a target="_blank" href="https://in.linkedin.com/company/ananda-dairy-i-ltd"><i class="fab fa-linkedin-in"></i></a>
              </li>

              <li>
                <a target="_blank" href="https://x.com/AnandaDairy"><i class="fab fa-square-x-twitter"></i></a>
              </li>


              <li>
                <a target="_blank" href="https://www.youtube.com/channel/UCDZAixz27RM3ZwhC-CXUgBw"><i class="fab fa-youtube"></i></a>
              </li>


            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- social navbar start-->

  <!-- Nvabar start -->
  <header class="sigma_header header-2 can-sticky">
    <div class="no-container">
      <nav class="navbar navbar-expand-lg navbar-light">

        <a class="navbar-brand" href="../index.html">
          <img class="themestek-logo-img standardlogo" alt="Logo" src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" />
          <h5 class="mb-0 english d-none">Ananda</h5>
          <h5 class="mb-0 hindi d-none">आनंदा</h5>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarText">
          <ul class="navbar-nav m-auto mb-2 mb-lg-0 align-items-lg-center">
@foreach($menus as $menu)
    @if($menu->children->count())
        <!-- Dropdown menu -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown{{ $menu->id }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                {{ $menu->title }}
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown{{ $menu->id }}">
                @foreach($menu->children as $child)
                    <li>
                        <a class="dropdown-item" href="{{ url($child->url ?? '#') }}">
                            {{ $child->title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
    @else
        <!-- Single menu -->
        <li class="nav-item">
            <a class="nav-link" href="{{ url($menu->url ?? '#') }}">
                {{ $menu->title }}
            </a>
        </li>
    @endif
@endforeach

          </ul>

        <div class="col-md-1 lang_btn">
          <!-- <label for="language">Select Language:</label> -->
          <div class="contact-btn">
            <div class="arrow-div d-none">
              <select id="language">
                <!-- <option value="hindi" >हिंदी </option> -->
                <option value="english" selected>English </option>
              </select>
            </div>

            <button class="sidebar-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
              <img src="{{ asset('storage/7710488.png') }}" alt="">
            </button>
          </div>


        </div>


        <div class="greateImage">
          <img src="images/index.html" alt="">
        </div>

        </div>

        <button class="sidebar-btn mobile" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
          <img src="{{ asset('storage/7710488.png') }}" alt="">
        </button>
      </nav>
    </div>
  </header>
    @yield('content')
    @include('layouts.footer')
    @include('layouts.scripts')
</body>
</html>
