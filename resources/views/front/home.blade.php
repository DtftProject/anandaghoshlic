@extends('layouts.app')

@section('content')
    {{-- ✅ Banner Section (dynamic) --}}
    <!-- <section id="banner">
        <div class="carousel">
            @foreach($banners as $banner)
                <div class="slide">
                    <img src="{{ asset('storage/banners/' . $banner->image) }}" alt="{{ $banner->title }}">
                    <div class="overlay">
                        <h2>{{ $banner->title }}</h2>
                        <p>{{ $banner->subtitle }}</p>
                        @if($banner->button_text && $banner->button_link)
                            <a href="{{ $banner->button_link }}" class="btn">{{ $banner->button_text }}</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
                <div class="container">
                    <div class="bd-features__item-wrapper pt-80 pb-10">
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-6">
                                <div class="bd-features__item text-center mb-60 aos-init aos-animate" data-aos="fade-right">
                                    <div class="bd-features__icon new">
                                        <img src="{{ asset('storage/icon1.jpg') }}" alt="Image Not Available">
                                    </div>
                                    <div class="bd-features__content">
                                        <h3>Purity of Thought</h3>
                                        <p>Pure thoughts, pure milk—Ananda delivers goodness in every drop!</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-6">
                                <div class="bd-features__item text-center mb-60">
                                    <div class="bd-features__icon new">
                                        <img src="{{ asset('storage/icon1.jpg') }}" alt="Image Not Available">
                                    </div>
                                    <div class="bd-features__content">
                                        <h3>Purity of Action</h3>
                                        <p>Not just milk, but a commitment—Ananda ensures purity in every action!</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-12">
                                <div class="bd-features__item text-center mb-60 aos-init aos-animate" data-aos="fade-left">
                                    <div class="bd-features__icon new">
                                        <img src="{{ asset('storage/icon1.jpg') }}" alt="Image Not Available">
                                    </div>
                                    <div class="bd-features__content">
                                        <h3>Purity of Deliverance</h3>
                                        <p>Pure in promise, pure in taste—Ananda delivers goodness without a waste!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    </section> -->
            <!--features-section-->


             <section>
            <!-- Swiper -->
            <div class="swiper homeBannerSwiper">
                <div class="swiper-wrapper">

 @foreach($banners as $banner)
                    <div class="swiper-slide">
                        <div class="swiperBanner">
                            <div class="swiperContainer col-8">
                                <div class="swiperHead col-lg-6 col-12">
                                    <!-- <div class="swiperSubTitle">Welcome to our dairy farm</div> -->
                                    <div class="swiperTitle">{{ $banner->title }}</div>
                                    <div class="swiperPara">
                                        <h4><strong>{{ $banner->subtitle }}</strong></h4></div>
                                    <div class="swiperBtn d-none">
                                        <a href="categories.html">
                                            <button>OUR PRODUCT</button>
                                        </a>
                                        <a href="about_us.html">
                                            <button>ABOUT US</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiperBannerBg "
                            style="background:url('{{ asset('storage/banners/' . $banner->image) }}')">

                                <div class="swiperOverlay">
                                </div>
                            </div>
                        </div>
                    </div>
                               @endforeach

                </div>
            </div>
        </section>

        <section class="bd-features__area" style="background-image: url('../../developmentalphawizz.com/ananda/ananda-template-2/assets/img/bg/section-bg.html');">
            <div class="bd-features__wrapper">
                <div class="bd-features__top d-none">
                    <span>

            </span>
                    <img class="bd-features__top-icon" src="../../developmentalphawizz.com/ananda/uploads/66d3215f900a1.html" alt="features-cow-icon">
                    <!--<video class="bd-features__top-icon" loop muted autoplay playsinline preload="metadata" src="https://cdnl.iconscout.com/lottie/premium/thumb/cow-animated-icon-download-in-lottie-json-gif-static-svg-file-formats--animal-farm-cattle-bull-pack-icons-9108650.mp4"></video>-->
                </div>
                <div class="container">
                    <div class="bd-features__item-wrapper pt-80 pb-10">
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-6">
                                <div class="bd-features__item text-center mb-60 aos-init aos-animate" data-aos="fade-right">
                                    <div class="bd-features__icon new">
                                        <img src="{{ asset('storage/icon1.jpg') }}" alt="Image Not Available">
                                    </div>
                                    <div class="bd-features__content">
                                        <h3>Purity of Thought</h3>
                                        <p>Pure thoughts, pure milk—Ananda delivers goodness in every drop!</p>
                                        <!-- <a class="customButton" href="#">Read More</a> -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-6">
                                <div class="bd-features__item text-center mb-60">
                                    <div class="bd-features__icon new">
                                        <img src="{{ asset('storage/icon1.jpg') }}" alt="Image Not Available">
                                    </div>
                                    <div class="bd-features__content">
                                        <h3>Purity of Action</h3>
                                        <p>Not just milk, but a commitment—Ananda ensures purity in every action!</p>
                                        <!-- <a class="customButton" href="#">Read More</a> -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-12">
                                <div class="bd-features__item text-center mb-60 aos-init aos-animate" data-aos="fade-left">
                                    <div class="bd-features__icon new">
                                        <img src="{{ asset('storage/icon1.jpg') }}" alt="Image Not Available">
                                    </div>
                                    <div class="bd-features__content">
                                        <h3>Purity of Deliverance</h3>
                                        <p>Pure in promise, pure in taste—Ananda delivers goodness without a waste!</p>
                                        <!-- <a class="customButton" href="#">Read More</a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--features-section-end-->

        <!-- CHAIRMAN SECTION START HERE -->
        <section class="chairman-new-section" style="display:none">
            <div class="chairmanSecttion">
                <div class="container chairmanContainer">
                    <div class="chairmanImg col-lg-6">
                        <img src="images/67a97d7ad8c9a.png" alt="chairman" class="chairman-img">
                        <img class="anandaChairmImg" src="/charo-3.html" alt="">
                    </div>
                    <div class="chairmanHead col-lg-6">
                        <div class="chairmanTitle">Chairman's Message </div>
                        <div class="chairmanParaContainer">
                            <div class="chairmanPara">
                                <p><strong>From humble beginnings to a distinctive position in the market, Ananda leads by example. A warm welcome to Ananda! Embarking on a journey of success requires leadership, preparedness, foresight, and strategy—essential elements that pave the way for growth and high-quality operations.</strong></p>
                                <p><strong>In the dairy industry, every drop of milk acts as a pivotal force, tilting the balance of life toward health and fitness. Ananda is committed to offering consumers pure milk, ensuring that each drop reflects our dedication to quality. As the dairy industry has evolved in India, so have the standards of production, and Ananda remains at the forefront by sticking to the principles of purity and using 100% natural ingredients.</strong></p>
                                <p><strong>Ananda doesn’t just focus on quality products; it is also dedicated to the greater good. By creating employment opportunities and supporting local farmers, Ananda fosters community development and sustainability. This commitment not only strengthens the local economy but also ensures that the milk supplied is sourced ethically and responsibly.</strong>
                                    <br>&nbsp;</p>
                                <h2><br><strong>Dr. Radhey Shyam Dixit</strong></h2></div>

                        </div>
                        <div class="chairmanBtn"><a class="customButton" href="contact_us.html">GET IN TOUCH</a></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CHAIRMAN SECTION END HERE -->

        <!--about-section-->
        <section class="about-tab-section py-5" style="display: none;">
            <div class="container">
                <div class="row align-items-start">

                    <div class="col-lg-5">

                        <div class="aboutImgContainer">
                            <div class="aboutImg">
                                <img src="images/67a75f47995a9.png" alt="">
                            </div>
                            <div class="aboutImgTextContainer">
                                <div class="aboutImgDiv">
                                    <div class="aboutImgTitle "><span class="counter-run" data-target="250000+">0</span></div>
                                    <div class="aboutImgText">Farmers</div>
                                </div>
                                <div class="aboutImgDiv2">

                                </div>
                                <div class="aboutImgDiv3">
                                    <div class="aboutImgTitle "><span class="counter-run" data-target="5000+">0</span></div>
                                    <div class="aboutImgText">VLCs</div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-7">
                        <ul class="nav nav-pills about-nav aos-init aos-animate" id="myTab" role="tablist" data-aos="fade-down" data-aos-duration="2000">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-1" data-bs-toggle="tab" data-bs-target="#tab-content-1" type="button" role="tab" aria-controls="tab-content-1" aria-selected="true">
                                    1989-1999 </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-2" data-bs-toggle="tab" data-bs-target="#tab-content-2" type="button" role="tab" aria-controls="tab-content-2" aria-selected="false">
                                    2000-2005 </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-3" data-bs-toggle="tab" data-bs-target="#tab-content-3" type="button" role="tab" aria-controls="tab-content-3" aria-selected="false">
                                    2005-2010 </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-4" data-bs-toggle="tab" data-bs-target="#tab-content-4" type="button" role="tab" aria-controls="tab-content-4" aria-selected="false">
                                    2010-2015 </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-5" data-bs-toggle="tab" data-bs-target="#tab-content-5" type="button" role="tab" aria-controls="tab-content-5" aria-selected="false">
                                    2015-2019 </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-8" data-bs-toggle="tab" data-bs-target="#tab-content-8" type="button" role="tab" aria-controls="tab-content-8" aria-selected="false">
                                    2019-2025 </button>
                            </li>
                        </ul>

                        <div class="tab-content about-tab aos-init aos-animate" id="myTabContent" data-aos="fade-up" data-aos-duration="2000">
                            <div class="tab-pane show active" id="tab-content-1" role="tabpanel" aria-labelledby="tab-1" tabindex="0">
                                <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                                <h1 class="mb-4">Ananda group started from Siyana, Bulandshahar(UP) plant on 15th Nov 1989</h1>
                                <p class="mb-4">It all began with our Siyana factory in Bulandshahr in 1989, when the company was set up by our visionary Chairman, Dr. Radhey Shyam Dixit, during Phase-III of Operation Flood, which is also known as the White Revolution
                                    of India. The success of Operation Flood is also known to have made India the largest milk-producing country in the world. Ananda started its journey from Siyana Factory on 15th Nov 1989 and Birth Date of “Ananda Group”</p>

                            </div>
                            <div class="tab-pane fade" id="tab-content-2" role="tabpanel" aria-labelledby="tab-2" tabindex="0">
                                <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                                <h1 class="mb-4">Ananda retail business</h1>
                                <p class="mb-4"> Incorporation of Ananda Agro Retail Business came on 8th July 2003 and incorporation date of Ananda Dairy Foods P. Ltd came on 27th July 2004</p>

                            </div>
                            <div class="tab-pane fade" id="tab-content-3" role="tabpanel" aria-labelledby="tab-3" tabindex="0">
                                <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                                <h1 class="mb-4">Ananda on a growth ladder</h1>
                                <p class="mb-4">For FY 2007-2008, we achieved a turnover of 100 Cr. This was after the Birth of the “Dairy India” Brand and the takeover of Dairy India P. Ltd in 2008. Ananda Dairy achieved 200 Cr Turnover in FY 2009-10</p>

                            </div>
                            <div class="tab-pane fade" id="tab-content-4" role="tabpanel" aria-labelledby="tab-4" tabindex="0">
                                <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                                <h1 class="mb-4">Launched Ananda Express Paneer Salesforce in Delhi/NCR</h1>
                                <p class="mb-4">Ananda achieved 300 Cr Turnover in FY 2011-12. We launched Ananda Express Paneer Salesforce in Delhi/NCR on 1st June 2012. The Birth of the “G+” Brand happened especially for Retail Business on 10th Sept 2012. We launched
                                    product “T20”, especially for the Tea segment in Sept 2012. 2014 marked the launch of Ananda Express in Lucknow City. In FY 2013-14, we achieved a turnover of 700 Cr.</p>

                            </div>
                            <div class="tab-pane fade" id="tab-content-5" role="tabpanel" aria-labelledby="tab-5" tabindex="0">
                                <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                                <h1 class="mb-4">Ananda Foundation &amp; Nanda Cattle Feed Plant</h1>
                                <p class="mb-4">We reached a new milestone in 2017 by manufacturing and supplying over 50 products, and our well-monitored milk-processing centers have increased their capacity to handle 16 lakh liters of milk per day. With over 10 lakh
                                    liters per day of milk collected from more than 2.5 lakh farmers in more than 5000 village societies, we cater to the dairy needs of our increasing client base. We have 32 chilling centres that ensure that milk is kept
                                    safe for a long time before it goes to the nearest processing centre. Over the years, we’ve launched an ever-growing range of initiatives to source sustainable supplies of fresh, pure, and nutritious products directly
                                    from the farm – a sentiment close to Ananda Group’s heart. Ananda Group Turnover in FY 2017-18 is worth 1725 Crore.</p>

                            </div>
                            <div class="tab-pane fade" id="tab-content-8" role="tabpanel" aria-labelledby="tab-8" tabindex="0">
                                <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                                <h1 class="mb-4">Guinness World Record</h1>
                                <p class="mb-4">In 2025, Ananda created history by achieving Guinness World Record in making the world's largest paneer slab. In 2023, Ananda Dairy was honored with the &quot;Best Quality Dairy Products&quot; award at the Global Achievement
                                    Awards organized by Topnotch Foundation. Ananda Dairy inaugurated its fifth milk processing plant in Raebareli, Uttar Pradesh, enhancing its production capacity. </p>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!--about-section-ends-->


        <section class="real-review-section">
            <div class="container">
                <div class="section-title text-center">
                    <p class="subtitle d-none">Our Reviews</p>
                    <h4 class="title black real-review">Real people. Real Reviews.</h4>
                </div>


                <div id="testimonial-carousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">



                        <div class="carousel-item active">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12">
                                    <div class="flip-card-wrapper wrapper-card-class">
                                        <div class="testimonials-flip-box">
                                            <div class="testimonials-flip-box-inner">
                                                <div class="testimonials-flip-box-front image-wrapper">
                                                    <!-- <img src="https://ananda.in/assets2/img/ananda-besan-review.png" loading="lazy" alt="Front image 1" style="width: 100%; height: 100%; border-radius:15px;"> -->


                                                    <video width="100%" height="100%" controls>
                                                        <source src="{{ asset('storage/home/67ee090918f73.mp4') }}"  type="video/mp4"> Your browser does not support the video tag.
                                                    </video>




                                                    <h2 class="heading"></h2>
                                                    <img src="images/review-bottom.png" loading="lazy" alt="Front image 1" class="milk-img">
                                                </div>
                                                <div class="testimonials-flip-box-back image-wrapper">
                                                    <!-- <img src="https://ananda.in/assets2/img/anand-besan-back.png" loading="lazy" alt="Back image 1" style="width: 100%; height: 100%; border-radius:15px;"> -->

                                                    <video width="100%" height="100%" class="flipVideo" controls>
                                                        <source src="{{ asset('storage/home/67ee090918f73.mp4') }}" type="video/mp4"> Your browser does not support the video tag.
                                                    </video>
                                                    <h2 class="heading"></h2>
                                                    <p class="back-text"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12">
                                    <div class="flip-card-wrapper wrapper-card-class">
                                        <div class="testimonials-flip-box">
                                            <div class="testimonials-flip-box-inner">
                                                <div class="testimonials-flip-box-front image-wrapper">
                                                    <!-- <img src="https://ananda.in/assets2/img/ananda-besan-review.png" loading="lazy" alt="Front image 1" style="width: 100%; height: 100%; border-radius:15px;"> -->


                                                    <video width="100%" height="100%" controls>
                                                        <source src="{{ asset('storage/home/67ee0935d5a80.mp4') }}" type="video/mp4"> Your browser does not support the video tag.
                                                    </video>




                                                    <h2 class="heading"></h2>
                                                    <img src="images/review-bottom.png" loading="lazy" alt="Front image 1" class="milk-img">
                                                </div>
                                                <div class="testimonials-flip-box-back image-wrapper">
                                                    <!-- <img src="https://ananda.in/assets2/img/anand-besan-back.png" loading="lazy" alt="Back image 1" style="width: 100%; height: 100%; border-radius:15px;"> -->

                                                    <video width="100%" height="100%" class="flipVideo" controls>
                                                        <source src="{{ asset('storage/home/67ee0935d5a80.mp4') }}" type="video/mp4"> Your browser does not support the video tag.
                                                    </video>
                                                    <h2 class="heading"></h2>
                                                    <p class="back-text"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12">
                                    <div class="flip-card-wrapper wrapper-card-class">
                                        <div class="testimonials-flip-box">
                                            <div class="testimonials-flip-box-inner">
                                                <div class="testimonials-flip-box-front image-wrapper">
                                                    <!-- <img src="https://ananda.in/assets2/img/ananda-besan-review.png" loading="lazy" alt="Front image 1" style="width: 100%; height: 100%; border-radius:15px;"> -->


                                                    <video width="100%" height="100%" controls>
                                                        <source src="{{ asset('storage/home/67ee09498d859.mp4') }}" type="video/mp4"> Your browser does not support the video tag.
                                                    </video>




                                                    <h2 class="heading"></h2>
                                                    <img src="images/review-bottom.png" loading="lazy" alt="Front image 1" class="milk-img">
                                                </div>
                                                <div class="testimonials-flip-box-back image-wrapper">
                                                    <!-- <img src="https://ananda.in/assets2/img/anand-besan-back.png" loading="lazy" alt="Back image 1" style="width: 100%; height: 100%; border-radius:15px;"> -->

                                                    <video width="100%" height="100%" class="flipVideo" controls>
                                                        <source src="{{ asset('storage/home/67ee09498d859.mp4') }}" type="video/mp4"> Your browser does not support the video tag.
                                                    </video>
                                                    <h2 class="heading"></h2>
                                                    <p class="back-text"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonial-carousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonial-carousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>



            </div>
        </section>


        <!--slider-section-->
        <section id="dailyDoesSection" class="slider-section pt-60 pb-80 ">
            <div class="">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title text-center mb-50">
                            <h2 class="title mt-5 mb-30 d-none">Daily Dose of Nutrition</h2>

                        </div>

                    </div>
                    <div class="col-lg-12">
                        <div class="slick marquee">



                            <div class="slick-slide">
                                <div class="inner slickImgContainer">
                                    <img src="images/683a81d86e448.jpg" alt="" class="slider-marque-img">
                                </div>
                            </div>





                            <div class="slick-slide">
                                <div class="inner slickImgContainer">
                                    <img src="images/683a82401136c.jpg" alt="" class="slider-marque-img">
                                </div>
                            </div>





                            <div class="slick-slide">
                                <div class="inner slickImgContainer">
                                    <img src="images/683a83ce3dd07.jpg" alt="" class="slider-marque-img">
                                </div>
                            </div>





                            <div class="slick-slide">
                                <div class="inner slickImgContainer">
                                    <img src="images/683a840e2f08c.jpg" alt="" class="slider-marque-img">
                                </div>
                            </div>





                            <div class="slick-slide">
                                <div class="inner slickImgContainer">
                                    <img src="images/683a84ad9d76c.jpg" alt="" class="slider-marque-img">
                                </div>
                            </div>





                            <div class="slick-slide">
                                <div class="inner slickImgContainer">
                                    <img src="images/683a866aa8d6b.jpg" alt="" class="slider-marque-img">
                                </div>
                            </div>





                        </div>

                    </div>
                </div>
                <div class="col-lg-12 pt-20 pb-20 text-center about_btn aboutViewBtn">
                    <!-- <a class="customButton" href="#">View More</a> -->
                </div>
            </div>
            </div>
        </section>




        <section class="comparison-section d-none">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title text-center py-2">
                            <h4 class="title black real-review">Which one would you prefer?</h4>
                        </div>

                        <!-- Subcategory Tabs -->
                        <ul class="nav nav-pills comparison-tab-list" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-66" data-bs-toggle="tab" data-bs-target="#tab-content-66" type="button" role="tab" aria-controls="tab-content-66" aria-selected="true">

                                    <h4>Ananda Paneer</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-70" data-bs-toggle="tab" data-bs-target="#tab-content-70" type="button" role="tab" aria-controls="tab-content-70" aria-selected="false">

                                    <h4>Ananda Ghee</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-72" data-bs-toggle="tab" data-bs-target="#tab-content-72" type="button" role="tab" aria-controls="tab-content-72" aria-selected="false">

                                    <h4>Ananda Rabdi</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-73" data-bs-toggle="tab" data-bs-target="#tab-content-73" type="button" role="tab" aria-controls="tab-content-73" aria-selected="false">

                                    <h4>Ananda Dahi</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-74" data-bs-toggle="tab" data-bs-target="#tab-content-74" type="button" role="tab" aria-controls="tab-content-74" aria-selected="false">

                                    <h4>Ananda Chaach</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-75" data-bs-toggle="tab" data-bs-target="#tab-content-75" type="button" role="tab" aria-controls="tab-content-75" aria-selected="false">

                                    <h4>Ananda Lassi</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-76" data-bs-toggle="tab" data-bs-target="#tab-content-76" type="button" role="tab" aria-controls="tab-content-76" aria-selected="false">

                                    <h4>Flavoured Milk (PP Bottle)</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-85" data-bs-toggle="tab" data-bs-target="#tab-content-85" type="button" role="tab" aria-controls="tab-content-85" aria-selected="false">

                                    <h4>Ananda Soya Chaap</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-88" data-bs-toggle="tab" data-bs-target="#tab-content-88" type="button" role="tab" aria-controls="tab-content-88" aria-selected="false">

                                    <h4>Ananda Peas</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-90" data-bs-toggle="tab" data-bs-target="#tab-content-90" type="button" role="tab" aria-controls="tab-content-90" aria-selected="false">

                                    <h4>Ananda Cream</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-91" data-bs-toggle="tab" data-bs-target="#tab-content-91" type="button" role="tab" aria-controls="tab-content-91" aria-selected="false">

                                    <h4>Ananda Sweets</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-92" data-bs-toggle="tab" data-bs-target="#tab-content-92" type="button" role="tab" aria-controls="tab-content-92" aria-selected="false">

                                    <h4>Ananda Oil</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-93" data-bs-toggle="tab" data-bs-target="#tab-content-93" type="button" role="tab" aria-controls="tab-content-93" aria-selected="false">

                                    <h4>Ananda Milk </h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-94" data-bs-toggle="tab" data-bs-target="#tab-content-94" type="button" role="tab" aria-controls="tab-content-94" aria-selected="false">

                                    <h4>Milk (UHT)</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-135" data-bs-toggle="tab" data-bs-target="#tab-content-135" type="button" role="tab" aria-controls="tab-content-135" aria-selected="false">

                                    <h4>Ananda Rusk</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-139" data-bs-toggle="tab" data-bs-target="#tab-content-139" type="button" role="tab" aria-controls="tab-content-139" aria-selected="false">

                                    <h4>Ananda Paneer Spread</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-141" data-bs-toggle="tab" data-bs-target="#tab-content-141" type="button" role="tab" aria-controls="tab-content-141" aria-selected="false">

                                    <h4>Ananda Tin Paneer</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-142" data-bs-toggle="tab" data-bs-target="#tab-content-142" type="button" role="tab" aria-controls="tab-content-142" aria-selected="false">

                                    <h4>Ananda Milkshake</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-143" data-bs-toggle="tab" data-bs-target="#tab-content-143" type="button" role="tab" aria-controls="tab-content-143" aria-selected="false">

                                    <h4>Ananda Pure Power</h4>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-144" data-bs-toggle="tab" data-bs-target="#tab-content-144" type="button" role="tab" aria-controls="tab-content-144" aria-selected="false">

                                    <h4>Ananda Badam Milk</h4>
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content mt-4">
                            <div class="tab-pane active" id="tab-content-66" role="tabpanel" aria-labelledby="tab-66" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-66" class="product-select form-control selectTab" onchange="updateComparison('66')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="39" selected>Rich Paneer</option>
                                                    <option value="40">Cow Milk Paneer</option>
                                                    <option value="43">Natural Paneer</option>
                                                    <option value="95">Premium Paneer</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-66" src="images/681061efce613.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-66" class="product-select form-control selectTab" onchange="updateComparison('66')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="39">Rich Paneer</option>
                                                    <option value="40" selected>Cow Milk Paneer</option>
                                                    <option value="43">Natural Paneer</option>
                                                    <option value="95">Premium Paneer</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-66" src="images/671f473aed963.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-66">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-70" role="tabpanel" aria-labelledby="tab-70" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-70" class="product-select form-control selectTab" onchange="updateComparison('70')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="107" selected>Noni Ghee</option>
                                                    <option value="108">Cow Ghee</option>
                                                    <option value="109">Desi ghee</option>
                                                    <option value="128">Pure Ghee</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-70" src="images/67f0f2175f53d.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-70" class="product-select form-control selectTab" onchange="updateComparison('70')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="107">Noni Ghee</option>
                                                    <option value="108" selected>Cow Ghee</option>
                                                    <option value="109">Desi ghee</option>
                                                    <option value="128">Pure Ghee</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-70" src="images/67f0f1fce6bb2.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-70">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-72" role="tabpanel" aria-labelledby="tab-72" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-72" class="product-select form-control selectTab" onchange="updateComparison('72')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="84" selected>Ananda Rabdi</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-72" src="images/67f0f79a73cf5.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-72" class="product-select form-control selectTab" onchange="updateComparison('72')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="84">Ananda Rabdi</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-72" src="images/index.html" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-72">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-73" role="tabpanel" aria-labelledby="tab-73" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-73" class="product-select form-control selectTab" onchange="updateComparison('73')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="71" selected>Probiotic Dahi Cup</option>
                                                    <option value="72">DTM Dahi Cup</option>
                                                    <option value="96">7gm Protein Dahi cup</option>
                                                    <option value="97">SM Dahi Matka</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-73" src="images/67f0cc1348397.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-73" class="product-select form-control selectTab" onchange="updateComparison('73')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="71">Probiotic Dahi Cup</option>
                                                    <option value="72" selected>DTM Dahi Cup</option>
                                                    <option value="96">7gm Protein Dahi cup</option>
                                                    <option value="97">SM Dahi Matka</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-73" src="images/67f0cc8bc1956.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-73">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-74" role="tabpanel" aria-labelledby="tab-74" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-74" class="product-select form-control selectTab" onchange="updateComparison('74')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="110" selected>Masala Chaas</option>
                                                    <option value="111">Plain Chaas</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-74" src="images/67e4efe823dac.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-74" class="product-select form-control selectTab" onchange="updateComparison('74')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="110">Masala Chaas</option>
                                                    <option value="111" selected>Plain Chaas</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-74" src="images/67e4efd379885.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-74">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-75" role="tabpanel" aria-labelledby="tab-75" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-75" class="product-select form-control selectTab" onchange="updateComparison('75')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="113" selected>Dry fruit Lassi</option>
                                                    <option value="114">Mango Lassi</option>
                                                    <option value="127">Ananda Probiotic Lassi</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-75" src="images/67f0f9f61cc1e.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-75" class="product-select form-control selectTab" onchange="updateComparison('75')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="113">Dry fruit Lassi</option>
                                                    <option value="114" selected>Mango Lassi</option>
                                                    <option value="127">Ananda Probiotic Lassi</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-75" src="images/67f0f9ae9ac76.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-75">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-76" role="tabpanel" aria-labelledby="tab-76" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-76" class="product-select form-control selectTab" onchange="updateComparison('76')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="47" selected>Stawberry Flavoured Milk</option>
                                                    <option value="48">Vanilla Flavoured Milk</option>
                                                    <option value="49">Butterscotch Flavoured Milk</option>
                                                    <option value="51">Chocolate Flavoured Milk</option>
                                                    <option value="52">Coffee Flavoured Milk</option>
                                                    <option value="55">Rose Badam Milk</option>
                                                    <option value="58">Kesar Badam Milk</option>
                                                    <option value="59">Elaichi Badam Milk</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-76" src="images/67b9929866038.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-76" class="product-select form-control selectTab" onchange="updateComparison('76')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="47">Stawberry Flavoured Milk</option>
                                                    <option value="48" selected>Vanilla Flavoured Milk</option>
                                                    <option value="49">Butterscotch Flavoured Milk</option>
                                                    <option value="51">Chocolate Flavoured Milk</option>
                                                    <option value="52">Coffee Flavoured Milk</option>
                                                    <option value="55">Rose Badam Milk</option>
                                                    <option value="58">Kesar Badam Milk</option>
                                                    <option value="59">Elaichi Badam Milk</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-76" src="images/67b9926becc89.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-76">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-85" role="tabpanel" aria-labelledby="tab-85" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-85" class="product-select form-control selectTab" onchange="updateComparison('85')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="125" selected>Ananda Soya Chaap Roll</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-85" src="images/67e4f0adbd378.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-85" class="product-select form-control selectTab" onchange="updateComparison('85')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="125">Ananda Soya Chaap Roll</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-85" src="images/index.html" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-85">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-88" role="tabpanel" aria-labelledby="tab-88" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-88" class="product-select form-control selectTab" onchange="updateComparison('88')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="123" selected>Ananda Frozen peas</option>
                                                    <option value="124">Ananda Frozen peas</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-88" src="images/67f0fd76397e4.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-88" class="product-select form-control selectTab" onchange="updateComparison('88')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="123">Ananda Frozen peas</option>
                                                    <option value="124" selected>Ananda Frozen peas</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-88" src="images/67f0fd622c149.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-88">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-90" role="tabpanel" aria-labelledby="tab-90" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-90" class="product-select form-control selectTab" onchange="updateComparison('90')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="141" selected>Ananda Cream</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-90" src="images/67e4f1e9c5a0f.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-90" class="product-select form-control selectTab" onchange="updateComparison('90')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="141">Ananda Cream</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-90" src="images/index.html" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-90">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-91" role="tabpanel" aria-labelledby="tab-91" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-91" class="product-select form-control selectTab" onchange="updateComparison('91')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="74" selected>Ananda Milk Cake</option>
                                                    <option value="76">Ananda Braj Peda</option>
                                                    <option value="80">Ananda White Rasbhari</option>
                                                    <option value="81">Ananda Black Rasbhari</option>
                                                    <option value="83">Ananda Paneer Jalebi</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-91" src="images/67207f4ad934d.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-91" class="product-select form-control selectTab" onchange="updateComparison('91')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="74">Ananda Milk Cake</option>
                                                    <option value="76" selected>Ananda Braj Peda</option>
                                                    <option value="80">Ananda White Rasbhari</option>
                                                    <option value="81">Ananda Black Rasbhari</option>
                                                    <option value="83">Ananda Paneer Jalebi</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-91" src="images/6720819b0352d.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-91">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-92" role="tabpanel" aria-labelledby="tab-92" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-92" class="product-select form-control selectTab" onchange="updateComparison('92')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="85" selected>Mustard Oil</option>
                                                    <option value="86">Mustard Oil (Kachi Ghani)</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-92" src="images/67e22ee272c6a.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-92" class="product-select form-control selectTab" onchange="updateComparison('92')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="85">Mustard Oil</option>
                                                    <option value="86" selected>Mustard Oil (Kachi Ghani)</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-92" src="images/67e22eb96374a.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-92">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-93" role="tabpanel" aria-labelledby="tab-93" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-93" class="product-select form-control selectTab" onchange="updateComparison('93')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="87" selected>A2 Premium Milk</option>
                                                    <option value="88">Cow Milk</option>
                                                    <option value="89">DTM Motu</option>
                                                    <option value="90">Family Milk</option>
                                                    <option value="91">Standard Milk</option>
                                                    <option value="93">T20+ Milk</option>
                                                    <option value="94">Yo Kids Milk</option>
                                                    <option value="102">G+ Toned Milk</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-93" src="images/6809cd6bdb096.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-93" class="product-select form-control selectTab" onchange="updateComparison('93')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="87">A2 Premium Milk</option>
                                                    <option value="88" selected>Cow Milk</option>
                                                    <option value="89">DTM Motu</option>
                                                    <option value="90">Family Milk</option>
                                                    <option value="91">Standard Milk</option>
                                                    <option value="93">T20+ Milk</option>
                                                    <option value="94">Yo Kids Milk</option>
                                                    <option value="102">G+ Toned Milk</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-93" src="images/6809d5a59f2b0.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-93">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-94" role="tabpanel" aria-labelledby="tab-94" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-94" class="product-select form-control selectTab" onchange="updateComparison('94')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="105" selected>T20 Gold Tetra Pack</option>
                                                    <option value="106">Cow Milk Tetra Pack</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-94" src="images/67e4f03030649.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-94" class="product-select form-control selectTab" onchange="updateComparison('94')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="105">T20 Gold Tetra Pack</option>
                                                    <option value="106" selected>Cow Milk Tetra Pack</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-94" src="images/67e4f01ca7e4b.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-94">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-135" role="tabpanel" aria-labelledby="tab-135" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-135" class="product-select form-control selectTab" onchange="updateComparison('135')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="131" selected>Ananda Suji Rusk</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-135" src="images/67f0f4d70454e.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-135" class="product-select form-control selectTab" onchange="updateComparison('135')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="131">Ananda Suji Rusk</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-135" src="images/index.html" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-135">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-139" role="tabpanel" aria-labelledby="tab-139" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-139" class="product-select form-control selectTab" onchange="updateComparison('139')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="122" selected>Red Chilli Paneer Spread</option>
                                                    <option value="142">Jalapeno Paneer Spread</option>
                                                    <option value="143">Punchy Pepper Paneer Spread</option>
                                                    <option value="144">Classic Paneer Spread</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-139" src="images/68105bee55233.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-139" class="product-select form-control selectTab" onchange="updateComparison('139')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="122">Red Chilli Paneer Spread</option>
                                                    <option value="142" selected>Jalapeno Paneer Spread</option>
                                                    <option value="143">Punchy Pepper Paneer Spread</option>
                                                    <option value="144">Classic Paneer Spread</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-139" src="images/68105d9d52337.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-139">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-141" role="tabpanel" aria-labelledby="tab-141" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-141" class="product-select form-control selectTab" onchange="updateComparison('141')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="42" selected>Tin Paneer</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-141" src="images/67e2437d64753.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-141" class="product-select form-control selectTab" onchange="updateComparison('141')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="42">Tin Paneer</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-141" src="images/index.html" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-141">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-142" role="tabpanel" aria-labelledby="tab-142" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-142" class="product-select form-control selectTab" onchange="updateComparison('142')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="136" selected>Chocolate Milkshake</option>
                                                    <option value="137">Caffe Latte Milkshake</option>
                                                    <option value="138">Vanilla Milkshake</option>
                                                    <option value="139">Strawberry Milkshake</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-142" src="images/67e22fc9b4c20.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-142" class="product-select form-control selectTab" onchange="updateComparison('142')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="136">Chocolate Milkshake</option>
                                                    <option value="137" selected>Caffe Latte Milkshake</option>
                                                    <option value="138">Vanilla Milkshake</option>
                                                    <option value="139">Strawberry Milkshake</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-142" src="images/67e22ff250945.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-142">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-143" role="tabpanel" aria-labelledby="tab-143" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-143" class="product-select form-control selectTab" onchange="updateComparison('143')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="132" selected>Pure Power Mango</option>
                                                    <option value="134">Pure Power Chocolate</option>
                                                    <option value="135">Pure Power Orange</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-143" src="images/67e13e5f5ee22.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-143" class="product-select form-control selectTab" onchange="updateComparison('143')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="132">Pure Power Mango</option>
                                                    <option value="134" selected>Pure Power Chocolate</option>
                                                    <option value="135">Pure Power Orange</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-143" src="images/67e22f7978f46.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-143">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane " id="tab-content-144" role="tabpanel" aria-labelledby="tab-144" tabindex="0">


                                <div class="comparison-box">
                                    <div class="card">
                                        <div class="card-header comparison">
                                            <!-- Product One Dropdown -->
                                            <style>
                                                .selectTab {
                                                    height: 45px;
                                                    padding: 10px;
                                                    margin-bottom: 10px;
                                                    background-color: cornsilk;
                                                }
                                            </style>
                                            <div class="product-one">
                                                <select id="product-one-144" class="product-select form-control selectTab" onchange="updateComparison('144')">
                                                    <option value="">Select Product 1</option>
                                                    <option value="63" selected>Chocolate Badam Milk Can</option>
                                                    <option value="64">Elaichi Badam Milk Can</option>
                                                    <option value="66">Rose Badam Milk Can</option>
                                                    <option value="140">Kesar Badam Milk</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-one-img-144" src="images/67e3808303ed6.png" alt="Product 1" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>

                                            <!-- Versus Image -->
                                            <img src="../../developmentalphawizz.com/ananda/uploads/vs.html" alt="Versus" class="versus">

                                            <!-- Product Two Dropdown -->
                                            <div class="product-two">
                                                <select id="product-two-144" class="product-select form-control selectTab" onchange="updateComparison('144')">
                                                    <option value="">Select Product 2</option>
                                                    <option value="63">Chocolate Badam Milk Can</option>
                                                    <option value="64" selected>Elaichi Badam Milk Can</option>
                                                    <option value="66">Rose Badam Milk Can</option>
                                                    <option value="140">Kesar Badam Milk</option>
                                                </select>

                                                <!-- Product Image -->
                                                <img id="product-two-img-144" src="images/67e380608d178.png" alt="Product 2" class="product-comparison-img">
                                                <img src="images/podium-wood.png" alt="Podium" class="product-podium">
                                            </div>
                                        </div>

                                        <!-- Comparison Attributes -->
                                        <div class="card-body comparison">
                                            <ul class="list" id="comparison-list-144">
                                                <!-- Comparison data will be loaded here dynamically via AJAX -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </section>



        <!-- Categories Start -->
        <section class="youtube_section categories">
            <div class="container-fluid pt-5 pb-5 ">
                <div class="section-title text-center">
                    <p class="subtitle">Products</p>
                    <h4 class="title white">Categories</h4>
                </div>

                <div class="row book_section">


                    <div class="col-lg-4">
                        <div class="books">

                            <img class="categoryImgClass" src="{{ asset('storage/home/683d33f5ecd2c.png') }}" alt="">

                        </div>
                    </div>
                    <div class="col-lg-8 m-auto">
                        <div class=" pt-0">

                            <div class="container testimonial-section-1 bg-contain bg-norepeat bg-center">

                                <div class="owlviewnew">
                                    <div class="owl-slider">
                                        <div id="carousel" class="owl-carousel categories-items-box">

                                            <div class="item sigma_testimonial-inner">
                                                <a href="subcategories3162.html?id=26">
                                                    <div class="sigma_testimonial-thumb">
                                                        <img src="{{ asset('storage/home/68359c2dbcad5.png') }}" alt="testimonial" class="categories-inner">
                                                    </div>
                                                    <div>
                                                        <div class="sigma_testimonial-footer">
                                                            <div class="sigma_testimonial-author">
                                                                <cite>Fresh</cite>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>


                                            <div class="item sigma_testimonial-inner">
                                                <a href="subcategories3773.html?id=27">
                                                    <div class="sigma_testimonial-thumb">
                                                        <img src="{{ asset('storage/home/68359c235c655.png') }}" alt="testimonial" class="categories-inner">
                                                    </div>
                                                    <div>
                                                        <div class="sigma_testimonial-footer">
                                                            <div class="sigma_testimonial-author">
                                                                <cite>Ambient</cite>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>


                                            <div class="item sigma_testimonial-inner">
                                                <a href="subcategories1434.html?id=28">
                                                    <div class="sigma_testimonial-thumb">
                                                        <img src="{{ asset('storage/home/68359c183373a.png') }}" alt="testimonial" class="categories-inner">
                                                    </div>
                                                    <div>
                                                        <div class="sigma_testimonial-footer">
                                                            <div class="sigma_testimonial-author">
                                                                <cite>Frozen</cite>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>


                                            <!--<div class="item sigma_testimonial-inner ">
                                        <a href="javascript:void(0)">
                                            <div class="sigma_testimonial-thumb">
                                                <img src="https://developmentalphawizz.com/ananda/uploads/66d55c4c0865f.png" alt="testimonial" class="categories-inner">
                                            </div>
                                            <div>
                                                <div class="sigma_testimonial-footer">
                                                    <div class="sigma_testimonial-author">
                                                        <cite> Fresh</cite>

                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="item sigma_testimonial-inner ">
                                        <a href="javascript:void(0)">
                                            <div class="sigma_testimonial-thumb">
                                                <img src="https://www.bellomassifoods.com/wp-content/uploads/2017/11/Green-peas.png" alt="testimonial" class="categories-inner">
                                            </div>
                                            <div>
                                                <div class="sigma_testimonial-footer">
                                                    <div class="sigma_testimonial-author">
                                                        <cite> Frozen</cite>

                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="item sigma_testimonial-inner ">
                                        <a href="javascript:void(0)">
                                            <div class="sigma_testimonial-thumb">
                                                <img src="https://png.pngtree.com/png-clipart/20240508/original/pngtree-still-life-with-cheesesaturated-ambient-rural-theme-life-food-milk-photo-png-image_15044092.png" alt="testimonial" class="categories-inner">
                                            </div>
                                            <div>
                                                <div class="sigma_testimonial-footer">
                                                    <div class="sigma_testimonial-author">
                                                        <cite> Ambient</cite>

                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>-->


                                        </div>
                                    </div>
                                </div>

                                <div class="sigma_testimonial style-2">
                                    <div class="sigma_testimonial-slider-2">

                                        <div class="sigma_testimonial-inner">
                                            <a href="#">
                                                <div class="sigma_testimonial-thumb">
                                                    <img src="{{ asset('storage/home/68359c2dbcad5.png') }}" alt="testimonial">
                                                </div>
                                                <div>
                                                    <div class="sigma_testimonial-footer">
                                                        <div class="sigma_testimonial-author">
                                                            <cite>Freshs</cite>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>

                                        <div class="sigma_testimonial-inner">
                                            <a href="#">
                                                <div class="sigma_testimonial-thumb">
                                                    <img src="{{ asset('storage/home/68359c235c655.png') }}" alt="testimonial">
                                                </div>
                                                <div>
                                                    <div class="sigma_testimonial-footer">
                                                        <div class="sigma_testimonial-author">
                                                            <cite>Ambient</cite>
                                                        </div>
                                                    </div>
                                            </a>
                                            </div>
                                        </div>

                                        <div class="sigma_testimonial-inner">
                                            <a href="#">
                                                <div class="sigma_testimonial-thumb">
                                                    <img src="{{ asset('storage/home/68359c183373a.png') }}" alt="testimonial">
                                                </div>
                                                <div>
                                                    <div class="sigma_testimonial-footer">
                                                        <div class="sigma_testimonial-author">
                                                            <cite>Frozen</cite>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>

                                        <!-- <div class="sigma_testimonial-inner">
                                            <a href="#">
                                                <div class="sigma_testimonial-thumb">
                                                    <img src="images/geetaji.jpg" alt="testimonial">
                                                </div>
                                                <div>
                                                    <div class="sigma_testimonial-footer">
                                                        <div class="sigma_testimonial-author">
                                                            <cite>Shreemad Bhagwat Geeta</cite>
                                                            <span>Mharishi Vedvyas</span>
                                                        </div>
                                                    </div>
                                            </a>
                                            </div>
                                        </div> -->

                                    </div>
                                </div>

                                <div class="text-center mt-4 d-none">
                                    <div class="sigma_arrows style-2">
                                        <i class="far fa-chevron-left slick-arrow slider-prev"></i>
                                        <i class="far fa-chevron-right slick-arrow slider-next"></i>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>




        <section class="section bestSellerSection">
            <div class="container testimonial-section bg-contain bg-norepeat bg-center" style="background-image: url(images/slider1.jpgassets2/img/textures/map-2.html)">

                <div class="section-title text-center">
                    <p class="subtitle d-none">Our Products</p>
                    <h4 class="title black">Best Seller of the Month</h4>
                </div>
                <div class="gallery_more d-none">
                    <a href="categories.html">View More</a>
                </div>
                <div class="sigma_testimonial style-2">
                    <div class="sigma_testimonial-slider custom-product-slider">

                        <div class="product-new-box" style="background-image: url('images/Subtract.png');">

                            <img src="images/67b9926becc89.png" srcset="https://ananda.in/uploads/67b9926becc89.png 480w, https://ananda.in/uploads/67b9926becc89.png 800w, https://ananda.in/uploads/67b9926becc89.png 1200w" alt="Product Image" onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">




                            <!-- <img src="https://ananda.in/assets2/img/ananda-white.png" alt="" class="ananda-white-logo"> -->
                            <a href="guruji_details3202.html?edit_id=48" class="classic-btn sellerCardBtn btnn-seller">
                                <img src="{{ asset('storage/best-seller-arrow.png') }}" alt="">
                            </a>
                            <div class="product-new-text selelrCardText">
                                <h5>Vanilla Flavoured Milk</h5>


                            </div>
                        </div>




                        <div class="product-new-box" style="background-image: url('images/Subtract.png');">

                            <img src="images/672879c6a1dcc.png" srcset="https://ananda.in/uploads/672879c6a1dcc.png 480w, https://ananda.in/uploads/672879c6a1dcc.png 800w, https://ananda.in/uploads/672879c6a1dcc.png 1200w" alt="Product Image" onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">





                            <a href="guruji_details009d.html?edit_id=95" class="classic-btn sellerCardBtn btnn-seller">
                                <img src="{{ asset('storage/best-seller-arrow.png') }}" alt="">
                            </a>
                            <div class="product-new-text selelrCardText">
                                <h5>Premium Paneer</h5>

                            </div>
                        </div>




                        <div class="product-new-box" style="background-image: url('images/Subtract.png');">

                            <img src="images/67f0f1fce6bb2.png" srcset="https://ananda.in/uploads/67f0f1fce6bb2.png 480w, https://ananda.in/uploads/67f0f1fce6bb2.png 800w, https://ananda.in/uploads/67f0f1fce6bb2.png 1200w" alt="Product Image" onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">




                            <!-- <img src="https://ananda.in/assets2/img/ananda-white.png" alt="" class="ananda-white-logo"> -->
                            <a href="guruji_detailsb947.html?edit_id=108" class="classic-btn sellerCardBtn btnn-seller">
                                <img src="{{ asset('storage/best-seller-arrow.png') }}"" alt="">
                            </a>
                            <div class="product-new-text selelrCardText">
                                <h5>Cow Ghee</h5>


                            </div>
                        </div>




                        <div class="product-new-box" style="background-image: url('images/Subtract.png');">

                            <img src="images/68105bee55233.png" srcset="https://ananda.in/uploads/68105bee55233.png 480w, https://ananda.in/uploads/68105bee55233.png 800w, https://ananda.in/uploads/68105bee55233.png 1200w" alt="Product Image" onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">



                            <a href="guruji_detailsdb15.html?edit_id=122" class="classic-btn sellerCardBtn btnn-seller">
                                <img src="{{ asset('storage/best-seller-arrow.png') }}" alt="">
                            </a>
                            <div class="product-new-text selelrCardText">
                                <h5>Red Chilli Paneer Spread</h5>


                            </div>
                        </div>




                        <div class="product-new-box" style="background-image: url('images/Subtract.png');">

                            <img src="images/67e23045b1125.png" srcset="https://ananda.in/uploads/67e23045b1125.png 480w, https://ananda.in/uploads/67e23045b1125.png 800w, https://ananda.in/uploads/67e23045b1125.png 1200w" alt="Product Image" onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">


                            <a href="guruji_details9cad.html?edit_id=138" class="classic-btn sellerCardBtn btnn-seller">
                                <img src="{{ asset('storage/best-seller-arrow.png') }}" alt="">
                            </a>
                            <div class="product-new-text selelrCardText">
                                <h5>Vanilla Milkshake</h5>


                            </div>
                        </div>



                    </div>
                </div>






                <div class="text-center">
                    <div class="sigma_arrows style-2">
                        <i class="far fa-chevron-left slick-arrow slider-prev"></i>
                        <i class="far fa-chevron-right slick-arrow slider-next"></i>
                    </div>
                </div>

            </div>
        </section>

        <!-- Products End -->

        <section class="buy-now-section" style="background-image:  url('{{ asset('storage/home/67b96d308985a.jpeg') }}')">
            <div class="container">
                <div class="row">
                    <div class="col-12 buysectiondiv">
                        <div class="buy-now">
                            <!-- <h2>Buy Our Ananda Products Online</h2> -->
                            <a href="https://linktr.ee/AnandKaro?fbclid=PAZXh0bgNhZW0CMTEAAadsgWDk2NYuxeM6gT5_2i9h8kyxy7bYkUZq5qyji9T55S27JWKRyoythTOc-w_aem_7J1anNCR-u6WuAXeaWXEbQ" class="customButton">Buy Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--bottle-area-start-->
        <section class="bd-skill__area py-3">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xxl-5 col-xl-6 col-lg-6">
                        <div class="bd-skill__left text-lg-end mb-60">
                            <div class="bd-section__title-wrapper mb-45">
                                <span class="bd-sub__title d-none"> Ananda Paneer Spread</span>
                                <h2 class="bd-section__title s-2 mb-25">Newly Launched</h2>
                                <p class="bd-section__paragraph">Ananda Paneer Spread is a creamy, wholesome delight made from fresh paneer, perfect for enhancing meals with flavor and richness.</p>
                            </div>
                            <div class="bd-skill__btn">
                                <!-- <a class="customButton" href="https://ananda.in/website/categories">More products</a> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-7 col-xl-6 col-lg-6">
                        <div class="bd-skill__image text-center mb-60">
                            <img src="{{ asset('storage/home/67a4873b3df49.png') }}" alt="skill-image" data-aos="fade-down" class="aos-init aos-animate">
                        </div>
                    </div>
                    <div class="col-xxl-4 col-xl-4 col-lg-6 d-none">
                        <div class="bd-skill__features mb-60">
                            <div class="bd-skill__features-item mb-25 aos-init aos-animate" data-aos="fade-left">
                                <div class="bd-skill__features-icon">
                                    <img src="../../developmentalphawizz.com/ananda/ananda-template-2/assets/img/skill/icon-1.html" alt="icon">
                                </div>
                                <div class="bd-skill__features-content">
                                    <h3>100% Organic Product </h3>
                                    <p>Content farm is a company that employ large numbers countdown.</p>
                                </div>
                            </div>
                            <div class="bd-skill__features-item mb-25 aos-init aos-animate" data-aos="fade-left">
                                <div class="bd-skill__features-icon">
                                    <img src="../../developmentalphawizz.com/ananda/ananda-template-2/assets/img/skill/icon-2.html" alt="icon">
                                </div>
                                <div class="bd-skill__features-content">
                                    <h3>100% Organic Product </h3>
                                    <p>Content farm is a company that employ large numbers countdown. </p>
                                </div>
                            </div>
                            <div class="bd-skill__features-item mb-25 aos-init aos-animate" data-aos="fade-left">
                                <div class="bd-skill__features-icon">
                                    <img src="../../developmentalphawizz.com/ananda/ananda-template-2/assets/img/skill/icon-1.html" alt="icon">
                                </div>
                                <div class="bd-skill__features-content">
                                    <h3>100% Organic Product </h3>
                                    <p>Content farm is a company that employ large numbers countdown. </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--bottle-area-end-->


        <section class="counter-section py-5">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="counter-row">

                            <div class="counter-box">
                                <div class="counter-img"> <span class="material-symbols-outlined">volunteer_activism</span> </div>
                                <div class="counter-text">
                                    <h2 class="counter-run" data-target="5000">0</h2>
                                    <p>Distributors</p>
                                </div>
                            </div>

                            <div class="counter-box">
                                <div class="counter-img"> <span class="material-symbols-outlined">wine_bar</span> </div>
                                <div class="counter-text">
                                    <h2 class="counter-run" data-target="150">0</h2>
                                    <p>Products</p>
                                </div>
                            </div>

                            <div class="counter-box">
                                <div class="counter-img"> <span class="material-symbols-outlined">grocery</span> </div>
                                <div class="counter-text">
                                    <h2 class="counter-run" data-target="15">0</h2>
                                    <p>States</p>
                                </div>
                            </div>

                            <div class="counter-box image">
                                <img src="{{ asset('storage/home/67a486f77e562.jpg') }}" alt="">
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>



        <!-- Event Start -->
        <div class="section section-padding back_section p-md-5">
            <div class="container">
                <div class="section-title event_title text-center">
                    <p class="subtitle d-none">Events</p>
                    <h4 class="title black">Highlight of the Month</h4>
                </div>

                <div class="row">

                    <div class="col-xl-4 col-lg-6 col-md-6 mt-3 mt-md-3">
                        <div class="bd-news__item big mb-60">
                            <div class="bd-news__thumb w-img">
                                <a href="events.html">
                                    <img src="images/67e23a320d65b.jpg" alt="img">
                                </a>
                            </div>
                            <div class="bd-news__content">
                                <div class="bd-news__meta">


                                    <div class="bd-news__meta-item">
                                        <span><i class="fa-solid fa-calendar-days"></i>2025-02-27 Time : 16:00</span>
                                    </div>


                                    <div class="bd-news__meta-item">
                                        <span><i class="fa-solid fa-location-dot"></i>Kherpur, Kherabad, Pilkhuwa, Hapur 245304 (U.P.)</span>
                                    </div>
                                </div>
                                <h3 class="bd-news__title"><a href="events.html">GUINNESS WORLD RECORDS ACHIEVEMENT</a></h3>
                                <div class="bd-description">
                                    <p>The Largest Paneer Slab
                                        <br>Ananda Creates History and lists itself in the GUINNESS WORLD RECORDS ACHIEVEMENT™</p>
                                </div>
                                <a class="bd-link__btn" href="events.html">Read More</a>
                            </div>
                        </div>
                    </div>


                    <div class="col-xl-4 col-lg-6 col-md-6 mt-3 mt-md-3">
                        <div class="bd-news__item big mb-60">
                            <div class="bd-news__thumb w-img">
                                <a href="events.html">
                                    <img src="images/6836ec38144f9.jpg" alt="img">
                                </a>
                            </div>
                            <div class="bd-news__content">
                                <div class="bd-news__meta">


                                    <div class="bd-news__meta-item">
                                        <span><i class="fa-solid fa-calendar-days"></i>2025-02-12 Time : 10:00</span>
                                    </div>


                                    <div class="bd-news__meta-item">
                                        <span><i class="fa-solid fa-location-dot"></i>Dubai World Trade Centre</span>
                                    </div>
                                </div>
                                <h3 class="bd-news__title"><a href="events.html">Gulf Food 2025</a></h3>
                                <div class="bd-description">
                                    <p>Ananda Dairy is excited to announce its participation in <strong>Gulfood 2025</strong>, the world's largest annual food and beverage trade exhibition. The event is scheduled from <strong>February 17 to February 21, 2025</strong>,
                                        at the Dubai World Trade Centre. You can find Ananda Dairy at <strong>Hall 2, Stand C2-25</strong>, within the Indian Pavilion.</p>
                                </div>
                                <a class="bd-link__btn" href="events.html">Read More</a>
                            </div>
                        </div>
                    </div>


                    <div class="col-xl-4 col-lg-6 col-md-6 mt-3 mt-md-3">
                        <div class="bd-news__item big mb-60">
                            <div class="bd-news__thumb w-img">
                                <a href="events.html">
                                    <img src="images/6836eb5031743.jpg" alt="img">
                                </a>
                            </div>
                            <div class="bd-news__content">
                                <div class="bd-news__meta">


                                    <div class="bd-news__meta-item">
                                        <span><i class="fa-solid fa-calendar-days"></i>2025-01-14 Time : 10:00</span>
                                    </div>


                                    <div class="bd-news__meta-item">
                                        <span><i class="fa-solid fa-location-dot"></i>Kherpur, Kherabad, Pilkhuwa, Hapur 245304 (U.P.)</span>
                                    </div>
                                </div>
                                <h3 class="bd-news__title"><a href="events.html">Ananda Utsav 2025</a></h3>
                                <div class="bd-description">
                                    <p>Ananda Utsav 2025 – where every smile told a story, every cheer echoed togetherness, and every moment became a memory to treasure. ❤ Celebrating the spirit of togetherness and the incredible bond of the Ananda family,
                                        the event was a perfect blend of fun, pride, and heartfelt moments. <i>Ananda Utsav</i> is not just a celebration — it’s a tribute to purity, people, and the spirit of togetherness that powers Ananda Dairy.</p>
                                </div>
                                <a class="bd-link__btn" href="events.html">Read More</a>
                            </div>
                        </div>
                    </div>




                    <div class="section-button d-none align-items-center ">
                        <a href="#" class="sigma_btn-custom m-auto" tabindex="-1"> View More <i class="far fa-arrow-right"></i></a>
                        <!-- <a href="services.php" class="ms-3 sigma_btn-custom white">View Services <i class="far fa-arrow-right"></i> </a> -->
                    </div>
                </div>

            </div>
        </div>
        <!-- Event End -->


        <section class="cta-section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="cta-box" style="background-image:  url('{{ asset('storage/home/67b96d41d3f5a.jpeg') }}')">
                            <div class="cta-text">
                                <h3>Subscribe to Our NewsLetter</h3>
                                <div class="newsletterInput">
                                    <input type="email" id="myEmail" placeholder="Enter Your Email">
                                    <a class="customButton" href="contact_us.html">Subscribe</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
          <!-- Back To Top Start -->
        <div class="sigma_top style-5 active">
            <i class="far fa-angle-double-up"></i>
        </div>
@endsection
