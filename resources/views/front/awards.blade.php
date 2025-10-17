    
   
  
      @extends('layouts.app')
      
@section('content')
   <section class="customBreadcrumb" style="background-image: url('{{ asset('storage/background-image.jpeg') }}') ">
        <div>Awards</div>
        <!-- <img src="https://ananda.in/uploads/6837eecb40337.jpeg" alt=""> -->
    </section>


        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="secTitle text-center">
                        <h3 class="m-0">Awards & Recognition</h3>

                    </div>
                    <div class="swiper media">

                        <div class="swiper-wrapper">

                            
                                <div class="swiper-slide awards-img">
                                    <img src="{{ asset('storage/media/67b846aeeca79.jpg') }}" alt="news-img">
                                                                            <p class="m-0">In 2024, Ananda Dairy was honored at the Inter Dairy Awards for its exceptional adoption of Best Processing Practices. The award was received by the company's Chairman and Managing Director, Dr. Radhey Shyam Dixit, during a ceremony in Mumbai. 

</p>
                                                                    </div>

                            
                                <div class="swiper-slide awards-img">
                                    <img src="images/67b841ab5112a.png" alt="news-img">
                                                                            <p class="m-0">Ananda Dairy was honored with the Bronze Medal in the Private Sector category at the India International Trade Fair (IITF). This recognition underscores Ananda Dairy's unwavering commitment to quality and excellence in the dairy industry in 2024.</p>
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
                                        <a target="_blank" href="images/67b846aeeca79.mp4">
                                            <img src="../../cdn-icons-png.flaticon.com/512/3024/3024584.png" alt="" class="video-icon">
                                                                                            <video width="100" height="100">
                                                    <source src="images/67b846aeeca79.mp4" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            
                                            <div class="video-text">
                                                
                                                                                           </div>
                                        </a>
                                    </div>
                                </div>

                                                            <div class="swiper-slide">
                                    <div class="video-box">
                                        <a target="_blank" href="images/67b8430238724.mp4">
                                            <img src="../../cdn-icons-png.flaticon.com/512/3024/3024584.png" alt="" class="video-icon">
                                                                                            <video width="100" height="100">
                                                    <source src="images/67b8430238724.mp4" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            
                                            <div class="video-text">
                                                
                                                                                           </div>
                                        </a>
                                    </div>
                                </div>

                            



                        </div>
                        <div class="swiper-button-next">
                            <img src="../../developmentalphawizz.com/custom-image/swiper-logo.png" alt="icon">
                        </div>
                        <div class="swiper-button-prev">
                            <img src="../../developmentalphawizz.com/custom-image/swiper-logo.png" alt="icon">
                        </div>

                    </div>
                </div>

            </div>
            @endsection