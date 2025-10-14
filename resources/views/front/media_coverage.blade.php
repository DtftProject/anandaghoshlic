@extends('layouts.app')

@section('content')


    <section class="customBreadcrumb" style="background-image:  url('{{ asset('storage/background-image.jpeg') }}')  ">
        <div>Press Release</div>
        <!-- <img src="https://ananda.in/uploads/6837eed94d637.jpeg" alt=""> -->
    </section>

    
    <section class="media-section py-5">
        <div class="container">
            <div class="row">

                <div class="col-12">
                    <div class="secTitle text-center">
                        <h3 class="m-0">All In One Place</h3>
                    </div>
                    <div class="swiper media">

                        <div class="swiper-wrapper">

                            
                                <div class="swiper-slide awards-img">
                                    <a href="media_details71e7.html?edit_id=2">
                                    <img src="{{ asset('storage/media/67e23ee095b06.jpg') }}" alt="news-img">
                                                                        <!-- <p class="m-0">The Largest Paneer Slab
Ananda Creates History and lists itself in the GUINNESS WORLD RECORDS ACHIEVEMENT™
What does it take to break a world record? Precision, dedication, and—if you ask Ananda Dairy—a whole lot of paneer! In a spectacular feat of dairy craftsmanship, Ananda has officially secured a GUINNESS WORLD RECORDS by creating the world’s Largest Paneer Slab, cementing its place as India’s undisputed Pioneers of Paneer.
This mammoth block weighed 205.4kg.</p> -->
                                    
                                        </a>
                                </div>

                            
                                <div class="swiper-slide awards-img">
                                    <a href="media_details35b2.html?edit_id=1">
                                    <img src="images/67b8451eb26b7.jpg" alt="news-img">
                                                                        <!-- <p class="m-0">Ananda Dairy has recently introduced India's first-ever Paneer Spread, revolutionizing traditional dairy offerings. This innovative product combines the creamy richness of fresh paneer with the convenience of a spread, making it a versatile addition to various meals. Launched at the India International Trade Fair (IITF) 2024, the Paneer Spread has garnered significant attention for its unique formulation and health benefits. It's made with pure Ananda Paneer, ensuring a high protein and calcium content without the use of hydrogenated palm oils, catering to health-conscious consumers. Available in multiple flavors, it offers a delightful twist to traditional spreads, suitable for any time of the day. This launch underscores Ananda Dairy's commitment to innovation and quality in the dairy industry.</p> -->
                                    
                                        </a>
                                </div>

                            
                        </div>
                        <div class="swiper-button-next">
                            <img src="../../developmentalphawizz.com/custom-image/swiper-logo.png" alt="">
                        </div>
                        <div class="swiper-button-prev">
                            <img src="../../developmentalphawizz.com/custom-image/swiper-logo.png" alt="">
                        </div>
                    </div>

                </div>

                <div class="col-12 mt-4">
                    <div class="secTitle text-center">
                        <h3 class="m-0">Videos</h3>
                    </div>
                    <div class="swiper video">
                        <div class="swiper-wrapper">
                                                            <div class="swiper-slide">
                                    <div class="video-box">
                                        <a target="_blank" href="{{ asset('storage/video/67e23ee095b06.mp4') }}">
                                            <img  src="../../cdn-icons-png.flaticon.com/512/3024/3024584.png" alt="" class="video-icon">
                                                                                            <video width="100" height="100">
                                                    <source src="{{ asset('storage/video/67e23ee095b06.mp4') }}" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            
                                            <div class="video-text">
                                                                                                                                                </div>
                                        </a>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="video-box">
                                        <a target="_blank" href="{{ asset('storage/video/67b8451eb26b7.mp4') }}">
                                            <img  src="../../cdn-icons-png.flaticon.com/512/3024/3024584.png" alt="" class="video-icon">
                                                                                            <video width="100" height="100">
                                                    <source src="{{ asset('storage/video/67b8451eb26b7.mp4') }}" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            
                                            <div class="video-text">
                                                                                                                                                </div>
                                        </a>
                                    </div>
                                </div>

                            



                        </div>
                        <div class="swiper-button-next">
                            <img src="../../developmentalphawizz.com/custom-image/swiper-logo.png" alt="">
                        </div>
                        <div class="swiper-button-prev">
                            <img src="../../developmentalphawizz.com/custom-image/swiper-logo.png" alt="">
                        </div>

                    </div>
                </div>

            </div>
    </section>
    @endsection