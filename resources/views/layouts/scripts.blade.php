  <script src="../../ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script>
    $(document).ready(function() {
      // console.log(english);
      // $.ajax({
      //   type: 'POST',
      //   url: 'https://ananda.in/website/update_session_language',
      //   data: {
      //     language: 'english'
      //   },
      //   success: function(response) {
      //     // location.reload();
      //     console.log(response); // Optional: Log response
      //   }
      // });
      $('#language').change(function() {
        var selectedLanguage = $(this).val();
        console.log(selectedLanguage);
        $.ajax({
          type: 'POST',
          url: 'https://ananda.in/website/update_session_language',
          data: {
            language: selectedLanguage
          },
          success: function(response) {
            location.reload();
            console.log(response); // Optional: Log response
          }
        });
      });
    });
  </script>
  <!-- <script>
    $(document).ready(function() {
      // Add class on button click
      $('.sidebar-btn').on('click', function() {
        $('.sidebar-box').addClass('active');
      });

      // Remove class on close button click
      $('.close-sidebar').on('click', function() {
        $('.sidebar-box').removeClass('active');
      });
    });
  </script> -->

  <!--<script>
    $(document).ready(function() {
      $('.position-relative').hover(
        function() {
          $(this).find('.dropdown-submenu').stop(true, true).slideDown(200); // Show the submenu
        },
        //function() {
        //    $(this).find('.dropdown-submenu').stop(true, true).slideUp(200); // Hide the submenu
        //}
      );

      // Optionally, hide the submenu if clicking outside
      $(document).on('click', function(event) {
        if (!$(event.target).closest('.position-relative').length) {
          $('.dropdown-submenu').slideUp(200); // Hide all submenus
        }
      });
    });
  </script>-->
  <!--
  <script>
    $(document).ready(function() {
      // Show submenu on hover
      $('.dropdown-submenu').click(
        function() {
          $(this).find('.dropdown-sub-submenu').stop(true, true).slideDown(200); // Show the nested submenu
        },
        function() {
          $(this).find('.dropdown-sub-submenu').stop(true, true).slideUp(200); // Hide the nested submenu
        }
      );

      // Show nested submenu on click
      $('.dropdown-item').on('click', function(event) {
        event.stopPropagation(); // Prevent the event from bubbling up
        $(this).siblings('.dropdown-sub-submenu').stop(true, true).slideToggle(200); // Toggle the nested submenu
      });

      // Optionally, hide all submenus if clicking outside
      $(document).on('click', function(event) {
        if (!$(event.target).closest('.position-relative').length) {
          $('.dropdown-submenu, .dropdown-sub-submenu').slideUp(200); // Hide all submenus
        }
      });
    });
  </script> -->
  <script src="../../code.jquery.com/jquery-3.6.0.min.js"></script>
  <!--<script>
    // jQuery to handle dropdown visibility
    $(document).ready(function() {
      $('.dropdown-item').hover(function() {
        $(this).siblings('.dropdown-submenu').stop(true, true).slideDown(200);
      }, function() {
        $(this).siblings('.dropdown-submenu').stop(true, true).slideUp(200);
      });

      $('.dropdown-submenu .dropdown-item').hover(function() {
        $(this).siblings('.dropdown-sub-submenu').stop(true, true).slideDown(200);
      }, function() {
        $(this).siblings('.dropdown-sub-submenu').stop(true, true).slideUp(200);
      });
    });
    //$(document).ready(function() {
    //  $('.new-side').click(function() {
    //      $('.new-side').toggleClass('showing');
    //    });
    //});
  </script>-->

  <!--<script>
    $(document).ready(function() {
      // Handle dropdown item clicks
      $('.dropdown-item').on('click', function(event) {
        event.stopPropagation(); // Prevent the event from bubbling up to parent elements

        // Get the ID associated with the clicked item
        var categoryId = $(this).data('id');

        // Close all other dropdowns by removing 'showing' class
        $('.dropdown-submenu').removeClass('showing');

        // Toggle the corresponding submenu based on the ID
        $('.dropdown-submenu[data-category-id="' + categoryId + '"]').toggleClass('showing');
      });

      // Handle new-side link clicks
      $('.new-side').click(function(e) {
        e.preventDefault(); // Prevent the default action of the link

        // Get the ID of the clicked new-side link
        var categoryId = $(this).data('id');

        // Close all subCategoryLists by removing the 'showing' class
        $('.subCategoryList').removeClass('showing');

        // Open the subCategoryList corresponding to the clicked new-side link and add the 'showing' class
        var $currentSubCategory = $('.subCategoryList[data-category-id="' + categoryId + '"]');
        $currentSubCategory.toggleClass('showing'); // This will toggle the class

        // Optionally toggle the 'showing' class on the clicked new-side link itself
        $(this).toggleClass('showing');
      });
    });
  </script>-->

  <script>
    $(document).ready(function() {
      // Prevent dropdown menu from closing when clicking on newSubmenu
      $('.newSubmenu').click(function(event) {
        event.preventDefault(); // Prevent default anchor click behavior
        event.stopPropagation(); // Stop event from propagating to the dropdown

        // Close all other open subCategoryLists
        $('.subCategoryList').not($(this).next('.subCategoryList')).slideUp();

        // Toggle the clicked subCategoryList
        $(this).next('.subCategoryList').slideToggle();
      });

      // Toggle childCategoryList when subCategoryLink is clicked (accordion effect)
      $('.subCategoryLink').click(function(event) {
        event.preventDefault(); // Prevent default anchor click behavior
        event.stopPropagation(); // Stop event from propagating to the dropdown

        // Close all other open childCategoryLists within the same submenu
        $(this).closest('.subCategoryList').find('.childCategoryList').not($(this).next('.childCategoryList')).slideUp();

        // Toggle the clicked childCategoryList
        $(this).next('.childCategoryList').slideToggle();
      });

      // Prevent the main dropdown from closing when clicking inside it
      $('.dropdown-menu').click(function(event) {
        event.stopPropagation();
      });
    });
  </script>


  <script>
    // View More Subcategories functionality
    document.querySelectorAll('.viewMoreSubcategories').forEach(item => {
      item.addEventListener('click', function() {
        let categoryId = this.getAttribute('data-category-id');
        let subCategoryList = this.closest('ul').querySelectorAll('.subCategory.hidden');

        // Display all hidden subcategories
        subCategoryList.forEach(subCategory => {
          subCategory.style.display = 'block';
          subCategory.classList.remove('hidden');
        });

        // Hide the "View More" button after it's clicked
        this.style.display = 'none';
      });
    });

    // View More Child Categories functionality (same idea for child categories)
    document.querySelectorAll('.viewMoreChildren').forEach(item => {
      item.addEventListener('click', function() {
        let subCategoryId = this.getAttribute('data-subcategory-id');
        let childCategoryList = this.closest('ul').querySelectorAll('.childCategoryList .hidden');

        // Display all hidden child categories
        childCategoryList.forEach(childCategory => {
          childCategory.style.display = 'block';
          childCategory.classList.remove('hidden');
        });

        // Hide the "View More" button after it's clicked
        this.style.display = 'none';
      });
    });
  </script>


  <script>
    setTimeout(function() {
      $('#success-message').fadeOut('slow');
    }, 3000);
  </script>

  <!--Event-Inner-Start-->











  <!--Hindi-->

  <!-- partial:partia/__footer.php -->
  <style>
    .animated {
      animation-duration: 1s;
      animation-fill-mode: both;
    }

    .VIpgJd-ZVi9od-vH1Gmf:before {
      position: absolute;
      content: "";
      background: white;
      width: 100%;
      height: 100%;
      top: 0;
      right: 0;
    }

    .VIpgJd-ZVi9od-vH1Gmf table {
      position: relative;
    }
  </style>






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





        <script src="js/jquery.min.js"></script>
        <script>
            $(document).ready(function() {
              // console.log(english);
              // $.ajax({
              //   type: 'POST',
              //   url: 'https://ananda.in/website/update_session_language',
              //   data: {
              //     language: 'english'
              //   },
              //   success: function(response) {
              //     // location.reload();
              //     console.log(response); // Optional: Log response
              //   }
              // });
              $('#language').change(function() {
                var selectedLanguage = $(this).val();
                console.log(selectedLanguage);
                $.ajax({
                  type: 'POST',
                  url: 'https://ananda.in/website/update_session_language',
                  data: {
                    language: selectedLanguage
                  },
                  success: function(response) {
                    location.reload();
                    console.log(response); // Optional: Log response
                  }
                });
              });
            });
        </script>

        <script src="js/jquery-3.6.0.min.js"></script>


        <!-- <script>
            $(document).ready(function() {
              // Prevent dropdown menu from closing when clicking on newSubmenu
              $('.newSubmenu').click(function(event) {
                event.preventDefault(); // Prevent default anchor click behavior
                event.stopPropagation(); // Stop event from propagating to the dropdown

                // Close all other open subCategoryLists
                $('.subCategoryList').not($(this).next('.subCategoryList')).slideUp();

                // Toggle the clicked subCategoryList
                $(this).next('.subCategoryList').slideToggle();
              });

              // Toggle childCategoryList when subCategoryLink is clicked (accordion effect)
              $('.subCategoryLink').click(function(event) {
                event.preventDefault(); // Prevent default anchor click behavior
                event.stopPropagation(); // Stop event from propagating to the dropdown

                // Close all other open childCategoryLists within the same submenu
                $(this).closest('.subCategoryList').find('.childCategoryList').not($(this).next('.childCategoryList')).slideUp();

                // Toggle the clicked childCategoryList
                $(this).next('.childCategoryList').slideToggle();
              });

              // Prevent the main dropdown from closing when clicking inside it
              $('.dropdown-menu').click(function(event) {
                event.stopPropagation();
              });
            });
        </script> -->


        <script>
            // View More Subcategories functionality
            document.querySelectorAll('.viewMoreSubcategories').forEach(item => {
              item.addEventListener('click', function() {
                let categoryId = this.getAttribute('data-category-id');
                let subCategoryList = this.closest('ul').querySelectorAll('.subCategory.hidden');

                // Display all hidden subcategories
                subCategoryList.forEach(subCategory => {
                  subCategory.style.display = 'block';
                  subCategory.classList.remove('hidden');
                });

                // Hide the "View More" button after it's clicked
                this.style.display = 'none';
              });
            });

            // View More Child Categories functionality (same idea for child categories)
            document.querySelectorAll('.viewMoreChildren').forEach(item => {
              item.addEventListener('click', function() {
                let subCategoryId = this.getAttribute('data-subcategory-id');
                let childCategoryList = this.closest('ul').querySelectorAll('.childCategoryList .hidden');

                // Display all hidden child categories
                childCategoryList.forEach(childCategory => {
                  childCategory.style.display = 'block';
                  childCategory.classList.remove('hidden');
                });

                // Hide the "View More" button after it's clicked
                this.style.display = 'none';
              });
            });
        </script>


        <script>
            setTimeout(function() {
              $('#success-message').fadeOut('slow');
            }, 3000);
        </script>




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

          <script>
            jQuery(document).ready(function($) {
                $('.slick.marquee').slick({
                    speed: 10000,
                    autoplay: true,
                    autoplaySpeed: 0,
                    centerMode: true,
                    cssEase: 'linear',
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    variableWidth: true,
                    infinite: true,
                    initialSlide: 1,
                    arrows: false,
                    buttons: false
                });

            });
        </script>



<!-- <script>
  document.addEventListener("DOMContentLoaded", function () {
    const dropdownToggle = document.querySelector(".nav-item.dropdown .dropdown-toggle");
    const dropdownMenu = document.querySelector(".nav-item.dropdown .dropdown-menu");

    dropdownToggle.addEventListener("click", function (e) {
      e.preventDefault();

      // Toggle dropdown
      dropdownMenu.classList.toggle("show");
      dropdownToggle.classList.toggle("show");
    });

    // Close dropdown when clicking outside
    document.addEventListener("click", function (e) {
      if (!dropdownToggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
        dropdownMenu.classList.remove("show");
        dropdownToggle.classList.remove("show");
      }
    });
  });
</script> -->

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const dropdowns = document.querySelectorAll(".nav-item.dropdown");

    dropdowns.forEach(function (dropdown) {
      const toggle = dropdown.querySelector(".dropdown-toggle");
      const menu = dropdown.querySelector(".dropdown-menu");

      toggle.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation(); // stop Bootstrap or parent events from interfering

        // Close other open dropdowns (optional)
        document.querySelectorAll(".dropdown-menu.show").forEach((openMenu) => {
          if (openMenu !== menu) {
            openMenu.classList.remove("show");
            openMenu.previousElementSibling?.classList.remove("show");
          }
        });

        // Toggle the current one
        menu.classList.toggle("show");
        toggle.classList.toggle("show");
      });
    });

    // Close dropdowns when clicking outside
    document.addEventListener("click", function (e) {
      document.querySelectorAll(".dropdown-menu.show").forEach((menu) => {
        menu.classList.remove("show");
        menu.previousElementSibling?.classList.remove("show");
      });
    });
  });
</script>
