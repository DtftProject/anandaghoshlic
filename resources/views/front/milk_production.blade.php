@extends('layouts.app')

@section('content')
     <section class="customBreadcrumb" style="background-image:  url('{{ asset('storage/background-image.jpeg') }}') ">
             <div>Milk Procurement</div>
     </section>

    <section class="milk-section py-5">
        <div class="container-fluid">
            <div class="row custom-milk-row">

                                    <div class="custom-milk-box mb-4">
                        <div class="bd-news__item big mb-60">
                            <div class="bd-news__thumb w-img">
                                <a href="javascript:void(0)">
                                    <img src="{{ asset('storage/milk_procurement/683817bf4121d.jpg') }}" alt="post">
                                    <h3>Farmers</h3>
                                </a>
                            </div>
                            <div class="bd-news__content text-center">

                                <!-- <h3 class="bd-news__title"><a href="#">Process</a></h3> -->
                                <div class="bd-description">
                                    <p>10 Lakh L milk collected from more than 2 Lakh farmers&nbsp;<br>Average 50 farmers pour milk daily in each Village Milk Collection Centre</p>                                    <!-- <p>10 Lakh Litres milk collected from more than 2 Lakh farmers <br>Average 50 farmers pour milk daily in each Village Milk Collection Centre</p> -->

                                </div>

                            </div>
                        </div>
                    </div>
                                    <div class="custom-milk-box mb-4">
                        <div class="bd-news__item big mb-60">
                            <div class="bd-news__thumb w-img">
                                <a href="javascript:void(0)">
                                    <img src="{{ asset('storage/milk_procurement/6833e93c721df.jpg') }}" alt="post">
                                    <h3>Village Level</h3>
                                </a>
                            </div>
                            <div class="bd-news__content text-center">

                                <!-- <h3 class="bd-news__title"><a href="#">Process</a></h3> -->
                                <div class="bd-description">
                                    <p>More than 5000 village level collections centers<br>Each VLCs has average of 200 L milk procurement from farmers</p>                                    <!-- <p>10 Lakh Litres milk collected from more than 2 Lakh farmers <br>Average 50 farmers pour milk daily in each Village Milk Collection Centre</p> -->

                                </div>

                            </div>
                        </div>
                    </div>
                                    <div class="custom-milk-box mb-4">
                        <div class="bd-news__item big mb-60">
                            <div class="bd-news__thumb w-img">
                                <a href="javascript:void(0)">
                                    <img src="{{ asset('storage/milk_procurement/66f2d6302ee40.png') }}" alt="post">
                                    <h3>MCC</h3>
                                </a>
                            </div>
                            <div class="bd-news__content text-center">

                                <!-- <h3 class="bd-news__title"><a href="#">Process</a></h3> -->
                                <div class="bd-description">
                                    <p>There are 35 Milk Chilling Centres (MCC). Milk is tested by a trained Chemist at MCC. Milk is chilled at 0 °C at MCC</p><p>&nbsp;</p>                                    <!-- <p>10 Lakh Litres milk collected from more than 2 Lakh farmers <br>Average 50 farmers pour milk daily in each Village Milk Collection Centre</p> -->

                                </div>

                            </div>
                        </div>
                    </div>
                                    <div class="custom-milk-box mb-4">
                        <div class="bd-news__item big mb-60">
                            <div class="bd-news__thumb w-img">
                                <a href="javascript:void(0)">
                                    <img src="{{ asset('storage/milk_procurement/66f2d6ad3fa58.png') }}" alt="post">
                                    <h3>Processing Plant</h3>
                                </a>
                            </div>
                            <div class="bd-news__content text-center">

                                <!-- <h3 class="bd-news__title"><a href="#">Process</a></h3> -->
                                <div class="bd-description">
                                    <p>5 Dairy Plants – Siyana, Pilakhuwa, Gajraoula, Raebareli, Varanasi. Installed Milk handling capacity of 16 Lakh L&nbsp;</p>                                    <!-- <p>10 Lakh Litres milk collected from more than 2 Lakh farmers <br>Average 50 farmers pour milk daily in each Village Milk Collection Centre</p> -->

                                </div>

                            </div>
                        </div>
                    </div>
                                    <div class="custom-milk-box mb-4">
                        <div class="bd-news__item big mb-60">
                            <div class="bd-news__thumb w-img">
                                <a href="javascript:void(0)">
                                    <img src="{{ asset('storage/milk_procurement/6810726eae832.png') }}" alt="post">
                                    <h3>Ananda Outlets</h3>
                                </a>
                            </div>
                            <div class="bd-news__content text-center">

                                <!-- <h3 class="bd-news__title"><a href="#">Process</a></h3> -->
                                <div class="bd-description">
                                    <p>Ananda Dairy outlets deliver fresh, high-quality dairy products with a focus on purity and local sourcing. Convenient, reliable, and always fresh<br>&nbsp;</p>                                    <!-- <p>10 Lakh Litres milk collected from more than 2 Lakh farmers <br>Average 50 farmers pour milk daily in each Village Milk Collection Centre</p> -->

                                </div>

                            </div>
                        </div>
                    </div>


            </div>
        </div>
    </section>

    <!-- MILK PROCUREMENT SECTION START HERE -->
    <section class="milkProcessSection ">
        <div class="container milkProcessContainer">
            <div class="milkProcessTitle">Ananda Value Chain</div>
            <div class="milkProcessPara">At the heart of our dairy system is a robust network designed to deliver fresh, high-quality milk straight to your table. Here’s how it works: From Farmers to You Every day, over 2 lakh farmers contribute to our supply, pouring in 10 lakh liters of milk. With around 50 farmers delivering to each Village Milk Collection Centre (VMCC), we ensure a steady and reliable source. Local Collection Points We have more than 5000 Village Level Collection Centres (VLCCs), where an average of 200 liters of milk is collected daily. This local aggregation helps support our farmers and ensures freshness. Chilling for Quality After collection, milk is swiftly transported to 35 Milk Chilling Centres (MCCs), where trained chemists test its quality. The milk is then chilled to 0 degrees Celsius, preserving its freshness and safety. Processing Excellence The chilled milk is sent to our five processing plants in Siyana, Pilakhuwa, Gajraoula, Raebareli, and Varanasi, which together handle 16 lakh liters of milk. Here, we process it into a variety of delicious dairy products. Fresh Dairy at Your Doorstep Finally, our products reach Ananda Dairy outlets, ensuring you have access to fresh, nutritious milk and dairy items. Our commitment to quality means you can enjoy the best, knowing it comes from a trusted local network. Thank you for choosing our dairy products! Your support helps local farmers and ensures the freshest milk for your family.</div>
            <div class="milkProcessImg"><img src="{{ asset('storage/milk_procurement/681303786543a.png') }}" alt=""></div>
        </div>
    </section>

    <section class="media-section py-5">
        <div class="container">
            <div class="row">

                <div class="col-12">
                    <div class="secTitle text-center">
                                                    <h3 class="m-0"> Integrated Business Model</h3>
                            <p class="m-0"> Our continuous effort to provide India with nutritious and delectable food products has won us numerous accolades.</p>
                                            </div>

                    <div class="row align-items-center">

                        <div class="col-lg-4 ">



                            <div class="why-us-row">
                                                                    <div class="why-us-box">
                                    <div class="image">
                                                                                                    <img src="{{ asset('storage/milk_procurement/6819b542e0e49.png') }}" alt="Uploaded Image">
                                                                                            </div>
                                        <div class="text">
                                            <h3>Dairy Farming</h3>
                                            <p><ul><li>2.5 Lakh Dairy Farmers</li><li>3.5 Lakh Cattle</li><li>600+ Sahiwal cows in Gaushala</li><li>35+ Milk Chilling Centers</li></ul><p>&nbsp;</p></p>
                                        </div>
                                    </div>
                                                                    <div class="why-us-box">
                                    <div class="image">
                                                                                                    <img src="{{ asset('storage/milk_procurement/6819b542e0e49.png') }}" alt="Uploaded Image">
                                                                                            </div>
                                        <div class="text">
                                            <h3>Milk Procurement</h3>
                                            <p><ul><li>More than 10 Lakh liters per day of Milk collection</li><li>More than 5000 Village Level Centers</li><li>More than 2.5 Lakh Dairy farmers are associated</li></ul></p>
                                        </div>
                                    </div>
                                                                    <div class="why-us-box">
                                    <div class="image">
                                                                                                    <img src="{{ asset('storage/milk_procurement/6819b536a79c3.png') }}" alt="Uploaded Image">
                                                                                            </div>
                                        <div class="text">
                                            <h3>Milk Processing</h3>
                                            <p><ul><li>5 Dairy Plants – Siyana, Pilakua, Gajraoula, Raebareli and Varanasi</li><li>Installed Milk handling capacity of 16 Lakh Ltrs</li><li>8000+ Associates&nbsp;</li></ul></p>
                                        </div>
                                    </div>
                                                            </div>


                        </div>

                        <div class="col-lg-4 position-relative bottle-anim">


                                <div class="main-photo">
                                    <img src="{{ asset('storage/milk_procurement/6819b52a93d50.png') }}" alt="">
                                </div>

                            <!-- <img src="https://developmentalphawizz.com/custom-image/leaf-2.png" alt="" class="leaf right   "> -->

                        </div>

                        <div class="col-lg-4 ">

                            <div class="why-us-row">


                                <div class="why-us-row">
                                                                            <div class="why-us-box">
                                            <div class="image">
                                                                                                    <img src="{{ asset('storage/milk_procurement/6819b52a93d50.png') }}" alt="Uploaded Image">
                                                                                            </div>

                                            <div class="text">
                                                <h3>Value Addition</h3>
                                                <p><ul><li>Wide range of products - Fresh, Ambient, and Frozen</li><li>150+ SKUs avaialble</li></ul><p>&nbsp;</p></p>
                                            </div>
                                        </div>
                                                                            <div class="why-us-box">
                                            <div class="image">
                                                                                                    <img src="{{ asset('storage/milk_procurement/6819b51934ff1.png') }}" alt="Uploaded Image">
                                                                                            </div>

                                            <div class="text">
                                                <h3>Distribution</h3>
                                                <p><ul><li>Pan India presence through General, Modern and E-commerce channels</li><li>Network of 5000+ distributors, 50000+ retailers</li><li>Export of Products</li></ul></p>
                                            </div>
                                        </div>
                                                                            <div class="why-us-box">
                                            <div class="image">
                                                                                                    <img src="{{ asset('storage/milk_procurement/6819b50f6b215.png') }}" alt="Uploaded Image">
                                                                                            </div>

                                            <div class="text">
                                                <h3>Branding</h3>
                                                <p><ul><li>Well diversified product portfolio to cater the evolving needs of the customer</li><li>360 degree marketing</li></ul><p>&nbsp;</p></p>
                                            </div>
                                        </div>
                                                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
