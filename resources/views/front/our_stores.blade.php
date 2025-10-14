@extends('layouts.app')

@section('content')
   <section class="customBreadcrumb" style="background-image: url('{{ asset('storage/background-image.jpeg') }}') ">
      <div>Ananda Retail</div>
   </section>
        <section class="storeSection">
        <div class="container">
        <div class="storeTitle">Ananda's Retail Store</div>
        <div class="storeSubTitle">Address and contact details</div>

       
        <form method="GET" action="#" class="city-tabs-form">
            <div class="city-tabs comparison-tab-list">
                <a href="our_stores7afa.html?city_id=" class="tab nav-link active">All Cities</a>
                                    <a href="our_stores5141.html?city_id=3" class="tab nav-link ">
                        Noida                    </a>
                                    <a href="our_storesfa02.html?city_id=4" class="tab nav-link ">
                        Delhi                    </a>
                                    <a href="our_stores117d.html?city_id=8" class="tab nav-link ">
                        Gazhiabad                    </a>
                            </div>
        </form>

        <div class="storeCardContainer">
            <div class="row gap30">
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda1</div>
                            <div class="shopAddress"><p>&nbsp;H-112, Tower, Ananda House Sector 63 Noida Uttar Pradesh - 201307</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/jp4hbVbnMaAfN1gHA">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}"  alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda2</div>
                            <div class="shopAddress"><p>4311/15, SHOP N0-3, GALI NO-59, REGARPURA KAROL BAGH NEW DELHI Delhi - 110005</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/wp8GeXojVBdLiRVq7">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda3</div>
                            <div class="shopAddress"><p>7/538 NEW NO.7/868, CHHOTA BAZAR SHAHDARA DELHI Delhi - 110032</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/ggrUrz6oRLmAFqAG7">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda10</div>
                            <div class="shopAddress"><p>324, POCKET-6, SECTOR-2 ROHINI DELHI Delhi - 110085</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/YUgBRdgZ7YVkWaD8A">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda12</div>
                            <div class="shopAddress"><p>P-2, PKT-GH-5 &amp; 7, DDA MARKET PASCHIM VIHAR NEW DELHI Delhi - 110087</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/kcX6ycWcVFoXXMkc9">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda13</div>
                            <div class="shopAddress"><p>PLOT NO-350, SHOP NO-3, GURUDWARA ROAD, WEST GURU ANGAD NAGAR LAXMI NAGAR DELHI Delhi - 110092</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/15HGaxC9wmqTAjze7">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda14</div>
                            <div class="shopAddress"><p>SHOP NO-10, CSC SWASTHYA VIHAR DELHI Delhi - 110092</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/dSGWaPd36x5gPQqG6">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda23</div>
                            <div class="shopAddress"><p>F-12, PRADHAN CHOWK, SADH NAGAR, GALI NO-33 PALAM COLONY NEW DELHI Delhi - 110045</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/CUJYPhz31QRt8xmP9">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda24</div>
                            <div class="shopAddress"><p>10911 PLOT NO-318, NEAR POLICE CHOKI MANAKPURA NEW DELHI Delhi - 110005</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/v9hqisgrMT5fLn4S7">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda25</div>
                            <div class="shopAddress"><p>52/36, A-2, NAI BASTI VILLAGE SINDHORA KHURD ANAND PARBAT DELHI Delhi - 110005</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/HsefaySGHcgquYgv6">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda27</div>
                            <div class="shopAddress"><p>G-18-WZ-11, BLOCK-G, KHASRA NO-630 SHIV NAGAR NEW DELHI Delhi - 110058</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/WGLPCsT8sKPvGNaq8">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda28</div>
                            <div class="shopAddress"><p>1/11532, SUBHASH PARK EXTN. SHAHDARA DELHI Delhi - 110032</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/MkR9o6FfFeGf4sah8">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda29</div>
                            <div class="shopAddress"><p>R-15, RITA BLOCK, MAIN MARKET SHAKARPUR DELHI Delhi - 110092</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/MjtaRMBUbwCRRZ2v8">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda32</div>
                            <div class="shopAddress"><p>10/117, MAIN 60 FT ROAD, VISHWAS NAGAR SHAHDARA DELHI Delhi - 110032</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/GEwcp1P3QBoHXhCz9">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda35</div>
                            <div class="shopAddress"><p>J-8,/77B RAJOURI GARDEN NEW DELHI Delhi - 110027</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/qK68Hrbvtpsvu1mcA">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda36</div>
                            <div class="shopAddress"><p>RZ-33E RAGHU NAGAR NEW DELHI Delhi - 110045</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/DFZcvgD9qNPg2YfQ9">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda37</div>
                            <div class="shopAddress"><p>WZ-75-A MEENAKSHI GARDEN NEW DELHI Delhi - 110018</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/X7s5gs1wNcFZnJ4B6">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda38</div>
                            <div class="shopAddress"><p>SHOP NO-12, RAO TULA RAM MARKET, MAIN KHAIRA ROAD NAJAFGARH NEW DELHI Delhi - 110043</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/gaV2Z7r89SWtj3Nx5">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda40</div>
                            <div class="shopAddress"><p>D1/59 JEEVAN PARK NEW DELHI Delhi - 110059</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/9FxVT9zay6WbLtG47">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda41</div>
                            <div class="shopAddress"><p>SHOP -66, RAM NAGAR VILLAGE, KHUREJI KHAS SHAHDARA DELHI Delhi - 110032</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/pf6tZYat9AyVoLWu5">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda42</div>
                            <div class="shopAddress"><p>G-5 GROUND FLOOR LSC SHRESHTHA VIHAR DELHI Delhi - 110092</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/mHC8NaHLV7wCJN1j9">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda44</div>
                            <div class="shopAddress"><p>WZ-1963, MULTANI MOHALLA RANI BAGH DELHI Delhi - 110034</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/D5ACXpTKfGzMknsT6">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda45</div>
                            <div class="shopAddress"><p>SHOP NO. 631, RISHI NAGAR SHAKUR BASTI DELHI Delhi - 110034</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/ZwWwbuJ3TYzNTSzN9">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda47</div>
                            <div class="shopAddress"><p>G-18, VARDHMAN MARKET CSC WEST ENCLAVE PITAMPURA NEW DELHI Delhi - 110034</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/R2vFWV4Vzk7vZtdy6">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}"alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda50</div>
                            <div class="shopAddress"><p>105, BHOVAPUR-1 HASANPUR GHAZIABAD Uttar Pradesh - 201001</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/2Y9DS42r3BSF8yi48">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda51</div>
                            <div class="shopAddress"><p>SEC-66, MAMURA, NEAR STATE BANK OF INDIA MAMURA NOIDA Uttar Pradesh - 201301</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/oKtpbi9amaMeGED78">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda52</div>
                            <div class="shopAddress"><p>H.NO. 252, MAIN MARKET JHANDAPUR GHAZIABAD Uttar Pradesh - 201010</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/FvVz6n496oQuNkmz6">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda53</div>
                            <div class="shopAddress"><p>GALI NO. 1 SADARPUR GHAZIABAD Uttar Pradesh - 201010</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/GA5LhrGwybKp69UK7">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda55</div>
                            <div class="shopAddress"><p>D / 105, SEC-2 VAISHALI GHAZIABAD Uttar Pradesh - 201010</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/QGZNdbtGmZn4CJRw8">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda56</div>
                            <div class="shopAddress"><p>A -195, S/F SHIVALIK COLONY NEW DELHI-17 SHIVALIK COLONY NEW DELHI Delhi - 1100</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/4Cfe8qJiDi3WGxUh7">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda60</div>
                            <div class="shopAddress"><p>SHOP NO. F-115 A KHANPUR NEW DELHI Delhi - 110062</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/EuqDsYu7gzs9B9Vt6">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda61</div>
                            <div class="shopAddress"><p>SHOP NO. D – 28/13, GROUND FLOOR VISHWAKARMA COLONY NEW DELHI Delhi - 110044</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/2oeT1zBZUJNqbzGW7">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda63</div>
                            <div class="shopAddress"><p>SHOP NO. 371/1 GROUND FLOOR, MITTAL CHOWK, PLOT NO. 2 PUL PEHLAD PUR NEW DELHI Delhi - 110044</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/NmTpiwwRsQbMXXfa6">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda64</div>
                            <div class="shopAddress"><p>PLOT NO. 213, J J COLONY MOTI BAGH SATYA NIKETAN NEW DELHI Delhi - 110021</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/jywGo5rgRLePtHZH8">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda66</div>
                            <div class="shopAddress"><p>SHOP NO. – 205, WARD NO. -3 MEHRAULI NEW DELHI Delhi - 110030</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/G9tQH75cTWjA2gC77">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda67</div>
                            <div class="shopAddress"><p>F-681A, GROUND FLOOR, BHOLA NATH BAGAR KOTLA MUBARAK NAGAR NEW DELHI Delhi - 110003</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/Uej3odHarhNzbSBf8">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda68</div>
                            <div class="shopAddress"><p>SHOP NO. 32, NEHRU NAGAR MARKET NEHRU NAGAR NEW DELHI Delhi - 110065</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/SjnNKziru581hcxs6">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda69</div>
                            <div class="shopAddress"><p>70/14, CHHURIA MOHALLA TUGHLKABAD NEW DELHI Delhi - 110044</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/vqJmgpJAVYffVtFU8">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda71</div>
                            <div class="shopAddress"><p>PROPERTY NO-59/1, SHOP NO-5 ASHOK NAGAR NEW DELHI Delhi - 110018</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/wHyubmJTGt4Pob7V8">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda72</div>
                            <div class="shopAddress"><p>11/5, SHOP NO-6 WEST PATEL NAGAR NEW DELHI Delhi - 110008</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/ygjXZy58AVt8C6Hg7">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda73</div>
                            <div class="shopAddress"><p>4803-4804, PAHARI DHIRAJ, GALI RANGREZAN BARA HINDU RAO DELHI Delhi - 110006</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/nh72NLGzrx7WiD2f8">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda75</div>
                            <div class="shopAddress"><p>A-32 PEERA GARHI NEW DELHI Delhi - 110087</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/a7mcPR5o1bRbh9Tn9">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda76</div>
                            <div class="shopAddress"><p>C-6/24 KESHAV PURAM DELHI Delhi - 110035</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/CvrJLd5WZ1cMGH6DA">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda77</div>
                            <div class="shopAddress"><p>13/22 GEETA COLONY DELHI Delhi - 110031</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/LBw9giMRoBLRSUu18">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda78</div>
                            <div class="shopAddress"><p>X-1247 RAJGARH COLONY DELHI Delhi - 110031</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/GzTk2MRUC34YF2vM6">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda80</div>
                            <div class="shopAddress"><p>FG-1/1A VIKAS PURI NEW DELHI Delhi - 110018</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/CC4XY2MLQNvNfqcRA">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda82</div>
                            <div class="shopAddress"><p>PROPERTY NO-261, POCKET DG-III, MIG VIKASPURI NEW DELHI Delhi - 110018</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/wQjEidzWbpTPKRs28">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda85</div>
                            <div class="shopAddress"><p>SHOP NO-3, GALI NO-8, BATLA HOUSE JAMIA NAGAR DELHI Delhi - 110025</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/BhPCQ3y9HD9Zb3ms6">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda86</div>
                            <div class="shopAddress"><p>SHOP NO-1, J-3/64, LGF KHIRKI EXTNSION DELHI Delhi - 110017</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/S5Myc8BCqp3GBcAy8">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda87</div>
                            <div class="shopAddress"><p>88A, SHOP NO-4, AMRITPURI, GARHI EAST OF KAILASH NEW DELHI Delhi - 110065</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://goo.gl/maps/tyxJyWqrxvx2nnr3A">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda4</div>
                            <div class="shopAddress"><p>S/O SANJEEV CHAUDHARY,G-507,GOVINDPURAM,GHAZIABAD</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://www.google.com/maps/search/S%2FO+SANJEEV+CHAUDHARY,G-507,GOVINDPURAM,GHAZIABAD/@28.6747885,77.4419849,17z/data=!3m1!4b1?authuser=0&amp;entry=ttu&amp;g_ep=EgoyMDI1MDUyOC4wIKXMDSoASAFQAw%3D%3D">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda5</div>
                            <div class="shopAddress"><p>S/O DAYA RAM,48,GALI NO.1,BHEEM NAGAR,GHAZIABAD</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://www.google.com/maps/search/S%2FO+DAYA+RAM,48,GALI+NO.1,BHEEM+NAGAR,GHAZIABAD/@28.6376139,77.4005686,17z/data=!3m1!4b1?authuser=0&amp;entry=ttu&amp;g_ep=EgoyMDI1MDUyOC4wIKXMDSoASAFQAw%3D%3D">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                                    <div class="col-md-6 col-lg-5 col-12 storeCard">
                        <div class="shopImg"><img src="{{ asset('storage/settings/01K7ABV559ZPMPFB43JK9WXGN9.png') }}" alt="image"></div>
                        <div class="shopNameDiv">
                            <div class="shopName">Ananda6</div>
                            <div class="shopAddress"><p>SHOOP NO.005,DELTA-1, GREATER NOIDA GAUTAM BUDDHA NAGAR</p></div>
                        </div>
                        <div class="shopContact">
                            <a href="https://www.google.com/maps/search/SHOOP+NO.005,DELTA-1,+GREATER+NOIDA+GAUTAM+BUDDHA+NAGAR/@28.4720023,77.503224,14z/data=!3m1!4b1?authuser=0&amp;entry=ttu&amp;g_ep=EgoyMDI1MDUyOC4wIKXMDSoASAFQAw%3D%3D">
                                <div class="shopContactIcon redColor"><span class="material-symbols-outlined">location_on</span></div>
                            </a>
                            <a href="tel:09582775555">
                                <div class="shopContactIcon greenColor"><span class="material-symbols-outlined">call</span></div>
                            </a>
                        </div>
                    </div>
                            </div>
        </div>
    </div>
</section>

 @endsection