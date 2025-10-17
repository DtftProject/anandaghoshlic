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
                <a href="tel:9582775555">9582775555</a>
              </li>
              <!--9582775555<br>-->
              <li class="list-inline-item email-s">
                <i class="fa fa-envelope"></i><a href="mailto:customercare@ananda.in">
                  customercare@ananda.in</a>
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
            <li class="nav-item">
              <a href="{{ route('home') }}" class="english">Home</a>
              <!-- <a href="../index.html" class="hindi">मुख्य पृष्ठ</a> -->
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle english" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Know More
              </a>
              <ul class="dropdown-menu ">
                <li><a class="dropdown-item english" href="{{ route('front.aboutus') }}">About Us</a></li>
                <li><a class="dropdown-item english" href="{{ route('front.factory.locator') }}">Factory Locator</a></li>
                <li><a class="dropdown-item english" href="{{ route('front.epr.details') }}">EPR Registration Details</a></li>
                <li><a class="dropdown-item english" href="{{ route('front.milk.procurement') }}">Milk Procurement</a></li>
                <li><a class="dropdown-item english" href="{{ route('front.stores') }}">Ananda Retail</a></li>
                <li><a class="dropdown-item english" href="{{ route('front.gaushala') }}">Ananda Farms</a></li>



              </ul>
              <!-- <a class="nav-link dropdown-toggle hindi" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">अधिक जानें</a> -->
              <!-- <ul class="dropdown-menu ">
                <li><a class="dropdown-item hindi" href="about_us.html">हमारे बारे में</a></li>
                <li><a class="dropdown-item hindi" href="factory_locator.html">फ़ैक्टरी लोकेटर</a></li>
                <li><a class="dropdown-item hindi" href="milk_procurement.html">दूध की खरीद</a></li>
                <li><a class="dropdown-item hindi" href="../epr-registration-details.html">EPR पंजीकरण विवरण</a></li>
                <li><a class="dropdown-item hindi" href="our_stores.html">हमारे स्टोर</a></li>
                <li><a class="dropdown-item hindi" href="gaushala.html">आनंदा Farms</a></li>

              </ul> -->
            </li>










            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle english" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Products
              </a>

              <ul class="dropdown-menu">
                  <li class="position-relative">
                    <!-- Main Category -->
                    <!-- <a class="dropdown-item english newSubmenu" href="https://ananda.in/website/subcategories?id=26"> -->
                    <a class="dropdown-item english" href="http://127.0.0.1:8000/categories/fresh">
                      Fresh                      <!-- <img src="https://cdn-icons-png.flaticon.com/512/271/271228.png" alt="" class="arrow-down"> -->
                    </a>

                    <!-- Subcategory List -->
                    <ul class="subCategoryList" style="display: none;">
                      <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="productsc5b2.html?id=66">
                              Ananda Paneer                            </a>


                            <!-- Child Category List -->
                            <!-- <ul class="childCategoryList" style="display: none;">
                                                                <li>
                                    <a class="dropdown-item dropdown-sub-submenu" href="https://ananda.in/website/products?id=66">
                                      Cow Paneer                                    </a>
                                  </li>
                                                          </ul> -->
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products76a2.html?id=72">
                              Ananda Rabdi                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products8431.html?id=73">
                              Ananda Dahi                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products23df.html?id=74">
                              Ananda Chaach                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products1a6a.html?id=75">
                              Ananda Lassi                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="productsd575.html?id=89">
                              Ananda Tofu                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products02b6.html?id=93">
                              Ananda Milk                             </a>
                                            </li>


                            </ul>
            </li>
            

                  <li class="position-relative">
                    <!-- Main Category -->
                    <!-- <a class="dropdown-item english newSubmenu" href="https://ananda.in/website/subcategories?id=27"> -->
                    <a class="dropdown-item english" href="subcategories3773.html?id=27">
                      Ambient                      <!-- <img src="https://cdn-icons-png.flaticon.com/512/271/271228.png" alt="" class="arrow-down"> -->
                    </a>

                    <!-- Subcategory List -->
                    <ul class="subCategoryList" style="display: none;">
                      <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products4f62.html?id=70">
                              Ananda Ghee                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products475d.html?id=71">
                              Ananda Butter                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="productse27e.html?id=76">
                              Flavoured Milk (PP Bottle)                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products2815.html?id=80">
                              Ananda Jalz Water                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products5ea1.html?id=81">
                              Ananda Sugar                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products9dbc.html?id=84">
                              Ananda Besan                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products2c6d.html?id=86">
                              Ananda Idli Dosa Batter                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products1398.html?id=87">
                              Ananda Paneer Bhurji                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products3234.html?id=90">
                              Ananda Cream                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="productse8ec.html?id=91">
                              Ananda Sweets                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="productsf3bc.html?id=92">
                              Ananda Oil                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="productse783.html?id=94">
                              Milk (UHT)                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="productsb510.html?id=135">
                              Ananda Rusk                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products7567.html?id=137">
                              Ananda Premium Boondi                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="productsa2ea.html?id=139">
                              Ananda Paneer Spread                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products374c.html?id=141">
                              Ananda Tin Paneer                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products4238.html?id=142">
                              Ananda Milkshake                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="productse935.html?id=143">
                              Ananda Pure Power                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="productse106.html?id=144">
                              Ananda Badam Milk                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products39d7.html?id=145">
                              Ananda Khoya                            </a>
                                            </li>
              <li class="subCategory hidden" style="display: none;">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products651a.html?id=147">
                              Ananda Skimmed Milk Powder                            </a>
                                            </li>


                              <li>
                  <a href="subcategories.html" class="dropdown-item viewMoreSubcategories english">View More</a>
                </li>
                            </ul>
            </li>

                  <li class="position-relative">
                    <!-- Main Category -->
                    <!-- <a class="dropdown-item english newSubmenu" href="https://ananda.in/website/subcategories?id=28"> -->
                    <a class="dropdown-item english" href="subcategories1434.html?id=28">
                      Frozen                      <!-- <img src="https://cdn-icons-png.flaticon.com/512/271/271228.png" alt="" class="arrow-down"> -->
                    </a>

                    <!-- Subcategory List -->
                    <ul class="subCategoryList" style="display: none;">
                      <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products7845.html?id=85">
                              Ananda Soya Chaap                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products0641.html?id=88">
                              Ananda Peas                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products37bf.html?id=140">
                              Ananda Sweet Corn                            </a>
                                            </li>
              <li class="subCategory">                          <!-- Subcategory -->
                                                      <a class="dropdown-item dropdown-sub-submenu english" href="products0985.html?id=146">
                              Ananda Mix Vegetables                            </a>
                                            </li>


                            </ul>
            </li>



                    </ul>








          <!--<ul class="dropdown-menu">
                                                    <li class="position-relative new-side">
                    <a class="dropdown-item english " href="javascript:void(0)" data-id="26">
                      Fresh                    </a>

                    <ul class="dropdown-submenu dropdown-menu subCategoryList" data-category-id="26" >
                                              <li>
                          <a href="https://ananda.in/website/products?id=26" class="dropdown-item">
                            Ananda Paneer                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=26" class="dropdown-item">
                            Ananda Rabdi                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=26" class="dropdown-item">
                            Ananda Dahi                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=26" class="dropdown-item">
                            Ananda Chaach                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=26" class="dropdown-item">
                            Ananda Lassi                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=26" class="dropdown-item">
                            Ananda Tofu                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=26" class="dropdown-item">
                            Ananda Milk                           </a>
                        </li>
                                          </ul>
                  </li>
                                                    <li class="position-relative new-side">
                    <a class="dropdown-item english " href="javascript:void(0)" data-id="27">
                      Ambient                    </a>

                    <ul class="dropdown-submenu dropdown-menu subCategoryList" data-category-id="27" >
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Ghee                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Butter                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Flavoured Milk (PP Bottle)                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Jalz Water                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Sugar                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Besan                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Idli Dosa Batter                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Paneer Bhurji                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Cream                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Sweets                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Oil                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Milk (UHT)                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Rusk                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Premium Boondi                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Paneer Spread                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Tin Paneer                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Milkshake                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Pure Power                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Badam Milk                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Khoya                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=27" class="dropdown-item">
                            Ananda Skimmed Milk Powder                          </a>
                        </li>
                                          </ul>
                  </li>
                                                    <li class="position-relative new-side">
                    <a class="dropdown-item english " href="javascript:void(0)" data-id="28">
                      Frozen                    </a>

                    <ul class="dropdown-submenu dropdown-menu subCategoryList" data-category-id="28" >
                                              <li>
                          <a href="https://ananda.in/website/products?id=28" class="dropdown-item">
                            Ananda Soya Chaap                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=28" class="dropdown-item">
                            Ananda Peas                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=28" class="dropdown-item">
                            Ananda Sweet Corn                          </a>
                        </li>
                                              <li>
                          <a href="https://ananda.in/website/products?id=28" class="dropdown-item">
                            Ananda Mix Vegetables                          </a>
                        </li>
                                          </ul>
                  </li>

                <li>
                  <hr class="dropdown-divider">
                </li>

                <li><a class="dropdown-item english" href="https://ananda.in/website/categories">View More</a></li>
              </ul>-->


          <!--<a class="dropdown-item" href="https://ananda.in/website/guruji_details?edit_id=1">-->


          <!-- <a class="nav-link dropdown-toggle hindi" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            उत्पाद
          </a> -->

          <ul class="dropdown-menu">

              <li class="position-relative">
                <!-- Main Category -->
                <!-- <a class="dropdown-item english newSubmenu" href="https://ananda.in/website/subcategories?id=26"> -->
                <!-- <a class="dropdown-item hindi" href="subcategories3162.html?id=26">
                  ताजा
                </a> -->

                <!-- Subcategory List -->
                <ul class="subCategoryList" style="display: none;">
                  <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="productsc5b2.html?id=66">
                          आनंद पनीर                        </a> -->


                        <!-- Child Category List -->
                        <!-- <ul class="childCategoryList" style="display: none;">
                                                                <li>
                                    <a class="dropdown-item dropdown-sub-submenu" href="https://ananda.in/website/products?id=66">
                                      Cow Paneer                                    </a>
                                  </li>
                                                          </ul> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products76a2.html?id=72">
                          आनंद रबडी                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products8431.html?id=73">
                          आनंद दही                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products23df.html?id=74">
                          आनंद चास                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products1a6a.html?id=75">
                          आनंद लस्सी                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="productsd575.html?id=89">
                          आनंद टोफू                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products02b6.html?id=93">
                          दूध (पाउच)                        </a> -->
                                    </li>


                    </ul>
          </li>

              <li class="position-relative">
                <!-- Main Category -->
                <!-- <a class="dropdown-item english newSubmenu" href="https://ananda.in/website/subcategories?id=27"> -->
                <a class="dropdown-item hindi" href="subcategories3773.html?id=27">
                  व्यापक                  <!-- <img src="https://cdn-icons-png.flaticon.com/512/271/271228.png" alt="" class="arrow-down"> -->
                </a>

                <!-- Subcategory List -->
                <ul class="subCategoryList" style="display: none;">
                  <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products4f62.html?id=70">
                          आनंद घी                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products475d.html?id=71">
                          आनंद मक्खन                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="productse27e.html?id=76">
                          स्वाद दूध (पालतू बोतल)                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products2815.html?id=80">
                          आनंद जलज जल                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products5ea1.html?id=81">
                          आनंद शुगर                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products9dbc.html?id=84">
                          आनंद बेसन                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products2c6d.html?id=86">
                          आनंद इडली डोसा बैटर                        </a> -->
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products1398.html?id=87">
                          आनंद पनीर भुर्जी                        </a> -->
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products3234.html?id=90">
                          आनंद क्रीम                        </a> -->
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="productse8ec.html?id=91">
                          आनंद स्वीट्स                        </a> -->
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="productsf3bc.html?id=92">
                          आनंद तेल                        </a> -->
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="productse783.html?id=94">
                          दूध (टेट्रा)                        </a> -->
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="productsb510.html?id=135">
                          अनंदा  रस्क                        </a> -->
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products7567.html?id=137">
                          प्रीमियम बूंदी                        </a> -->
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <a class="dropdown-item dropdown-sub-submenu hindi" href="productsa2ea.html?id=139">
                          Ananda Paneer Spread                        </a>
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <a class="dropdown-item dropdown-sub-submenu hindi" href="products374c.html?id=141">
                          Ananda Tin Paneer                        </a>
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <a class="dropdown-item dropdown-sub-submenu hindi" href="products4238.html?id=142">
                          Ananda Milkshake                        </a>
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <a class="dropdown-item dropdown-sub-submenu hindi" href="productse935.html?id=143">
                          Ananda Pure Power                        </a>
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <a class="dropdown-item dropdown-sub-submenu hindi" href="productse106.html?id=144">
                          Ananda Badam Milk                        </a>
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <a class="dropdown-item dropdown-sub-submenu hindi" href="products39d7.html?id=145">
                          Ananda Khoya                        </a>
                                    </li>
          <li class="subCategory hidden" style="display: none;">                      <!-- Subcategory -->
                                              <a class="dropdown-item dropdown-sub-submenu hindi" href="products651a.html?id=147">
                          Ananda Skimmed Milk Powder                        </a>
                                    </li>


                      <li>
              <!-- <a href="subcategories.html" class="dropdown-item viewMoreSubcategories hindi">
                और देखें</a> -->
            </li>
                    </ul>
          </li>

              <li class="position-relative">
                <!-- Main Category -->
                <!-- <a class="dropdown-item english newSubmenu" href="https://ananda.in/website/subcategories?id=28"> -->
                <!-- <a class="dropdown-item hindi" href="subcategories1434.html?id=28">
                  जमा हुआ
                </a> -->

                <!-- Subcategory List -->
                <ul class="subCategoryList" style="display: none;">
                  <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products7845.html?id=85">
                          आनंद सोया चाप                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <!-- <a class="dropdown-item dropdown-sub-submenu hindi" href="products0641.html?id=88">
                          आनंद मटर                        </a> -->
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <a class="dropdown-item dropdown-sub-submenu hindi" href="products37bf.html?id=140">
                          Ananda Sweet Corn                        </a>
                                    </li>
          <li class="subCategory">                      <!-- Subcategory -->
                                              <a class="dropdown-item dropdown-sub-submenu hindi" href="products0985.html?id=146">
                          Ananda Mix Vegetables                        </a>
                                    </li>


                    </ul>
          </li>



                 </ul>


        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle english" href="#"  role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Media
          </a>
          <ul class="dropdown-menu ">
            <li><a class="dropdown-item english" href="{{ route('front.events') }}">Events</a></li>
            <li><a class="dropdown-item english" href="{{ route('front.media') }}">Press Release</a></li>
            <li><a class="dropdown-item english" href="{{ route('front.awards') }}">Awards</a></li>
            <li><a class="dropdown-item english" href="{{ route('front.portfolio_category') }}">Gallery</a></li>
            <li><a class="dropdown-item english" href="{{ route('front.blog') }}">Blog</a></li>
          </ul>
          <!-- <a class="nav-link dropdown-toggle hindi" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            मिडिया
          </a> -->
          <ul class="dropdown-menu ">
            <!-- <li><a class="dropdown-item hindi" href="events.html">कार्यक्रम / आयोजन</a></li>
            <li><a class="dropdown-item hindi" href="media_coverage.html">प्रेस विज्ञप्ति</a></li>
            <li><a class="dropdown-item hindi" href="awards.html">पुरस्कार</a></li>
            <li><a class="dropdown-item hindi" href="portfolio_category.html">गैलरी</a></li>
            <li><a class="dropdown-item hindi" href="blog.html">ब्लॉग</a></li> -->



          </ul>
        </li>

        <li class="nav-item">
          <a href="{{ route('front.recipes') }}" class="english">Ananda TV</a>
          <!-- <a href="recipes.html" class="hindi">आनंद टीवी</a>
        </li> -->

        <li class="nav-item dropdown d-none">
          <a class="nav-link dropdown-toggle english" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Ananda TV
          </a>
          <ul class="dropdown-menu ">
                                        <li><a class="dropdown-item english" href="recipes681a.html?id=1">Celebration Special </a></li>

                                        <li><a class="dropdown-item english" href="recipesd61c.html?id=5">Main Course </a></li>

                                        <li><a class="dropdown-item english" href="recipes3a9f.html?id=6">Something Snacky </a></li>

                                        <li><a class="dropdown-item english" href="recipes8803.html?id=7">Summer Drink </a></li>

                                        <li><a class="dropdown-item english" href="recipesc3c9.html?id=8">Starters </a></li>

                                        <li><a class="dropdown-item english" href="recipes5255.html?id=9">Dessert </a></li>


            <li>
              <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item english" href="recipe_categories.html">View More</a></li>


          </ul>
          <!-- <a class="nav-link dropdown-toggle hindi d-none" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            आनंद टीवी
          </a> -->
          <ul class="dropdown-menu ">
                                        <!-- <li><a class="dropdown-item hindi" href="recipes681a.html?id=1"> उत्सव विशेष </a></li>

                                        <li><a class="dropdown-item hindi" href="recipesd61c.html?id=5"> मेन कोर्स </a></li>

                                        <li><a class="dropdown-item hindi" href="recipes3a9f.html?id=6">कुछ नमकीन </a></li>

                                        <li><a class="dropdown-item hindi" href="recipes8803.html?id=7">सूप सलाद </a></li>

                                        <li><a class="dropdown-item hindi" href="recipesc3c9.html?id=8">स्टार्टर </a></li> -->

                                        <!-- <li><a class="dropdown-item hindi" href="recipes5255.html?id=9">Dessert </a></li> -->

                        <li>
              <hr class="dropdown-divider">
            </li>
            <!-- <li><a class="dropdown-item hindi" href="recipe_categories.html">और देखें</a></li> -->
          </ul>
        </li>
        <!-- <li class="nav-item">
              <a href="https://ananda.in/website/recipes" class="english">Recipes</a>
              <a href="https://ananda.in/website/recipes" class="hindi">रेसिपी</a>
            </li> -->







        <li class="nav-item">
          <a href="{{ route('front.contact') }}" class="english">Contact</a>
          <!-- <a href="contact_us.html" class="hindi">संपर्क सूत्र</a> -->
        </li>

        <li class="nav-item">
          <a href="{{ route('front.caloriecalc') }}" class="english">Calorie Calculator</a>
          <!-- <a href="caloriecalc.html" class="hindi">कैलोरी कैलक्यूलेटर</a> -->
        </li>

        <!--<li class="nav-item ">
              <a href="https://ananda.in/website/portfolio_category" class="english">Gallery</a>
              <a href="https://ananda.in/website/portfolio_category" class="hindi">गैलरी</a>

            </li>-->

        <!-- <li class="nav-item m-0">
              <a href="https://ananda.in/website/contact_us" class="sigma_btn-custom">english</a>
            </li> -->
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
