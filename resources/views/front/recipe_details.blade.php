@extends('layouts.app')

@section('content')
    <div class="section sigma_post-single">
    <div class="container">

      <div class="row">

        <div class="col-lg-12">
                      <div class="post-detail-wrapper">

              <div class="entry-content d-flex col-12">
                <div class="productDetailImg" class="col-lg-5">
                  <a href="images/67e234766f150.png" class="gallery-thumb">
                    <img src="{{ asset('storage/recipes/67e234766f150.png') }}" alt="post">
                </div>

                </a>
                <div class="col-lg-7 productDetailHead">

                  <h4 class="productTitle">Dahi Bhalla</h4>
                  <div class="underLine"></div>


                  <ul class="nav nav-pills about-nav  pt-3 " id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                      <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Recipe Details</button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Ingredients</button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link " id="method-tab" data-bs-toggle="tab" data-bs-target="#method-tab-pane" type="button" role="tab" aria-controls="method-tab-pane" aria-selected="true">Method</button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link" id="nutritional-tab" data-bs-toggle="tab" data-bs-target="#nutritional-tab-pane" type="button" role="tab" aria-controls="nutritional-tab-pane" aria-selected="false">Nutritional Facts</button>
                    </li>

                     <li class="nav-item" role="presentation">
                      <button class="nav-link" id="link-tab" data-bs-toggle="tab" data-bs-target="#link-tab-pane" type="button" role="tab" aria-controls="link-tab-pane" aria-selected="false">Video</button>
                    </li>

                  </ul>

                  <div class="tab-content about-tab  mt-0" id="myTabContent">

                    <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                      <!-- <p class="section-title bg-white text-start text-primary pe-3">Recipe Details</p> -->
                      <p class="mb-2">
                        <p>Preparation Time: 8-10 hours&nbsp;<br>Cooking Time: 30-40 minutes&nbsp;<br>Servings: 4</p>                      </p>


                    </div>

                    <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                      <!-- <p class="section-title bg-white text-start text-primary pe-3 ">Ingredients</p> -->

                      <p class="mb-2">
                        <p>Split black gram skinless (dhuli urad dal) 1-1/2 cups</p><p>Salt to taste</p><p>Red chilli powder 1 teaspoon</p><p>Raisins 15-20</p><p>Asafoetida pinch</p><p>Oil for deep frying</p><p>ANANDA YOGURT 6-7 cups</p><p>Rock salt (sendha namak)1 teaspoon</p><p>Mint chutney to taste</p><p>Sweet date and tamarind chutney to taste</p><p>Roasted cumin powder 2 teaspoon</p><p>Fresh coriander leaves, chopped 2 tablespoon</p><p>Ginger, cut into thin strips 1-inch piece</p><p>Green chili chopped</p>                      </p>


                    </div>
                    <div class="tab-pane fade" id="method-tab-pane" role="tabpanel" aria-labelledby="method-tab" tabindex="0">
                      <!-- <p class="section-title bg-white text-start text-primary pe-3 ">Method</p> -->

                      <p class="mb-2">
                        <p>Wash and soak dal in three cups of cold water overnight.</p><p>Drain off excess water the following day. Grind dal to a smooth paste.</p><p>Whisk half a teaspoon of salt, half a teaspoon of red chilli powder, raisins and asafoetida into the batter.</p><p>Heat sufficient oil in a kadai. Drop batter in tablespoonfuls in it and fry until light golden.</p><p>Drain onto an absorbent paper. These are now called bhallas or vadas. Put bhallas in sufficient quantity of hot water. Leave for two minutes. Squeeze between your palms to drain out water. Whisk yogurt (ANANDA YOGURT) well with rock salt (kala namak) and salt to taste. Place bhallas on a plate and cover with yogurt (ANANDA YOGURT). Add mint chutney and tamarind chutney. Sprinkle red chilli powder and roasted cumin powder. Garnish with coriander leaves, ginger julienne and chopped green chillies and serve immediately.</p>                      </p>


                    </div>
                    <div class="tab-pane fade" id="nutritional-tab-pane" role="tabpanel" aria-labelledby="nutritional-tab" tabindex="0">
                      <!-- <p class="section-title bg-white text-start text-primary pe-3 ">Nutritional Facts</p> -->

                      <p class="mb-2">
                        <p>Amount per Serving Calories 140</p><p>Calories from Fat 72.0</p><p>Total Fat 8g 12%</p><p>Cholesterol 0mg 0%</p><p>Total Carbohydrate 11g 3%</p><p>Protein 5g 10%</p>                      </p>


                    </div>

                          
                        <div class="mt-3 d-flex justify-content-between text-start tab-pane fade" id="link-tab-pane" role="tabpanel" aria-labelledby="link-tab" tabindex="0">
                                                            <p class="mb-2">
                                    <a href="https://www.instagram.com/reel/DHI-gsTvPRu/" target="_blank">https://www.instagram.com/reel/DHI-gsTvPRu/</a>
                                </p>
                                                    </div>


                  </div>

                </div>

              </div>
                        </div>

        </div>

      </div>
    </div>
    <section class="we-may-section py-5 pt-3">
      <div class="container">

        <div class="sec-Head text-center mb-4">
          <h2>We May Also Have</h2>
        </div>

        <div class="col-12">
                    <div class="swiper likeswiper">
            <div class="swiper-wrapper">

              
                <div class="swiper-slide product-box">
                  <div class="product-final-grid-box relatedRecipeBox">
                    <div class="product-final-img relatedRecipeImg">
                     <a  href="{{ route('front.recipes.details') }}" alt=""><img src="{{ asset('storage/recipes/683d46b9285f9.png') }}" alt="Image Not Available"></a>
                    </div>
                    <div class="product-final-text relatedRecipeText">
                      <h3><a  href="{{ route('front.recipes.details') }}" alt="">Chilli Paneer</a></h3>
                      <p><p>Various types of dishes are prepared from paneer, but the taste that comes in Chilli Paneer cannot be compared with any other paneer dish. Let's see its very simple recipe.</p></p>
                      <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn relatedRecipe">View More</a>
                    </div>
                  </div>
                </div>

              
                <div class="swiper-slide product-box">
                  <div class="product-final-grid-box relatedRecipeBox">
                    <div class="product-final-img relatedRecipeImg">
                      <a  href="{{ route('front.recipes.details') }}" alt=""><img src="{{ asset('storage/recipes/683d4b74925a0.png') }}" alt="Image Not Available"></a>
                    </div>
                    <div class="product-final-text relatedRecipeText">
                      <h3><a  href="{{ route('front.recipes.details') }}" alt="">Nawabi Paneer</a></h3>
                      <p><p><strong>Nawabi Paneer</strong> is a rich and luxurious North Indian dish inspired by the royal kitchens of the Nawabs. It features soft cubes of paneer simmered in a creamy, aromatic gravy made from a blend of fried onions, tomatoes, cashew nut paste, and fragrant spices like cardamom, cinnamon, and cloves.&nbsp;</p></p>
                      <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn relatedRecipe">View More</a>
                    </div>
                  </div>
                </div>

              
                <div class="swiper-slide product-box">
                  <div class="product-final-grid-box relatedRecipeBox">
                    <div class="product-final-img relatedRecipeImg">
                      <a  href="{{ route('front.recipes.details') }}" alt=""><img src="{{ asset('storage/recipes/683935ee7810b.png') }}" alt="Image Not Available"></a>
                    </div>
                    <div class="product-final-text relatedRecipeText">
                      <h3><a  href="{{ route('front.recipes.details') }}" alt="">Crispy Paneer Pakora</a></h3>
                      <p><p>Crunchy on the outside and soft inside, these fritters are perfect for tea-time or as a monsoon treat, best served with green chutney or ketchup.</p></p>
                      <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn relatedRecipe">View More</a>
                    </div>
                  </div>
                </div>

              
                <div class="swiper-slide product-box">
                  <div class="product-final-grid-box relatedRecipeBox">
                    <div class="product-final-img relatedRecipeImg">
                      <a  href="{{ route('front.recipes.details') }}" alt=""><img src="{{ asset('storage/recipes/683d495b6aeda.png') }}" alt="Image Not Available"></a>
                    </div>
                    <div class="product-final-text relatedRecipeText">
                      <h3><a  href="{{ route('front.recipes.details') }}" alt="">Sattu Buttermilk</a></h3>
                      <p><p>Summer are all about drinks and thandi thandi chaach &amp; lassi are Garmi bhagane ki magical remedy ?<br>&nbsp;</p></p>
                      <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn relatedRecipe">View More</a>
                    </div>
                  </div>
                </div>

              
                <div class="swiper-slide product-box">
                  <div class="product-final-grid-box relatedRecipeBox">
                    <div class="product-final-img relatedRecipeImg">
                      <a  href="{{ route('front.recipes.details') }}" alt=""><img src="{{ asset('storage/recipes/67e234766f150.png') }}" alt="Image Not Available"></a>
                    </div>
                    <div class="product-final-text relatedRecipeText">
                      <h3><a  href="{{ route('front.recipes.details') }}" alt="">Dahi Bhalla</a></h3>
                      <p><p>Deep-fried balls of Urad dal, spiced, soaked, and served in yogurt. Dahi vada (also known as Dahi Bhalla in Punjabi, thayir vadai in Tamil and Malayalam, Telugu vada in Telugu, mosaru vade in Kannada, Dahi Barain Oriya and Doi Bora in Bengali) is an Indian chaat, prepared by soaking vadas in thick yogurt (ANANDA DAHI). Here we provide a simple and easy Dahi Bhalla recipe.</p></p>
                      <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn relatedRecipe">View More</a>
                    </div>
                  </div>
                </div>

              
                <div class="swiper-slide product-box">
                  <div class="product-final-grid-box relatedRecipeBox">
                    <div class="product-final-img relatedRecipeImg">
                      <a  href="{{ route('front.recipes.details') }}" alt=""><img src="{{ asset('storage/recipes/683d4d1b5dbbf.png') }}" alt="Image Not Available"></a>
                    </div>
                    <div class="product-final-text relatedRecipeText">
                      <h3><a  href="{{ route('front.recipes.details') }}" alt="">Kesar Badam Bread Pudding</a></h3>
                      <p><p>Bread Pudding</p></p>
                      <a  href="{{ route('front.recipes.details') }}" class="productfinalBtn relatedRecipe">View More</a>
                    </div>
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

    </section>
 @endsection