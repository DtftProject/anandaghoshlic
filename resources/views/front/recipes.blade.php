@extends('layouts.app')

@section('content')

    <div class="container">
      
      <div class="row">
        <div class="col-12">

          <div class="row">

            <div class="nav product-list col-lg-3 col-md-12 col-12" id="pills-tab" role="tablist" aria-orientation="vertical">
              <h4 class="product-head">Categories</h4>

              <!-- <button class="nav-link product-all" id="#v-pills-all-tab" data-bs-toggle="pill" data-bs-target="#v-pills-all " type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">
                All (6)</button> -->

                <button class="nav-link product-all active" 
        id="v-pills-all-tab" 
        data-bs-toggle="pill" 
        data-bs-target="#v-pills-all" 
        type="button" 
        role="tab" 
        aria-controls="v-pills-all" 
        aria-selected="true">
    All (6)</button>

                                              <button class="nav-link product-1" id=" #v-pills-1-tab" data-bs-toggle="pill" data-bs-target="#v-pills-1 " type="button" role="tab" aria-controls="v-pills-home"
                  aria-selected="">Celebration Special (1) </button>

                                              <button class="nav-link product-5" id=" #v-pills-5-tab" data-bs-toggle="pill" data-bs-target="#v-pills-5 " type="button" role="tab" aria-controls="v-pills-home"
                  aria-selected="">Main Course (1) </button>

                                              <button class="nav-link product-6" id=" #v-pills-6-tab" data-bs-toggle="pill" data-bs-target="#v-pills-6 " type="button" role="tab" aria-controls="v-pills-home"
                  aria-selected="">Something Snacky (1) </button>

                                              <button class="nav-link product-7" id=" #v-pills-7-tab" data-bs-toggle="pill" data-bs-target="#v-pills-7 " type="button" role="tab" aria-controls="v-pills-home"
                  aria-selected="">Summer Drink (1) </button>

                                              <button class="nav-link product-8" id=" #v-pills-8-tab" data-bs-toggle="pill" data-bs-target="#v-pills-8 " type="button" role="tab" aria-controls="v-pills-home"
                  aria-selected="">Starters (1) </button>

                                              <button class="nav-link product-9" id=" #v-pills-9-tab" data-bs-toggle="pill" data-bs-target="#v-pills-9 " type="button" role="tab" aria-controls="v-pills-home"
                  aria-selected="">Dessert (1) </button>

                          </div>

            <div class="tab-content product-grid col-lg-9 col-md-12 col-12" id="v-pills-tabContent">
              <h4 class="product-head product">Recipes List </h4>

                              <div class="tab-pane fade " id="v-pills-1" role="tabpanel" aria-labelledby=" #v-pills-1-tab" tabindex="0">
                  <div class="row">
                                          
                        <div class="col-lg-4 col-md-6 col-12 mb-3">
                          <div class="product-final-grid-box">
                            <div class="product-final-img">
                              <a  href="{{ route('front.recipes.details') }}"><img src="{{ asset('storage/recipes/683d46b9285f9.png') }}"  alt="image not found"></a>
                            </div>
                            <div class="product-final-text productCardText">
                              <h3><a  href="{{ route('front.recipes.details') }}">Chilli Paneer</a></h3>
                              <p><p>Various types of dishes are prepared from paneer, but the taste that comes in Chilli Paneer cannot be compared with any other paneer dish. Let's see its very simple recipe.</p></p>
                              <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn productViewmore">View More</a>
                            </div>
                          </div>
                        </div>
                                                                                                                                                                                                                                                                              </div>
                </div>
                              <div class="tab-pane fade " id="v-pills-5" role="tabpanel" aria-labelledby=" #v-pills-5-tab" tabindex="0">
                  <div class="row">
                                                                                    
                        <div class="col-lg-4 col-md-6 col-12 mb-3">
                          <div class="product-final-grid-box">
                            <div class="product-final-img">
                              <a  href="{{ route('front.recipes.details') }}"><img  src="{{ asset('storage/recipes/683d4b74925a0.png') }}" alt="image not found"></a>
                            </div>
                            <div class="product-final-text productCardText">
                              <h3><a  href="{{ route('front.recipes.details') }}">Nawabi Paneer</a></h3>
                              <p><p><strong>Nawabi Paneer</strong> is a rich and luxurious North Indian dish inspired by the royal kitchens of the Nawabs. It features soft cubes of paneer simmered in a creamy, aromatic gravy made from a blend of fried onions, tomatoes, cashew nut paste, and fragrant spices like cardamom, cinnamon, and cloves.&nbsp;</p></p>
                              <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn productViewmore">View More</a>
                            </div>
                          </div>
                        </div>
                                                                                                                                                                                                                                    </div>
                </div>
                              <div class="tab-pane fade " id="v-pills-6" role="tabpanel" aria-labelledby=" #v-pills-6-tab" tabindex="0">
                  <div class="row">
                                                                                                                              
                        <div class="col-lg-4 col-md-6 col-12 mb-3">
                          <div class="product-final-grid-box">
                            <div class="product-final-img">
                              <a  href="{{ route('front.recipes.details') }}"><img  src="{{ asset('storage/recipes/683935ee7810b.png') }}" alt="image not found"></a>
                            </div>
                            <div class="product-final-text productCardText">
                              <h3><a  href="{{ route('front.recipes.details') }}">Crispy Paneer Pakora</a></h3>
                              <p><p>Crunchy on the outside and soft inside, these fritters are perfect for tea-time or as a monsoon treat, best served with green chutney or ketchup.</p></p>
                              <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn productViewmore">View More</a>
                            </div>
                          </div>
                        </div>
                                                                                                                                                                                          </div>
                </div>
                              <div class="tab-pane fade " id="v-pills-7" role="tabpanel" aria-labelledby=" #v-pills-7-tab" tabindex="0">
                  <div class="row">
                                                                                                                                                                        
                        <div class="col-lg-4 col-md-6 col-12 mb-3">
                          <div class="product-final-grid-box">
                            <div class="product-final-img">
                              <a  href="{{ route('front.recipes.details') }}"><img  src="{{ asset('storage/recipes/683d495b6aeda.png') }}" alt="image not found"></a>
                            </div>
                            <div class="product-final-text productCardText">
                              <h3><a  href="{{ route('front.recipes.details') }}">Sattu Buttermilk</a></h3>
                              <p><p>Summer are all about drinks and thandi thandi chaach &amp; lassi are Garmi bhagane ki magical remedy ?<br>&nbsp;</p></p>
                              <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn productViewmore">View More</a>
                            </div>
                          </div>
                        </div>
                                                                                                                                                </div>
                </div>
                              <div class="tab-pane fade " id="v-pills-8" role="tabpanel" aria-labelledby=" #v-pills-8-tab" tabindex="0">
                  <div class="row">
                                                                                                                                                                                                                  
                        <div class="col-lg-4 col-md-6 col-12 mb-3">
                          <div class="product-final-grid-box">
                            <div class="product-final-img">
                              <a  href="{{ route('front.recipes.details') }}"><img  src="{{ asset('storage/recipes/67e234766f150.png') }}" alt="image not found"></a>
                            </div>
                            <div class="product-final-text productCardText">
                              <h3><a  href="{{ route('front.recipes.details') }}">Dahi Bhalla</a></h3>
                              <p><p>Deep-fried balls of Urad dal, spiced, soaked, and served in yogurt. Dahi vada (also known as Dahi Bhalla in Punjabi, thayir vadai in Tamil and Malayalam, Telugu vada in Telugu, mosaru vade in Kannada, Dahi Barain Oriya and Doi Bora in Bengali) is an Indian chaat, prepared by soaking vadas in thick yogurt (ANANDA DAHI). Here we provide a simple and easy Dahi Bhalla recipe.</p></p>
                              <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn productViewmore">View More</a>
                            </div>
                          </div>
                        </div>
                                                                                                      </div>
                </div>
                              <div class="tab-pane fade " id="v-pills-9" role="tabpanel" aria-labelledby=" #v-pills-9-tab" tabindex="0">
                  <div class="row">
                                                                                                                                                                                                                                                            
                        <div class="col-lg-4 col-md-6 col-12 mb-3">
                          <div class="product-final-grid-box">
                            <div class="product-final-img">
                              <a  href="{{ route('front.recipes.details') }}"><img  src="{{ asset('storage/recipes/683d4d1b5dbbf.png') }}" alt="image not found"></a>
                            </div>
                            <div class="product-final-text productCardText">
                              <h3><a  href="{{ route('front.recipes.details') }}">Kesar Badam Bread Pudding</a></h3>
                              <p><p>Bread Pudding</p></p>
                              <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn productViewmore">View More</a>
                            </div>
                          </div>
                        </div>
                                                            </div>
                </div>
              

              <!-- for All -->
              <div class="tab-pane fade show active " id="v-pills-all" role="tabpanel" aria-labelledby="#v-pills-all-tab" tabindex="0">
                <div class="row">
                  

                    <div class="col-lg-4 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a  href="{{ route('front.recipes.details') }}"><img  src="{{ asset('storage/recipes/683d46b9285f9.png') }}" alt="image not found"></a>
                        </div>
                        <div class="product-final-text productCardText">
                          <h3><a  href="{{ route('front.recipes.details') }}">Chilli Paneer</a></h3>
                          <p><p>Various types of dishes are prepared from paneer, but the taste that comes in Chilli Paneer cannot be compared with any other paneer dish. Let's see its very simple recipe.</p></p>
                          <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn productViewmore">View More</a>
                        </div>
                      </div>
                    </div>

                  

                    <div class="col-lg-4 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a  href="{{ route('front.recipes.details') }}"><img  src="{{ asset('storage/recipes/683d4b74925a0.png') }}" alt="image not found"></a>
                        </div>
                        <div class="product-final-text productCardText">
                          <h3><a  href="{{ route('front.recipes.details') }}">Nawabi Paneer</a></h3>
                          <p><p><strong>Nawabi Paneer</strong> is a rich and luxurious North Indian dish inspired by the royal kitchens of the Nawabs. It features soft cubes of paneer simmered in a creamy, aromatic gravy made from a blend of fried onions, tomatoes, cashew nut paste, and fragrant spices like cardamom, cinnamon, and cloves.&nbsp;</p></p>
                          <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn productViewmore">View More</a>
                        </div>
                      </div>
                    </div>

                  

                    <div class="col-lg-4 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a  href="{{ route('front.recipes.details') }}"><img  src="{{ asset('storage/recipes/683935ee7810b.png') }}" alt="image not found"></a>
                        </div>
                        <div class="product-final-text productCardText">
                          <h3><a  href="{{ route('front.recipes.details') }}">Crispy Paneer Pakora</a></h3>
                          <p><p>Crunchy on the outside and soft inside, these fritters are perfect for tea-time or as a monsoon treat, best served with green chutney or ketchup.</p></p>
                          <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn productViewmore">View More</a>
                        </div>
                      </div>
                    </div>

                  

                    <div class="col-lg-4 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a  href="{{ route('front.recipes.details') }}"><img  src="{{ asset('storage/recipes/683935ee7810b.png') }}" alt="image not found"></a>
                        </div>
                        <div class="product-final-text productCardText">
                          <h3><a  href="{{ route('front.recipes.details') }}">Sattu Buttermilk</a></h3>
                          <p><p>Summer are all about drinks and thandi thandi chaach &amp; lassi are Garmi bhagane ki magical remedy ?<br>&nbsp;</p></p>
                          <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn productViewmore">View More</a>
                        </div>
                      </div>
                    </div>

                  

                    <div class="col-lg-4 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a  href="{{ route('front.recipes.details') }}"><img  src="{{ asset('storage/recipes/67e234766f150.png') }}" alt="image not found"></a>
                        </div>
                        <div class="product-final-text productCardText">
                          <h3><a  href="{{ route('front.recipes.details') }}">Dahi Bhalla</a></h3>
                          <p><p>Deep-fried balls of Urad dal, spiced, soaked, and served in yogurt. Dahi vada (also known as Dahi Bhalla in Punjabi, thayir vadai in Tamil and Malayalam, Telugu vada in Telugu, mosaru vade in Kannada, Dahi Barain Oriya and Doi Bora in Bengali) is an Indian chaat, prepared by soaking vadas in thick yogurt (ANANDA DAHI). Here we provide a simple and easy Dahi Bhalla recipe.</p></p>
                          <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn productViewmore">View More</a>
                        </div>
                      </div>
                    </div>

                  

                    <div class="col-lg-4 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a  href="{{ route('front.recipes.details') }}"><img  src="{{ asset('storage/recipes/683d4d1b5dbbf.png') }}" alt="image not found"></a>
                        </div>
                        <div class="product-final-text productCardText">
                          <h3><a  href="{{ route('front.recipes.details') }}">Kesar Badam Bread Pudding</a></h3>
                          <p><p>Bread Pudding</p></p>
                          <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn productViewmore">View More</a>
                        </div>
                      </div>
                    </div>

                                  </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

      <!-- Back To Top Start -->
  <div class="sigma_top style-5">
    <i class="far fa-angle-double-up"></i>
  </div>
  <!-- Back To Top End -->
 @endsection