 @extends('layouts.app')

 <div class="section sigma_post-single">
      <div class="container">

        <div class="row">

          <div class="col-lg-12">
                          <div class="post-detail-wrapper">

                <div class="entry-content d-flex col-12">
                  <div class="productDetailImg" class="col-lg-5">
                    <!-- <a href="https://ananda.in/uploads/67e22fc9b4c20.png" class="gallery-thumb">
                      <img src="https://ananda.in/uploads/67e22fc9b4c20.png" alt="post">
                  

                  </a> -->
                    <a href="images/67e22fc9b4c20.png">
                      <img src="images/67e22fc9b4c20.png" alt="Product Image" onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                    </a>
                  </div>
                  <div class="col-lg-7 productDetailHead">

                    <h4 class="productTitle">Chocolate Milkshake</h4>
                    <div class="underLine"></div>
                                          <span class="weight">Weight: 160 ml</span>
                    

                    <ul class="nav nav-pills about-nav  pt-3 " id="myTab" role="tablist">

                      
                        <li class="nav-item" role="presentation">
                          <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Description</button>
                        </li>

                      
                      
                    </ul>

                    <div class="tab-content about-tab  mt-0" id="myTabContent">
                       <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                          <p class="section-title bg-white text-start text-primary pe-3">Description</p>
                          <p class="mb-2">
                             @if($product->benefits)
                            <p> {!! nl2br(e($product->benefits)) !!}</p>
                            @endif
                        </div>
                      
                      

                    </div>

                  </div>

                </div>

              </div>

          </div>

        </div>
      </div>
      </div>



      <div class="section sigma_post-single">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="post-detail-wrapper">
                    <div class="entry-content d-flex col-12">
                        <!-- Product Image -->
                        <div class="productDetailImg col-lg-5">
                            <a href="{{ asset('storage/' . $product->image) }}">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     onerror="this.onerror=null; this.src='{{ asset('images/default.png') }}';">
                            </a>
                        </div>

                        <!-- Product Details -->
                        <div class="col-lg-7 productDetailHead">
                            <h4 class="productTitle">{{ $product->name }}</h4>
                            <div class="underLine"></div>

                            @if($product->weight)
                                <span class="weight">Weight: {{ $product->weight }}</span>
                            @endif

                            <!-- Tabs -->
                            <ul class="nav nav-pills about-nav pt-3" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active"
                                            id="home-tab"
                                            data-bs-toggle="tab"
                                            data-bs-target="#home-tab-pane"
                                            type="button"
                                            role="tab"
                                            aria-controls="home-tab-pane"
                                            aria-selected="true">
                                        Description
                                    </button>
                                </li>

                                @if($product->benefits)
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link"
                                                id="benefits-tab"
                                                data-bs-toggle="tab"
                                                data-bs-target="#benefits-tab-pane"
                                                type="button"
                                                role="tab"
                                                aria-controls="benefits-tab-pane"
                                                aria-selected="false">
                                            Benefits
                                        </button>
                                    </li>
                                @endif
                            </ul>

                            <!-- Tab Content -->
                            <div class="tab-content about-tab mt-0" id="myTabContent">
                                <!-- Description -->
                                <div class="tab-pane fade show active"
                                     id="home-tab-pane"
                                     role="tabpanel"
                                     aria-labelledby="home-tab"
                                     tabindex="0">
                                    <p class="section-title bg-white text-start text-primary pe-3">Description</p>
                                    <p class="mb-2">
                                        {!! nl2br(e($product->description)) !!}
                                    </p>
                                </div>

                                <!-- Benefits -->
                                @if($product->benefits)
                                    <div class="tab-pane fade"
                                         id="benefits-tab-pane"
                                         role="tabpanel"
                                         aria-labelledby="benefits-tab"
                                         tabindex="0">
                                        <p class="section-title bg-white text-start text-primary pe-3">f</p>
                                        <p class="mb-2">
                                            {!! nl2br(e($product->benefits)) !!}
                                        </p>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
