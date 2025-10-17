<footer>
    <section>
            <div class="footerNew">
        <div class="footerNew-Overlay">
          <div class="container">
            <div class="footerNew-line aos-init aos-animate" data-aos="fade-up"></div>
            <div class="footerNew-content">
              <div class="footerNew-content-container
                col-12 col-sm-12 col-md-12 col-lg-9 col-xl-9">
                <div>
                  <div class="footerNew-Logo">
                    <a href="index.html">
                      <img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}"  alt="logo">
                    </a>
                  </div>

                  <!---->
                  <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-center mobile-para">
                    <div class="footerNew-about ">                                 {{ $settings->description }}                                                                  </div>
                  </div>
                  <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-center mobile-box-footer">
                    <div class="footerNew-contact-container col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                      <div class="footerNew-contactInfo col-12 col-sm-4 col-md-4 col-lg-4 col-xl-4 ">
                        <div data-aos="fade-down" class="aos-init aos-animate">
                          <div class="contactInfoHead">Write us</div>
                          <div class="contactInfoText">
                            <p><a href="mailto:customercare@ananda.in">{{ $settings->email }}</a></p>
                          </div>
                        </div>
                      </div>
                      <div id="contactInfoHeadID" class="footerNew-contactInfo col-12 col-sm-4 col-md-4 col-lg-4 col-xl-4 ">
                        <div data-aos="fade-down" class="aos-init aos-animate">
                          <div class="contactInfoHead">Address</div>
                          <div class="contactInfoText">
                            <p>                     {{ $settings->address }}</p>
                          </div>
                        </div>
                      </div>
                      <div class="footerNew-contactInfo col-12 col-sm-4 col-md-4 col-lg-4 col-xl-4 ">
                        <div data-aos="fade-down" class="aos-init aos-animate">
                          <div class="contactInfoHead">Phone</div>
                          <div class="contactInfoText">
                            <!-- <p>9582775555</p> -->
                            <p><a href="tel:{{ $settings->phone }}">{{ $settings->phone }}</a></p>
                          </div>
                        </div>

                      </div>

                    </div>
                  </div>
                  <div class="footerNew-SocialMedia-Container  col-12 col-md-12 col-lg-12 col-xl-12">
                    <div class="col-12 col-md-4 col-lg-4 col-xl-4">
                      <div class="socialMedia-container">
                       <div class="socialMedia-container">
                            @if(!empty($settings->social_links))
                              @foreach ($settings->social_links as $link)
                                <div class="mediaIcon">
                                  <a href="{{ $link['url'] }}" target="_blank">
                                    @switch(strtolower($link['platform']))
                                        @case('facebook')
                                            <i class="fab fa-facebook-f socialMediaIcon"></i>
                                            @break
                                        @case('instagram')
                                            <i class="fab fa-instagram socialMediaIcon"></i>
                                            @break
                                        @case('linkedin')
                                            <i class="fab fa-linkedin socialMediaIcon"></i>
                                            @break
                                        @case('twitter')
                                            <i class="fa-brands fa-x-twitter socialMediaIcon"></i>
                                            @break
                                        @case('youtube')
                                            <i class="fab fa-youtube socialMediaIcon"></i>
                                            @break
                                        @default
                                            <span>{{ $link['platform'] }}</span>
                                    @endswitch
                                  </a>
                                </div>
                              @endforeach
                            @endif
                      <!-- <div class="mediaIcon"><a href="https://www.facebook.com/AnandaDairy"><i class="fab fa-facebook-f socialMediaIcon"></i></a></div>
                        <div class="mediaIcon"><a href="https://www.instagram.com/anandadairy/"><i class="fa-brands fa-instagram socialMediaIcon"></i></a></div>
                        <div class="mediaIcon"><a href="https://in.linkedin.com/company/ananda-dairy-i-ltd"><i class="fa-brands fa-linkedin socialMediaIcon"></i></a></div>
                        <div class="mediaIcon"><a href="https://x.com/AnandaDairy"><i class="fa-brands fa-square-x-twitter socialMediaIcon"></i></a></div>
                        
                        <div class="mediaIcon"><a href="https://www.youtube.com/channel/UCDZAixz27RM3ZwhC-CXUgBw"><i class="fa-brands fa-youtube socialMediaIcon"></i></a></div>-->
                      </div> 
                    </div>
                  </div>

                </div>

              </div>
            </div>
            <div class="copyrightNew">
              COPYRIGHT © owned by Ananda Dairy Ltd. 2025<br>
              <a href="../privacy-policy.html">Privacy Policy</a>
              <a href="terms_condition.html">Terms & Conditions</a>
              <a target="_blank" href="https://developmentalphawizz.com/custom-image/plasticdosanddonts.pdf">Plastic Wastage Policy</a>
              <a target="_blank" href="faq.html">FAQ</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </footer>

  
<!-- partial -->


        <!-- partial:partia/__scripts.php -->

        <script src="js/swiper-bundle.min.js"></script>



        <script>
            var swiper = new Swiper(".media", {
              navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
              },
            });
        </script>

        <script>
            var swiper = new Swiper(".video", {
              navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
              },
              breakpoints: {
                // when window width is >= 320px
                320: {
                  slidesPerView: 1,
                  spaceBetween: 10,
                },
                // when window width is >= 640px
                640: {
                  slidesPerView: 2,
                  spaceBetween: 20,
                },
                // when window width is >= 1024px
                1024: {
                  slidesPerView: 3,
                  spaceBetween: 30,
                },
                // when window width is >= 1440px
                1440: {
                  slidesPerView: 4,
                  spaceBetween: 30,
                }
              }
            });
        </script>

        <script>
            var swiper = new Swiper(".likeswiper", {
              slidesPerView: 5,
              spaceBetween: 30,
              pagination: {
                el: ".swiper-pagination",
                clickable: true,
              },
              navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
              },
              loop: true,
              autoplay: {
                delay: 3000, // Autoplay delay in milliseconds
                disableOnInteraction: false, // Autoplay won't stop after interactions like clicking on a navigation button
              },
              breakpoints: {
                320: {
                  slidesPerView: 1,
                },
                768: {
                  slidesPerView: 2,
                  spaceBetween: 20,
                },
                992: {
                  slidesPerView: 5,
                  spaceBetween: 20,
                }
              },
            });
        </script>

        <script>
            var swiper = new Swiper(".homeBannerSwiper", {
              loop: true,
              effect: "fade",
              autoplay: {
                delay: 3000,
              },
              mousewheel: false,
              keyboard: true,
            });
        </script>

        <script>
            var swiper = new Swiper(".testimonialSwiper", {
              slidesPerView: "3",
              loop: true,
              autoplay: {
                delay: 3000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
              },
              spaceBetween: 30,
        
              breakpoints: {
                320: {
                  slidesPerView: 1,
                },
                768: {
                  slidesPerView: 2,
                  spaceBetween: 20,
                },
                992: {
                  slidesPerView: 3,
                  spaceBetween: 20,
                }
              },
              pagination: {
                el: ".swiper-pagination",
              },
            });
        </script>

        <script src="js/aos.js"></script>
        <script src="js/jquery-3.4.1.min.js"></script>
        <script src="js/popper.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/imagesloaded.min.js"></script>
        <script src="js/jquery.magnific-popup.min.js"></script>
        <script src="js/jquery.countdown.min.js"></script>
        <script src="js/jquery.waypoints.min.js"></script>
        <script src="js/jquery.counterup.min.js"></script>
        <script src="js/jquery.zoom.min.js"></script>
        <script src="js/jquery.inview.min.js"></script>
        <script src="js/jquery.event.move.js"></script>
        <script src="js/wow.min.js"></script>
        <script src="js/isotope.pkgd.min.js"></script>
        <script src="js/slick.min.js"></script>
        <script src="js/ion.rangeSlider.min.js"></script>
        <script src="js/main.js"></script>

        <script src="js/jquery-3.6.0.min.js"></script>
        <script src="js/4.0.1/jquery.waypoints.min.js"></script>
        <script src="js/jquery.counterup.js"></script>

        <script>
            $(document).ready(function() {
              $('.counter-run').each(function() {
                let count = 0;
                let counterElement = $(this);
                let target = parseInt(counterElement.attr('data-target')); // Get target from data-target attribute
                let increment = target / 100; // Control the speed of the count
        
                function counterUp() {
                  let interval = setInterval(function() {
                    count += increment;
                    counterElement.text(Math.floor(count));
                    if (count >= target) {
                      clearInterval(interval);
                      counterElement.text(target); // Ensure final number is accurate
                    }
                  }, 10); // Adjust time delay between increments
                }
        
                // Trigger the counter when the element is in view
                counterElement.waypoint(function() {
                  counterUp(); // Start the counter when the element comes into view
                  this.destroy(); // Ensure the counter runs only once
                }, {
                  offset: '100%' // Starts when the element is fully visible
                });
              });
            });
        </script>

        <script src="js/slick.min.js"></script>


        <script>
            AOS.init();
        </script>



        <!-- partial -->
        <style>
            .mr-1 {
              margin-right: 5px !important;
            }
        
            iframe.VIpgJd-ZVi9od-xl07Ob-OEVmcd.skiptranslate {
              position: absolute;
              z-index: 9999;
            }
        
            .goog-te-gadget {
              color: transparent !important;
              height: 24px;
            }
        
            .phoneicon {
              transform: rotate(107deg);
            }
        
            .footer-widget ul li {
              display: flex;
              margin: 0;
              align-items: center;
              transition: 0.3s;
            }
        
            .sigma_footer-bottom ul li,
            ol li {
              margin: 0;
              display: flex;
              align-items: center;
              gap: 7px;
            }
        </style>
