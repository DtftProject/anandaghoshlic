@extends('layouts.app')
@section('content')

<!-- <section class="product-grid-section"> -->
    <div class="container-fluid custom-product-container">

        <div class="row">
            <div class="col-12">

                <div class="row position-relative">

                    <!-- <div class="nav product-list col-lg-2 col-md-2 col-12" id="v-pills-tab" role="tablist" aria-orientation="vertical">
              <h4 class="product-head">Categories</h4>

              <button class="nav-link product-all" id="#v-pills-all-tab" data-bs-toggle="pill" data-bs-target="#v-pills-all " type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">
                All (76)</button>

                                              <button class="nav-link product-26" id=" #v-pills-26-tab" data-bs-toggle="pill" data-bs-target="#v-pills-26 " type="button" role="tab" aria-controls="v-pills-home" aria-selected="">Fresh (24) </button>

                                              <button class="nav-link product-27" id=" #v-pills-27-tab" data-bs-toggle="pill" data-bs-target="#v-pills-27 " type="button" role="tab" aria-controls="v-pills-home" aria-selected="">Ambient (48) </button>

                                              <button class="nav-link product-28" id=" #v-pills-28-tab" data-bs-toggle="pill" data-bs-target="#v-pills-28 " type="button" role="tab" aria-controls="v-pills-home" aria-selected="">Frozen (4) </button>

                          </div> -->




                    <div class="nav product-list col-lg-3 col-md-4 col-12" id="v-pills-tab" role="tablist"
                        aria-orientation="vertical">
                        <h4 class="product-head">Categories</h4>

                        <!-- <button class="nav-link product-all" id="#v-pills-all-tab" data-bs-toggle="pill" data-bs-target="#v-pills-all" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">
                All (76)              </button> -->


                        <!-- Parent Category Button -->
                        <!-- <button class="nav-link side-arrow-btn product-26" id="#v-pills-26-tab"
                  data-toggle="sub-26" data-bs-toggle="pill" data-bs-target="#v-pills-26" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">
                  Fresh (7)                  Fresh                  <img src="https://cdn-icons-png.flaticon.com/512/271/271228.png" alt="" class="side-arrow">
                </button> -->

                        <button class="nav-link side-arrow-btn product" data-toggle="sub-26" data-bs-toggle="pill"
                            type="button" role="tab">
                            Fresh <img src="../../cdn-icons-png.flaticon.com/512/271/271228.png" alt=""
                                class="side-arrow">
                        </button>

                        <!-- Subcategories -->


                        <div class="subcategories" id="sub-26" style="display: none; padding-left: 20px;">

                            <!-- Subcategory Button -->
                            <button class="nav-link product-66" id="#v-pills-66-tab" data-toggle="child-66"
                                data-bs-toggle="pill" data-bs-target="#v-pills-66" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Paneer (4) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-72" id="#v-pills-72-tab" data-toggle="child-72"
                                data-bs-toggle="pill" data-bs-target="#v-pills-72" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Rabdi (1) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-73" id="#v-pills-73-tab" data-toggle="child-73"
                                data-bs-toggle="pill" data-bs-target="#v-pills-73" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Dahi (4) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-74" id="#v-pills-74-tab" data-toggle="child-74"
                                data-bs-toggle="pill" data-bs-target="#v-pills-74" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Chaach (2) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-75" id="#v-pills-75-tab" data-toggle="child-75"
                                data-bs-toggle="pill" data-bs-target="#v-pills-75" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="true">
                                Ananda Lassi (3) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-89" id="#v-pills-89-tab" data-toggle="child-89"
                                data-bs-toggle="pill" data-bs-target="#v-pills-89" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Tofu (1) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-93" id="#v-pills-93-tab" data-toggle="child-93"
                                data-bs-toggle="pill" data-bs-target="#v-pills-93" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Milk (9) </button>

                        </div>


                        <!--                   <div class="subcategories" id="sub-26" style="display: none; padding-left: 20px;">

                      <button class="nav-link product-66" id="#v-pills-66-tab" data-toggle="child-66" data-bs-toggle="pill" data-bs-target="#v-pills-66" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Paneer (4)
                                                  Ananda Paneer (4)


                      </button>




                      <button class="nav-link product-72" id="#v-pills-72-tab" data-toggle="child-72" data-bs-toggle="pill" data-bs-target="#v-pills-72" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Rabdi (1)
                                                  Ananda Rabdi (1)


                      </button>




                      <button class="nav-link product-73" id="#v-pills-73-tab" data-toggle="child-73" data-bs-toggle="pill" data-bs-target="#v-pills-73" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Dahi (4)
                                                  Ananda Dahi (4)


                      </button>




                      <button class="nav-link product-74" id="#v-pills-74-tab" data-toggle="child-74" data-bs-toggle="pill" data-bs-target="#v-pills-74" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Chaach (2)
                                                  Ananda Chaach (2)


                      </button>




                      <button class="nav-link product-75" id="#v-pills-75-tab" data-toggle="child-75" data-bs-toggle="pill" data-bs-target="#v-pills-75" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">

                        Ananda Lassi (3)
                                                  Ananda Lassi (3)


                      </button>




                      <button class="nav-link product-89" id="#v-pills-89-tab" data-toggle="child-89" data-bs-toggle="pill" data-bs-target="#v-pills-89" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Tofu (1)
                                                  Ananda Tofu (1)


                      </button>




                      <button class="nav-link product-93" id="#v-pills-93-tab" data-toggle="child-93" data-bs-toggle="pill" data-bs-target="#v-pills-93" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Milk  (9)
                                                  Ananda Milk  (9)


                      </button>



                                      </div>
                 -->











                        <!-- Parent Category Button -->
                        <!-- <button class="nav-link side-arrow-btn product-27" id="#v-pills-27-tab"
                  data-toggle="sub-27" data-bs-toggle="pill" data-bs-target="#v-pills-27" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">
                  Ambient (21)                  Ambient                  <img src="https://cdn-icons-png.flaticon.com/512/271/271228.png" alt="" class="side-arrow">
                </button> -->

                        <button class="nav-link side-arrow-btn product" data-toggle="sub-27" data-bs-toggle="pill"
                            type="button" role="tab">
                            Ambient <img src="../../cdn-icons-png.flaticon.com/512/271/271228.png" alt=""
                                class="side-arrow">
                        </button>

                        <!-- Subcategories -->


                        <div class="subcategories" id="sub-27" style="display: none; padding-left: 20px;">

                            <!-- Subcategory Button -->
                            <button class="nav-link product-70" id="#v-pills-70-tab" data-toggle="child-70"
                                data-bs-toggle="pill" data-bs-target="#v-pills-70" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Ghee (4) </button>


                            <!-- Subcategory Button -->


                            <!-- Subcategory Button -->
                            <button class="nav-link product-76" id="#v-pills-76-tab" data-toggle="child-76"
                                data-bs-toggle="pill" data-bs-target="#v-pills-76" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Flavoured Milk (PP Bottle) (8) </button>


                            <!-- Subcategory Button -->


                            <!-- Subcategory Button -->


                            <!-- Subcategory Button -->


                            <!-- Subcategory Button -->


                            <!-- Subcategory Button -->


                            <!-- Subcategory Button -->
                            <button class="nav-link product-90" id="#v-pills-90-tab" data-toggle="child-90"
                                data-bs-toggle="pill" data-bs-target="#v-pills-90" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Cream (1) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-91" id="#v-pills-91-tab" data-toggle="child-91"
                                data-bs-toggle="pill" data-bs-target="#v-pills-91" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Sweets (11) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-92" id="#v-pills-92-tab" data-toggle="child-92"
                                data-bs-toggle="pill" data-bs-target="#v-pills-92" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Oil (2) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-94" id="#v-pills-94-tab" data-toggle="child-94"
                                data-bs-toggle="pill" data-bs-target="#v-pills-94" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Milk (UHT) (2) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-135" id="#v-pills-135-tab" data-toggle="child-135"
                                data-bs-toggle="pill" data-bs-target="#v-pills-135" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Rusk (1) </button>


                            <!-- Subcategory Button -->


                            <!-- Subcategory Button -->
                            <button class="nav-link product-139" id="#v-pills-139-tab" data-toggle="child-139"
                                data-bs-toggle="pill" data-bs-target="#v-pills-139" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Paneer Spread (4) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-141" id="#v-pills-141-tab" data-toggle="child-141"
                                data-bs-toggle="pill" data-bs-target="#v-pills-141" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Tin Paneer (1) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-142" id="#v-pills-142-tab" data-toggle="child-142"
                                data-bs-toggle="pill" data-bs-target="#v-pills-142" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Milkshake (4) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-143" id="#v-pills-143-tab" data-toggle="child-143"
                                data-bs-toggle="pill" data-bs-target="#v-pills-143" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Pure Power (3) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-144" id="#v-pills-144-tab" data-toggle="child-144"
                                data-bs-toggle="pill" data-bs-target="#v-pills-144" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Badam Milk (4) </button>


                            <!-- Subcategory Button -->


                            <!-- Subcategory Button -->

                        </div>


                        <!--                   <div class="subcategories" id="sub-27" style="display: none; padding-left: 20px;">

                      <button class="nav-link product-70" id="#v-pills-70-tab" data-toggle="child-70" data-bs-toggle="pill" data-bs-target="#v-pills-70" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Ghee (4)
                                                  Ananda Ghee (4)


                      </button>




                      <button class="nav-link product-71" id="#v-pills-71-tab" data-toggle="child-71" data-bs-toggle="pill" data-bs-target="#v-pills-71" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Butter



                      </button>




                      <button class="nav-link product-76" id="#v-pills-76-tab" data-toggle="child-76" data-bs-toggle="pill" data-bs-target="#v-pills-76" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Flavoured Milk (PP Bottle) (8)
                                                  Flavoured Milk (PP Bottle) (8)


                      </button>




                      <button class="nav-link product-80" id="#v-pills-80-tab" data-toggle="child-80" data-bs-toggle="pill" data-bs-target="#v-pills-80" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Jalz Water



                      </button>




                      <button class="nav-link product-81" id="#v-pills-81-tab" data-toggle="child-81" data-bs-toggle="pill" data-bs-target="#v-pills-81" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Sugar



                      </button>




                      <button class="nav-link product-84" id="#v-pills-84-tab" data-toggle="child-84" data-bs-toggle="pill" data-bs-target="#v-pills-84" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Besan



                      </button>




                      <button class="nav-link product-86" id="#v-pills-86-tab" data-toggle="child-86" data-bs-toggle="pill" data-bs-target="#v-pills-86" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Idli Dosa Batter



                      </button>




                      <button class="nav-link product-87" id="#v-pills-87-tab" data-toggle="child-87" data-bs-toggle="pill" data-bs-target="#v-pills-87" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Paneer Bhurji



                      </button>




                      <button class="nav-link product-90" id="#v-pills-90-tab" data-toggle="child-90" data-bs-toggle="pill" data-bs-target="#v-pills-90" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Cream (1)
                                                  Ananda Cream (1)


                      </button>




                      <button class="nav-link product-91" id="#v-pills-91-tab" data-toggle="child-91" data-bs-toggle="pill" data-bs-target="#v-pills-91" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Sweets (11)
                                                  Ananda Sweets (11)


                      </button>




                      <button class="nav-link product-92" id="#v-pills-92-tab" data-toggle="child-92" data-bs-toggle="pill" data-bs-target="#v-pills-92" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Oil (2)
                                                  Ananda Oil (2)


                      </button>




                      <button class="nav-link product-94" id="#v-pills-94-tab" data-toggle="child-94" data-bs-toggle="pill" data-bs-target="#v-pills-94" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Milk (UHT) (2)
                                                  Milk (UHT) (2)


                      </button>




                      <button class="nav-link product-135" id="#v-pills-135-tab" data-toggle="child-135" data-bs-toggle="pill" data-bs-target="#v-pills-135" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Rusk (1)
                                                  Ananda Rusk (1)


                      </button>




                      <button class="nav-link product-137" id="#v-pills-137-tab" data-toggle="child-137" data-bs-toggle="pill" data-bs-target="#v-pills-137" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Premium Boondi



                      </button>




                      <button class="nav-link product-139" id="#v-pills-139-tab" data-toggle="child-139" data-bs-toggle="pill" data-bs-target="#v-pills-139" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Paneer Spread (4)
                                                  Ananda Paneer Spread (4)


                      </button>




                      <button class="nav-link product-141" id="#v-pills-141-tab" data-toggle="child-141" data-bs-toggle="pill" data-bs-target="#v-pills-141" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Tin Paneer (1)
                                                  Ananda Tin Paneer (1)


                      </button>




                      <button class="nav-link product-142" id="#v-pills-142-tab" data-toggle="child-142" data-bs-toggle="pill" data-bs-target="#v-pills-142" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Milkshake (4)
                                                  Ananda Milkshake (4)


                      </button>




                      <button class="nav-link product-143" id="#v-pills-143-tab" data-toggle="child-143" data-bs-toggle="pill" data-bs-target="#v-pills-143" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Pure Power (3)
                                                  Ananda Pure Power (3)


                      </button>




                      <button class="nav-link product-144" id="#v-pills-144-tab" data-toggle="child-144" data-bs-toggle="pill" data-bs-target="#v-pills-144" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Badam Milk (4)
                                                  Ananda Badam Milk (4)


                      </button>




                      <button class="nav-link product-145" id="#v-pills-145-tab" data-toggle="child-145" data-bs-toggle="pill" data-bs-target="#v-pills-145" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Khoya



                      </button>




                      <button class="nav-link product-147" id="#v-pills-147-tab" data-toggle="child-147" data-bs-toggle="pill" data-bs-target="#v-pills-147" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Skimmed Milk Powder



                      </button>



                                      </div>
                 -->











                        <!-- Parent Category Button -->
                        <!-- <button class="nav-link side-arrow-btn product-28" id="#v-pills-28-tab"
                  data-toggle="sub-28" data-bs-toggle="pill" data-bs-target="#v-pills-28" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">
                  Frozen (4)                  Frozen                  <img src="https://cdn-icons-png.flaticon.com/512/271/271228.png" alt="" class="side-arrow">
                </button> -->

                        <button class="nav-link side-arrow-btn product" data-toggle="sub-28" data-bs-toggle="pill"
                            type="button" role="tab">
                            Frozen <img src="../../cdn-icons-png.flaticon.com/512/271/271228.png" alt=""
                                class="side-arrow">
                        </button>

                        <!-- Subcategories -->


                        <div class="subcategories" id="sub-28" style="display: none; padding-left: 20px;">

                            <!-- Subcategory Button -->
                            <button class="nav-link product-85" id="#v-pills-85-tab" data-toggle="child-85"
                                data-bs-toggle="pill" data-bs-target="#v-pills-85" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Soya Chaap (1) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-88" id="#v-pills-88-tab" data-toggle="child-88"
                                data-bs-toggle="pill" data-bs-target="#v-pills-88" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Peas (2) </button>


                            <!-- Subcategory Button -->
                            <button class="nav-link product-140" id="#v-pills-140-tab" data-toggle="child-140"
                                data-bs-toggle="pill" data-bs-target="#v-pills-140" type="button" role="tab"
                                aria-controls="v-pills-home" aria-selected="false">
                                Ananda Sweet Corn (1) </button>


                            <!-- Subcategory Button -->

                        </div>


                        <!--                   <div class="subcategories" id="sub-28" style="display: none; padding-left: 20px;">

                      <button class="nav-link product-85" id="#v-pills-85-tab" data-toggle="child-85" data-bs-toggle="pill" data-bs-target="#v-pills-85" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Soya Chaap (1)
                                                  Ananda Soya Chaap (1)


                      </button>




                      <button class="nav-link product-88" id="#v-pills-88-tab" data-toggle="child-88" data-bs-toggle="pill" data-bs-target="#v-pills-88" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Peas (2)
                                                  Ananda Peas (2)


                      </button>




                      <button class="nav-link product-140" id="#v-pills-140-tab" data-toggle="child-140" data-bs-toggle="pill" data-bs-target="#v-pills-140" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Sweet Corn (1)
                                                  Ananda Sweet Corn (1)


                      </button>




                      <button class="nav-link product-146" id="#v-pills-146-tab" data-toggle="child-146" data-bs-toggle="pill" data-bs-target="#v-pills-146" type="button" role="tab" aria-controls="v-pills-home" aria-selected="false">

                        Ananda Mix Vegetables



                      </button>



                                      </div>
                 -->










                    </div>


                    <!-- <div class="tab-content product-grid col-lg-10 col-md-10 col-12" id="v-pills-tabContent">
              <h4 class="product-head product">Products List </h4>




                <div class="tab-pane fade " id="v-pills-1" role="tabpanel" aria-labelledby=" #v-pills-1-tab" tabindex="0">
                  <div class="row">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              </div>
                </div>


                <div class="tab-pane fade " id="v-pills-5" role="tabpanel" aria-labelledby=" #v-pills-5-tab" tabindex="0">
                  <div class="row">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              </div>
                </div>


                <div class="tab-pane fade " id="v-pills-6" role="tabpanel" aria-labelledby=" #v-pills-6-tab" tabindex="0">
                  <div class="row">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              </div>
                </div>


                <div class="tab-pane fade " id="v-pills-7" role="tabpanel" aria-labelledby=" #v-pills-7-tab" tabindex="0">
                  <div class="row">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              </div>
                </div>


                <div class="tab-pane fade " id="v-pills-8" role="tabpanel" aria-labelledby=" #v-pills-8-tab" tabindex="0">
                  <div class="row">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              </div>
                </div>


                <div class="tab-pane fade " id="v-pills-9" role="tabpanel" aria-labelledby=" #v-pills-9-tab" tabindex="0">
                  <div class="row">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              </div>
                </div>





              <div class="tab-pane fade " id="v-pills-all" role="tabpanel" aria-labelledby="#v-pills-all-tab" tabindex="0">
                <div class="row">


                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=39"><img src="https://ananda.in/uploads/681061efce613.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Rich Paneer</h3>
                          <p><p>Ananda Rich Paneer is the largest selling packed Paneer. It is a trusted Paneer, untouched by hand, and specially made for Indian recipes like Matar paneer, palak paneer, and tandoori paneer tikka.</p><ul><li>Deliciously Creamy</li><li>Protein Powerhouse</li><li>Calcium-Rich</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=39" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=40"><img src="https://ananda.in/uploads/671f473aed963.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Cow Milk Paneer</h3>
                          <p><p>Ananda brings you the low fat paneer still with all the nutrients. It is rich in proteins, prepared in pure and hygienic conditions. Ananda low fat paneer has a smooth and uniform texture and softness, perfect for calorie conscious people.</p><ul><li>Deliciously Creamy</li><li>Protein Powerhouse</li><li>Calcium-Rich</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=40" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=42"><img src="https://ananda.in/uploads/67e2437d64753.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Tin Paneer</h3>
                          <p><p>Ananda Tin Paneer is a convenient, long-lasting, and high-protein dairy product, perfect for those who love fresh paneer but need extended shelf life. Packed in a hygienic, airtight tin, it retains freshness, texture, and taste without compromising on quality.</p><ul><li>Long Shelf Life</li><li>High in Protein &amp; Calcium</li><li>Ready-to-Use Convenience</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=42" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=43"><img src="https://ananda.in/uploads/671f492c7fde4.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Natural Paneer</h3>
                          <p><p>Ananda Natural Paneer is one of the most trusted packed Paneer. Our Paneer is untouched by hand and is specially prepared by using Fresh lemon juice for different types of Indian recipes like shahi paneer, paneer bhurji, and Mughlai paneer.</p><ul><li>Deliciously Creamy</li><li>Protein Powerhouse</li><li>Calcium-Rich</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=43" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=47"><img src="https://ananda.in/uploads/67b9929866038.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Stawberry Flavoured Milk</h3>
                          <p><p>Ananda strawberry flavored milk to kill the summers. Our strawberry flavored milk is light and cool, with all the goodness of milk to endow you with essential nutrients. Also, to satisfy your thirst for a fruity milk drink.</p><ul><li><strong>Convenient &amp; Portable</strong></li><li><strong>Delicious Flavors</strong></li><li><strong>Rich in Nutrients</strong></li><li><strong>No Artificial Preservatives</strong></li><li><strong>Ready-to-Drink</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=47" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=48"><img src="https://ananda.in/uploads/67b9926becc89.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Vanilla Flavoured Milk</h3>
                          <p><p>We have added vanilla extract to our milk to give you the heavenly and earthy goodness of vanilla, and indulge you in its delicious smoothness. Enjoy Ananda vanilla flavored milkat lunch, dinner, and breakfast, or in a hot summer day</p><ul><li><strong>Convenient &amp; Portable</strong></li><li><strong>Delicious Flavors</strong></li><li><strong>Rich in Nutrients</strong></li><li><strong>No Artificial Preservatives</strong></li><li><strong>Ready-to-Drink</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=48" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=49"><img src="https://ananda.in/uploads/67b9920742a1c.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Butterscotch Flavoured Milk</h3>
                          <p><p>Butterscotch Flavored Milkis brought to you with all the goodness of pure and fresh milk. The flavored milk is low fat and cool, and has been formulated keeping in mind the hot summers and people’s love for these flavors. The product aims to encourage kids to drink more milk, as kids who avoid milk might miss many essential nutrients.</p><ul><li><strong>Convenient &amp; Portable</strong></li><li><strong>Delicious Flavors</strong></li><li><strong>Rich in Nutrients</strong></li><li><strong>No Artificial Preservatives</strong></li><li><strong>Ready-to-Drink</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=49" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=51"><img src="https://ananda.in/uploads/67b991d786664.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Chocolate Flavoured Milk</h3>
                          <p><p>All new Ananda chocolate milk is flavorsome and appetizing. Our chocolate milk contains the same great nutrients–including vitamin D, calcium and potassium – “nutrients of worry” that most kids fail to get in sufficient amount.</p><ul><li><strong>Convenient &amp; Portable</strong></li><li><strong>Delicious Flavors</strong></li><li><strong>Rich in Nutrients</strong></li><li><strong>No Artificial Preservatives</strong></li><li><strong>Ready-to-Drink</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=51" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=52"><img src="https://ananda.in/uploads/67b991865ff35.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Coffee Flavoured Milk</h3>
                          <p><p>Ananda brings your favourite flavoured milk in canned packages. The best part is that these milkshakes come in exciting ice cream flavors!</p><ul><li><strong>Convenient &amp; Portable</strong></li><li><strong>Delicious Flavors</strong></li><li><strong>Rich in Nutrients</strong></li><li><strong>No Artificial Preservatives</strong></li><li><strong>Ready-to-Drink</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=52" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=55"><img src="https://ananda.in/uploads/671f75f7b7a9d.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Rose Badam Milk</h3>
                          <p><p>Get ready to sip on something fabulous with our flavored rose badam milk, where the sweet vibe of roses dances with crunchy almond bits! Each gulp is like a garden party for your taste buds, bringing a fun twist to your everyday drink. Treat yourself to this floral fiesta in a glass—it’s a deliciously dreamy experience you won’t want to miss!</p><ul><li><strong>Convenient &amp; Portable</strong></li><li><strong>Delicious Flavors</strong></li><li><strong>Rich in Nutrients</strong>&nbsp;</li><li><strong>No Artificial Preservatives</strong>&nbsp;</li><li><strong>Ready-to-Drink</strong>&nbsp;</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=55" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=56"><img src="https://ananda.in/uploads/671f7e77abc2b.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Stawberry Badam Milk</h3>
                          <p></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=56" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=58"><img src="https://ananda.in/uploads/67b9932c08008.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Kesar Badam Milk</h3>
                          <p><p>Savor the luxurious taste of our flavored kesar badam milk, where the rich aroma of saffron meets the nutty goodness of almonds! Each sip is a delightful journey, combining creamy textures and vibrant flavors that elevate your milk experience. Indulge in this exquisite blend—it's a royal treat that brings a touch of elegance to every glass!</p><ul><li><strong>Convenient &amp; Portable</strong></li><li><strong>Delicious Flavors</strong></li><li><strong>Rich in Nutrients</strong></li><li><strong>No Artificial Preservatives</strong></li><li><strong>Ready-to-Drink</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=58" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=59"><img src="https://ananda.in/uploads/671f7f88dd901.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Elaichi Badam Milk</h3>
                          <p><p>Delight in the aromatic blend of our flavored elaichi badam milk, where the warm essence of cardamom meets the rich creaminess of almonds! Each sip offers a refreshing twist on traditional badam milk, infused with the perfect hint of spice to elevate your taste experience. Treat yourself to this exquisite beverage—it's a luxurious escape in every glass!</p><ul><li><strong>Convenient &amp; Portable</strong></li><li><strong>Delicious Flavors</strong></li><li><strong>Rich in Nutrients</strong></li><li><strong>No Artificial Preservatives</strong></li><li><strong>Ready-to-Drink</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=59" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=60"><img src="https://ananda.in/uploads/671f7fb8d2371.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Coffe Badam Milk</h3>
                          <p></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=60" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=62"><img src="https://ananda.in/uploads/671f80420680d.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Butterscotch Badam Milk</h3>
                          <p></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=62" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=63"><img src="https://ananda.in/uploads/67e3808303ed6.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Chocolate Badam Milk Can</h3>
                          <p>Ananda Badam Milk in a Can is a creamy, delicious blend of premium almonds and fresh milk, offering a nourishing and indulgent drink in every sip. Conveniently packaged, it’s the perfect on-the-go treat for any time of the day.
</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=63" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=64"><img src="https://ananda.in/uploads/67e380608d178.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Elaichi Badam Milk Can</h3>
                          <p>Ananda Badam Milk in a Can is a creamy, delicious blend of premium almonds and fresh milk, offering a nourishing and indulgent drink in every sip. Conveniently packaged, it’s the perfect on-the-go treat for any time of the day.
</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=64" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=66"><img src="https://ananda.in/uploads/67e380256d889.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Rose Badam Milk Can</h3>
                          <p>Ananda Badam Milk in a Can is a creamy, delicious blend of premium almonds and fresh milk, offering a nourishing and indulgent drink in every sip. Conveniently packaged, it’s the perfect on-the-go treat for any time of the day.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=66" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=71"><img src="https://ananda.in/uploads/67f0cc1348397.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Probiotic Dahi Cup</h3>
                          <p><p>Ananda Probiotic Dahi is a creamy, delicious, and health-boosting yogurt enriched with millions of live probiotic cultures that support better digestion and immunity. Made from pure milk and packed with good bacteria, it helps maintain a healthy gut flora, improves nutrient absorption, and promotes overall well-being.</p><ul><li><strong>Made from 100% pure milk with no adulteration</strong></li><li>Calcium and Protein Rich</li><li><strong>Energy Booster</strong></li><li>Rich in probiotics</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=71" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=72"><img src="https://ananda.in/uploads/67f0cc8bc1956.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>DTM Dahi Cup</h3>
                          <p><p>Dahi is like a party for your gut, bringing in friendly probiotics that dance their way to better digestion! Packed with calcium and protein, it's the ultimate snack that flexes your bones and muscles while keeping your taste buds happy.</p><ul><li><strong>Made from 100% pure milk with no adulteration</strong></li><li>Calcium and Protein Rich</li><li><strong>Energy Booster</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=72" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=73"><img src="https://ananda.in/uploads/67207e69a2dcc.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Motichoor Laddoo</h3>
                          <p>The moderate use of cardamom and desi ghee gives our desi motichoor laddu a pleasant, yet mild flavour with a very soft texture. Ananda motichoor laddu can be enjoyed by both, kids as well as adults or as a hearty snack or a sweet option.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=73" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=74"><img src="https://ananda.in/uploads/67207f4ad934d.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Milk Cake</h3>
                          <p><p>We bring you our supreme quality milk cake. Our offered milk cake is prepared under the strict supervision of our team of professionals using the best grade ingredients at our production plant. Ananda milk cake is highly appreciated by our customers for its delectable taste and freshness. !</p><ul><li><strong>Rich Creaminess</strong></li><li><strong>Traditional Delight</strong></li><li><strong>Soft Texture</strong></li><li><strong>Natural Ingredients</strong></li><li><strong>Versatile Dessert</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=74" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=75"><img src="https://ananda.in/uploads/6720810a274ba.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Kaju Katli</h3>
                          <p>Kaju burfi is probably the most favorite Indian dessert. Kaju burfi is a delicious treat for any occasion. This can also be served as a fudge or candy. This is also a great vegan treat.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=75" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=76"><img src="https://ananda.in/uploads/6720819b0352d.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Braj Peda</h3>
                          <p><p>This braj peda with its aroma will take you to streets of Mathura. We make braj peda with fresh khoya and nuts and packed in our hygienic facilities with highly convenient and safe with easy to open packing.</p><ul><li><strong>Rich Flavor</strong></li><li><strong>Traditional Treat</strong></li><li><strong>Soft Texture</strong></li><li><strong>Natural Ingredients</strong></li><li><strong>Versatile Dessert</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=76" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=77"><img src="https://ananda.in/uploads/672082a1b3810.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Gulab Jamun</h3>
                          <p>Is there a more delicious dessert than the rich and syrupy Gulab jamuns? We don’t think so. So we bring you mildly cardamom and rose flavoured appetizingly awesome gulab jamuns. Ananda Gulab Jamun is the classic that you can count on for a tasty and elegant dessert.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=77" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=78"><img src="https://ananda.in/uploads/67b9a91fcb30a.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Besan Laddoo</h3>
                          <p>We make our besan laddu from freshly sourced ingredients like freshly grounded chickpea flour ghee and nuts. One cannot resist munching on these scrumptious laddus because we have made them like that, so make Ananda besan laddu a part of your celebrations and make your special occasions a little more special.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=78" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=79"><img src="https://ananda.in/uploads/67208433d21e2.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Dodha Burfi</h3>
                          <p>Ananda presents you Doda barfi. It is a very traditional sweet from the state of Punjab. Doda Barfi can be best described as an Indian version of fudge. We make it with fresh milk, sugar, and nuts. With this delicious combination of ingredients, how can one resist this scrumptious dessert?</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=79" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=80"><img src="https://ananda.in/uploads/672084dd51e0a.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda White Rasbhari</h3>
                          <p><p>Ananda White Rasbhari is a treat that can fulfil your craving for sweets and will let you immerse in the taste of this elegant dessert. Made from 100 percent natural ingredients, you can enjoy this awesome rasbhary with your family, friends and relatives without waiting for any special occasion or festival. It will make any occasion special and sweeter providing you an unforgettable taste and nutrition.</p><ul><li><strong>Unique Flavor</strong></li><li><strong>Perfectly Bite-Sized</strong></li><li><strong>Syrupy Goodness</strong></li><li><strong>Handcrafted Quality</strong></li><li><strong>Versatile Treat</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=80" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=81"><img src="https://ananda.in/uploads/6720854ed5312.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Black Rasbhari</h3>
                          <p><p>Ananda brings you mildly cardamom and flavoured appetizingly awesome rasbhari. Ananda rasbhari is one of the classics that you can count on for a tasty and elegant dessert.We make our products from 100% natural ingredients so that you can always be sure about the quality of the products</p><ul><li><strong>Unique Flavor</strong></li><li><strong>Perfectly Bite-Sized</strong></li><li><strong>Syrupy Goodness</strong></li><li><strong>Handcrafted Quality</strong></li><li><strong>Versatile Treat</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=81" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=82"><img src="https://ananda.in/uploads/672085d087f8a.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Sponge Rasgulla</h3>
                          <p></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=82" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=83"><img src="https://ananda.in/uploads/68106c6c3a191.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Paneer Jalebi</h3>
                          <p>Are you a fan of jalebi? Then you must try our delectable Bengali version, which is made of fresh paneer or chhena, made of full-fat cow milk. Paneer Jalebi is very much indigenous to the Bengali cuisine is browner than the north Indian jalebi and also tastes different.Enjoy the richness of Ananda Paneer Jalebi which melts in the mouth. Mmm… heavenly

</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=83" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=84"><img src="https://ananda.in/uploads/67f0f79a73cf5.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Rabdi</h3>
                          <p><p>Ananda Rabdi is a rich, creamy, and traditional Indian dessert made from pure, slow-cooked milk, delivering an authentic taste with every spoonful. Crafted with no added preservatives, it retains the natural goodness of dairy, making it a wholesome indulgence.</p><ul><li>Rich &amp; Creamy Texture</li><li>High in Nutrition</li><li>No Added Preservatives</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=84" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=85"><img src="https://ananda.in/uploads/67e22ee272c6a.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Mustard Oil</h3>
                          <p><p><strong>Ananda Mustard Oil, rich in Omega-3 and Omega-6 fatty acids, perfect for a healthy lifestyle! It has numerous health benefits while enhancing your favorite dishes with this nutritious cooking oil.</strong></p><ul><li><strong>Anti-Inflammatory</strong></li><li><strong>Rich Flavor</strong></li><li><strong>Nutrient-rich</strong></li><li><strong>Versatile Cooking Oil</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=85" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=86"><img src="https://ananda.in/uploads/67e22eb96374a.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Mustard Oil (Kachi Ghani)</h3>
                          <p><p>Ananda Kachi Ghani Mustard Oil, traditionally extracted from the first press of mustard seeds, comes with a high pungency level and strong aroma.</p><ul><li><strong>Anti-Inflammatory</strong></li><li><strong>Rich Flavor</strong></li><li><strong>Nutrient-rich</strong></li><li><strong>Versatile Cooking Oil</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=86" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=87"><img src="https://ananda.in/uploads/6809cd6bdb096.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>A2 Premium Milk</h3>
                          <p><p>Ananda A2 Premium milk is rich in A2 Protein which is easy to digest. It is very useful for lactating mothers and growing children. It also helps to develop the brain. Ananda’s A2 Milk is the best choice for you if you are looking for a protein-rich diet. Start your day with Ananda’s A2 Milk to boost your health.</p><ul><li><strong>100% pure &amp; hygienic milk</strong></li><li><strong>Rich in nutrition</strong></li><li>High Protein content</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=87" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=88"><img src="https://ananda.in/uploads/6809d5a59f2b0.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Cow Milk</h3>
                          <p><p>Ananda Cow Milk is a rich source of protein and calcium.</p><ul><li><strong>100% pure &amp; hygienic milk</strong></li><li><strong>Rich in nutrition</strong></li><li>High Protein content</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=88" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=89"><img src="https://ananda.in/uploads/67208fffe4cc5.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>DTM Motu</h3>
                          <p><p>Milk is the magic that boosts your health like no other. If only the fat content stops you from relishing the magic of milk then Ananda’s double-toned cow milk offers you minimum fat content. Our advanced technology not only brings you freshness but also makes it long-lasting.</p><ul><li><strong>100% pure &amp; hygienic milk</strong></li><li><strong>Rich in nutrition</strong></li><li>High Protein content</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=89" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=90"><img src="https://ananda.in/uploads/6809d61530607.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Family Milk</h3>
                          <p>Ananda Family Milk is a wholesome and nutritious dairy choice, perfect for every member of the family. Rich in calcium, protein, and essential nutrients, it supports strong bones, energy, and overall well-being. Whether in tea, coffee, cereals, or desserts, it brings freshness and health to every sip.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=90" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=91"><img src="https://ananda.in/uploads/6809d6690b86f.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Standard Milk</h3>
                          <p>Ananda Standard Milk is the most hygienic liquid milk available in the market. Ananda Standardized Milk is tasty and malaidar. It’s endowed with a rich taste, as it has just the rightamount of cream, and is offered at an affordable price, too.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=91" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=92"><img src="https://ananda.in/uploads/672092ca9d875.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>T20+ Gold Milk</h3>
                          <p>Ananda brings you a type of unique milk specially crafted for tea and coffee. Thicker milk makes tastier tea and coffee, and it stays fresh for the entire day. Best suited for tea stalls, institutions, homes, and offices. It is available in a sealed pouch, and there is no scope for any adulteration.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=92" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=93"><img src="https://ananda.in/uploads/6809d5378a3d3.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>T20+ Milk</h3>
                          <p>Ananda brings you a unique range of milk products with T20 milk to make your tea and coffee experiences delightful. This pasteurized homogeneous double toned milk is thicker in texture and gives a better taste of your favourite beverage. Suitable for serving 20 cups with a litre packet, it comes in a sealed pouch that keeps it fresh for long.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=93" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=94"><img src="https://ananda.in/uploads/6809d07160d25.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Yo Kids Milk</h3>
                          <p>Children have special needs, for they are growing every day. Their bodies need extra calcium, protein, and vitamins to reach new heights and get stronger. Ananda Kids Milkis specially fortified with essential nutrients for growing kids of ages between 5 and15. It has less fat but is rich in vitamins A, B, D, and E, which are good for mind power;high calcium for stronger bones; and high protein for muscle building.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=94" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=95"><img src="https://ananda.in/uploads/672879c6a1dcc.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Premium Paneer</h3>
                          <p><p><strong>Ananda Premium Paneer is one of the</strong> most trusted packed Paneer. Our Paneer is untouched by hand and is specially prepared for different types of Indian recipes like shahi paneer, paneer bhurji, and Mughlai paneer. ·&nbsp;</p><ul><li>Deliciously Creamy</li><li>Protein Powerhouse</li><li>Calcium-Rich</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=95" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=96"><img src="https://ananda.in/uploads/67f0cc7a0205e.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>7gm Protein Dahi cup</h3>
                          <p><p>Dahi is like a party for your gut, bringing in friendly probiotics that dance their way to better digestion! Packed with calcium and protein, it's the ultimate snack that flexes your bones and muscles while keeping your taste buds happy. ·</p><ul><li><strong>Made from 100% pure milk with no adulteration</strong>&nbsp;</li><li>Calcium and Protein Rich</li><li><strong>Energy Booster</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=96" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=97"><img src="https://ananda.in/uploads/67b96365b55e6.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>SM Dahi  Matka</h3>
                          <p><p>Ananda Matka dahi is the best dahi available in the market for the calorie-conscious people, and it is creamy and thick enough to satisfy your craving for dahi. Best for dipping, a perfect source of calcium &amp; potassium.</p><ul><li><strong>Made from 100% pure milk with no adulteration</strong></li><li>Calcium and Protein Rich</li><li><strong>Energy Booster</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=97" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=102"><img src="https://ananda.in/uploads/6809fd81dfec4.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>G+ Toned Milk</h3>
                          <p><p>Ananda G+ Toned Milk is the perfect balance of nutrition and taste, designed for those who want low-fat milk without compromising on essential nutrients. It retains the goodness of pure milk while being lighter and easier to digest, making it ideal for daily consumption.</p><ul><li><strong>100% pure &amp; hygienic milk</strong></li><li><strong>Rich in nutrition</strong></li><li>High Protein content</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=102" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=105"><img src="https://ananda.in/uploads/67e4f03030649.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>T20 Gold Tetra Pack</h3>
                          <p><p>Ananda brings you a unique range of milk products with Tetra T20+Gold milk to make your tea and coffee experiences delightful. This pasteurized homogeneous standard milk is thicker in texture and gives a better taste of your favourite beverage. Suitable for serving 20 cups with a litre packet, it comes in a sealed pouch that keeps it fresh for long.</p><ul><li><strong>Long Shelf Life</strong></li><li><strong>Nutrient-Rich</strong></li><li><strong>Convenient Packaging</strong></li><li><strong>Versatile Use</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=105" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=106"><img src="https://ananda.in/uploads/67e4f01ca7e4b.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Cow Milk Tetra Pack</h3>
                          <p><p>Ananda Tetra Cow Milk is a rich source of protein and calcium.</p><ul><li><strong>Long Shelf Life</strong></li><li><strong>Nutrient-Rich</strong></li><li><strong>Convenient Packaging</strong></li><li><strong>Versatile Use</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=106" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=107"><img src="https://ananda.in/uploads/67f0f2175f53d.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Noni Ghee</h3>
                          <p><p>What is Noni Ghee? Noni Ghee is Known for Special Aroma, Texture &amp; Taste obtained Through Age-Old process.</p><ul><li>Rich in Good Fats</li><li>Boosts Immunity and Bone Strength</li><li>High in Omega-3 Fatty Acids</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=107" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=108"><img src="https://ananda.in/uploads/67f0f1fce6bb2.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Cow Ghee</h3>
                          <p><p>Cow Ghee has a very long-drawn-out and rich history. It has been used in Indian cuisine for thousands of years. Ananda Cow Ghee is made from fresh milk using the traditional methods, it is best for cooking traditional food, frying, and to make sweets or to add the nutty flavour to your meals. Ananda ghee contains healthy fat soluble vitamins which aid in the absorption of nutrients in foods and are essential for good health.</p><ul><li><strong>100% Pure &amp; Natural</strong></li><li><strong>Granular Texture</strong></li><li><strong>Strong Aroma &amp; Flavour</strong></li><li><strong>GC passed</strong></li><li><strong>Traditional Bilona method</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=108" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=109"><img src="https://ananda.in/uploads/67f0f1e89a94b.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Desi ghee</h3>
                          <p><p>Ananda Ghee is an ethnic product made by our dairies with decades of experience. Our Ghee is a rich source of vitamins A and D, antioxidants, Omega 3 and CLA, essential for vision, body growth, bone metabolism and immune system.</p><ul><li><strong>100% Pure &amp; Natural</strong></li><li><strong>Granular Texture</strong></li><li><strong>Strong Aroma &amp; Flavour</strong></li><li><strong>GC passed</strong></li><li><strong>Traditional Bilona method</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=109" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=110"><img src="https://ananda.in/uploads/67e4efe823dac.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Masala Chaas</h3>
                          <p><p>Cool down your day’s worries with Ananda Chaach. Made from rich milk products, it not just quenches your thirst but refreshes you to take on the day. As a great source of calcium, it keeps your bone health intact.</p><ul><li><strong>100 % Natural Ingredients</strong></li><li><strong>Spiced Delight</strong></li><li><strong>Cooling Beverage</strong></li><li><strong>Improve Digestion&nbsp;</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=110" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=111"><img src="https://ananda.in/uploads/67e4efd379885.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Plain Chaas</h3>
                          <p><p>Ananda Plain Chaach is a good source of proteins, potassium, and B vitamins. Every ingredient in chaach is extremely healthy. Ananda chaach is the true desi beverage to wash down your thirst for a cool, refreshing drink.</p><ul><li><strong>100 % Natural Ingredients</strong></li><li><strong>Spiced Delight</strong></li><li><strong>Cooling Beverage</strong></li><li><strong>Improve Digestion&nbsp;</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=111" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=113"><img src="https://ananda.in/uploads/67f0f9f61cc1e.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Dry fruit Lassi</h3>
                          <p><p>Treat yourself to our luxurious dry fruit lassi, infused with aromatic kesar and crunchy badam! Each sip combines creamy yogurt with the richness of premium dry fruits, creating a refreshing and delightful experience. Elevate your hydration—this lassi is a celebration in every glass!</p><ul><li><strong>Creamy &amp; Smooth&nbsp;</strong></li><li><strong>No Artificial Additives&nbsp;</strong></li><li><strong>Natural Energy Boost&nbsp;</strong></li><li>Rich in Protein</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=113" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=114"><img src="https://ananda.in/uploads/67f0f9ae9ac76.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Mango Lassi</h3>
                          <p><p>Enjoy the exquisite flavor of mango with Ananda Probiotic Mango Lassi. The taste of nutritious mango and benefits of lassi will enable you to be cool and energetic throughout this summer. Ananda lassi is the perfect choice to quench your thirst.</p><ul><li><strong>Creamy &amp; Smooth&nbsp;</strong></li><li><strong>No Artificial Additives&nbsp;</strong></li><li><strong>Natural Energy Boost&nbsp;</strong></li><li>Rich in Protein</li><li>Essence of real mango</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=114" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=122"><img src="https://ananda.in/uploads/68105bee55233.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Red Chilli Paneer Spread</h3>
                          <p>Ananda Paneer Spread is a versatile, creamy spread made from fresh paneer, with a smooth and rich texture. It combines the natural goodness of paneer with various flavors and spices to create a delightful spread that can be used in sandwiches, wraps, or as a dip.
</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=122" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=123"><img src="https://ananda.in/uploads/67f0fd76397e4.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Frozen peas</h3>
                          <p>Enjoy the delightful crunch of our naturally tasty frozen peas, picked at peak freshness and frozen to preserve their vibrant flavor! Packed with nutrients, these little green gems add garden-fresh goodness to any meal. Elevate your dishes effortlessly with the best of nature!

</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=123" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=124"><img src="https://ananda.in/uploads/67f0fd622c149.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Frozen peas</h3>
                          <p>Enjoy the delightful crunch of our naturally tasty frozen peas, picked at peak freshness and frozen to preserve their vibrant flavor! Packed with nutrients, these little green gems add garden-fresh goodness to any meal. Elevate your dishes effortlessly with the best of nature!
</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=124" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=125"><img src="https://ananda.in/uploads/67e4f0adbd378.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Soya Chaap Roll</h3>
                          <p><p>Affordable Plant-Based Soya Rolls, a delicious and nutritious option for those seeking a meat alternative! Packed with flavor and protein, these rolls are perfect for quick meals or snacks without breaking the bank.</p><ul><li><strong>No Atta, No Maida</strong></li><li><strong>Soya Rich</strong></li><li><strong>Protein Power</strong></li><li><strong>Pure Goodness</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=125" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=126"><img src="https://ananda.in/uploads/67b9714e652cb.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Sweet Corn</h3>
                          <p>Ananda Sweet Corn is a fresh, juicy, and naturally sweet delight, perfect for a quick and healthy snack. Sourced from the finest farms, it retains its natural flavor and nutrition, making it an excellent choice for all age groups.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=126" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=127"><img src="https://ananda.in/uploads/68105bbe96ea3.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Probiotic Lassi</h3>
                          <p><p>Probiotic lassi—a creamy, refreshing drink that’s as delicious as it is gut-friendly! Packed with real yogurt and beneficial probiotics, it’s the perfect way to support digestion while enjoying a burst of flavor. Sip your way to wellness!</p><ul><li><strong>Creamy &amp; Smooth&nbsp;</strong></li><li><strong>No Artificial Additives&nbsp;</strong></li><li><strong>Natural Energy Boost&nbsp;</strong></li><li>Rich in Protein</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=127" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=128"><img src="https://ananda.in/uploads/67f0f1d49f130.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Pure Ghee</h3>
                          <p>Ananda Pure Ghee is made from high-quality milk, using traditional methods to ensure rich aroma, authentic taste, and maximum nutrition. It is a powerhouse of healthy fats, vitamins, and antioxidants, making it a superfood in Indian households.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=128" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=129"><img src="https://ananda.in/uploads/67b9b19fb3441.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Tofu</h3>
                          <p>Ananda Tofu is a plant-based protein alternative known for its soft texture and high nutritional value. Made from soybeans, it is rich in protein, calcium, and essential amino acids. It is a versatile ingredient used in various dishes, from stir-fries to curries, and can be grilled, fried, or blended into smoothies. Ananda Tofu caters to health-conscious consumers looking for a dairy-free and vegetarian protein option.</p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=129" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=131"><img src="https://ananda.in/uploads/67f0f4d70454e.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Suji Rusk</h3>
                          <p><p><strong>Suji Rusk, the ideal crunchy snack for your tea time! Baked to perfection, our rusks deliver a delightful crunch and wholesome flavor in every bite.</strong></p><ul><li><strong>Crunchy Delight</strong></li><li><strong>Wholesome Ingredients</strong></li><li><strong>Versatile Snack</strong></li><li><strong>Convenient Treat</strong></li><li><strong>Low in Calories</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=131" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=132"><img src="https://ananda.in/uploads/67e13e5f5ee22.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Pure Power Mango</h3>
                          <p><p>Ananda <strong>Pure Power</strong> is a high-protein, energy-packed dairy drink designed for those who live life full throttle. Made with <strong>pure cow’s milk</strong>, enriched with essential nutrients, and crafted for active bodies and sharp minds — it’s the perfect boost for your daily hustle.</p><ul><li><strong>Made from 100% Fresh Milk&nbsp;</strong></li><li><strong>No Artificial Additives</strong></li><li><strong>Refreshing Dairy-Based Energy Drink</strong></li><li><strong>Affordable Daily Power</strong></li><li><strong>Ready-to-Drink</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=132" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=134"><img src="https://ananda.in/uploads/67e22f7978f46.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Pure Power Chocolate</h3>
                          <p><p>Ananda <strong>Pure Power</strong> is a high-protein, energy-packed dairy drink designed for those who live life full throttle. Made with <strong>pure cow’s milk</strong>, enriched with essential nutrients, and crafted for active bodies and sharp minds — it’s the perfect boost for your daily hustle.</p><ul><li><strong>Made from 100% Fresh Milk&nbsp;</strong></li><li><strong>No Artificial Additives</strong></li><li><strong>Refreshing Dairy-Based Energy Drink</strong></li><li><strong>Affordable Daily Power</strong></li><li><strong>Ready-to-Drink</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=134" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=135"><img src="https://ananda.in/uploads/67e22f9e3317c.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Pure Power Orange</h3>
                          <p><p>Ananda <strong>Pure Power</strong> is a high-protein, energy-packed dairy drink designed for those who live life full throttle. Made with <strong>pure cow’s milk</strong>, enriched with essential nutrients, and crafted for active bodies and sharp minds — it’s the perfect boost for your daily hustle.</p><ul><li><strong>Made from 100% Fresh Milk&nbsp;</strong></li><li><strong>No Artificial Additives</strong></li><li><strong>Refreshing Dairy-Based Energy Drink</strong>&nbsp;</li><li><strong>Affordable Daily Power</strong></li><li><strong>Ready-to-Drink</strong>&nbsp;</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=135" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=136"><img src="https://ananda.in/uploads/67e22fc9b4c20.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Chocolate Milkshake</h3>
                          <p><p>Rich, creamy, and irresistibly delicious — Ananda Milkshakes are made from pure milk and blended with real flavors to give you a refreshing treat in every sip. Whether it’s chocolate, strawberry, mango, or vanilla, each bottle is packed with energy, taste, and a whole lot of happiness.</p><ul><li><strong>Rich &amp; Creamy Texture</strong></li><li><strong>Authentic Flavor</strong></li><li><strong>Ready-to-Drink</strong></li><li><strong>Nutritious &amp; Energizing</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=136" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=137"><img src="https://ananda.in/uploads/67e22ff250945.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Caffe Latte Milkshake</h3>
                          <p><p>Rich, creamy, and irresistibly delicious — Ananda Milkshakes are made from pure milk and blended with real flavors to give you a refreshing treat in every sip. Whether it’s chocolate, strawberry, mango, or vanilla, each bottle is packed with energy, taste, and a whole lot of happiness.</p><ul><li><strong>Rich &amp; Creamy Texture</strong></li><li><strong>Authentic Flavor</strong></li><li><strong>Ready-to-Drink</strong></li><li><strong>Nutritious &amp; Energizing</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=137" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=138"><img src="https://ananda.in/uploads/67e23045b1125.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Vanilla Milkshake</h3>
                          <p><p>Rich, creamy, and irresistibly delicious — Ananda Milkshakes are made from pure milk and blended with real flavors to give you a refreshing treat in every sip. Whether it’s chocolate, strawberry, mango, or vanilla, each bottle is packed with energy, taste, and a whole lot of happiness.</p><ul><li><strong>Rich &amp; Creamy Texture</strong></li><li><strong>Authentic Flavor</strong></li><li><strong>Ready-to-Drink</strong></li><li><strong>Nutritious &amp; Energizing</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=138" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=139"><img src="https://ananda.in/uploads/67e230db5a670.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Strawberry Milkshake</h3>
                          <p><p>Rich, creamy, and irresistibly delicious — Ananda Milkshakes are made from pure milk and blended with real flavors to give you a refreshing treat in every sip. Whether it’s chocolate, strawberry, mango, or vanilla, each bottle is packed with energy, taste, and a whole lot of happiness.</p><ul><li><strong>Rich &amp; Creamy Texture</strong>&nbsp;</li><li><strong>Authentic Flavor</strong>&nbsp;</li><li><strong>Ready-to-Drink</strong>&nbsp;</li><li><strong>Nutritious &amp; Energizing</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=139" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=140"><img src="https://ananda.in/uploads/67e380cc9fbed.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Kesar Badam Milk</h3>
                          <p></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=140" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=141"><img src="https://ananda.in/uploads/67e4f1e9c5a0f.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Ananda Cream</h3>
                          <p><ul><li><strong>100% Pure &amp; Natural</strong></li><li><strong>Rich &amp; Creamy Texture</strong></li><li><strong>Versatile Usage</strong>&nbsp;</li><li><strong>High Nutritional Value</strong>&nbsp;</li><li><strong>Low Fat-cream&nbsp;</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=141" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=142"><img src="https://ananda.in/uploads/68105d9d52337.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Jalapeno Paneer Spread</h3>
                          <p><p>Ananda Paneer Spread is a versatile, creamy spread made from fresh paneer. Its smooth and rich texture combines the natural goodness of paneer with various flavors and spices to create a delightful spread that can be used in sandwiches, wraps, or as a dip.</p><ul><li><strong>Real Dairy Goodness</strong></li><li><strong>Packed with protein Power</strong></li><li><strong>Authentic Flavors</strong></li><li><strong>Trusted Quality</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=142" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=143"><img src="https://ananda.in/uploads/68105e1ea0cb5.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Punchy Pepper Paneer Spread</h3>
                          <p><p>Ananda Paneer Spread is a versatile, creamy spread made from fresh paneer. Its smooth and rich texture combines the natural goodness of paneer with various flavors and spices to create a delightful spread that can be used in sandwiches, wraps, or as a dip.</p><ul><li><strong>Real Dairy Goodness</strong></li><li><strong>Packed with protein Power</strong></li><li><strong>Authentic Flavors</strong></li><li><strong>Trusted Quality</strong></li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=143" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                      <div class="product-final-grid-box">
                        <div class="product-final-img">
                          <a href="https://ananda.in/website/guruji_details?edit_id=144"><img src="https://ananda.in/uploads/68105e4756d37.png" alt="image not found"></a>
                        </div>
                        <div class="product-final-text">
                          <h3>Classic Paneer Spread</h3>
                          <p><p>Ananda Paneer Spread is a versatile, creamy spread made from fresh paneer, with a smooth and rich texture. It combines the natural goodness of paneer with various flavors and spices to create a delightful spread that can be used in sandwiches, wraps, or as a dip.</p><ul><li><strong>Real Dairy Goodness</strong></li><li><strong>Packed with protein Power</strong></li><li><strong>Authentic Flavors</strong></li><li><strong>Trusted Quality</strong> &nbsp;</li></ul></p>
                          <a href="https://ananda.in/website/guruji_details?edit_id=144" class="productfinalBtn">View More</a>
                        </div>
                      </div>
                    </div>

                                  </div>
              </div>


            </div> -->




                    <div class="tab-content product-grid col-lg-9 col-md-8 col-12" id="v-pills-tabContent">
                        <h4 class="product-head product">Products List</h4>

                        <!-- Loop through parent categories -->
                        <div class="tab-pane fade" id="v-pills-26" role="tabpanel" aria-labelledby="#v-pills-26-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=39"><img src="https://ananda.in/uploads/681061efce613.png" alt="image not found"></a> -->

                                            <a href="guruji_detailseb17.html?edit_id=39">
                                                <img class="first-image" src="images/681061efce613.png"
                                                    srcset="https://ananda.in/uploads/681061efce613.png 480w, https://ananda.in/uploads/681061efce613.png 800w, https://ananda.in/uploads/681061efce613.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/681061efcf10d.png"
                                                    srcset="https://ananda.in/uploads/681061efcf10d.png 480w, https://ananda.in/uploads/681061efcf10d.png 800w, https://ananda.in/uploads/681061efcf10d.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailseb17.html?edit_id=39">Rich Paneer</a></h3>
                                            <p>
                                            <p>Ananda Rich Paneer is the largest selling packed Paneer. It is a trusted
                                                Paneer, untouched by hand, and specially made for Indian recipes like
                                                Matar paneer, palak paneer, and tandoori paneer tikka.</p>
                                            <ul>
                                                <li>Deliciously Creamy</li>
                                                <li>Protein Powerhouse</li>
                                                <li>Calcium-Rich</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailseb17.html?edit_id=39"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=40"><img src="https://ananda.in/uploads/671f473aed963.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsc2ef.html?edit_id=40">
                                                <img class="first-image" src="images/671f473aed963.png"
                                                    srcset="https://ananda.in/uploads/671f473aed963.png 480w, https://ananda.in/uploads/671f473aed963.png 800w, https://ananda.in/uploads/671f473aed963.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67a490c78e36c.png"
                                                    srcset="https://ananda.in/uploads/67a490c78e36c.png 480w, https://ananda.in/uploads/67a490c78e36c.png 800w, https://ananda.in/uploads/67a490c78e36c.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsc2ef.html?edit_id=40">Cow Milk Paneer</a></h3>
                                            <p>
                                            <p>Ananda brings you the low fat paneer still with all the nutrients. It is
                                                rich in proteins, prepared in pure and hygienic conditions. Ananda low
                                                fat paneer has a smooth and uniform texture and softness, perfect for
                                                calorie conscious people.</p>
                                            <ul>
                                                <li>Deliciously Creamy</li>
                                                <li>Protein Powerhouse</li>
                                                <li>Calcium-Rich</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsc2ef.html?edit_id=40"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=43"><img src="https://ananda.in/uploads/671f492c7fde4.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsaa39.html?edit_id=43">
                                                <img class="first-image" src="images/671f492c7fde4.png"
                                                    srcset="https://ananda.in/uploads/671f492c7fde4.png 480w, https://ananda.in/uploads/671f492c7fde4.png 800w, https://ananda.in/uploads/671f492c7fde4.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67a491530bb4e.png"
                                                    srcset="https://ananda.in/uploads/67a491530bb4e.png 480w, https://ananda.in/uploads/67a491530bb4e.png 800w, https://ananda.in/uploads/67a491530bb4e.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsaa39.html?edit_id=43">Natural Paneer</a></h3>
                                            <p>
                                            <p>Ananda Natural Paneer is one of the most trusted packed Paneer. Our
                                                Paneer is untouched by hand and is specially prepared by using Fresh
                                                lemon juice for different types of Indian recipes like shahi paneer,
                                                paneer bhurji, and Mughlai paneer.</p>
                                            <ul>
                                                <li>Deliciously Creamy</li>
                                                <li>Protein Powerhouse</li>
                                                <li>Calcium-Rich</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsaa39.html?edit_id=43"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=71"><img src="https://ananda.in/uploads/67f0cc1348397.png" alt="image not found"></a> -->

                                            <a href="guruji_details33a7.html?edit_id=71">
                                                <img class="first-image" src="images/67f0cc1348397.png"
                                                    srcset="https://ananda.in/uploads/67f0cc1348397.png 480w, https://ananda.in/uploads/67f0cc1348397.png 800w, https://ananda.in/uploads/67f0cc1348397.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0cc13498d2.png"
                                                    srcset="https://ananda.in/uploads/67f0cc13498d2.png 480w, https://ananda.in/uploads/67f0cc13498d2.png 800w, https://ananda.in/uploads/67f0cc13498d2.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details33a7.html?edit_id=71">Probiotic Dahi Cup</a></h3>
                                            <p>
                                            <p>Ananda Probiotic Dahi is a creamy, delicious, and health-boosting yogurt
                                                enriched with millions of live probiotic cultures that support better
                                                digestion and immunity. Made from pure milk and packed with good
                                                bacteria, it helps maintain a healthy gut flora, improves nutrient
                                                absorption, and promotes overall well-being.</p>
                                            <ul>
                                                <li><strong>Made from 100% pure milk with no adulteration</strong></li>
                                                <li>Calcium and Protein Rich</li>
                                                <li><strong>Energy Booster</strong></li>
                                                <li>Rich in probiotics</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details33a7.html?edit_id=71"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=72"><img src="https://ananda.in/uploads/67f0cc8bc1956.png" alt="image not found"></a> -->

                                            <a href="guruji_details27a5.html?edit_id=72">
                                                <img class="first-image" src="images/67f0cc8bc1956.png"
                                                    srcset="https://ananda.in/uploads/67f0cc8bc1956.png 480w, https://ananda.in/uploads/67f0cc8bc1956.png 800w, https://ananda.in/uploads/67f0cc8bc1956.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0cc8bc24bd.png"
                                                    srcset="https://ananda.in/uploads/67f0cc8bc24bd.png 480w, https://ananda.in/uploads/67f0cc8bc24bd.png 800w, https://ananda.in/uploads/67f0cc8bc24bd.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details27a5.html?edit_id=72">DTM Dahi Cup</a></h3>
                                            <p>
                                            <p>Dahi is like a party for your gut, bringing in friendly probiotics that
                                                dance their way to better digestion! Packed with calcium and protein,
                                                it's the ultimate snack that flexes your bones and muscles while keeping
                                                your taste buds happy.</p>
                                            <ul>
                                                <li><strong>Made from 100% pure milk with no adulteration</strong></li>
                                                <li>Calcium and Protein Rich</li>
                                                <li><strong>Energy Booster</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details27a5.html?edit_id=72"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=84"><img src="https://ananda.in/uploads/67f0f79a73cf5.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsa570.html?edit_id=84">
                                                <img class="first-image" src="images/67f0f79a73cf5.png"
                                                    srcset="https://ananda.in/uploads/67f0f79a73cf5.png 480w, https://ananda.in/uploads/67f0f79a73cf5.png 800w, https://ananda.in/uploads/67f0f79a73cf5.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f79a7532f.png"
                                                    srcset="https://ananda.in/uploads/67f0f79a7532f.png 480w, https://ananda.in/uploads/67f0f79a7532f.png 800w, https://ananda.in/uploads/67f0f79a7532f.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsa570.html?edit_id=84">Ananda Rabdi</a></h3>
                                            <p>
                                            <p>Ananda Rabdi is a rich, creamy, and traditional Indian dessert made from
                                                pure, slow-cooked milk, delivering an authentic taste with every
                                                spoonful. Crafted with no added preservatives, it retains the natural
                                                goodness of dairy, making it a wholesome indulgence.</p>
                                            <ul>
                                                <li>Rich &amp; Creamy Texture</li>
                                                <li>High in Nutrition</li>
                                                <li>No Added Preservatives</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsa570.html?edit_id=84"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=87"><img src="https://ananda.in/uploads/6809cd6bdb096.png" alt="image not found"></a> -->

                                            <a href="guruji_details32fb.html?edit_id=87">
                                                <img class="first-image" src="images/6809cd6bdb096.png"
                                                    srcset="https://ananda.in/uploads/6809cd6bdb096.png 480w, https://ananda.in/uploads/6809cd6bdb096.png 800w, https://ananda.in/uploads/6809cd6bdb096.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809cd6bdcaaf.png"
                                                    srcset="https://ananda.in/uploads/6809cd6bdcaaf.png 480w, https://ananda.in/uploads/6809cd6bdcaaf.png 800w, https://ananda.in/uploads/6809cd6bdcaaf.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details32fb.html?edit_id=87">A2 Premium Milk</a></h3>
                                            <p>
                                            <p>Ananda A2 Premium milk is rich in A2 Protein which is easy to digest. It
                                                is very useful for lactating mothers and growing children. It also helps
                                                to develop the brain. Ananda’s A2 Milk is the best choice for you if you
                                                are looking for a protein-rich diet. Start your day with Ananda’s A2
                                                Milk to boost your health.</p>
                                            <ul>
                                                <li><strong>100% pure &amp; hygienic milk</strong></li>
                                                <li><strong>Rich in nutrition</strong></li>
                                                <li>High Protein content</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details32fb.html?edit_id=87"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=88"><img src="https://ananda.in/uploads/6809d5a59f2b0.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsa581.html?edit_id=88">
                                                <img class="first-image" src="images/6809d5a59f2b0.png"
                                                    srcset="https://ananda.in/uploads/6809d5a59f2b0.png 480w, https://ananda.in/uploads/6809d5a59f2b0.png 800w, https://ananda.in/uploads/6809d5a59f2b0.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809d5a5a07a0.png"
                                                    srcset="https://ananda.in/uploads/6809d5a5a07a0.png 480w, https://ananda.in/uploads/6809d5a5a07a0.png 800w, https://ananda.in/uploads/6809d5a5a07a0.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsa581.html?edit_id=88">Cow Milk</a></h3>
                                            <p>
                                            <p>Ananda Cow Milk is a rich source of protein and calcium.</p>
                                            <ul>
                                                <li><strong>100% pure &amp; hygienic milk</strong></li>
                                                <li><strong>Rich in nutrition</strong></li>
                                                <li>High Protein content</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsa581.html?edit_id=88"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=89"><img src="https://ananda.in/uploads/67208fffe4cc5.png" alt="image not found"></a> -->

                                            <a href="guruji_details1611.html?edit_id=89">
                                                <img class="first-image" src="images/67208fffe4cc5.png"
                                                    srcset="https://ananda.in/uploads/67208fffe4cc5.png 480w, https://ananda.in/uploads/67208fffe4cc5.png 800w, https://ananda.in/uploads/67208fffe4cc5.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b978abbeaca.png"
                                                    srcset="https://ananda.in/uploads/67b978abbeaca.png 480w, https://ananda.in/uploads/67b978abbeaca.png 800w, https://ananda.in/uploads/67b978abbeaca.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details1611.html?edit_id=89">DTM Motu</a></h3>
                                            <p>
                                            <p>Milk is the magic that boosts your health like no other. If only the fat
                                                content stops you from relishing the magic of milk then Ananda’s
                                                double-toned cow milk offers you minimum fat content. Our advanced
                                                technology not only brings you freshness but also makes it long-lasting.
                                            </p>
                                            <ul>
                                                <li><strong>100% pure &amp; hygienic milk</strong></li>
                                                <li><strong>Rich in nutrition</strong></li>
                                                <li>High Protein content</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details1611.html?edit_id=89"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=90"><img src="https://ananda.in/uploads/6809d61530607.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsbb7b.html?edit_id=90">
                                                <img class="first-image" src="images/6809d61530607.png"
                                                    srcset="https://ananda.in/uploads/6809d61530607.png 480w, https://ananda.in/uploads/6809d61530607.png 800w, https://ananda.in/uploads/6809d61530607.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809d61531a60.png"
                                                    srcset="https://ananda.in/uploads/6809d61531a60.png 480w, https://ananda.in/uploads/6809d61531a60.png 800w, https://ananda.in/uploads/6809d61531a60.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsbb7b.html?edit_id=90">Family Milk</a></h3>
                                            <p>Ananda Family Milk is a wholesome and nutritious dairy choice, perfect
                                                for every member of the family. Rich in calcium, protein, and essential
                                                nutrients, it supports strong bones, energy, and overall well-being.
                                                Whether in tea, coffee, cereals, or desserts, it brings freshness and
                                                health to every sip.</p>
                                            <a href="guruji_detailsbb7b.html?edit_id=90"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=91"><img src="https://ananda.in/uploads/6809d6690b86f.png" alt="image not found"></a> -->

                                            <a href="guruji_details3be1.html?edit_id=91">
                                                <img class="first-image" src="images/6809d6690b86f.png"
                                                    srcset="https://ananda.in/uploads/6809d6690b86f.png 480w, https://ananda.in/uploads/6809d6690b86f.png 800w, https://ananda.in/uploads/6809d6690b86f.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809d6690c42d.png"
                                                    srcset="https://ananda.in/uploads/6809d6690c42d.png 480w, https://ananda.in/uploads/6809d6690c42d.png 800w, https://ananda.in/uploads/6809d6690c42d.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details3be1.html?edit_id=91">Standard Milk</a></h3>
                                            <p>Ananda Standard Milk is the most hygienic liquid milk available in the
                                                market. Ananda Standardized Milk is tasty and malaidar. It’s endowed
                                                with a rich taste, as it has just the rightamount of cream, and is
                                                offered at an affordable price, too.</p>
                                            <a href="guruji_details3be1.html?edit_id=91"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=92"><img src="https://ananda.in/uploads/672092ca9d875.png" alt="image not found"></a> -->

                                            <a href="guruji_details3f98.html?edit_id=92">
                                                <img class="first-image" src="images/672092ca9d875.png"
                                                    srcset="https://ananda.in/uploads/672092ca9d875.png 480w, https://ananda.in/uploads/672092ca9d875.png 800w, https://ananda.in/uploads/672092ca9d875.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b98cc65b181.png"
                                                    srcset="https://ananda.in/uploads/67b98cc65b181.png 480w, https://ananda.in/uploads/67b98cc65b181.png 800w, https://ananda.in/uploads/67b98cc65b181.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details3f98.html?edit_id=92">T20+ Gold Milk</a></h3>
                                            <p>Ananda brings you a type of unique milk specially crafted for tea and
                                                coffee. Thicker milk makes tastier tea and coffee, and it stays fresh
                                                for the entire day. Best suited for tea stalls, institutions, homes, and
                                                offices. It is available in a sealed pouch, and there is no scope for
                                                any adulteration.</p>
                                            <a href="guruji_details3f98.html?edit_id=92"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=93"><img src="https://ananda.in/uploads/6809d5378a3d3.png" alt="image not found"></a> -->

                                            <a href="guruji_details4272.html?edit_id=93">
                                                <img class="first-image" src="images/6809d5378a3d3.png"
                                                    srcset="https://ananda.in/uploads/6809d5378a3d3.png 480w, https://ananda.in/uploads/6809d5378a3d3.png 800w, https://ananda.in/uploads/6809d5378a3d3.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809d5378b5a1.png"
                                                    srcset="https://ananda.in/uploads/6809d5378b5a1.png 480w, https://ananda.in/uploads/6809d5378b5a1.png 800w, https://ananda.in/uploads/6809d5378b5a1.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details4272.html?edit_id=93">T20+ Milk</a></h3>
                                            <p>Ananda brings you a unique range of milk products with T20 milk to make
                                                your tea and coffee experiences delightful. This pasteurized homogeneous
                                                double toned milk is thicker in texture and gives a better taste of your
                                                favourite beverage. Suitable for serving 20 cups with a litre packet, it
                                                comes in a sealed pouch that keeps it fresh for long.</p>
                                            <a href="guruji_details4272.html?edit_id=93"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=94"><img src="https://ananda.in/uploads/6809d07160d25.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsd77b.html?edit_id=94">
                                                <img class="first-image" src="images/6809d07160d25.png"
                                                    srcset="https://ananda.in/uploads/6809d07160d25.png 480w, https://ananda.in/uploads/6809d07160d25.png 800w, https://ananda.in/uploads/6809d07160d25.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809d0716222f.png"
                                                    srcset="https://ananda.in/uploads/6809d0716222f.png 480w, https://ananda.in/uploads/6809d0716222f.png 800w, https://ananda.in/uploads/6809d0716222f.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsd77b.html?edit_id=94">Yo Kids Milk</a></h3>
                                            <p>Children have special needs, for they are growing every day. Their bodies
                                                need extra calcium, protein, and vitamins to reach new heights and get
                                                stronger. Ananda Kids Milkis specially fortified with essential
                                                nutrients for growing kids of ages between 5 and15. It has less fat but
                                                is rich in vitamins A, B, D, and E, which are good for mind power;high
                                                calcium for stronger bones; and high protein for muscle building.</p>
                                            <a href="guruji_detailsd77b.html?edit_id=94"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=95"><img src="https://ananda.in/uploads/672879c6a1dcc.png" alt="image not found"></a> -->

                                            <a href="guruji_details009d.html?edit_id=95">
                                                <img class="first-image" src="images/672879c6a1dcc.png"
                                                    srcset="https://ananda.in/uploads/672879c6a1dcc.png 480w, https://ananda.in/uploads/672879c6a1dcc.png 800w, https://ananda.in/uploads/672879c6a1dcc.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9731f4e212.png"
                                                    srcset="https://ananda.in/uploads/67b9731f4e212.png 480w, https://ananda.in/uploads/67b9731f4e212.png 800w, https://ananda.in/uploads/67b9731f4e212.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details009d.html?edit_id=95">Premium Paneer</a></h3>
                                            <p>
                                            <p><strong>Ananda Premium Paneer is one of the</strong> most trusted packed
                                                Paneer. Our Paneer is untouched by hand and is specially prepared for
                                                different types of Indian recipes like shahi paneer, paneer bhurji, and
                                                Mughlai paneer. ·&nbsp;</p>
                                            <ul>
                                                <li>Deliciously Creamy</li>
                                                <li>Protein Powerhouse</li>
                                                <li>Calcium-Rich</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details009d.html?edit_id=95"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=96"><img src="https://ananda.in/uploads/67f0cc7a0205e.png" alt="image not found"></a> -->

                                            <a href="guruji_details6eeb.html?edit_id=96">
                                                <img class="first-image" src="images/67f0cc7a0205e.png"
                                                    srcset="https://ananda.in/uploads/67f0cc7a0205e.png 480w, https://ananda.in/uploads/67f0cc7a0205e.png 800w, https://ananda.in/uploads/67f0cc7a0205e.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0cc7a03739.png"
                                                    srcset="https://ananda.in/uploads/67f0cc7a03739.png 480w, https://ananda.in/uploads/67f0cc7a03739.png 800w, https://ananda.in/uploads/67f0cc7a03739.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details6eeb.html?edit_id=96">7gm Protein Dahi cup</a>
                                            </h3>
                                            <p>
                                            <p>Dahi is like a party for your gut, bringing in friendly probiotics that
                                                dance their way to better digestion! Packed with calcium and protein,
                                                it's the ultimate snack that flexes your bones and muscles while keeping
                                                your taste buds happy. ·</p>
                                            <ul>
                                                <li><strong>Made from 100% pure milk with no adulteration</strong>&nbsp;
                                                </li>
                                                <li>Calcium and Protein Rich</li>
                                                <li><strong>Energy Booster</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details6eeb.html?edit_id=96"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=97"><img src="https://ananda.in/uploads/67b96365b55e6.png" alt="image not found"></a> -->

                                            <a href="guruji_detailse5ab.html?edit_id=97">
                                                <img class="first-image" src="images/67b96365b55e6.png"
                                                    srcset="https://ananda.in/uploads/67b96365b55e6.png 480w, https://ananda.in/uploads/67b96365b55e6.png 800w, https://ananda.in/uploads/67b96365b55e6.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b96365b5b76.png"
                                                    srcset="https://ananda.in/uploads/67b96365b5b76.png 480w, https://ananda.in/uploads/67b96365b5b76.png 800w, https://ananda.in/uploads/67b96365b5b76.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailse5ab.html?edit_id=97">SM Dahi Matka</a></h3>
                                            <p>
                                            <p>Ananda Matka dahi is the best dahi available in the market for the
                                                calorie-conscious people, and it is creamy and thick enough to satisfy
                                                your craving for dahi. Best for dipping, a perfect source of calcium
                                                &amp; potassium.</p>
                                            <ul>
                                                <li><strong>Made from 100% pure milk with no adulteration</strong></li>
                                                <li>Calcium and Protein Rich</li>
                                                <li><strong>Energy Booster</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailse5ab.html?edit_id=97"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=102"><img src="https://ananda.in/uploads/6809fd81dfec4.png" alt="image not found"></a> -->

                                            <a href="guruji_details456d.html?edit_id=102">
                                                <img class="first-image" src="images/6809fd81dfec4.png"
                                                    srcset="https://ananda.in/uploads/6809fd81dfec4.png 480w, https://ananda.in/uploads/6809fd81dfec4.png 800w, https://ananda.in/uploads/6809fd81dfec4.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809fd81e1644.png"
                                                    srcset="https://ananda.in/uploads/6809fd81e1644.png 480w, https://ananda.in/uploads/6809fd81e1644.png 800w, https://ananda.in/uploads/6809fd81e1644.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details456d.html?edit_id=102">G+ Toned Milk</a></h3>
                                            <p>
                                            <p>Ananda G+ Toned Milk is the perfect balance of nutrition and taste,
                                                designed for those who want low-fat milk without compromising on
                                                essential nutrients. It retains the goodness of pure milk while being
                                                lighter and easier to digest, making it ideal for daily consumption.</p>
                                            <ul>
                                                <li><strong>100% pure &amp; hygienic milk</strong></li>
                                                <li><strong>Rich in nutrition</strong></li>
                                                <li>High Protein content</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details456d.html?edit_id=102"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=110"><img src="https://ananda.in/uploads/67e4efe823dac.png" alt="image not found"></a> -->

                                            <a href="guruji_details9b53.html?edit_id=110">
                                                <img class="first-image" src="images/67e4efe823dac.png"
                                                    srcset="https://ananda.in/uploads/67e4efe823dac.png 480w, https://ananda.in/uploads/67e4efe823dac.png 800w, https://ananda.in/uploads/67e4efe823dac.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e4efe82563a.png"
                                                    srcset="https://ananda.in/uploads/67e4efe82563a.png 480w, https://ananda.in/uploads/67e4efe82563a.png 800w, https://ananda.in/uploads/67e4efe82563a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details9b53.html?edit_id=110">Masala Chaas</a></h3>
                                            <p>
                                            <p>Cool down your day’s worries with Ananda Chaach. Made from rich milk
                                                products, it not just quenches your thirst but refreshes you to take on
                                                the day. As a great source of calcium, it keeps your bone health intact.
                                            </p>
                                            <ul>
                                                <li><strong>100 % Natural Ingredients</strong></li>
                                                <li><strong>Spiced Delight</strong></li>
                                                <li><strong>Cooling Beverage</strong></li>
                                                <li><strong>Improve Digestion&nbsp;</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details9b53.html?edit_id=110"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=111"><img src="https://ananda.in/uploads/67e4efd379885.png" alt="image not found"></a> -->

                                            <a href="guruji_details7911.html?edit_id=111">
                                                <img class="first-image" src="images/67e4efd379885.png"
                                                    srcset="https://ananda.in/uploads/67e4efd379885.png 480w, https://ananda.in/uploads/67e4efd379885.png 800w, https://ananda.in/uploads/67e4efd379885.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e4efd37b10b.png"
                                                    srcset="https://ananda.in/uploads/67e4efd37b10b.png 480w, https://ananda.in/uploads/67e4efd37b10b.png 800w, https://ananda.in/uploads/67e4efd37b10b.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details7911.html?edit_id=111">Plain Chaas</a></h3>
                                            <p>
                                            <p>Ananda Plain Chaach is a good source of proteins, potassium, and B
                                                vitamins. Every ingredient in chaach is extremely healthy. Ananda chaach
                                                is the true desi beverage to wash down your thirst for a cool,
                                                refreshing drink.</p>
                                            <ul>
                                                <li><strong>100 % Natural Ingredients</strong></li>
                                                <li><strong>Spiced Delight</strong></li>
                                                <li><strong>Cooling Beverage</strong></li>
                                                <li><strong>Improve Digestion&nbsp;</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details7911.html?edit_id=111"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=113"><img src="https://ananda.in/uploads/67f0f9f61cc1e.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsbf03.html?edit_id=113">
                                                <img class="first-image" src="images/67f0f9f61cc1e.png"
                                                    srcset="https://ananda.in/uploads/67f0f9f61cc1e.png 480w, https://ananda.in/uploads/67f0f9f61cc1e.png 800w, https://ananda.in/uploads/67f0f9f61cc1e.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f9f61dbc9.png"
                                                    srcset="https://ananda.in/uploads/67f0f9f61dbc9.png 480w, https://ananda.in/uploads/67f0f9f61dbc9.png 800w, https://ananda.in/uploads/67f0f9f61dbc9.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsbf03.html?edit_id=113">Dry fruit Lassi</a></h3>
                                            <p>
                                            <p>Treat yourself to our luxurious dry fruit lassi, infused with aromatic
                                                kesar and crunchy badam! Each sip combines creamy yogurt with the
                                                richness of premium dry fruits, creating a refreshing and delightful
                                                experience. Elevate your hydration—this lassi is a celebration in every
                                                glass!</p>
                                            <ul>
                                                <li><strong>Creamy &amp; Smooth&nbsp;</strong></li>
                                                <li><strong>No Artificial Additives&nbsp;</strong></li>
                                                <li><strong>Natural Energy Boost&nbsp;</strong></li>
                                                <li>Rich in Protein</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsbf03.html?edit_id=113"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=114"><img src="https://ananda.in/uploads/67f0f9ae9ac76.png" alt="image not found"></a> -->

                                            <a href="guruji_details8d33.html?edit_id=114">
                                                <img class="first-image" src="images/67f0f9ae9ac76.png"
                                                    srcset="https://ananda.in/uploads/67f0f9ae9ac76.png 480w, https://ananda.in/uploads/67f0f9ae9ac76.png 800w, https://ananda.in/uploads/67f0f9ae9ac76.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f9ae9c1e4.png"
                                                    srcset="https://ananda.in/uploads/67f0f9ae9c1e4.png 480w, https://ananda.in/uploads/67f0f9ae9c1e4.png 800w, https://ananda.in/uploads/67f0f9ae9c1e4.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details8d33.html?edit_id=114">Mango Lassi</a></h3>
                                            <p>
                                            <p>Enjoy the exquisite flavor of mango with Ananda Probiotic Mango Lassi.
                                                The taste of nutritious mango and benefits of lassi will enable you to
                                                be cool and energetic throughout this summer. Ananda lassi is the
                                                perfect choice to quench your thirst.</p>
                                            <ul>
                                                <li><strong>Creamy &amp; Smooth&nbsp;</strong></li>
                                                <li><strong>No Artificial Additives&nbsp;</strong></li>
                                                <li><strong>Natural Energy Boost&nbsp;</strong></li>
                                                <li>Rich in Protein</li>
                                                <li>Essence of real mango</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details8d33.html?edit_id=114"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=127"><img src="https://ananda.in/uploads/68105bbe96ea3.png" alt="image not found"></a> -->

                                            <a href="guruji_details295a.html?edit_id=127">
                                                <img class="first-image" src="images/68105bbe96ea3.png"
                                                    srcset="https://ananda.in/uploads/68105bbe96ea3.png 480w, https://ananda.in/uploads/68105bbe96ea3.png 800w, https://ananda.in/uploads/68105bbe96ea3.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/68105bbe98644.png"
                                                    srcset="https://ananda.in/uploads/68105bbe98644.png 480w, https://ananda.in/uploads/68105bbe98644.png 800w, https://ananda.in/uploads/68105bbe98644.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details295a.html?edit_id=127">Ananda Probiotic Lassi</a>
                                            </h3>
                                            <p>
                                            <p>Probiotic lassi—a creamy, refreshing drink that’s as delicious as it is
                                                gut-friendly! Packed with real yogurt and beneficial probiotics, it’s
                                                the perfect way to support digestion while enjoying a burst of flavor.
                                                Sip your way to wellness!</p>
                                            <ul>
                                                <li><strong>Creamy &amp; Smooth&nbsp;</strong></li>
                                                <li><strong>No Artificial Additives&nbsp;</strong></li>
                                                <li><strong>Natural Energy Boost&nbsp;</strong></li>
                                                <li>Rich in Protein</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details295a.html?edit_id=127"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=129"><img src="https://ananda.in/uploads/67b9b19fb3441.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsb856.html?edit_id=129">
                                                <img class="first-image" src="images/67b9b19fb3441.png"
                                                    srcset="https://ananda.in/uploads/67b9b19fb3441.png 480w, https://ananda.in/uploads/67b9b19fb3441.png 800w, https://ananda.in/uploads/67b9b19fb3441.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9b19fb4871.png"
                                                    srcset="https://ananda.in/uploads/67b9b19fb4871.png 480w, https://ananda.in/uploads/67b9b19fb4871.png 800w, https://ananda.in/uploads/67b9b19fb4871.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsb856.html?edit_id=129">Ananda Tofu</a></h3>
                                            <p>Ananda Tofu is a plant-based protein alternative known for its soft
                                                texture and high nutritional value. Made from soybeans, it is rich in
                                                protein, calcium, and essential amino acids. It is a versatile
                                                ingredient used in various dishes, from stir-fries to curries, and can
                                                be grilled, fried, or blended into smoothies. Ananda Tofu caters to
                                                health-conscious consumers looking for a dairy-free and vegetarian
                                                protein option.</p>
                                            <a href="guruji_detailsb856.html?edit_id=129"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Loop through subcategories -->
                        <div class="tab-pane fade" id="v-pills-66" role="tabpanel" aria-labelledby="#v-pills-66-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailseb17.html?edit_id=39">
                                                <img class="first-image" src="images/681061efce613.png" srcset="https://ananda.in/uploads/681061efce613.png 480w,
                            https://ananda.in/uploads/681061efce613.png 800w,
                            https://ananda.in/uploads/681061efce613.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/681061efcf10d.png"
                                                    srcset="https://ananda.in/uploads/681061efcf10d.png 480w, https://ananda.in/uploads/681061efcf10d.png 800w, https://ananda.in/uploads/681061efcf10d.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailseb17.html?edit_id=39">Rich Paneer</a></h3>
                                            <a href="guruji_detailseb17.html?edit_id=39"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsc2ef.html?edit_id=40">
                                                <img class="first-image" src="images/671f473aed963.png" srcset="https://ananda.in/uploads/671f473aed963.png 480w,
                            https://ananda.in/uploads/671f473aed963.png 800w,
                            https://ananda.in/uploads/671f473aed963.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67a490c78e36c.png"
                                                    srcset="https://ananda.in/uploads/67a490c78e36c.png 480w, https://ananda.in/uploads/67a490c78e36c.png 800w, https://ananda.in/uploads/67a490c78e36c.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsc2ef.html?edit_id=40">Cow Milk Paneer</a></h3>
                                            <a href="guruji_detailsc2ef.html?edit_id=40"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsaa39.html?edit_id=43">
                                                <img class="first-image" src="images/671f492c7fde4.png" srcset="https://ananda.in/uploads/671f492c7fde4.png 480w,
                            https://ananda.in/uploads/671f492c7fde4.png 800w,
                            https://ananda.in/uploads/671f492c7fde4.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67a491530bb4e.png"
                                                    srcset="https://ananda.in/uploads/67a491530bb4e.png 480w, https://ananda.in/uploads/67a491530bb4e.png 800w, https://ananda.in/uploads/67a491530bb4e.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsaa39.html?edit_id=43">Natural Paneer</a></h3>
                                            <a href="guruji_detailsaa39.html?edit_id=43"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details009d.html?edit_id=95">
                                                <img class="first-image" src="images/672879c6a1dcc.png" srcset="https://ananda.in/uploads/672879c6a1dcc.png 480w,
                            https://ananda.in/uploads/672879c6a1dcc.png 800w,
                            https://ananda.in/uploads/672879c6a1dcc.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9731f4e212.png"
                                                    srcset="https://ananda.in/uploads/67b9731f4e212.png 480w, https://ananda.in/uploads/67b9731f4e212.png 800w, https://ananda.in/uploads/67b9731f4e212.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details009d.html?edit_id=95">Premium Paneer</a></h3>
                                            <a href="guruji_details009d.html?edit_id=95"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-1" role="tabpanel" aria-labelledby="#v-pills-1-tab"
                            tabindex="0">
                            <div class="row">
                            </div>
                        </div>


                        <div class="tab-pane fade" id="v-pills-72" role="tabpanel" aria-labelledby="#v-pills-72-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsa570.html?edit_id=84">
                                                <img class="first-image" src="images/67f0f79a73cf5.png" srcset="https://ananda.in/uploads/67f0f79a73cf5.png 480w,
                            https://ananda.in/uploads/67f0f79a73cf5.png 800w,
                            https://ananda.in/uploads/67f0f79a73cf5.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f79a7532f.png"
                                                    srcset="https://ananda.in/uploads/67f0f79a7532f.png 480w, https://ananda.in/uploads/67f0f79a7532f.png 800w, https://ananda.in/uploads/67f0f79a7532f.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsa570.html?edit_id=84">Ananda Rabdi</a></h3>
                                            <a href="guruji_detailsa570.html?edit_id=84"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-73" role="tabpanel" aria-labelledby="#v-pills-73-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details33a7.html?edit_id=71">
                                                <img class="first-image" src="images/67f0cc1348397.png" srcset="https://ananda.in/uploads/67f0cc1348397.png 480w,
                            https://ananda.in/uploads/67f0cc1348397.png 800w,
                            https://ananda.in/uploads/67f0cc1348397.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0cc13498d2.png"
                                                    srcset="https://ananda.in/uploads/67f0cc13498d2.png 480w, https://ananda.in/uploads/67f0cc13498d2.png 800w, https://ananda.in/uploads/67f0cc13498d2.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details33a7.html?edit_id=71">Probiotic Dahi Cup</a></h3>
                                            <a href="guruji_details33a7.html?edit_id=71"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details27a5.html?edit_id=72">
                                                <img class="first-image" src="images/67f0cc8bc1956.png" srcset="https://ananda.in/uploads/67f0cc8bc1956.png 480w,
                            https://ananda.in/uploads/67f0cc8bc1956.png 800w,
                            https://ananda.in/uploads/67f0cc8bc1956.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0cc8bc24bd.png"
                                                    srcset="https://ananda.in/uploads/67f0cc8bc24bd.png 480w, https://ananda.in/uploads/67f0cc8bc24bd.png 800w, https://ananda.in/uploads/67f0cc8bc24bd.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details27a5.html?edit_id=72">DTM Dahi Cup</a></h3>
                                            <a href="guruji_details27a5.html?edit_id=72"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details6eeb.html?edit_id=96">
                                                <img class="first-image" src="images/67f0cc7a0205e.png" srcset="https://ananda.in/uploads/67f0cc7a0205e.png 480w,
                            https://ananda.in/uploads/67f0cc7a0205e.png 800w,
                            https://ananda.in/uploads/67f0cc7a0205e.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0cc7a03739.png"
                                                    srcset="https://ananda.in/uploads/67f0cc7a03739.png 480w, https://ananda.in/uploads/67f0cc7a03739.png 800w, https://ananda.in/uploads/67f0cc7a03739.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details6eeb.html?edit_id=96">7gm Protein Dahi cup</a>
                                            </h3>
                                            <a href="guruji_details6eeb.html?edit_id=96"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailse5ab.html?edit_id=97">
                                                <img class="first-image" src="images/67b96365b55e6.png" srcset="https://ananda.in/uploads/67b96365b55e6.png 480w,
                            https://ananda.in/uploads/67b96365b55e6.png 800w,
                            https://ananda.in/uploads/67b96365b55e6.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b96365b5b76.png"
                                                    srcset="https://ananda.in/uploads/67b96365b5b76.png 480w, https://ananda.in/uploads/67b96365b5b76.png 800w, https://ananda.in/uploads/67b96365b5b76.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailse5ab.html?edit_id=97">SM Dahi Matka</a></h3>
                                            <a href="guruji_detailse5ab.html?edit_id=97"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-74" role="tabpanel" aria-labelledby="#v-pills-74-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details9b53.html?edit_id=110">
                                                <img class="first-image" src="images/67e4efe823dac.png" srcset="https://ananda.in/uploads/67e4efe823dac.png 480w,
                            https://ananda.in/uploads/67e4efe823dac.png 800w,
                            https://ananda.in/uploads/67e4efe823dac.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e4efe82563a.png"
                                                    srcset="https://ananda.in/uploads/67e4efe82563a.png 480w, https://ananda.in/uploads/67e4efe82563a.png 800w, https://ananda.in/uploads/67e4efe82563a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details9b53.html?edit_id=110">Masala Chaas</a></h3>
                                            <a href="guruji_details9b53.html?edit_id=110"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details7911.html?edit_id=111">
                                                <img class="first-image" src="images/67e4efd379885.png" srcset="https://ananda.in/uploads/67e4efd379885.png 480w,
                            https://ananda.in/uploads/67e4efd379885.png 800w,
                            https://ananda.in/uploads/67e4efd379885.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e4efd37b10b.png"
                                                    srcset="https://ananda.in/uploads/67e4efd37b10b.png 480w, https://ananda.in/uploads/67e4efd37b10b.png 800w, https://ananda.in/uploads/67e4efd37b10b.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details7911.html?edit_id=111">Plain Chaas</a></h3>
                                            <a href="guruji_details7911.html?edit_id=111"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-75" role="tabpanel" aria-labelledby="#v-pills-75-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsbf03.html?edit_id=113">
                                                <img class="first-image" src="images/67f0f9f61cc1e.png" srcset="https://ananda.in/uploads/67f0f9f61cc1e.png 480w,
                            https://ananda.in/uploads/67f0f9f61cc1e.png 800w,
                            https://ananda.in/uploads/67f0f9f61cc1e.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f9f61dbc9.png"
                                                    srcset="https://ananda.in/uploads/67f0f9f61dbc9.png 480w, https://ananda.in/uploads/67f0f9f61dbc9.png 800w, https://ananda.in/uploads/67f0f9f61dbc9.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsbf03.html?edit_id=113">Dry fruit Lassi</a></h3>
                                            <a href="guruji_detailsbf03.html?edit_id=113"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details8d33.html?edit_id=114">
                                                <img class="first-image" src="images/67f0f9ae9ac76.png" srcset="https://ananda.in/uploads/67f0f9ae9ac76.png 480w,
                            https://ananda.in/uploads/67f0f9ae9ac76.png 800w,
                            https://ananda.in/uploads/67f0f9ae9ac76.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f9ae9c1e4.png"
                                                    srcset="https://ananda.in/uploads/67f0f9ae9c1e4.png 480w, https://ananda.in/uploads/67f0f9ae9c1e4.png 800w, https://ananda.in/uploads/67f0f9ae9c1e4.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details8d33.html?edit_id=114">Mango Lassi</a></h3>
                                            <a href="guruji_details8d33.html?edit_id=114"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details295a.html?edit_id=127">
                                                <img class="first-image" src="images/68105bbe96ea3.png" srcset="https://ananda.in/uploads/68105bbe96ea3.png 480w,
                            https://ananda.in/uploads/68105bbe96ea3.png 800w,
                            https://ananda.in/uploads/68105bbe96ea3.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/68105bbe98644.png"
                                                    srcset="https://ananda.in/uploads/68105bbe98644.png 480w, https://ananda.in/uploads/68105bbe98644.png 800w, https://ananda.in/uploads/68105bbe98644.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details295a.html?edit_id=127">Ananda Probiotic Lassi</a>
                                            </h3>
                                            <a href="guruji_details295a.html?edit_id=127"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-89" role="tabpanel" aria-labelledby="#v-pills-89-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsb856.html?edit_id=129">
                                                <img class="first-image" src="images/67b9b19fb3441.png" srcset="https://ananda.in/uploads/67b9b19fb3441.png 480w,
                            https://ananda.in/uploads/67b9b19fb3441.png 800w,
                            https://ananda.in/uploads/67b9b19fb3441.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9b19fb4871.png"
                                                    srcset="https://ananda.in/uploads/67b9b19fb4871.png 480w, https://ananda.in/uploads/67b9b19fb4871.png 800w, https://ananda.in/uploads/67b9b19fb4871.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsb856.html?edit_id=129">Ananda Tofu</a></h3>
                                            <a href="guruji_detailsb856.html?edit_id=129"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-93" role="tabpanel" aria-labelledby="#v-pills-93-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details32fb.html?edit_id=87">
                                                <img class="first-image" src="images/6809cd6bdb096.png" srcset="https://ananda.in/uploads/6809cd6bdb096.png 480w,
                            https://ananda.in/uploads/6809cd6bdb096.png 800w,
                            https://ananda.in/uploads/6809cd6bdb096.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809cd6bdcaaf.png"
                                                    srcset="https://ananda.in/uploads/6809cd6bdcaaf.png 480w, https://ananda.in/uploads/6809cd6bdcaaf.png 800w, https://ananda.in/uploads/6809cd6bdcaaf.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details32fb.html?edit_id=87">A2 Premium Milk</a></h3>
                                            <a href="guruji_details32fb.html?edit_id=87"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsa581.html?edit_id=88">
                                                <img class="first-image" src="images/6809d5a59f2b0.png" srcset="https://ananda.in/uploads/6809d5a59f2b0.png 480w,
                            https://ananda.in/uploads/6809d5a59f2b0.png 800w,
                            https://ananda.in/uploads/6809d5a59f2b0.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809d5a5a07a0.png"
                                                    srcset="https://ananda.in/uploads/6809d5a5a07a0.png 480w, https://ananda.in/uploads/6809d5a5a07a0.png 800w, https://ananda.in/uploads/6809d5a5a07a0.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsa581.html?edit_id=88">Cow Milk</a></h3>
                                            <a href="guruji_detailsa581.html?edit_id=88"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details1611.html?edit_id=89">
                                                <img class="first-image" src="images/67208fffe4cc5.png" srcset="https://ananda.in/uploads/67208fffe4cc5.png 480w,
                            https://ananda.in/uploads/67208fffe4cc5.png 800w,
                            https://ananda.in/uploads/67208fffe4cc5.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b978abbeaca.png"
                                                    srcset="https://ananda.in/uploads/67b978abbeaca.png 480w, https://ananda.in/uploads/67b978abbeaca.png 800w, https://ananda.in/uploads/67b978abbeaca.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details1611.html?edit_id=89">DTM Motu</a></h3>
                                            <a href="guruji_details1611.html?edit_id=89"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsbb7b.html?edit_id=90">
                                                <img class="first-image" src="images/6809d61530607.png" srcset="https://ananda.in/uploads/6809d61530607.png 480w,
                            https://ananda.in/uploads/6809d61530607.png 800w,
                            https://ananda.in/uploads/6809d61530607.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809d61531a60.png"
                                                    srcset="https://ananda.in/uploads/6809d61531a60.png 480w, https://ananda.in/uploads/6809d61531a60.png 800w, https://ananda.in/uploads/6809d61531a60.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsbb7b.html?edit_id=90">Family Milk</a></h3>
                                            <a href="guruji_detailsbb7b.html?edit_id=90"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details3be1.html?edit_id=91">
                                                <img class="first-image" src="images/6809d6690b86f.png" srcset="https://ananda.in/uploads/6809d6690b86f.png 480w,
                            https://ananda.in/uploads/6809d6690b86f.png 800w,
                            https://ananda.in/uploads/6809d6690b86f.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809d6690c42d.png"
                                                    srcset="https://ananda.in/uploads/6809d6690c42d.png 480w, https://ananda.in/uploads/6809d6690c42d.png 800w, https://ananda.in/uploads/6809d6690c42d.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details3be1.html?edit_id=91">Standard Milk</a></h3>
                                            <a href="guruji_details3be1.html?edit_id=91"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details3f98.html?edit_id=92">
                                                <img class="first-image" src="images/672092ca9d875.png" srcset="https://ananda.in/uploads/672092ca9d875.png 480w,
                            https://ananda.in/uploads/672092ca9d875.png 800w,
                            https://ananda.in/uploads/672092ca9d875.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b98cc65b181.png"
                                                    srcset="https://ananda.in/uploads/67b98cc65b181.png 480w, https://ananda.in/uploads/67b98cc65b181.png 800w, https://ananda.in/uploads/67b98cc65b181.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details3f98.html?edit_id=92">T20+ Gold Milk</a></h3>
                                            <a href="guruji_details3f98.html?edit_id=92"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details4272.html?edit_id=93">
                                                <img class="first-image" src="images/6809d5378a3d3.png" srcset="https://ananda.in/uploads/6809d5378a3d3.png 480w,
                            https://ananda.in/uploads/6809d5378a3d3.png 800w,
                            https://ananda.in/uploads/6809d5378a3d3.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809d5378b5a1.png"
                                                    srcset="https://ananda.in/uploads/6809d5378b5a1.png 480w, https://ananda.in/uploads/6809d5378b5a1.png 800w, https://ananda.in/uploads/6809d5378b5a1.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details4272.html?edit_id=93">T20+ Milk</a></h3>
                                            <a href="guruji_details4272.html?edit_id=93"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsd77b.html?edit_id=94">
                                                <img class="first-image" src="images/6809d07160d25.png" srcset="https://ananda.in/uploads/6809d07160d25.png 480w,
                            https://ananda.in/uploads/6809d07160d25.png 800w,
                            https://ananda.in/uploads/6809d07160d25.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809d0716222f.png"
                                                    srcset="https://ananda.in/uploads/6809d0716222f.png 480w, https://ananda.in/uploads/6809d0716222f.png 800w, https://ananda.in/uploads/6809d0716222f.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsd77b.html?edit_id=94">Yo Kids Milk</a></h3>
                                            <a href="guruji_detailsd77b.html?edit_id=94"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details456d.html?edit_id=102">
                                                <img class="first-image" src="images/6809fd81dfec4.png" srcset="https://ananda.in/uploads/6809fd81dfec4.png 480w,
                            https://ananda.in/uploads/6809fd81dfec4.png 800w,
                            https://ananda.in/uploads/6809fd81dfec4.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/6809fd81e1644.png"
                                                    srcset="https://ananda.in/uploads/6809fd81e1644.png 480w, https://ananda.in/uploads/6809fd81e1644.png 800w, https://ananda.in/uploads/6809fd81e1644.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details456d.html?edit_id=102">G+ Toned Milk</a></h3>
                                            <a href="guruji_details456d.html?edit_id=102"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-27" role="tabpanel" aria-labelledby="#v-pills-27-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=42"><img src="https://ananda.in/uploads/67e2437d64753.png" alt="image not found"></a> -->

                                            <a href="guruji_detailse294.html?edit_id=42">
                                                <img class="first-image" src="images/67e2437d64753.png"
                                                    srcset="https://ananda.in/uploads/67e2437d64753.png 480w, https://ananda.in/uploads/67e2437d64753.png 800w, https://ananda.in/uploads/67e2437d64753.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e2437d665ed.png"
                                                    srcset="https://ananda.in/uploads/67e2437d665ed.png 480w, https://ananda.in/uploads/67e2437d665ed.png 800w, https://ananda.in/uploads/67e2437d665ed.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailse294.html?edit_id=42">Tin Paneer</a></h3>
                                            <p>
                                            <p>Ananda Tin Paneer is a convenient, long-lasting, and high-protein dairy
                                                product, perfect for those who love fresh paneer but need extended shelf
                                                life. Packed in a hygienic, airtight tin, it retains freshness, texture,
                                                and taste without compromising on quality.</p>
                                            <ul>
                                                <li>Long Shelf Life</li>
                                                <li>High in Protein &amp; Calcium</li>
                                                <li>Ready-to-Use Convenience</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailse294.html?edit_id=42"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=47"><img src="https://ananda.in/uploads/67b9929866038.png" alt="image not found"></a> -->

                                            <a href="guruji_details5681.html?edit_id=47">
                                                <img class="first-image" src="images/67b9929866038.png"
                                                    srcset="https://ananda.in/uploads/67b9929866038.png 480w, https://ananda.in/uploads/67b9929866038.png 800w, https://ananda.in/uploads/67b9929866038.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b99298669a8.png"
                                                    srcset="https://ananda.in/uploads/67b99298669a8.png 480w, https://ananda.in/uploads/67b99298669a8.png 800w, https://ananda.in/uploads/67b99298669a8.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details5681.html?edit_id=47">Stawberry Flavoured
                                                    Milk</a></h3>
                                            <p>
                                            <p>Ananda strawberry flavored milk to kill the summers. Our strawberry
                                                flavored milk is light and cool, with all the goodness of milk to endow
                                                you with essential nutrients. Also, to satisfy your thirst for a fruity
                                                milk drink.</p>
                                            <ul>
                                                <li><strong>Convenient &amp; Portable</strong></li>
                                                <li><strong>Delicious Flavors</strong></li>
                                                <li><strong>Rich in Nutrients</strong></li>
                                                <li><strong>No Artificial Preservatives</strong></li>
                                                <li><strong>Ready-to-Drink</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details5681.html?edit_id=47"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=48"><img src="https://ananda.in/uploads/67b9926becc89.png" alt="image not found"></a> -->

                                            <a href="guruji_details3202.html?edit_id=48">
                                                <img class="first-image" src="images/67b9926becc89.png"
                                                    srcset="https://ananda.in/uploads/67b9926becc89.png 480w, https://ananda.in/uploads/67b9926becc89.png 800w, https://ananda.in/uploads/67b9926becc89.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9926bed584.png"
                                                    srcset="https://ananda.in/uploads/67b9926bed584.png 480w, https://ananda.in/uploads/67b9926bed584.png 800w, https://ananda.in/uploads/67b9926bed584.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details3202.html?edit_id=48">Vanilla Flavoured Milk</a>
                                            </h3>
                                            <p>
                                            <p>We have added vanilla extract to our milk to give you the heavenly and
                                                earthy goodness of vanilla, and indulge you in its delicious smoothness.
                                                Enjoy Ananda vanilla flavored milkat lunch, dinner, and breakfast, or in
                                                a hot summer day</p>
                                            <ul>
                                                <li><strong>Convenient &amp; Portable</strong></li>
                                                <li><strong>Delicious Flavors</strong></li>
                                                <li><strong>Rich in Nutrients</strong></li>
                                                <li><strong>No Artificial Preservatives</strong></li>
                                                <li><strong>Ready-to-Drink</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details3202.html?edit_id=48"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=49"><img src="https://ananda.in/uploads/67b9920742a1c.png" alt="image not found"></a> -->

                                            <a href="guruji_details88fe.html?edit_id=49">
                                                <img class="first-image" src="images/67b9920742a1c.png"
                                                    srcset="https://ananda.in/uploads/67b9920742a1c.png 480w, https://ananda.in/uploads/67b9920742a1c.png 800w, https://ananda.in/uploads/67b9920742a1c.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b992074345c.png"
                                                    srcset="https://ananda.in/uploads/67b992074345c.png 480w, https://ananda.in/uploads/67b992074345c.png 800w, https://ananda.in/uploads/67b992074345c.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details88fe.html?edit_id=49">Butterscotch Flavoured
                                                    Milk</a></h3>
                                            <p>
                                            <p>Butterscotch Flavored Milkis brought to you with all the goodness of pure
                                                and fresh milk. The flavored milk is low fat and cool, and has been
                                                formulated keeping in mind the hot summers and people’s love for these
                                                flavors. The product aims to encourage kids to drink more milk, as kids
                                                who avoid milk might miss many essential nutrients.</p>
                                            <ul>
                                                <li><strong>Convenient &amp; Portable</strong></li>
                                                <li><strong>Delicious Flavors</strong></li>
                                                <li><strong>Rich in Nutrients</strong></li>
                                                <li><strong>No Artificial Preservatives</strong></li>
                                                <li><strong>Ready-to-Drink</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details88fe.html?edit_id=49"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=51"><img src="https://ananda.in/uploads/67b991d786664.png" alt="image not found"></a> -->

                                            <a href="guruji_details6281.html?edit_id=51">
                                                <img class="first-image" src="images/67b991d786664.png"
                                                    srcset="https://ananda.in/uploads/67b991d786664.png 480w, https://ananda.in/uploads/67b991d786664.png 800w, https://ananda.in/uploads/67b991d786664.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b991d786fa0.png"
                                                    srcset="https://ananda.in/uploads/67b991d786fa0.png 480w, https://ananda.in/uploads/67b991d786fa0.png 800w, https://ananda.in/uploads/67b991d786fa0.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details6281.html?edit_id=51">Chocolate Flavoured
                                                    Milk</a></h3>
                                            <p>
                                            <p>All new Ananda chocolate milk is flavorsome and appetizing. Our chocolate
                                                milk contains the same great nutrients–including vitamin D, calcium and
                                                potassium – “nutrients of worry” that most kids fail to get in
                                                sufficient amount.</p>
                                            <ul>
                                                <li><strong>Convenient &amp; Portable</strong></li>
                                                <li><strong>Delicious Flavors</strong></li>
                                                <li><strong>Rich in Nutrients</strong></li>
                                                <li><strong>No Artificial Preservatives</strong></li>
                                                <li><strong>Ready-to-Drink</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details6281.html?edit_id=51"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=52"><img src="https://ananda.in/uploads/67b991865ff35.png" alt="image not found"></a> -->

                                            <a href="guruji_details4cc5.html?edit_id=52">
                                                <img class="first-image" src="images/67b991865ff35.png"
                                                    srcset="https://ananda.in/uploads/67b991865ff35.png 480w, https://ananda.in/uploads/67b991865ff35.png 800w, https://ananda.in/uploads/67b991865ff35.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9918660ba8.png"
                                                    srcset="https://ananda.in/uploads/67b9918660ba8.png 480w, https://ananda.in/uploads/67b9918660ba8.png 800w, https://ananda.in/uploads/67b9918660ba8.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details4cc5.html?edit_id=52">Coffee Flavoured Milk</a>
                                            </h3>
                                            <p>
                                            <p>Ananda brings your favourite flavoured milk in canned packages. The best
                                                part is that these milkshakes come in exciting ice cream flavors!</p>
                                            <ul>
                                                <li><strong>Convenient &amp; Portable</strong></li>
                                                <li><strong>Delicious Flavors</strong></li>
                                                <li><strong>Rich in Nutrients</strong></li>
                                                <li><strong>No Artificial Preservatives</strong></li>
                                                <li><strong>Ready-to-Drink</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details4cc5.html?edit_id=52"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=55"><img src="https://ananda.in/uploads/671f75f7b7a9d.png" alt="image not found"></a> -->

                                            <a href="guruji_details406a.html?edit_id=55">
                                                <img class="first-image" src="images/671f75f7b7a9d.png"
                                                    srcset="https://ananda.in/uploads/671f75f7b7a9d.png 480w, https://ananda.in/uploads/671f75f7b7a9d.png 800w, https://ananda.in/uploads/671f75f7b7a9d.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9938722bfd.png"
                                                    srcset="https://ananda.in/uploads/67b9938722bfd.png 480w, https://ananda.in/uploads/67b9938722bfd.png 800w, https://ananda.in/uploads/67b9938722bfd.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details406a.html?edit_id=55">Rose Badam Milk</a></h3>
                                            <p>
                                            <p>Get ready to sip on something fabulous with our flavored rose badam milk,
                                                where the sweet vibe of roses dances with crunchy almond bits! Each gulp
                                                is like a garden party for your taste buds, bringing a fun twist to your
                                                everyday drink. Treat yourself to this floral fiesta in a glass—it’s a
                                                deliciously dreamy experience you won’t want to miss!</p>
                                            <ul>
                                                <li><strong>Convenient &amp; Portable</strong></li>
                                                <li><strong>Delicious Flavors</strong></li>
                                                <li><strong>Rich in Nutrients</strong>&nbsp;</li>
                                                <li><strong>No Artificial Preservatives</strong>&nbsp;</li>
                                                <li><strong>Ready-to-Drink</strong>&nbsp;</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details406a.html?edit_id=55"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=56"><img src="https://ananda.in/uploads/671f7e77abc2b.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsb9a5.html?edit_id=56">
                                                <img class="first-image" src="images/671f7e77abc2b.png"
                                                    srcset="https://ananda.in/uploads/671f7e77abc2b.png 480w, https://ananda.in/uploads/671f7e77abc2b.png 800w, https://ananda.in/uploads/671f7e77abc2b.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/66d3215f900a1.png"
                                                    srcset="https://ananda.in/uploads/66d3215f900a1.png 480w, https://ananda.in/uploads/66d3215f900a1.png 800w, https://ananda.in/uploads/66d3215f900a1.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsb9a5.html?edit_id=56">Stawberry Badam Milk</a>
                                            </h3>
                                            <p></p>
                                            <a href="guruji_detailsb9a5.html?edit_id=56"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=58"><img src="https://ananda.in/uploads/67b9932c08008.png" alt="image not found"></a> -->

                                            <a href="guruji_details3965.html?edit_id=58">
                                                <img class="first-image" src="images/67b9932c08008.png"
                                                    srcset="https://ananda.in/uploads/67b9932c08008.png 480w, https://ananda.in/uploads/67b9932c08008.png 800w, https://ananda.in/uploads/67b9932c08008.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9932c08969.png"
                                                    srcset="https://ananda.in/uploads/67b9932c08969.png 480w, https://ananda.in/uploads/67b9932c08969.png 800w, https://ananda.in/uploads/67b9932c08969.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details3965.html?edit_id=58">Kesar Badam Milk</a></h3>
                                            <p>
                                            <p>Savor the luxurious taste of our flavored kesar badam milk, where the
                                                rich aroma of saffron meets the nutty goodness of almonds! Each sip is a
                                                delightful journey, combining creamy textures and vibrant flavors that
                                                elevate your milk experience. Indulge in this exquisite blend—it's a
                                                royal treat that brings a touch of elegance to every glass!</p>
                                            <ul>
                                                <li><strong>Convenient &amp; Portable</strong></li>
                                                <li><strong>Delicious Flavors</strong></li>
                                                <li><strong>Rich in Nutrients</strong></li>
                                                <li><strong>No Artificial Preservatives</strong></li>
                                                <li><strong>Ready-to-Drink</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details3965.html?edit_id=58"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=59"><img src="https://ananda.in/uploads/671f7f88dd901.png" alt="image not found"></a> -->

                                            <a href="guruji_details060e.html?edit_id=59">
                                                <img class="first-image" src="images/671f7f88dd901.png"
                                                    srcset="https://ananda.in/uploads/671f7f88dd901.png 480w, https://ananda.in/uploads/671f7f88dd901.png 800w, https://ananda.in/uploads/671f7f88dd901.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b992dc75e5e.png"
                                                    srcset="https://ananda.in/uploads/67b992dc75e5e.png 480w, https://ananda.in/uploads/67b992dc75e5e.png 800w, https://ananda.in/uploads/67b992dc75e5e.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details060e.html?edit_id=59">Elaichi Badam Milk</a></h3>
                                            <p>
                                            <p>Delight in the aromatic blend of our flavored elaichi badam milk, where
                                                the warm essence of cardamom meets the rich creaminess of almonds! Each
                                                sip offers a refreshing twist on traditional badam milk, infused with
                                                the perfect hint of spice to elevate your taste experience. Treat
                                                yourself to this exquisite beverage—it's a luxurious escape in every
                                                glass!</p>
                                            <ul>
                                                <li><strong>Convenient &amp; Portable</strong></li>
                                                <li><strong>Delicious Flavors</strong></li>
                                                <li><strong>Rich in Nutrients</strong></li>
                                                <li><strong>No Artificial Preservatives</strong></li>
                                                <li><strong>Ready-to-Drink</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details060e.html?edit_id=59"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=60"><img src="https://ananda.in/uploads/671f7fb8d2371.png" alt="image not found"></a> -->

                                            <a href="guruji_details773b.html?edit_id=60">
                                                <img class="first-image" src="images/671f7fb8d2371.png"
                                                    srcset="https://ananda.in/uploads/671f7fb8d2371.png 480w, https://ananda.in/uploads/671f7fb8d2371.png 800w, https://ananda.in/uploads/671f7fb8d2371.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/66d3215f900a1.png"
                                                    srcset="https://ananda.in/uploads/66d3215f900a1.png 480w, https://ananda.in/uploads/66d3215f900a1.png 800w, https://ananda.in/uploads/66d3215f900a1.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details773b.html?edit_id=60">Coffe Badam Milk</a></h3>
                                            <p></p>
                                            <a href="guruji_details773b.html?edit_id=60"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=62"><img src="https://ananda.in/uploads/671f80420680d.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsdca1.html?edit_id=62">
                                                <img class="first-image" src="images/671f80420680d.png"
                                                    srcset="https://ananda.in/uploads/671f80420680d.png 480w, https://ananda.in/uploads/671f80420680d.png 800w, https://ananda.in/uploads/671f80420680d.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/66d3215f900a1.png"
                                                    srcset="https://ananda.in/uploads/66d3215f900a1.png 480w, https://ananda.in/uploads/66d3215f900a1.png 800w, https://ananda.in/uploads/66d3215f900a1.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsdca1.html?edit_id=62">Butterscotch Badam Milk</a>
                                            </h3>
                                            <p></p>
                                            <a href="guruji_detailsdca1.html?edit_id=62"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=63"><img src="https://ananda.in/uploads/67e3808303ed6.png" alt="image not found"></a> -->

                                            <a href="guruji_details169d.html?edit_id=63">
                                                <img class="first-image" src="images/67e3808303ed6.png"
                                                    srcset="https://ananda.in/uploads/67e3808303ed6.png 480w, https://ananda.in/uploads/67e3808303ed6.png 800w, https://ananda.in/uploads/67e3808303ed6.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e3808305ad9.png"
                                                    srcset="https://ananda.in/uploads/67e3808305ad9.png 480w, https://ananda.in/uploads/67e3808305ad9.png 800w, https://ananda.in/uploads/67e3808305ad9.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details169d.html?edit_id=63">Chocolate Badam Milk
                                                    Can</a></h3>
                                            <p>Ananda Badam Milk in a Can is a creamy, delicious blend of premium
                                                almonds and fresh milk, offering a nourishing and indulgent drink in
                                                every sip. Conveniently packaged, it’s the perfect on-the-go treat for
                                                any time of the day.
                                            </p>
                                            <a href="guruji_details169d.html?edit_id=63"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=64"><img src="https://ananda.in/uploads/67e380608d178.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsc511.html?edit_id=64">
                                                <img class="first-image" src="images/67e380608d178.png"
                                                    srcset="https://ananda.in/uploads/67e380608d178.png 480w, https://ananda.in/uploads/67e380608d178.png 800w, https://ananda.in/uploads/67e380608d178.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e380608eaaf.png"
                                                    srcset="https://ananda.in/uploads/67e380608eaaf.png 480w, https://ananda.in/uploads/67e380608eaaf.png 800w, https://ananda.in/uploads/67e380608eaaf.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsc511.html?edit_id=64">Elaichi Badam Milk Can</a>
                                            </h3>
                                            <p>Ananda Badam Milk in a Can is a creamy, delicious blend of premium
                                                almonds and fresh milk, offering a nourishing and indulgent drink in
                                                every sip. Conveniently packaged, it’s the perfect on-the-go treat for
                                                any time of the day.
                                            </p>
                                            <a href="guruji_detailsc511.html?edit_id=64"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=66"><img src="https://ananda.in/uploads/67e380256d889.png" alt="image not found"></a> -->

                                            <a href="guruji_detailse95a.html?edit_id=66">
                                                <img class="first-image" src="images/67e380256d889.png"
                                                    srcset="https://ananda.in/uploads/67e380256d889.png 480w, https://ananda.in/uploads/67e380256d889.png 800w, https://ananda.in/uploads/67e380256d889.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e380256fdaf.png"
                                                    srcset="https://ananda.in/uploads/67e380256fdaf.png 480w, https://ananda.in/uploads/67e380256fdaf.png 800w, https://ananda.in/uploads/67e380256fdaf.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailse95a.html?edit_id=66">Rose Badam Milk Can</a>
                                            </h3>
                                            <p>Ananda Badam Milk in a Can is a creamy, delicious blend of premium
                                                almonds and fresh milk, offering a nourishing and indulgent drink in
                                                every sip. Conveniently packaged, it’s the perfect on-the-go treat for
                                                any time of the day.</p>
                                            <a href="guruji_detailse95a.html?edit_id=66"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=73"><img src="https://ananda.in/uploads/67207e69a2dcc.png" alt="image not found"></a> -->

                                            <a href="guruji_detailse0f7.html?edit_id=73">
                                                <img class="first-image" src="images/67207e69a2dcc.png"
                                                    srcset="https://ananda.in/uploads/67207e69a2dcc.png 480w, https://ananda.in/uploads/67207e69a2dcc.png 800w, https://ananda.in/uploads/67207e69a2dcc.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a6d008ca9.png"
                                                    srcset="https://ananda.in/uploads/67b9a6d008ca9.png 480w, https://ananda.in/uploads/67b9a6d008ca9.png 800w, https://ananda.in/uploads/67b9a6d008ca9.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailse0f7.html?edit_id=73">Motichoor Laddoo</a></h3>
                                            <p>The moderate use of cardamom and desi ghee gives our desi motichoor laddu
                                                a pleasant, yet mild flavour with a very soft texture. Ananda motichoor
                                                laddu can be enjoyed by both, kids as well as adults or as a hearty
                                                snack or a sweet option.</p>
                                            <a href="guruji_detailse0f7.html?edit_id=73"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=74"><img src="https://ananda.in/uploads/67207f4ad934d.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsaa72.html?edit_id=74">
                                                <img class="first-image" src="images/67207f4ad934d.png"
                                                    srcset="https://ananda.in/uploads/67207f4ad934d.png 480w, https://ananda.in/uploads/67207f4ad934d.png 800w, https://ananda.in/uploads/67207f4ad934d.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a7776134b.png"
                                                    srcset="https://ananda.in/uploads/67b9a7776134b.png 480w, https://ananda.in/uploads/67b9a7776134b.png 800w, https://ananda.in/uploads/67b9a7776134b.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsaa72.html?edit_id=74">Ananda Milk Cake</a></h3>
                                            <p>
                                            <p>We bring you our supreme quality milk cake. Our offered milk cake is
                                                prepared under the strict supervision of our team of professionals using
                                                the best grade ingredients at our production plant. Ananda milk cake is
                                                highly appreciated by our customers for its delectable taste and
                                                freshness. !</p>
                                            <ul>
                                                <li><strong>Rich Creaminess</strong></li>
                                                <li><strong>Traditional Delight</strong></li>
                                                <li><strong>Soft Texture</strong></li>
                                                <li><strong>Natural Ingredients</strong></li>
                                                <li><strong>Versatile Dessert</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsaa72.html?edit_id=74"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=75"><img src="https://ananda.in/uploads/6720810a274ba.png" alt="image not found"></a> -->

                                            <a href="guruji_detailse059.html?edit_id=75">
                                                <img class="first-image" src="images/6720810a274ba.png"
                                                    srcset="https://ananda.in/uploads/6720810a274ba.png 480w, https://ananda.in/uploads/6720810a274ba.png 800w, https://ananda.in/uploads/6720810a274ba.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a790e4279.png"
                                                    srcset="https://ananda.in/uploads/67b9a790e4279.png 480w, https://ananda.in/uploads/67b9a790e4279.png 800w, https://ananda.in/uploads/67b9a790e4279.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailse059.html?edit_id=75">Ananda Kaju Katli</a></h3>
                                            <p>Kaju burfi is probably the most favorite Indian dessert. Kaju burfi is a
                                                delicious treat for any occasion. This can also be served as a fudge or
                                                candy. This is also a great vegan treat.</p>
                                            <a href="guruji_detailse059.html?edit_id=75"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=76"><img src="https://ananda.in/uploads/6720819b0352d.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsa417.html?edit_id=76">
                                                <img class="first-image" src="images/6720819b0352d.png"
                                                    srcset="https://ananda.in/uploads/6720819b0352d.png 480w, https://ananda.in/uploads/6720819b0352d.png 800w, https://ananda.in/uploads/6720819b0352d.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a7ad1568a.png"
                                                    srcset="https://ananda.in/uploads/67b9a7ad1568a.png 480w, https://ananda.in/uploads/67b9a7ad1568a.png 800w, https://ananda.in/uploads/67b9a7ad1568a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsa417.html?edit_id=76">Ananda Braj Peda</a></h3>
                                            <p>
                                            <p>This braj peda with its aroma will take you to streets of Mathura. We
                                                make braj peda with fresh khoya and nuts and packed in our hygienic
                                                facilities with highly convenient and safe with easy to open packing.
                                            </p>
                                            <ul>
                                                <li><strong>Rich Flavor</strong></li>
                                                <li><strong>Traditional Treat</strong></li>
                                                <li><strong>Soft Texture</strong></li>
                                                <li><strong>Natural Ingredients</strong></li>
                                                <li><strong>Versatile Dessert</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsa417.html?edit_id=76"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=77"><img src="https://ananda.in/uploads/672082a1b3810.png" alt="image not found"></a> -->

                                            <a href="guruji_details0240.html?edit_id=77">
                                                <img class="first-image" src="images/672082a1b3810.png"
                                                    srcset="https://ananda.in/uploads/672082a1b3810.png 480w, https://ananda.in/uploads/672082a1b3810.png 800w, https://ananda.in/uploads/672082a1b3810.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a7d62ace3.png"
                                                    srcset="https://ananda.in/uploads/67b9a7d62ace3.png 480w, https://ananda.in/uploads/67b9a7d62ace3.png 800w, https://ananda.in/uploads/67b9a7d62ace3.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details0240.html?edit_id=77">Ananda Gulab Jamun</a></h3>
                                            <p>Is there a more delicious dessert than the rich and syrupy Gulab jamuns?
                                                We don’t think so. So we bring you mildly cardamom and rose flavoured
                                                appetizingly awesome gulab jamuns. Ananda Gulab Jamun is the classic
                                                that you can count on for a tasty and elegant dessert.</p>
                                            <a href="guruji_details0240.html?edit_id=77"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=78"><img src="https://ananda.in/uploads/67b9a91fcb30a.png" alt="image not found"></a> -->

                                            <a href="guruji_details6117.html?edit_id=78">
                                                <img class="first-image" src="images/67b9a91fcb30a.png"
                                                    srcset="https://ananda.in/uploads/67b9a91fcb30a.png 480w, https://ananda.in/uploads/67b9a91fcb30a.png 800w, https://ananda.in/uploads/67b9a91fcb30a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a808aa6f4.png"
                                                    srcset="https://ananda.in/uploads/67b9a808aa6f4.png 480w, https://ananda.in/uploads/67b9a808aa6f4.png 800w, https://ananda.in/uploads/67b9a808aa6f4.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details6117.html?edit_id=78">Ananda Besan Laddoo</a>
                                            </h3>
                                            <p>We make our besan laddu from freshly sourced ingredients like freshly
                                                grounded chickpea flour ghee and nuts. One cannot resist munching on
                                                these scrumptious laddus because we have made them like that, so make
                                                Ananda besan laddu a part of your celebrations and make your special
                                                occasions a little more special.</p>
                                            <a href="guruji_details6117.html?edit_id=78"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=79"><img src="https://ananda.in/uploads/67208433d21e2.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsb222.html?edit_id=79">
                                                <img class="first-image" src="images/67208433d21e2.png"
                                                    srcset="https://ananda.in/uploads/67208433d21e2.png 480w, https://ananda.in/uploads/67208433d21e2.png 800w, https://ananda.in/uploads/67208433d21e2.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a82b799f5.png"
                                                    srcset="https://ananda.in/uploads/67b9a82b799f5.png 480w, https://ananda.in/uploads/67b9a82b799f5.png 800w, https://ananda.in/uploads/67b9a82b799f5.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsb222.html?edit_id=79">Ananda Dodha Burfi</a></h3>
                                            <p>Ananda presents you Doda barfi. It is a very traditional sweet from the
                                                state of Punjab. Doda Barfi can be best described as an Indian version
                                                of fudge. We make it with fresh milk, sugar, and nuts. With this
                                                delicious combination of ingredients, how can one resist this
                                                scrumptious dessert?</p>
                                            <a href="guruji_detailsb222.html?edit_id=79"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=80"><img src="https://ananda.in/uploads/672084dd51e0a.png" alt="image not found"></a> -->

                                            <a href="guruji_detailse870.html?edit_id=80">
                                                <img class="first-image" src="images/672084dd51e0a.png"
                                                    srcset="https://ananda.in/uploads/672084dd51e0a.png 480w, https://ananda.in/uploads/672084dd51e0a.png 800w, https://ananda.in/uploads/672084dd51e0a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a84d61883.png"
                                                    srcset="https://ananda.in/uploads/67b9a84d61883.png 480w, https://ananda.in/uploads/67b9a84d61883.png 800w, https://ananda.in/uploads/67b9a84d61883.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailse870.html?edit_id=80">Ananda White Rasbhari</a>
                                            </h3>
                                            <p>
                                            <p>Ananda White Rasbhari is a treat that can fulfil your craving for sweets
                                                and will let you immerse in the taste of this elegant dessert. Made from
                                                100 percent natural ingredients, you can enjoy this awesome rasbhary
                                                with your family, friends and relatives without waiting for any special
                                                occasion or festival. It will make any occasion special and sweeter
                                                providing you an unforgettable taste and nutrition.</p>
                                            <ul>
                                                <li><strong>Unique Flavor</strong></li>
                                                <li><strong>Perfectly Bite-Sized</strong></li>
                                                <li><strong>Syrupy Goodness</strong></li>
                                                <li><strong>Handcrafted Quality</strong></li>
                                                <li><strong>Versatile Treat</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailse870.html?edit_id=80"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=81"><img src="https://ananda.in/uploads/6720854ed5312.png" alt="image not found"></a> -->

                                            <a href="guruji_details6a8d.html?edit_id=81">
                                                <img class="first-image" src="images/6720854ed5312.png"
                                                    srcset="https://ananda.in/uploads/6720854ed5312.png 480w, https://ananda.in/uploads/6720854ed5312.png 800w, https://ananda.in/uploads/6720854ed5312.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a88501d26.png"
                                                    srcset="https://ananda.in/uploads/67b9a88501d26.png 480w, https://ananda.in/uploads/67b9a88501d26.png 800w, https://ananda.in/uploads/67b9a88501d26.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details6a8d.html?edit_id=81">Ananda Black Rasbhari</a>
                                            </h3>
                                            <p>
                                            <p>Ananda brings you mildly cardamom and flavoured appetizingly awesome
                                                rasbhari. Ananda rasbhari is one of the classics that you can count on
                                                for a tasty and elegant dessert.We make our products from 100% natural
                                                ingredients so that you can always be sure about the quality of the
                                                products</p>
                                            <ul>
                                                <li><strong>Unique Flavor</strong></li>
                                                <li><strong>Perfectly Bite-Sized</strong></li>
                                                <li><strong>Syrupy Goodness</strong></li>
                                                <li><strong>Handcrafted Quality</strong></li>
                                                <li><strong>Versatile Treat</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details6a8d.html?edit_id=81"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=82"><img src="https://ananda.in/uploads/672085d087f8a.png" alt="image not found"></a> -->

                                            <a href="guruji_details93f8.html?edit_id=82">
                                                <img class="first-image" src="images/672085d087f8a.png"
                                                    srcset="https://ananda.in/uploads/672085d087f8a.png 480w, https://ananda.in/uploads/672085d087f8a.png 800w, https://ananda.in/uploads/672085d087f8a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a8b51490c.png"
                                                    srcset="https://ananda.in/uploads/67b9a8b51490c.png 480w, https://ananda.in/uploads/67b9a8b51490c.png 800w, https://ananda.in/uploads/67b9a8b51490c.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details93f8.html?edit_id=82">Ananda Sponge Rasgulla</a>
                                            </h3>
                                            <p></p>
                                            <a href="guruji_details93f8.html?edit_id=82"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=83"><img src="https://ananda.in/uploads/68106c6c3a191.png" alt="image not found"></a> -->

                                            <a href="guruji_details97df.html?edit_id=83">
                                                <img class="first-image" src="images/68106c6c3a191.png"
                                                    srcset="https://ananda.in/uploads/68106c6c3a191.png 480w, https://ananda.in/uploads/68106c6c3a191.png 800w, https://ananda.in/uploads/68106c6c3a191.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/68106c6c3aefc.png"
                                                    srcset="https://ananda.in/uploads/68106c6c3aefc.png 480w, https://ananda.in/uploads/68106c6c3aefc.png 800w, https://ananda.in/uploads/68106c6c3aefc.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details97df.html?edit_id=83">Ananda Paneer Jalebi</a>
                                            </h3>
                                            <p>Are you a fan of jalebi? Then you must try our delectable Bengali
                                                version, which is made of fresh paneer or chhena, made of full-fat cow
                                                milk. Paneer Jalebi is very much indigenous to the Bengali cuisine is
                                                browner than the north Indian jalebi and also tastes different.Enjoy the
                                                richness of Ananda Paneer Jalebi which melts in the mouth. Mmm… heavenly

                                            </p>
                                            <a href="guruji_details97df.html?edit_id=83"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=85"><img src="https://ananda.in/uploads/67e22ee272c6a.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsbca8.html?edit_id=85">
                                                <img class="first-image" src="images/67e22ee272c6a.png"
                                                    srcset="https://ananda.in/uploads/67e22ee272c6a.png 480w, https://ananda.in/uploads/67e22ee272c6a.png 800w, https://ananda.in/uploads/67e22ee272c6a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e22ee2739ae.png"
                                                    srcset="https://ananda.in/uploads/67e22ee2739ae.png 480w, https://ananda.in/uploads/67e22ee2739ae.png 800w, https://ananda.in/uploads/67e22ee2739ae.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsbca8.html?edit_id=85">Mustard Oil</a></h3>
                                            <p>
                                            <p><strong>Ananda Mustard Oil, rich in Omega-3 and Omega-6 fatty acids,
                                                    perfect for a healthy lifestyle! It has numerous health benefits
                                                    while enhancing your favorite dishes with this nutritious cooking
                                                    oil.</strong></p>
                                            <ul>
                                                <li><strong>Anti-Inflammatory</strong></li>
                                                <li><strong>Rich Flavor</strong></li>
                                                <li><strong>Nutrient-rich</strong></li>
                                                <li><strong>Versatile Cooking Oil</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsbca8.html?edit_id=85"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=86"><img src="https://ananda.in/uploads/67e22eb96374a.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsa798.html?edit_id=86">
                                                <img class="first-image" src="images/67e22eb96374a.png"
                                                    srcset="https://ananda.in/uploads/67e22eb96374a.png 480w, https://ananda.in/uploads/67e22eb96374a.png 800w, https://ananda.in/uploads/67e22eb96374a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e22eb9651de.png"
                                                    srcset="https://ananda.in/uploads/67e22eb9651de.png 480w, https://ananda.in/uploads/67e22eb9651de.png 800w, https://ananda.in/uploads/67e22eb9651de.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsa798.html?edit_id=86">Mustard Oil (Kachi
                                                    Ghani)</a></h3>
                                            <p>
                                            <p>Ananda Kachi Ghani Mustard Oil, traditionally extracted from the first
                                                press of mustard seeds, comes with a high pungency level and strong
                                                aroma.</p>
                                            <ul>
                                                <li><strong>Anti-Inflammatory</strong></li>
                                                <li><strong>Rich Flavor</strong></li>
                                                <li><strong>Nutrient-rich</strong></li>
                                                <li><strong>Versatile Cooking Oil</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsa798.html?edit_id=86"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=105"><img src="https://ananda.in/uploads/67e4f03030649.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsac64.html?edit_id=105">
                                                <img class="first-image" src="images/67e4f03030649.png"
                                                    srcset="https://ananda.in/uploads/67e4f03030649.png 480w, https://ananda.in/uploads/67e4f03030649.png 800w, https://ananda.in/uploads/67e4f03030649.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e4f030319b7.png"
                                                    srcset="https://ananda.in/uploads/67e4f030319b7.png 480w, https://ananda.in/uploads/67e4f030319b7.png 800w, https://ananda.in/uploads/67e4f030319b7.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsac64.html?edit_id=105">T20 Gold Tetra Pack</a>
                                            </h3>
                                            <p>
                                            <p>Ananda brings you a unique range of milk products with Tetra T20+Gold
                                                milk to make your tea and coffee experiences delightful. This
                                                pasteurized homogeneous standard milk is thicker in texture and gives a
                                                better taste of your favourite beverage. Suitable for serving 20 cups
                                                with a litre packet, it comes in a sealed pouch that keeps it fresh for
                                                long.</p>
                                            <ul>
                                                <li><strong>Long Shelf Life</strong></li>
                                                <li><strong>Nutrient-Rich</strong></li>
                                                <li><strong>Convenient Packaging</strong></li>
                                                <li><strong>Versatile Use</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsac64.html?edit_id=105"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=106"><img src="https://ananda.in/uploads/67e4f01ca7e4b.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsddc4.html?edit_id=106">
                                                <img class="first-image" src="images/67e4f01ca7e4b.png"
                                                    srcset="https://ananda.in/uploads/67e4f01ca7e4b.png 480w, https://ananda.in/uploads/67e4f01ca7e4b.png 800w, https://ananda.in/uploads/67e4f01ca7e4b.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e4f01ca977f.png"
                                                    srcset="https://ananda.in/uploads/67e4f01ca977f.png 480w, https://ananda.in/uploads/67e4f01ca977f.png 800w, https://ananda.in/uploads/67e4f01ca977f.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsddc4.html?edit_id=106">Cow Milk Tetra Pack</a>
                                            </h3>
                                            <p>
                                            <p>Ananda Tetra Cow Milk is a rich source of protein and calcium.</p>
                                            <ul>
                                                <li><strong>Long Shelf Life</strong></li>
                                                <li><strong>Nutrient-Rich</strong></li>
                                                <li><strong>Convenient Packaging</strong></li>
                                                <li><strong>Versatile Use</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsddc4.html?edit_id=106"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=107"><img src="https://ananda.in/uploads/67f0f2175f53d.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsd4e7.html?edit_id=107">
                                                <img class="first-image" src="images/67f0f2175f53d.png"
                                                    srcset="https://ananda.in/uploads/67f0f2175f53d.png 480w, https://ananda.in/uploads/67f0f2175f53d.png 800w, https://ananda.in/uploads/67f0f2175f53d.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f217600a4.png"
                                                    srcset="https://ananda.in/uploads/67f0f217600a4.png 480w, https://ananda.in/uploads/67f0f217600a4.png 800w, https://ananda.in/uploads/67f0f217600a4.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsd4e7.html?edit_id=107">Noni Ghee</a></h3>
                                            <p>
                                            <p>What is Noni Ghee? Noni Ghee is Known for Special Aroma, Texture &amp;
                                                Taste obtained Through Age-Old process.</p>
                                            <ul>
                                                <li>Rich in Good Fats</li>
                                                <li>Boosts Immunity and Bone Strength</li>
                                                <li>High in Omega-3 Fatty Acids</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsd4e7.html?edit_id=107"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=108"><img src="https://ananda.in/uploads/67f0f1fce6bb2.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsb947.html?edit_id=108">
                                                <img class="first-image" src="images/67f0f1fce6bb2.png"
                                                    srcset="https://ananda.in/uploads/67f0f1fce6bb2.png 480w, https://ananda.in/uploads/67f0f1fce6bb2.png 800w, https://ananda.in/uploads/67f0f1fce6bb2.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f1fce74fa.png"
                                                    srcset="https://ananda.in/uploads/67f0f1fce74fa.png 480w, https://ananda.in/uploads/67f0f1fce74fa.png 800w, https://ananda.in/uploads/67f0f1fce74fa.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsb947.html?edit_id=108">Cow Ghee</a></h3>
                                            <p>
                                            <p>Cow Ghee has a very long-drawn-out and rich history. It has been used in
                                                Indian cuisine for thousands of years. Ananda Cow Ghee is made from
                                                fresh milk using the traditional methods, it is best for cooking
                                                traditional food, frying, and to make sweets or to add the nutty flavour
                                                to your meals. Ananda ghee contains healthy fat soluble vitamins which
                                                aid in the absorption of nutrients in foods and are essential for good
                                                health.</p>
                                            <ul>
                                                <li><strong>100% Pure &amp; Natural</strong></li>
                                                <li><strong>Granular Texture</strong></li>
                                                <li><strong>Strong Aroma &amp; Flavour</strong></li>
                                                <li><strong>GC passed</strong></li>
                                                <li><strong>Traditional Bilona method</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsb947.html?edit_id=108"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=109"><img src="https://ananda.in/uploads/67f0f1e89a94b.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsfcf1.html?edit_id=109">
                                                <img class="first-image" src="images/67f0f1e89a94b.png"
                                                    srcset="https://ananda.in/uploads/67f0f1e89a94b.png 480w, https://ananda.in/uploads/67f0f1e89a94b.png 800w, https://ananda.in/uploads/67f0f1e89a94b.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f1e89b647.png"
                                                    srcset="https://ananda.in/uploads/67f0f1e89b647.png 480w, https://ananda.in/uploads/67f0f1e89b647.png 800w, https://ananda.in/uploads/67f0f1e89b647.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsfcf1.html?edit_id=109">Desi ghee</a></h3>
                                            <p>
                                            <p>Ananda Ghee is an ethnic product made by our dairies with decades of
                                                experience. Our Ghee is a rich source of vitamins A and D, antioxidants,
                                                Omega 3 and CLA, essential for vision, body growth, bone metabolism and
                                                immune system.</p>
                                            <ul>
                                                <li><strong>100% Pure &amp; Natural</strong></li>
                                                <li><strong>Granular Texture</strong></li>
                                                <li><strong>Strong Aroma &amp; Flavour</strong></li>
                                                <li><strong>GC passed</strong></li>
                                                <li><strong>Traditional Bilona method</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsfcf1.html?edit_id=109"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=122"><img src="https://ananda.in/uploads/68105bee55233.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsdb15.html?edit_id=122">
                                                <img class="first-image" src="images/68105bee55233.png"
                                                    srcset="https://ananda.in/uploads/68105bee55233.png 480w, https://ananda.in/uploads/68105bee55233.png 800w, https://ananda.in/uploads/68105bee55233.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/68105bee55b5a.png"
                                                    srcset="https://ananda.in/uploads/68105bee55b5a.png 480w, https://ananda.in/uploads/68105bee55b5a.png 800w, https://ananda.in/uploads/68105bee55b5a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsdb15.html?edit_id=122">Red Chilli Paneer
                                                    Spread</a></h3>
                                            <p>Ananda Paneer Spread is a versatile, creamy spread made from fresh
                                                paneer, with a smooth and rich texture. It combines the natural goodness
                                                of paneer with various flavors and spices to create a delightful spread
                                                that can be used in sandwiches, wraps, or as a dip.
                                            </p>
                                            <a href="guruji_detailsdb15.html?edit_id=122"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=128"><img src="https://ananda.in/uploads/67f0f1d49f130.png" alt="image not found"></a> -->

                                            <a href="guruji_details3727.html?edit_id=128">
                                                <img class="first-image" src="images/67f0f1d49f130.png"
                                                    srcset="https://ananda.in/uploads/67f0f1d49f130.png 480w, https://ananda.in/uploads/67f0f1d49f130.png 800w, https://ananda.in/uploads/67f0f1d49f130.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f1d4a06a7.png"
                                                    srcset="https://ananda.in/uploads/67f0f1d4a06a7.png 480w, https://ananda.in/uploads/67f0f1d4a06a7.png 800w, https://ananda.in/uploads/67f0f1d4a06a7.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details3727.html?edit_id=128">Pure Ghee</a></h3>
                                            <p>Ananda Pure Ghee is made from high-quality milk, using traditional
                                                methods to ensure rich aroma, authentic taste, and maximum nutrition. It
                                                is a powerhouse of healthy fats, vitamins, and antioxidants, making it a
                                                superfood in Indian households.</p>
                                            <a href="guruji_details3727.html?edit_id=128"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=131"><img src="https://ananda.in/uploads/67f0f4d70454e.png" alt="image not found"></a> -->

                                            <a href="guruji_details5ae6.html?edit_id=131">
                                                <img class="first-image" src="images/67f0f4d70454e.png"
                                                    srcset="https://ananda.in/uploads/67f0f4d70454e.png 480w, https://ananda.in/uploads/67f0f4d70454e.png 800w, https://ananda.in/uploads/67f0f4d70454e.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f4d7058ce.png"
                                                    srcset="https://ananda.in/uploads/67f0f4d7058ce.png 480w, https://ananda.in/uploads/67f0f4d7058ce.png 800w, https://ananda.in/uploads/67f0f4d7058ce.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details5ae6.html?edit_id=131">Ananda Suji Rusk</a></h3>
                                            <p>
                                            <p><strong>Suji Rusk, the ideal crunchy snack for your tea time! Baked to
                                                    perfection, our rusks deliver a delightful crunch and wholesome
                                                    flavor in every bite.</strong></p>
                                            <ul>
                                                <li><strong>Crunchy Delight</strong></li>
                                                <li><strong>Wholesome Ingredients</strong></li>
                                                <li><strong>Versatile Snack</strong></li>
                                                <li><strong>Convenient Treat</strong></li>
                                                <li><strong>Low in Calories</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details5ae6.html?edit_id=131"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=132"><img src="https://ananda.in/uploads/67e13e5f5ee22.png" alt="image not found"></a> -->

                                            <a href="guruji_details73b3.html?edit_id=132">
                                                <img class="first-image" src="images/67e13e5f5ee22.png"
                                                    srcset="https://ananda.in/uploads/67e13e5f5ee22.png 480w, https://ananda.in/uploads/67e13e5f5ee22.png 800w, https://ananda.in/uploads/67e13e5f5ee22.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e13e5f6036e.png"
                                                    srcset="https://ananda.in/uploads/67e13e5f6036e.png 480w, https://ananda.in/uploads/67e13e5f6036e.png 800w, https://ananda.in/uploads/67e13e5f6036e.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details73b3.html?edit_id=132">Pure Power Mango</a></h3>
                                            <p>
                                            <p>Ananda <strong>Pure Power</strong> is a high-protein, energy-packed dairy
                                                drink designed for those who live life full throttle. Made with
                                                <strong>pure cow’s milk</strong>, enriched with essential nutrients, and
                                                crafted for active bodies and sharp minds — it’s the perfect boost for
                                                your daily hustle.</p>
                                            <ul>
                                                <li><strong>Made from 100% Fresh Milk&nbsp;</strong></li>
                                                <li><strong>No Artificial Additives</strong></li>
                                                <li><strong>Refreshing Dairy-Based Energy Drink</strong></li>
                                                <li><strong>Affordable Daily Power</strong></li>
                                                <li><strong>Ready-to-Drink</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details73b3.html?edit_id=132"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=134"><img src="https://ananda.in/uploads/67e22f7978f46.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsca87.html?edit_id=134">
                                                <img class="first-image" src="images/67e22f7978f46.png"
                                                    srcset="https://ananda.in/uploads/67e22f7978f46.png 480w, https://ananda.in/uploads/67e22f7978f46.png 800w, https://ananda.in/uploads/67e22f7978f46.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e22f797a42b.png"
                                                    srcset="https://ananda.in/uploads/67e22f797a42b.png 480w, https://ananda.in/uploads/67e22f797a42b.png 800w, https://ananda.in/uploads/67e22f797a42b.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsca87.html?edit_id=134">Pure Power Chocolate</a>
                                            </h3>
                                            <p>
                                            <p>Ananda <strong>Pure Power</strong> is a high-protein, energy-packed dairy
                                                drink designed for those who live life full throttle. Made with
                                                <strong>pure cow’s milk</strong>, enriched with essential nutrients, and
                                                crafted for active bodies and sharp minds — it’s the perfect boost for
                                                your daily hustle.</p>
                                            <ul>
                                                <li><strong>Made from 100% Fresh Milk&nbsp;</strong></li>
                                                <li><strong>No Artificial Additives</strong></li>
                                                <li><strong>Refreshing Dairy-Based Energy Drink</strong></li>
                                                <li><strong>Affordable Daily Power</strong></li>
                                                <li><strong>Ready-to-Drink</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsca87.html?edit_id=134"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=135"><img src="https://ananda.in/uploads/67e22f9e3317c.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsf329.html?edit_id=135">
                                                <img class="first-image" src="images/67e22f9e3317c.png"
                                                    srcset="https://ananda.in/uploads/67e22f9e3317c.png 480w, https://ananda.in/uploads/67e22f9e3317c.png 800w, https://ananda.in/uploads/67e22f9e3317c.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e22f9e347d2.png"
                                                    srcset="https://ananda.in/uploads/67e22f9e347d2.png 480w, https://ananda.in/uploads/67e22f9e347d2.png 800w, https://ananda.in/uploads/67e22f9e347d2.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsf329.html?edit_id=135">Pure Power Orange</a></h3>
                                            <p>
                                            <p>Ananda <strong>Pure Power</strong> is a high-protein, energy-packed dairy
                                                drink designed for those who live life full throttle. Made with
                                                <strong>pure cow’s milk</strong>, enriched with essential nutrients, and
                                                crafted for active bodies and sharp minds — it’s the perfect boost for
                                                your daily hustle.</p>
                                            <ul>
                                                <li><strong>Made from 100% Fresh Milk&nbsp;</strong></li>
                                                <li><strong>No Artificial Additives</strong></li>
                                                <li><strong>Refreshing Dairy-Based Energy Drink</strong>&nbsp;</li>
                                                <li><strong>Affordable Daily Power</strong></li>
                                                <li><strong>Ready-to-Drink</strong>&nbsp;</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsf329.html?edit_id=135"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=136"><img src="https://ananda.in/uploads/67e22fc9b4c20.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsfd1d.html?edit_id=136">
                                                <img class="first-image" src="images/67e22fc9b4c20.png"
                                                    srcset="https://ananda.in/uploads/67e22fc9b4c20.png 480w, https://ananda.in/uploads/67e22fc9b4c20.png 800w, https://ananda.in/uploads/67e22fc9b4c20.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e22fc9b610d.png"
                                                    srcset="https://ananda.in/uploads/67e22fc9b610d.png 480w, https://ananda.in/uploads/67e22fc9b610d.png 800w, https://ananda.in/uploads/67e22fc9b610d.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsfd1d.html?edit_id=136">Chocolate Milkshake</a>
                                            </h3>
                                            <p>
                                            <p>Rich, creamy, and irresistibly delicious — Ananda Milkshakes are made
                                                from pure milk and blended with real flavors to give you a refreshing
                                                treat in every sip. Whether it’s chocolate, strawberry, mango, or
                                                vanilla, each bottle is packed with energy, taste, and a whole lot of
                                                happiness.</p>
                                            <ul>
                                                <li><strong>Rich &amp; Creamy Texture</strong></li>
                                                <li><strong>Authentic Flavor</strong></li>
                                                <li><strong>Ready-to-Drink</strong></li>
                                                <li><strong>Nutritious &amp; Energizing</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsfd1d.html?edit_id=136"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=137"><img src="https://ananda.in/uploads/67e22ff250945.png" alt="image not found"></a> -->

                                            <a href="guruji_details7f68.html?edit_id=137">
                                                <img class="first-image" src="images/67e22ff250945.png"
                                                    srcset="https://ananda.in/uploads/67e22ff250945.png 480w, https://ananda.in/uploads/67e22ff250945.png 800w, https://ananda.in/uploads/67e22ff250945.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e22ff251f7a.png"
                                                    srcset="https://ananda.in/uploads/67e22ff251f7a.png 480w, https://ananda.in/uploads/67e22ff251f7a.png 800w, https://ananda.in/uploads/67e22ff251f7a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details7f68.html?edit_id=137">Caffe Latte Milkshake</a>
                                            </h3>
                                            <p>
                                            <p>Rich, creamy, and irresistibly delicious — Ananda Milkshakes are made
                                                from pure milk and blended with real flavors to give you a refreshing
                                                treat in every sip. Whether it’s chocolate, strawberry, mango, or
                                                vanilla, each bottle is packed with energy, taste, and a whole lot of
                                                happiness.</p>
                                            <ul>
                                                <li><strong>Rich &amp; Creamy Texture</strong></li>
                                                <li><strong>Authentic Flavor</strong></li>
                                                <li><strong>Ready-to-Drink</strong></li>
                                                <li><strong>Nutritious &amp; Energizing</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details7f68.html?edit_id=137"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=138"><img src="https://ananda.in/uploads/67e23045b1125.png" alt="image not found"></a> -->

                                            <a href="guruji_details9cad.html?edit_id=138">
                                                <img class="first-image" src="images/67e23045b1125.png"
                                                    srcset="https://ananda.in/uploads/67e23045b1125.png 480w, https://ananda.in/uploads/67e23045b1125.png 800w, https://ananda.in/uploads/67e23045b1125.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e23045b24cb.png"
                                                    srcset="https://ananda.in/uploads/67e23045b24cb.png 480w, https://ananda.in/uploads/67e23045b24cb.png 800w, https://ananda.in/uploads/67e23045b24cb.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details9cad.html?edit_id=138">Vanilla Milkshake</a></h3>
                                            <p>
                                            <p>Rich, creamy, and irresistibly delicious — Ananda Milkshakes are made
                                                from pure milk and blended with real flavors to give you a refreshing
                                                treat in every sip. Whether it’s chocolate, strawberry, mango, or
                                                vanilla, each bottle is packed with energy, taste, and a whole lot of
                                                happiness.</p>
                                            <ul>
                                                <li><strong>Rich &amp; Creamy Texture</strong></li>
                                                <li><strong>Authentic Flavor</strong></li>
                                                <li><strong>Ready-to-Drink</strong></li>
                                                <li><strong>Nutritious &amp; Energizing</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details9cad.html?edit_id=138"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=139"><img src="https://ananda.in/uploads/67e230db5a670.png" alt="image not found"></a> -->

                                            <a href="guruji_details4ac7.html?edit_id=139">
                                                <img class="first-image" src="images/67e230db5a670.png"
                                                    srcset="https://ananda.in/uploads/67e230db5a670.png 480w, https://ananda.in/uploads/67e230db5a670.png 800w, https://ananda.in/uploads/67e230db5a670.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e230db5bd17.png"
                                                    srcset="https://ananda.in/uploads/67e230db5bd17.png 480w, https://ananda.in/uploads/67e230db5bd17.png 800w, https://ananda.in/uploads/67e230db5bd17.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details4ac7.html?edit_id=139">Strawberry Milkshake</a>
                                            </h3>
                                            <p>
                                            <p>Rich, creamy, and irresistibly delicious — Ananda Milkshakes are made
                                                from pure milk and blended with real flavors to give you a refreshing
                                                treat in every sip. Whether it’s chocolate, strawberry, mango, or
                                                vanilla, each bottle is packed with energy, taste, and a whole lot of
                                                happiness.</p>
                                            <ul>
                                                <li><strong>Rich &amp; Creamy Texture</strong>&nbsp;</li>
                                                <li><strong>Authentic Flavor</strong>&nbsp;</li>
                                                <li><strong>Ready-to-Drink</strong>&nbsp;</li>
                                                <li><strong>Nutritious &amp; Energizing</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details4ac7.html?edit_id=139"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=140"><img src="https://ananda.in/uploads/67e380cc9fbed.png" alt="image not found"></a> -->

                                            <a href="guruji_details8b10.html?edit_id=140">
                                                <img class="first-image" src="images/67e380cc9fbed.png"
                                                    srcset="https://ananda.in/uploads/67e380cc9fbed.png 480w, https://ananda.in/uploads/67e380cc9fbed.png 800w, https://ananda.in/uploads/67e380cc9fbed.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e380cca105f.png"
                                                    srcset="https://ananda.in/uploads/67e380cca105f.png 480w, https://ananda.in/uploads/67e380cca105f.png 800w, https://ananda.in/uploads/67e380cca105f.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details8b10.html?edit_id=140">Kesar Badam Milk</a></h3>
                                            <p></p>
                                            <a href="guruji_details8b10.html?edit_id=140"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=141"><img src="https://ananda.in/uploads/67e4f1e9c5a0f.png" alt="image not found"></a> -->

                                            <a href="guruji_details6912.html?edit_id=141">
                                                <img class="first-image" src="images/67e4f1e9c5a0f.png"
                                                    srcset="https://ananda.in/uploads/67e4f1e9c5a0f.png 480w, https://ananda.in/uploads/67e4f1e9c5a0f.png 800w, https://ananda.in/uploads/67e4f1e9c5a0f.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e4f1e9c7779.png"
                                                    srcset="https://ananda.in/uploads/67e4f1e9c7779.png 480w, https://ananda.in/uploads/67e4f1e9c7779.png 800w, https://ananda.in/uploads/67e4f1e9c7779.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details6912.html?edit_id=141">Ananda Cream</a></h3>
                                            <p>
                                            <ul>
                                                <li><strong>100% Pure &amp; Natural</strong></li>
                                                <li><strong>Rich &amp; Creamy Texture</strong></li>
                                                <li><strong>Versatile Usage</strong>&nbsp;</li>
                                                <li><strong>High Nutritional Value</strong>&nbsp;</li>
                                                <li><strong>Low Fat-cream&nbsp;</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details6912.html?edit_id=141"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=142"><img src="https://ananda.in/uploads/68105d9d52337.png" alt="image not found"></a> -->

                                            <a href="guruji_details7319.html?edit_id=142">
                                                <img class="first-image" src="images/68105d9d52337.png"
                                                    srcset="https://ananda.in/uploads/68105d9d52337.png 480w, https://ananda.in/uploads/68105d9d52337.png 800w, https://ananda.in/uploads/68105d9d52337.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/68105d9d531f2.png"
                                                    srcset="https://ananda.in/uploads/68105d9d531f2.png 480w, https://ananda.in/uploads/68105d9d531f2.png 800w, https://ananda.in/uploads/68105d9d531f2.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details7319.html?edit_id=142">Jalapeno Paneer Spread</a>
                                            </h3>
                                            <p>
                                            <p>Ananda Paneer Spread is a versatile, creamy spread made from fresh
                                                paneer. Its smooth and rich texture combines the natural goodness of
                                                paneer with various flavors and spices to create a delightful spread
                                                that can be used in sandwiches, wraps, or as a dip.</p>
                                            <ul>
                                                <li><strong>Real Dairy Goodness</strong></li>
                                                <li><strong>Packed with protein Power</strong></li>
                                                <li><strong>Authentic Flavors</strong></li>
                                                <li><strong>Trusted Quality</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details7319.html?edit_id=142"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=143"><img src="https://ananda.in/uploads/68105e1ea0cb5.png" alt="image not found"></a> -->

                                            <a href="guruji_detailsae4d.html?edit_id=143">
                                                <img class="first-image" src="images/68105e1ea0cb5.png"
                                                    srcset="https://ananda.in/uploads/68105e1ea0cb5.png 480w, https://ananda.in/uploads/68105e1ea0cb5.png 800w, https://ananda.in/uploads/68105e1ea0cb5.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/68105e1ea1845.png"
                                                    srcset="https://ananda.in/uploads/68105e1ea1845.png 480w, https://ananda.in/uploads/68105e1ea1845.png 800w, https://ananda.in/uploads/68105e1ea1845.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailsae4d.html?edit_id=143">Punchy Pepper Paneer
                                                    Spread</a></h3>
                                            <p>
                                            <p>Ananda Paneer Spread is a versatile, creamy spread made from fresh
                                                paneer. Its smooth and rich texture combines the natural goodness of
                                                paneer with various flavors and spices to create a delightful spread
                                                that can be used in sandwiches, wraps, or as a dip.</p>
                                            <ul>
                                                <li><strong>Real Dairy Goodness</strong></li>
                                                <li><strong>Packed with protein Power</strong></li>
                                                <li><strong>Authentic Flavors</strong></li>
                                                <li><strong>Trusted Quality</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailsae4d.html?edit_id=143"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=144"><img src="https://ananda.in/uploads/68105e4756d37.png" alt="image not found"></a> -->

                                            <a href="guruji_detailse7d7.html?edit_id=144">
                                                <img class="first-image" src="images/68105e4756d37.png"
                                                    srcset="https://ananda.in/uploads/68105e4756d37.png 480w, https://ananda.in/uploads/68105e4756d37.png 800w, https://ananda.in/uploads/68105e4756d37.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/68105e47578cd.png"
                                                    srcset="https://ananda.in/uploads/68105e47578cd.png 480w, https://ananda.in/uploads/68105e47578cd.png 800w, https://ananda.in/uploads/68105e47578cd.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_detailse7d7.html?edit_id=144">Classic Paneer Spread</a>
                                            </h3>
                                            <p>
                                            <p>Ananda Paneer Spread is a versatile, creamy spread made from fresh
                                                paneer, with a smooth and rich texture. It combines the natural goodness
                                                of paneer with various flavors and spices to create a delightful spread
                                                that can be used in sandwiches, wraps, or as a dip.</p>
                                            <ul>
                                                <li><strong>Real Dairy Goodness</strong></li>
                                                <li><strong>Packed with protein Power</strong></li>
                                                <li><strong>Authentic Flavors</strong></li>
                                                <li><strong>Trusted Quality</strong> &nbsp;</li>
                                            </ul>
                                            </p>
                                            <a href="guruji_detailse7d7.html?edit_id=144"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Loop through subcategories -->
                        <div class="tab-pane fade" id="v-pills-70" role="tabpanel" aria-labelledby="#v-pills-70-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsd4e7.html?edit_id=107">
                                                <img class="first-image" src="images/67f0f2175f53d.png" srcset="https://ananda.in/uploads/67f0f2175f53d.png 480w,
                            https://ananda.in/uploads/67f0f2175f53d.png 800w,
                            https://ananda.in/uploads/67f0f2175f53d.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f217600a4.png"
                                                    srcset="https://ananda.in/uploads/67f0f217600a4.png 480w, https://ananda.in/uploads/67f0f217600a4.png 800w, https://ananda.in/uploads/67f0f217600a4.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsd4e7.html?edit_id=107">Noni Ghee</a></h3>
                                            <a href="guruji_detailsd4e7.html?edit_id=107"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsb947.html?edit_id=108">
                                                <img class="first-image" src="images/67f0f1fce6bb2.png" srcset="https://ananda.in/uploads/67f0f1fce6bb2.png 480w,
                            https://ananda.in/uploads/67f0f1fce6bb2.png 800w,
                            https://ananda.in/uploads/67f0f1fce6bb2.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f1fce74fa.png"
                                                    srcset="https://ananda.in/uploads/67f0f1fce74fa.png 480w, https://ananda.in/uploads/67f0f1fce74fa.png 800w, https://ananda.in/uploads/67f0f1fce74fa.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsb947.html?edit_id=108">Cow Ghee</a></h3>
                                            <a href="guruji_detailsb947.html?edit_id=108"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsfcf1.html?edit_id=109">
                                                <img class="first-image" src="images/67f0f1e89a94b.png" srcset="https://ananda.in/uploads/67f0f1e89a94b.png 480w,
                            https://ananda.in/uploads/67f0f1e89a94b.png 800w,
                            https://ananda.in/uploads/67f0f1e89a94b.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f1e89b647.png"
                                                    srcset="https://ananda.in/uploads/67f0f1e89b647.png 480w, https://ananda.in/uploads/67f0f1e89b647.png 800w, https://ananda.in/uploads/67f0f1e89b647.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsfcf1.html?edit_id=109">Desi ghee</a></h3>
                                            <a href="guruji_detailsfcf1.html?edit_id=109"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details3727.html?edit_id=128">
                                                <img class="first-image" src="images/67f0f1d49f130.png" srcset="https://ananda.in/uploads/67f0f1d49f130.png 480w,
                            https://ananda.in/uploads/67f0f1d49f130.png 800w,
                            https://ananda.in/uploads/67f0f1d49f130.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f1d4a06a7.png"
                                                    srcset="https://ananda.in/uploads/67f0f1d4a06a7.png 480w, https://ananda.in/uploads/67f0f1d4a06a7.png 800w, https://ananda.in/uploads/67f0f1d4a06a7.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details3727.html?edit_id=128">Pure Ghee</a></h3>
                                            <a href="guruji_details3727.html?edit_id=128"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-71" role="tabpanel" aria-labelledby="#v-pills-71-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-12">
                                    <img src="../../developmentalphawizz.com/ananda/uploads/no-product.html"
                                        class="no-product">

                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-76" role="tabpanel" aria-labelledby="#v-pills-76-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details5681.html?edit_id=47">
                                                <img class="first-image" src="images/67b9929866038.png" srcset="https://ananda.in/uploads/67b9929866038.png 480w,
                            https://ananda.in/uploads/67b9929866038.png 800w,
                            https://ananda.in/uploads/67b9929866038.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b99298669a8.png"
                                                    srcset="https://ananda.in/uploads/67b99298669a8.png 480w, https://ananda.in/uploads/67b99298669a8.png 800w, https://ananda.in/uploads/67b99298669a8.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details5681.html?edit_id=47">Stawberry Flavoured
                                                    Milk</a></h3>
                                            <a href="guruji_details5681.html?edit_id=47"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details3202.html?edit_id=48">
                                                <img class="first-image" src="images/67b9926becc89.png" srcset="https://ananda.in/uploads/67b9926becc89.png 480w,
                            https://ananda.in/uploads/67b9926becc89.png 800w,
                            https://ananda.in/uploads/67b9926becc89.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9926bed584.png"
                                                    srcset="https://ananda.in/uploads/67b9926bed584.png 480w, https://ananda.in/uploads/67b9926bed584.png 800w, https://ananda.in/uploads/67b9926bed584.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details3202.html?edit_id=48">Vanilla Flavoured Milk</a>
                                            </h3>
                                            <a href="guruji_details3202.html?edit_id=48"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details88fe.html?edit_id=49">
                                                <img class="first-image" src="images/67b9920742a1c.png" srcset="https://ananda.in/uploads/67b9920742a1c.png 480w,
                            https://ananda.in/uploads/67b9920742a1c.png 800w,
                            https://ananda.in/uploads/67b9920742a1c.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b992074345c.png"
                                                    srcset="https://ananda.in/uploads/67b992074345c.png 480w, https://ananda.in/uploads/67b992074345c.png 800w, https://ananda.in/uploads/67b992074345c.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details88fe.html?edit_id=49">Butterscotch Flavoured
                                                    Milk</a></h3>
                                            <a href="guruji_details88fe.html?edit_id=49"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details6281.html?edit_id=51">
                                                <img class="first-image" src="images/67b991d786664.png" srcset="https://ananda.in/uploads/67b991d786664.png 480w,
                            https://ananda.in/uploads/67b991d786664.png 800w,
                            https://ananda.in/uploads/67b991d786664.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b991d786fa0.png"
                                                    srcset="https://ananda.in/uploads/67b991d786fa0.png 480w, https://ananda.in/uploads/67b991d786fa0.png 800w, https://ananda.in/uploads/67b991d786fa0.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details6281.html?edit_id=51">Chocolate Flavoured
                                                    Milk</a></h3>
                                            <a href="guruji_details6281.html?edit_id=51"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details4cc5.html?edit_id=52">
                                                <img class="first-image" src="images/67b991865ff35.png" srcset="https://ananda.in/uploads/67b991865ff35.png 480w,
                            https://ananda.in/uploads/67b991865ff35.png 800w,
                            https://ananda.in/uploads/67b991865ff35.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9918660ba8.png"
                                                    srcset="https://ananda.in/uploads/67b9918660ba8.png 480w, https://ananda.in/uploads/67b9918660ba8.png 800w, https://ananda.in/uploads/67b9918660ba8.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details4cc5.html?edit_id=52">Coffee Flavoured Milk</a>
                                            </h3>
                                            <a href="guruji_details4cc5.html?edit_id=52"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details406a.html?edit_id=55">
                                                <img class="first-image" src="images/671f75f7b7a9d.png" srcset="https://ananda.in/uploads/671f75f7b7a9d.png 480w,
                            https://ananda.in/uploads/671f75f7b7a9d.png 800w,
                            https://ananda.in/uploads/671f75f7b7a9d.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9938722bfd.png"
                                                    srcset="https://ananda.in/uploads/67b9938722bfd.png 480w, https://ananda.in/uploads/67b9938722bfd.png 800w, https://ananda.in/uploads/67b9938722bfd.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details406a.html?edit_id=55">Rose Badam Milk</a></h3>
                                            <a href="guruji_details406a.html?edit_id=55"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details3965.html?edit_id=58">
                                                <img class="first-image" src="images/67b9932c08008.png" srcset="https://ananda.in/uploads/67b9932c08008.png 480w,
                            https://ananda.in/uploads/67b9932c08008.png 800w,
                            https://ananda.in/uploads/67b9932c08008.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9932c08969.png"
                                                    srcset="https://ananda.in/uploads/67b9932c08969.png 480w, https://ananda.in/uploads/67b9932c08969.png 800w, https://ananda.in/uploads/67b9932c08969.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details3965.html?edit_id=58">Kesar Badam Milk</a></h3>
                                            <a href="guruji_details3965.html?edit_id=58"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details060e.html?edit_id=59">
                                                <img class="first-image" src="images/671f7f88dd901.png" srcset="https://ananda.in/uploads/671f7f88dd901.png 480w,
                            https://ananda.in/uploads/671f7f88dd901.png 800w,
                            https://ananda.in/uploads/671f7f88dd901.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b992dc75e5e.png"
                                                    srcset="https://ananda.in/uploads/67b992dc75e5e.png 480w, https://ananda.in/uploads/67b992dc75e5e.png 800w, https://ananda.in/uploads/67b992dc75e5e.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details060e.html?edit_id=59">Elaichi Badam Milk</a></h3>
                                            <a href="guruji_details060e.html?edit_id=59"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-80" role="tabpanel" aria-labelledby="#v-pills-80-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-12">
                                    <img src="../../developmentalphawizz.com/ananda/uploads/no-product.html"
                                        class="no-product">

                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-81" role="tabpanel" aria-labelledby="#v-pills-81-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-12">
                                    <img src="../../developmentalphawizz.com/ananda/uploads/no-product.html"
                                        class="no-product">

                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-84" role="tabpanel" aria-labelledby="#v-pills-84-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-12">
                                    <img src="../../developmentalphawizz.com/ananda/uploads/no-product.html"
                                        class="no-product">

                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-86" role="tabpanel" aria-labelledby="#v-pills-86-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-12">
                                    <img src="../../developmentalphawizz.com/ananda/uploads/no-product.html"
                                        class="no-product">

                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-87" role="tabpanel" aria-labelledby="#v-pills-87-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-12">
                                    <img src="../../developmentalphawizz.com/ananda/uploads/no-product.html"
                                        class="no-product">

                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-90" role="tabpanel" aria-labelledby="#v-pills-90-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details6912.html?edit_id=141">
                                                <img class="first-image" src="images/67e4f1e9c5a0f.png" srcset="https://ananda.in/uploads/67e4f1e9c5a0f.png 480w,
                            https://ananda.in/uploads/67e4f1e9c5a0f.png 800w,
                            https://ananda.in/uploads/67e4f1e9c5a0f.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e4f1e9c7779.png"
                                                    srcset="https://ananda.in/uploads/67e4f1e9c7779.png 480w, https://ananda.in/uploads/67e4f1e9c7779.png 800w, https://ananda.in/uploads/67e4f1e9c7779.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details6912.html?edit_id=141">Ananda Cream</a></h3>
                                            <a href="guruji_details6912.html?edit_id=141"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-91" role="tabpanel" aria-labelledby="#v-pills-91-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailse0f7.html?edit_id=73">
                                                <img class="first-image" src="images/67207e69a2dcc.png" srcset="https://ananda.in/uploads/67207e69a2dcc.png 480w,
                            https://ananda.in/uploads/67207e69a2dcc.png 800w,
                            https://ananda.in/uploads/67207e69a2dcc.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a6d008ca9.png"
                                                    srcset="https://ananda.in/uploads/67b9a6d008ca9.png 480w, https://ananda.in/uploads/67b9a6d008ca9.png 800w, https://ananda.in/uploads/67b9a6d008ca9.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailse0f7.html?edit_id=73">Motichoor Laddoo</a></h3>
                                            <a href="guruji_detailse0f7.html?edit_id=73"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsaa72.html?edit_id=74">
                                                <img class="first-image" src="images/67207f4ad934d.png" srcset="https://ananda.in/uploads/67207f4ad934d.png 480w,
                            https://ananda.in/uploads/67207f4ad934d.png 800w,
                            https://ananda.in/uploads/67207f4ad934d.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a7776134b.png"
                                                    srcset="https://ananda.in/uploads/67b9a7776134b.png 480w, https://ananda.in/uploads/67b9a7776134b.png 800w, https://ananda.in/uploads/67b9a7776134b.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsaa72.html?edit_id=74">Ananda Milk Cake</a></h3>
                                            <a href="guruji_detailsaa72.html?edit_id=74"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailse059.html?edit_id=75">
                                                <img class="first-image" src="images/6720810a274ba.png" srcset="https://ananda.in/uploads/6720810a274ba.png 480w,
                            https://ananda.in/uploads/6720810a274ba.png 800w,
                            https://ananda.in/uploads/6720810a274ba.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a790e4279.png"
                                                    srcset="https://ananda.in/uploads/67b9a790e4279.png 480w, https://ananda.in/uploads/67b9a790e4279.png 800w, https://ananda.in/uploads/67b9a790e4279.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailse059.html?edit_id=75">Ananda Kaju Katli</a></h3>
                                            <a href="guruji_detailse059.html?edit_id=75"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsa417.html?edit_id=76">
                                                <img class="first-image" src="images/6720819b0352d.png" srcset="https://ananda.in/uploads/6720819b0352d.png 480w,
                            https://ananda.in/uploads/6720819b0352d.png 800w,
                            https://ananda.in/uploads/6720819b0352d.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a7ad1568a.png"
                                                    srcset="https://ananda.in/uploads/67b9a7ad1568a.png 480w, https://ananda.in/uploads/67b9a7ad1568a.png 800w, https://ananda.in/uploads/67b9a7ad1568a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsa417.html?edit_id=76">Ananda Braj Peda</a></h3>
                                            <a href="guruji_detailsa417.html?edit_id=76"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details0240.html?edit_id=77">
                                                <img class="first-image" src="images/672082a1b3810.png" srcset="https://ananda.in/uploads/672082a1b3810.png 480w,
                            https://ananda.in/uploads/672082a1b3810.png 800w,
                            https://ananda.in/uploads/672082a1b3810.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a7d62ace3.png"
                                                    srcset="https://ananda.in/uploads/67b9a7d62ace3.png 480w, https://ananda.in/uploads/67b9a7d62ace3.png 800w, https://ananda.in/uploads/67b9a7d62ace3.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details0240.html?edit_id=77">Ananda Gulab Jamun</a></h3>
                                            <a href="guruji_details0240.html?edit_id=77"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details6117.html?edit_id=78">
                                                <img class="first-image" src="images/67b9a91fcb30a.png" srcset="https://ananda.in/uploads/67b9a91fcb30a.png 480w,
                            https://ananda.in/uploads/67b9a91fcb30a.png 800w,
                            https://ananda.in/uploads/67b9a91fcb30a.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a808aa6f4.png"
                                                    srcset="https://ananda.in/uploads/67b9a808aa6f4.png 480w, https://ananda.in/uploads/67b9a808aa6f4.png 800w, https://ananda.in/uploads/67b9a808aa6f4.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details6117.html?edit_id=78">Ananda Besan Laddoo</a>
                                            </h3>
                                            <a href="guruji_details6117.html?edit_id=78"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsb222.html?edit_id=79">
                                                <img class="first-image" src="images/67208433d21e2.png" srcset="https://ananda.in/uploads/67208433d21e2.png 480w,
                            https://ananda.in/uploads/67208433d21e2.png 800w,
                            https://ananda.in/uploads/67208433d21e2.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a82b799f5.png"
                                                    srcset="https://ananda.in/uploads/67b9a82b799f5.png 480w, https://ananda.in/uploads/67b9a82b799f5.png 800w, https://ananda.in/uploads/67b9a82b799f5.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsb222.html?edit_id=79">Ananda Dodha Burfi</a></h3>
                                            <a href="guruji_detailsb222.html?edit_id=79"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailse870.html?edit_id=80">
                                                <img class="first-image" src="images/672084dd51e0a.png" srcset="https://ananda.in/uploads/672084dd51e0a.png 480w,
                            https://ananda.in/uploads/672084dd51e0a.png 800w,
                            https://ananda.in/uploads/672084dd51e0a.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a84d61883.png"
                                                    srcset="https://ananda.in/uploads/67b9a84d61883.png 480w, https://ananda.in/uploads/67b9a84d61883.png 800w, https://ananda.in/uploads/67b9a84d61883.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailse870.html?edit_id=80">Ananda White Rasbhari</a>
                                            </h3>
                                            <a href="guruji_detailse870.html?edit_id=80"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details6a8d.html?edit_id=81">
                                                <img class="first-image" src="images/6720854ed5312.png" srcset="https://ananda.in/uploads/6720854ed5312.png 480w,
                            https://ananda.in/uploads/6720854ed5312.png 800w,
                            https://ananda.in/uploads/6720854ed5312.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a88501d26.png"
                                                    srcset="https://ananda.in/uploads/67b9a88501d26.png 480w, https://ananda.in/uploads/67b9a88501d26.png 800w, https://ananda.in/uploads/67b9a88501d26.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details6a8d.html?edit_id=81">Ananda Black Rasbhari</a>
                                            </h3>
                                            <a href="guruji_details6a8d.html?edit_id=81"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details93f8.html?edit_id=82">
                                                <img class="first-image" src="images/672085d087f8a.png" srcset="https://ananda.in/uploads/672085d087f8a.png 480w,
                            https://ananda.in/uploads/672085d087f8a.png 800w,
                            https://ananda.in/uploads/672085d087f8a.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9a8b51490c.png"
                                                    srcset="https://ananda.in/uploads/67b9a8b51490c.png 480w, https://ananda.in/uploads/67b9a8b51490c.png 800w, https://ananda.in/uploads/67b9a8b51490c.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details93f8.html?edit_id=82">Ananda Sponge Rasgulla</a>
                                            </h3>
                                            <a href="guruji_details93f8.html?edit_id=82"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details97df.html?edit_id=83">
                                                <img class="first-image" src="images/68106c6c3a191.png" srcset="https://ananda.in/uploads/68106c6c3a191.png 480w,
                            https://ananda.in/uploads/68106c6c3a191.png 800w,
                            https://ananda.in/uploads/68106c6c3a191.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/68106c6c3aefc.png"
                                                    srcset="https://ananda.in/uploads/68106c6c3aefc.png 480w, https://ananda.in/uploads/68106c6c3aefc.png 800w, https://ananda.in/uploads/68106c6c3aefc.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details97df.html?edit_id=83">Ananda Paneer Jalebi</a>
                                            </h3>
                                            <a href="guruji_details97df.html?edit_id=83"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-92" role="tabpanel" aria-labelledby="#v-pills-92-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsbca8.html?edit_id=85">
                                                <img class="first-image" src="images/67e22ee272c6a.png" srcset="https://ananda.in/uploads/67e22ee272c6a.png 480w,
                            https://ananda.in/uploads/67e22ee272c6a.png 800w,
                            https://ananda.in/uploads/67e22ee272c6a.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e22ee2739ae.png"
                                                    srcset="https://ananda.in/uploads/67e22ee2739ae.png 480w, https://ananda.in/uploads/67e22ee2739ae.png 800w, https://ananda.in/uploads/67e22ee2739ae.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsbca8.html?edit_id=85">Mustard Oil</a></h3>
                                            <a href="guruji_detailsbca8.html?edit_id=85"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsa798.html?edit_id=86">
                                                <img class="first-image" src="images/67e22eb96374a.png" srcset="https://ananda.in/uploads/67e22eb96374a.png 480w,
                            https://ananda.in/uploads/67e22eb96374a.png 800w,
                            https://ananda.in/uploads/67e22eb96374a.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e22eb9651de.png"
                                                    srcset="https://ananda.in/uploads/67e22eb9651de.png 480w, https://ananda.in/uploads/67e22eb9651de.png 800w, https://ananda.in/uploads/67e22eb9651de.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsa798.html?edit_id=86">Mustard Oil (Kachi
                                                    Ghani)</a></h3>
                                            <a href="guruji_detailsa798.html?edit_id=86"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-94" role="tabpanel" aria-labelledby="#v-pills-94-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsac64.html?edit_id=105">
                                                <img class="first-image" src="images/67e4f03030649.png" srcset="https://ananda.in/uploads/67e4f03030649.png 480w,
                            https://ananda.in/uploads/67e4f03030649.png 800w,
                            https://ananda.in/uploads/67e4f03030649.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e4f030319b7.png"
                                                    srcset="https://ananda.in/uploads/67e4f030319b7.png 480w, https://ananda.in/uploads/67e4f030319b7.png 800w, https://ananda.in/uploads/67e4f030319b7.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsac64.html?edit_id=105">T20 Gold Tetra Pack</a>
                                            </h3>
                                            <a href="guruji_detailsac64.html?edit_id=105"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsddc4.html?edit_id=106">
                                                <img class="first-image" src="images/67e4f01ca7e4b.png" srcset="https://ananda.in/uploads/67e4f01ca7e4b.png 480w,
                            https://ananda.in/uploads/67e4f01ca7e4b.png 800w,
                            https://ananda.in/uploads/67e4f01ca7e4b.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e4f01ca977f.png"
                                                    srcset="https://ananda.in/uploads/67e4f01ca977f.png 480w, https://ananda.in/uploads/67e4f01ca977f.png 800w, https://ananda.in/uploads/67e4f01ca977f.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsddc4.html?edit_id=106">Cow Milk Tetra Pack</a>
                                            </h3>
                                            <a href="guruji_detailsddc4.html?edit_id=106"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-135" role="tabpanel" aria-labelledby="#v-pills-135-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details5ae6.html?edit_id=131">
                                                <img class="first-image" src="images/67f0f4d70454e.png" srcset="https://ananda.in/uploads/67f0f4d70454e.png 480w,
                            https://ananda.in/uploads/67f0f4d70454e.png 800w,
                            https://ananda.in/uploads/67f0f4d70454e.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0f4d7058ce.png"
                                                    srcset="https://ananda.in/uploads/67f0f4d7058ce.png 480w, https://ananda.in/uploads/67f0f4d7058ce.png 800w, https://ananda.in/uploads/67f0f4d7058ce.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details5ae6.html?edit_id=131">Ananda Suji Rusk</a></h3>
                                            <a href="guruji_details5ae6.html?edit_id=131"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-137" role="tabpanel" aria-labelledby="#v-pills-137-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-12">
                                    <img src="../../developmentalphawizz.com/ananda/uploads/no-product.html"
                                        class="no-product">

                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-139" role="tabpanel" aria-labelledby="#v-pills-139-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsdb15.html?edit_id=122">
                                                <img class="first-image" src="images/68105bee55233.png" srcset="https://ananda.in/uploads/68105bee55233.png 480w,
                            https://ananda.in/uploads/68105bee55233.png 800w,
                            https://ananda.in/uploads/68105bee55233.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/68105bee55b5a.png"
                                                    srcset="https://ananda.in/uploads/68105bee55b5a.png 480w, https://ananda.in/uploads/68105bee55b5a.png 800w, https://ananda.in/uploads/68105bee55b5a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsdb15.html?edit_id=122">Red Chilli Paneer
                                                    Spread</a></h3>
                                            <a href="guruji_detailsdb15.html?edit_id=122"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details7319.html?edit_id=142">
                                                <img class="first-image" src="images/68105d9d52337.png" srcset="https://ananda.in/uploads/68105d9d52337.png 480w,
                            https://ananda.in/uploads/68105d9d52337.png 800w,
                            https://ananda.in/uploads/68105d9d52337.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/68105d9d531f2.png"
                                                    srcset="https://ananda.in/uploads/68105d9d531f2.png 480w, https://ananda.in/uploads/68105d9d531f2.png 800w, https://ananda.in/uploads/68105d9d531f2.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details7319.html?edit_id=142">Jalapeno Paneer Spread</a>
                                            </h3>
                                            <a href="guruji_details7319.html?edit_id=142"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsae4d.html?edit_id=143">
                                                <img class="first-image" src="images/68105e1ea0cb5.png" srcset="https://ananda.in/uploads/68105e1ea0cb5.png 480w,
                            https://ananda.in/uploads/68105e1ea0cb5.png 800w,
                            https://ananda.in/uploads/68105e1ea0cb5.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/68105e1ea1845.png"
                                                    srcset="https://ananda.in/uploads/68105e1ea1845.png 480w, https://ananda.in/uploads/68105e1ea1845.png 800w, https://ananda.in/uploads/68105e1ea1845.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsae4d.html?edit_id=143">Punchy Pepper Paneer
                                                    Spread</a></h3>
                                            <a href="guruji_detailsae4d.html?edit_id=143"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailse7d7.html?edit_id=144">
                                                <img class="first-image" src="images/68105e4756d37.png" srcset="https://ananda.in/uploads/68105e4756d37.png 480w,
                            https://ananda.in/uploads/68105e4756d37.png 800w,
                            https://ananda.in/uploads/68105e4756d37.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/68105e47578cd.png"
                                                    srcset="https://ananda.in/uploads/68105e47578cd.png 480w, https://ananda.in/uploads/68105e47578cd.png 800w, https://ananda.in/uploads/68105e47578cd.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailse7d7.html?edit_id=144">Classic Paneer Spread</a>
                                            </h3>
                                            <a href="guruji_detailse7d7.html?edit_id=144"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-141" role="tabpanel" aria-labelledby="#v-pills-141-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailse294.html?edit_id=42">
                                                <img class="first-image" src="images/67e2437d64753.png" srcset="https://ananda.in/uploads/67e2437d64753.png 480w,
                            https://ananda.in/uploads/67e2437d64753.png 800w,
                            https://ananda.in/uploads/67e2437d64753.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e2437d665ed.png"
                                                    srcset="https://ananda.in/uploads/67e2437d665ed.png 480w, https://ananda.in/uploads/67e2437d665ed.png 800w, https://ananda.in/uploads/67e2437d665ed.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailse294.html?edit_id=42">Tin Paneer</a></h3>
                                            <a href="guruji_detailse294.html?edit_id=42"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-142" role="tabpanel" aria-labelledby="#v-pills-142-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsfd1d.html?edit_id=136">
                                                <img class="first-image" src="images/67e22fc9b4c20.png" srcset="https://ananda.in/uploads/67e22fc9b4c20.png 480w,
                            https://ananda.in/uploads/67e22fc9b4c20.png 800w,
                            https://ananda.in/uploads/67e22fc9b4c20.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e22fc9b610d.png"
                                                    srcset="https://ananda.in/uploads/67e22fc9b610d.png 480w, https://ananda.in/uploads/67e22fc9b610d.png 800w, https://ananda.in/uploads/67e22fc9b610d.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsfd1d.html?edit_id=136">Chocolate Milkshake</a>
                                            </h3>
                                            <a href="guruji_detailsfd1d.html?edit_id=136"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details7f68.html?edit_id=137">
                                                <img class="first-image" src="images/67e22ff250945.png" srcset="https://ananda.in/uploads/67e22ff250945.png 480w,
                            https://ananda.in/uploads/67e22ff250945.png 800w,
                            https://ananda.in/uploads/67e22ff250945.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e22ff251f7a.png"
                                                    srcset="https://ananda.in/uploads/67e22ff251f7a.png 480w, https://ananda.in/uploads/67e22ff251f7a.png 800w, https://ananda.in/uploads/67e22ff251f7a.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details7f68.html?edit_id=137">Caffe Latte Milkshake</a>
                                            </h3>
                                            <a href="guruji_details7f68.html?edit_id=137"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details9cad.html?edit_id=138">
                                                <img class="first-image" src="images/67e23045b1125.png" srcset="https://ananda.in/uploads/67e23045b1125.png 480w,
                            https://ananda.in/uploads/67e23045b1125.png 800w,
                            https://ananda.in/uploads/67e23045b1125.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e23045b24cb.png"
                                                    srcset="https://ananda.in/uploads/67e23045b24cb.png 480w, https://ananda.in/uploads/67e23045b24cb.png 800w, https://ananda.in/uploads/67e23045b24cb.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details9cad.html?edit_id=138">Vanilla Milkshake</a></h3>
                                            <a href="guruji_details9cad.html?edit_id=138"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details4ac7.html?edit_id=139">
                                                <img class="first-image" src="images/67e230db5a670.png" srcset="https://ananda.in/uploads/67e230db5a670.png 480w,
                            https://ananda.in/uploads/67e230db5a670.png 800w,
                            https://ananda.in/uploads/67e230db5a670.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e230db5bd17.png"
                                                    srcset="https://ananda.in/uploads/67e230db5bd17.png 480w, https://ananda.in/uploads/67e230db5bd17.png 800w, https://ananda.in/uploads/67e230db5bd17.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details4ac7.html?edit_id=139">Strawberry Milkshake</a>
                                            </h3>
                                            <a href="guruji_details4ac7.html?edit_id=139"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-143" role="tabpanel" aria-labelledby="#v-pills-143-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details73b3.html?edit_id=132">
                                                <img class="first-image" src="images/67e13e5f5ee22.png" srcset="https://ananda.in/uploads/67e13e5f5ee22.png 480w,
                            https://ananda.in/uploads/67e13e5f5ee22.png 800w,
                            https://ananda.in/uploads/67e13e5f5ee22.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e13e5f6036e.png"
                                                    srcset="https://ananda.in/uploads/67e13e5f6036e.png 480w, https://ananda.in/uploads/67e13e5f6036e.png 800w, https://ananda.in/uploads/67e13e5f6036e.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details73b3.html?edit_id=132">Pure Power Mango</a></h3>
                                            <a href="guruji_details73b3.html?edit_id=132"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsca87.html?edit_id=134">
                                                <img class="first-image" src="images/67e22f7978f46.png" srcset="https://ananda.in/uploads/67e22f7978f46.png 480w,
                            https://ananda.in/uploads/67e22f7978f46.png 800w,
                            https://ananda.in/uploads/67e22f7978f46.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e22f797a42b.png"
                                                    srcset="https://ananda.in/uploads/67e22f797a42b.png 480w, https://ananda.in/uploads/67e22f797a42b.png 800w, https://ananda.in/uploads/67e22f797a42b.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsca87.html?edit_id=134">Pure Power Chocolate</a>
                                            </h3>
                                            <a href="guruji_detailsca87.html?edit_id=134"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsf329.html?edit_id=135">
                                                <img class="first-image" src="images/67e22f9e3317c.png" srcset="https://ananda.in/uploads/67e22f9e3317c.png 480w,
                            https://ananda.in/uploads/67e22f9e3317c.png 800w,
                            https://ananda.in/uploads/67e22f9e3317c.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e22f9e347d2.png"
                                                    srcset="https://ananda.in/uploads/67e22f9e347d2.png 480w, https://ananda.in/uploads/67e22f9e347d2.png 800w, https://ananda.in/uploads/67e22f9e347d2.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsf329.html?edit_id=135">Pure Power Orange</a></h3>
                                            <a href="guruji_detailsf329.html?edit_id=135"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-144" role="tabpanel" aria-labelledby="#v-pills-144-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details169d.html?edit_id=63">
                                                <img class="first-image" src="images/67e3808303ed6.png" srcset="https://ananda.in/uploads/67e3808303ed6.png 480w,
                            https://ananda.in/uploads/67e3808303ed6.png 800w,
                            https://ananda.in/uploads/67e3808303ed6.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e3808305ad9.png"
                                                    srcset="https://ananda.in/uploads/67e3808305ad9.png 480w, https://ananda.in/uploads/67e3808305ad9.png 800w, https://ananda.in/uploads/67e3808305ad9.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details169d.html?edit_id=63">Chocolate Badam Milk
                                                    Can</a></h3>
                                            <a href="guruji_details169d.html?edit_id=63"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailsc511.html?edit_id=64">
                                                <img class="first-image" src="images/67e380608d178.png" srcset="https://ananda.in/uploads/67e380608d178.png 480w,
                            https://ananda.in/uploads/67e380608d178.png 800w,
                            https://ananda.in/uploads/67e380608d178.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e380608eaaf.png"
                                                    srcset="https://ananda.in/uploads/67e380608eaaf.png 480w, https://ananda.in/uploads/67e380608eaaf.png 800w, https://ananda.in/uploads/67e380608eaaf.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailsc511.html?edit_id=64">Elaichi Badam Milk Can</a>
                                            </h3>
                                            <a href="guruji_detailsc511.html?edit_id=64"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_detailse95a.html?edit_id=66">
                                                <img class="first-image" src="images/67e380256d889.png" srcset="https://ananda.in/uploads/67e380256d889.png 480w,
                            https://ananda.in/uploads/67e380256d889.png 800w,
                            https://ananda.in/uploads/67e380256d889.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e380256fdaf.png"
                                                    srcset="https://ananda.in/uploads/67e380256fdaf.png 480w, https://ananda.in/uploads/67e380256fdaf.png 800w, https://ananda.in/uploads/67e380256fdaf.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_detailse95a.html?edit_id=66">Rose Badam Milk Can</a>
                                            </h3>
                                            <a href="guruji_detailse95a.html?edit_id=66"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details8b10.html?edit_id=140">
                                                <img class="first-image" src="images/67e380cc9fbed.png" srcset="https://ananda.in/uploads/67e380cc9fbed.png 480w,
                            https://ananda.in/uploads/67e380cc9fbed.png 800w,
                            https://ananda.in/uploads/67e380cc9fbed.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e380cca105f.png"
                                                    srcset="https://ananda.in/uploads/67e380cca105f.png 480w, https://ananda.in/uploads/67e380cca105f.png 800w, https://ananda.in/uploads/67e380cca105f.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a href="guruji_details8b10.html?edit_id=140">Kesar Badam Milk</a></h3>
                                            <a href="guruji_details8b10.html?edit_id=140"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-145" role="tabpanel" aria-labelledby="#v-pills-145-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-12">
                                    <img src="../../developmentalphawizz.com/ananda/uploads/no-product.html"
                                        class="no-product">

                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-147" role="tabpanel" aria-labelledby="#v-pills-147-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-12">
                                    <img src="../../developmentalphawizz.com/ananda/uploads/no-product.html"
                                        class="no-product">

                                </div>
                            </div>

                        </div>

                        <!-- Loop through child categories -->

                        <div class="tab-pane fade" id="v-pills-28" role="tabpanel" aria-labelledby="#v-pills-28-tab"
                            tabindex="0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=123"><img src="https://ananda.in/uploads/67f0fd76397e4.png" alt="image not found"></a> -->

                                            <a href="guruji_details989b.html?edit_id=123">
                                                <img class="first-image" src="images/67f0fd76397e4.png"
                                                    srcset="https://ananda.in/uploads/67f0fd76397e4.png 480w, https://ananda.in/uploads/67f0fd76397e4.png 800w, https://ananda.in/uploads/67f0fd76397e4.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0fd763a50e.png"
                                                    srcset="https://ananda.in/uploads/67f0fd763a50e.png 480w, https://ananda.in/uploads/67f0fd763a50e.png 800w, https://ananda.in/uploads/67f0fd763a50e.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details989b.html?edit_id=123">Ananda Frozen peas</a>
                                            </h3>
                                            <p>Enjoy the delightful crunch of our naturally tasty frozen peas, picked at
                                                peak freshness and frozen to preserve their vibrant flavor! Packed with
                                                nutrients, these little green gems add garden-fresh goodness to any
                                                meal. Elevate your dishes effortlessly with the best of nature!

                                            </p>
                                            <a href="guruji_details989b.html?edit_id=123"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=124"><img src="https://ananda.in/uploads/67f0fd622c149.png" alt="image not found"></a> -->

                                            <a href="guruji_details95a7.html?edit_id=124">
                                                <img class="first-image" src="images/67f0fd622c149.png"
                                                    srcset="https://ananda.in/uploads/67f0fd622c149.png 480w, https://ananda.in/uploads/67f0fd622c149.png 800w, https://ananda.in/uploads/67f0fd622c149.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67f0fd622cc63.png"
                                                    srcset="https://ananda.in/uploads/67f0fd622cc63.png 480w, https://ananda.in/uploads/67f0fd622cc63.png 800w, https://ananda.in/uploads/67f0fd622cc63.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details95a7.html?edit_id=124">Ananda Frozen peas</a>
                                            </h3>
                                            <p>Enjoy the delightful crunch of our naturally tasty frozen peas, picked at
                                                peak freshness and frozen to preserve their vibrant flavor! Packed with
                                                nutrients, these little green gems add garden-fresh goodness to any
                                                meal. Elevate your dishes effortlessly with the best of nature!
                                            </p>
                                            <a href="guruji_details95a7.html?edit_id=124"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=125"><img src="https://ananda.in/uploads/67e4f0adbd378.png" alt="image not found"></a> -->

                                            <a href="guruji_details2795.html?edit_id=125">
                                                <img class="first-image" src="images/67e4f0adbd378.png"
                                                    srcset="https://ananda.in/uploads/67e4f0adbd378.png 480w, https://ananda.in/uploads/67e4f0adbd378.png 800w, https://ananda.in/uploads/67e4f0adbd378.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e4f0adc0237.png"
                                                    srcset="https://ananda.in/uploads/67e4f0adc0237.png 480w, https://ananda.in/uploads/67e4f0adc0237.png 800w, https://ananda.in/uploads/67e4f0adc0237.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details2795.html?edit_id=125">Ananda Soya Chaap Roll</a>
                                            </h3>
                                            <p>
                                            <p>Affordable Plant-Based Soya Rolls, a delicious and nutritious option for
                                                those seeking a meat alternative! Packed with flavor and protein, these
                                                rolls are perfect for quick meals or snacks without breaking the bank.
                                            </p>
                                            <ul>
                                                <li><strong>No Atta, No Maida</strong></li>
                                                <li><strong>Soya Rich</strong></li>
                                                <li><strong>Protein Power</strong></li>
                                                <li><strong>Pure Goodness</strong></li>
                                            </ul>
                                            </p>
                                            <a href="guruji_details2795.html?edit_id=125"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12 mb-product-custom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img optimize">
                                            <!-- <a href="https://ananda.in/website/guruji_details?edit_id=126"><img src="https://ananda.in/uploads/67b9714e652cb.png" alt="image not found"></a> -->

                                            <a href="guruji_details6d9a.html?edit_id=126">
                                                <img class="first-image" src="images/67b9714e652cb.png"
                                                    srcset="https://ananda.in/uploads/67b9714e652cb.png 480w, https://ananda.in/uploads/67b9714e652cb.png 800w, https://ananda.in/uploads/67b9714e652cb.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67b9714e6730e.png"
                                                    srcset="https://ananda.in/uploads/67b9714e6730e.png 480w, https://ananda.in/uploads/67b9714e6730e.png 800w, https://ananda.in/uploads/67b9714e6730e.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>

                                        </div>
                                        <div class="product-final-text">
                                            <h3><a href="guruji_details6d9a.html?edit_id=126">Ananda Sweet Corn</a></h3>
                                            <p>Ananda Sweet Corn is a fresh, juicy, and naturally sweet delight, perfect
                                                for a quick and healthy snack. Sourced from the finest farms, it retains
                                                its natural flavor and nutrition, making it an excellent choice for all
                                                age groups.</p>
                                            <a href="guruji_details6d9a.html?edit_id=126"
                                                class="productfinalBtn product">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Loop through subcategories -->
                        <div class="tab-pane fade" style="display:block;opacity:1" id="v-pills-85" role="tabpanel"
                            aria-labelledby="#v-pills-85-tab" tabindex="0">
                            <div class="row">
                                <!-- <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                    <div class="product-final-grid-box product-item">
                                        <div class="product-final-img productCardImg">
                                            <a href="guruji_details2795.html?edit_id=125">
                                                <img class="first-image" src="images/67e4f0adbd378.png" srcset="https://ananda.in/uploads/67e4f0adbd378.png 480w,
                            https://ananda.in/uploads/67e4f0adbd378.png 800w,
                            https://ananda.in/uploads/67e4f0adbd378.png 1200w" alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">

                                                <img class="second-image" src="images/67e4f0adc0237.png"
                                                    srcset="https://ananda.in/uploads/67e4f0adc0237.png 480w, https://ananda.in/uploads/67e4f0adc0237.png 800w, https://ananda.in/uploads/67e4f0adc0237.png 1200w"
                                                    alt="Product Image"
                                                    onerror="this.onerror=null; this.src='images/66d3215f900a1.png';">
                                            </a>
                                        </div>

                                        <div class="product-final-text producHeadText">
                                            <h3><a>Ananda Soya Chaap Roll</a></h3>
                                            <a href="guruji_details2795.html?edit_id=125"
                                                class="productfinalBtn product productListBtn">View More</a>
                                        </div>
                                    </div>
                                </div> -->
                                @forelse($products as $product)
                                    <div class="col-lg-3 col-md-6 col-12 mb-product-custom marginBottom">
                                        <div class="product-final-grid-box product-item">
                                            <div class="product-final-img productCardImg">

                                                <!-- Product Details Link -->
                                               
                                                <a href="{{ route('front.product.details', $product->slug) }}">
                                                    <img class="first-image"
                                                        src="{{ asset('storage/' . $product->image) }}"
                                                        alt="{{ $product->name }}"
                                                        onerror="this.onerror=null; this.src='{{ asset('images/default.png') }}';">

                                                    <!-- If you have a second image, you can use description_points or benefits as fallback -->
                                                    <img class="second-image"
                                                        src="{{ asset('storage/' . $product->image) }}"
                                                        alt="{{ $product->name }}"
                                                        onerror="this.onerror=null; this.src='{{ asset('images/default.png') }}';">
                                                </a>
                                            </div>

                                            <div class="product-final-text producHeadText">
                                                <h3><a>{{ $product->name }}</a></h3>

                                                <a href="{{ route('front.product.details', $product->slug) }}"
                                                    class="productfinalBtn product productListBtn">
                                                    View More
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                            @empty
                                <div class="col-12 text-center py-5">
                                    <h4>No products found in this category.</h4>
                                </div>
                            @endforelse
                            </div>

                        </div>




                    </div>






                </div>
            </div>
        </div>
    </div>
<!-- </section> -->

 @endsection