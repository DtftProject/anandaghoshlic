   @extends('layouts.app')
   @section('content')
  <!-- Welcome Section Start from here -->
   <section class="welcomeSection d-none">
      <div class="welcomeSectionBg">
         <div class="welcomeTitle">A warm welcome to Ananda</div>
         <div class="welcomePara">
            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Recusandae iste deleniti earum illo ea, quod
            alias pariatur error dolor voluptatibus.
         </div>
      </div>
   </section>


   
   
   <section class="customBreadcrumb" style="background-image: url('{{ asset('storage/background-image.jpeg') }}') ">
      <div>About Us</div>
      <!-- <img src="https://ananda.in/uploads/6837e8c5dd2b5.jpeg" alt=""> -->
   </section>

   
   




   <!-- About us section container start -->

   <section class="about-tab-section " style="margin-top: 0px ;padding:50px 0;">
      <div class="container">
         <div class="row align-items-start">

            <div class="col-lg-5">
               
               <div class="aboutImgContainer">
                  <div class="aboutImg">
                     <img src="{{ asset('storage/others/67a75f47995a9.png') }}"  alt="">
                  </div>
                  <div class="aboutImgTextContainer">
                     <div class="aboutImgDiv">
                        <div class="aboutImgTitle "><span class="counter-run" data-target="250000+">0</span></div>
                        <div class="aboutImgText">Farmers</div>
                     </div>
                     <div class="aboutImgDiv2">

                     </div>
                     <div class="aboutImgDiv3">
                        <div class="aboutImgTitle "><span class="counter-run" data-target="5000+">0</span></div>
                        <div class="aboutImgText">VLCs</div>
                     </div>
                  </div>
               </div>

            </div>

            

            <div class="col-lg-7 position-relative mobile-display">
               <ul class="nav nav-pills about-nav aos-init aos-animate" id="myTab" role="tablist" data-aos="fade-down" data-aos-duration="2000">
                                       <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-1" data-bs-toggle="tab" data-bs-target="#tab-content-1" type="button" role="tab" aria-controls="tab-content-1" aria-selected="true">
                           1989-1999                        </button>
                     </li>
                                       <li class="nav-item" role="presentation">
                        <button class="nav-link " id="tab-2" data-bs-toggle="tab" data-bs-target="#tab-content-2" type="button" role="tab" aria-controls="tab-content-2" aria-selected="false">
                           2000-2005                        </button>
                     </li>
                                       <li class="nav-item" role="presentation">
                        <button class="nav-link " id="tab-3" data-bs-toggle="tab" data-bs-target="#tab-content-3" type="button" role="tab" aria-controls="tab-content-3" aria-selected="false">
                           2005-2010                        </button>
                     </li>
                                       <li class="nav-item" role="presentation">
                        <button class="nav-link " id="tab-4" data-bs-toggle="tab" data-bs-target="#tab-content-4" type="button" role="tab" aria-controls="tab-content-4" aria-selected="false">
                           2010-2015                        </button>
                     </li>
                                       <li class="nav-item" role="presentation">
                        <button class="nav-link " id="tab-5" data-bs-toggle="tab" data-bs-target="#tab-content-5" type="button" role="tab" aria-controls="tab-content-5" aria-selected="false">
                           2015-2019                        </button>
                     </li>
                                       <li class="nav-item" role="presentation">
                        <button class="nav-link " id="tab-8" data-bs-toggle="tab" data-bs-target="#tab-content-8" type="button" role="tab" aria-controls="tab-content-8" aria-selected="false">
                           2019-2025                        </button>
                     </li>
                  
                  <div class="progress">
                     <div class="progress-bar " role="progressbar" style="width:16.66666666666667%;" id="progressBar"></div>
                  </div>
               </ul>
               



               <div class="tab-content about-tab aos-init aos-animate" id="myTabContent" data-aos="fade-up" data-aos-duration="2000">
                                       <div class="tab-pane show active" id="tab-content-1" role="tabpanel" aria-labelledby="tab-1" tabindex="0">
                        <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                        <h1 class="mb-4">Ananda group started from Siyana, Bulandshahar(UP) plant on 15th Nov 1989</h1>
                        <p class="mb-4">It all began with our Siyana factory in Bulandshahr in 1989, when the company was set up by our visionary Chairman, Dr. Radhey Shyam Dixit, during Phase-III of Operation Flood, which is also known as the White Revolution of India. The success of Operation Flood is also known to have made India the largest milk-producing country in the world. Ananda started its journey from Siyana Factory on 15th Nov 1989 and Birth Date of “Ananda Group”</p>

                     </div>
                                       <div class="tab-pane fade" id="tab-content-2" role="tabpanel" aria-labelledby="tab-2" tabindex="0">
                        <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                        <h1 class="mb-4">Ananda retail business</h1>
                        <p class="mb-4"> Incorporation of Ananda Agro Retail Business came on 8th July 2003 and incorporation date of Ananda Dairy Foods P. Ltd came on 27th July 2004</p>

                     </div>
                                       <div class="tab-pane fade" id="tab-content-3" role="tabpanel" aria-labelledby="tab-3" tabindex="0">
                        <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                        <h1 class="mb-4">Ananda on a growth ladder</h1>
                        <p class="mb-4">For FY 2007-2008, we achieved a turnover of 100 Cr. This was after the Birth of the “Dairy India” Brand and the takeover of Dairy India P. Ltd in 2008. Ananda Dairy achieved 200 Cr Turnover in FY 2009-10</p>

                     </div>
                                       <div class="tab-pane fade" id="tab-content-4" role="tabpanel" aria-labelledby="tab-4" tabindex="0">
                        <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                        <h1 class="mb-4">Launched Ananda Express Paneer Salesforce in Delhi/NCR</h1>
                        <p class="mb-4">Ananda achieved 300 Cr Turnover in FY 2011-12. We launched Ananda Express Paneer Salesforce in Delhi/NCR on 1st June 2012. The Birth of the “G+” Brand happened especially for Retail Business on 10th Sept 2012. We launched product “T20”, especially for the Tea segment in Sept 2012. 2014 marked the launch of Ananda Express in Lucknow City. In FY 2013-14, we achieved a turnover of 700 Cr.</p>

                     </div>
                                       <div class="tab-pane fade" id="tab-content-5" role="tabpanel" aria-labelledby="tab-5" tabindex="0">
                        <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                        <h1 class="mb-4">Ananda Foundation &amp; Nanda Cattle Feed Plant</h1>
                        <p class="mb-4">We reached a new milestone in 2017 by manufacturing and supplying over 50 products, and our well-monitored milk-processing centers have increased their capacity to handle 16 lakh liters of milk per day. With over 10 lakh liters per day of milk collected from more than 2.5 lakh farmers in more than 5000 village societies, we cater to the dairy needs of our increasing client base. We have 32 chilling centres that ensure that milk is kept safe for a long time before it goes to the nearest processing centre.

Over the years, we’ve launched an ever-growing range of initiatives to source sustainable supplies of fresh, pure, and nutritious products directly from the farm – a sentiment close to Ananda Group’s heart. Ananda Group Turnover in FY 2017-18 is worth 1725 Crore.</p>

                     </div>
                                       <div class="tab-pane fade" id="tab-content-8" role="tabpanel" aria-labelledby="tab-8" tabindex="0">
                        <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                        <h1 class="mb-4">Guinness World Record</h1>
                        <p class="mb-4">In 2025, Ananda created history by achieving Guinness World Record in making the world's largest paneer slab. In 2023, Ananda Dairy was honored with the &quot;Best Quality Dairy Products&quot; award at the Global Achievement Awards organized by Topnotch Foundation.  Ananda Dairy inaugurated its fifth milk processing plant in Raebareli, Uttar Pradesh, enhancing its production capacity. </p>

                     </div>
                                 </div>

              

            </div>

            <div class="col-lg-7 about-tab web-display">
                        <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                        <h1 class="mb-4">Milk</h1>
                        <p class="mb-4">Ananda Dairy is a pioneering name in the dairy industry with over three decades of excellence. Ananda Dairy has been at the forefront of providing premium dairy products that resonate with quality and freshness. With a diverse portfolio comprising over 100+ SKUs, we offer a comprehensive range of dairy products spanning across various categories including fresh, ambient and frozen dairy items. Driven by a commitment to quality and innovation, Ananda Dairy has garnered widespread recognition and trust across India, boasting a pan-India footprint that reaches every corner of the nation.</p>
            </div>
            

         </div>
      </div>
   </section>

   <!-- About us section container end -->

   <!--<section class="dagar-section py-5 web-display">
      <div class="container">
         <div class="row">
            <div class="col-12 position-relative">
               <div class="dagar-bg">
               
                                       <div class="dagar-text">
                        <h2>1989-1999</h2>
                        <h4>Ananda group started from Siyana, Bulandshahar(UP) plant on 15th Nov 1989</h4>
                        <p>It all began with our Siyana factory in Bulandshahr in 1989, when the company was set up by our visionary Chairman, Dr. Radhey Shyam Dixit, during Phase-III of Operation Flood, which is also known as the White Revolution of India. The success of Operation Flood is also known to have made India the largest milk-producing country in the world. Ananda started its journey from Siyana Factory on 15th Nov 1989 and Birth Date of “Ananda Group”</p>
                     </div>
                                          <div class="dagar-text">
                        <h2>2000-2005</h2>
                        <h4>Ananda retail business</h4>
                        <p> Incorporation of Ananda Agro Retail Business came on 8th July 2003 and incorporation date of Ananda Dairy Foods P. Ltd came on 27th July 2004</p>
                     </div>
                                          <div class="dagar-text">
                        <h2>2005-2010</h2>
                        <h4>Ananda on a growth ladder</h4>
                        <p>For FY 2007-2008, we achieved a turnover of 100 Cr. This was after the Birth of the “Dairy India” Brand and the takeover of Dairy India P. Ltd in 2008. Ananda Dairy achieved 200 Cr Turnover in FY 2009-10</p>
                     </div>
                                          <div class="dagar-text">
                        <h2>2010-2015</h2>
                        <h4>Launched Ananda Express Paneer Salesforce in Delhi/NCR</h4>
                        <p>Ananda achieved 300 Cr Turnover in FY 2011-12. We launched Ananda Express Paneer Salesforce in Delhi/NCR on 1st June 2012. The Birth of the “G+” Brand happened especially for Retail Business on 10th Sept 2012. We launched product “T20”, especially for the Tea segment in Sept 2012. 2014 marked the launch of Ananda Express in Lucknow City. In FY 2013-14, we achieved a turnover of 700 Cr.</p>
                     </div>
                                          <div class="dagar-text">
                        <h2>2015-2019</h2>
                        <h4>Ananda Foundation &amp; Nanda Cattle Feed Plant</h4>
                        <p>We reached a new milestone in 2017 by manufacturing and supplying over 50 products, and our well-monitored milk-processing centers have increased their capacity to handle 16 lakh liters of milk per day. With over 10 lakh liters per day of milk collected from more than 2.5 lakh farmers in more than 5000 village societies, we cater to the dairy needs of our increasing client base. We have 32 chilling centres that ensure that milk is kept safe for a long time before it goes to the nearest processing centre.

Over the years, we’ve launched an ever-growing range of initiatives to source sustainable supplies of fresh, pure, and nutritious products directly from the farm – a sentiment close to Ananda Group’s heart. Ananda Group Turnover in FY 2017-18 is worth 1725 Crore.</p>
                     </div>
                                          <div class="dagar-text">
                        <h2>2019-2025</h2>
                        <h4>Guinness World Record</h4>
                        <p>In 2025, Ananda created history by achieving Guinness World Record in making the world's largest paneer slab. In 2023, Ananda Dairy was honored with the &quot;Best Quality Dairy Products&quot; award at the Global Achievement Awards organized by Topnotch Foundation.  Ananda Dairy inaugurated its fifth milk processing plant in Raebareli, Uttar Pradesh, enhancing its production capacity. </p>
                     </div>
                                          
               </div>
               <div class="dagar-truck-img">
                        <img src="https://developmentalphawizz.com/ananda/uploads/truck-top.png" alt="">
                     </div>
            </div>
         </div>
      </div>
   </section>-->


   <!-- <section class="road-section">
      
            <div class="col-12 position-relative">
            <img src="https://developmentalphawizz.com/ananda/uploads/road-dagar-new.png" alt="" class="side-road">
            <div id="popover-container">
               

               
                              <button type="button" class="point-btn float" data-bs-toggle="popover" data-bs-trigger="focus" title="Ananda group started from Siyana, Bulandshahar(UP) plant on 15th Nov 1989" data-bs-content="It all began with our Siyana factory in Bulandshahr in 1989, when the company was set up by our visionary Chairman, Dr. Radhey Shyam Dixit, during Phase-III of Operation Flood, which is also known as the White Revolution of India. The success of Operation Flood is also known to have made India the largest milk-producing country in the world. Ananda started its journey from Siyana Factory on 15th Nov 1989 and Birth Date of “Ananda Group”">1989-1999</button>
                              <button type="button" class="point-btn float" data-bs-toggle="popover" data-bs-trigger="focus" title="Ananda retail business" data-bs-content=" Incorporation of Ananda Agro Retail Business came on 8th July 2003 and incorporation date of Ananda Dairy Foods P. Ltd came on 27th July 2004">2000-2005</button>
                              <button type="button" class="point-btn float" data-bs-toggle="popover" data-bs-trigger="focus" title="Ananda on a growth ladder" data-bs-content="For FY 2007-2008, we achieved a turnover of 100 Cr. This was after the Birth of the “Dairy India” Brand and the takeover of Dairy India P. Ltd in 2008. Ananda Dairy achieved 200 Cr Turnover in FY 2009-10">2005-2010</button>
                              <button type="button" class="point-btn float" data-bs-toggle="popover" data-bs-trigger="focus" title="Launched Ananda Express Paneer Salesforce in Delhi/NCR" data-bs-content="Ananda achieved 300 Cr Turnover in FY 2011-12. We launched Ananda Express Paneer Salesforce in Delhi/NCR on 1st June 2012. The Birth of the “G+” Brand happened especially for Retail Business on 10th Sept 2012. We launched product “T20”, especially for the Tea segment in Sept 2012. 2014 marked the launch of Ananda Express in Lucknow City. In FY 2013-14, we achieved a turnover of 700 Cr.">2010-2015</button>
                              <button type="button" class="point-btn float" data-bs-toggle="popover" data-bs-trigger="focus" title="Ananda Foundation &amp; Nanda Cattle Feed Plant" data-bs-content="We reached a new milestone in 2017 by manufacturing and supplying over 50 products, and our well-monitored milk-processing centers have increased their capacity to handle 16 lakh liters of milk per day. With over 10 lakh liters per day of milk collected from more than 2.5 lakh farmers in more than 5000 village societies, we cater to the dairy needs of our increasing client base. We have 32 chilling centres that ensure that milk is kept safe for a long time before it goes to the nearest processing centre.

Over the years, we’ve launched an ever-growing range of initiatives to source sustainable supplies of fresh, pure, and nutritious products directly from the farm – a sentiment close to Ananda Group’s heart. Ananda Group Turnover in FY 2017-18 is worth 1725 Crore.">2015-2019</button>
                              <button type="button" class="point-btn float" data-bs-toggle="popover" data-bs-trigger="focus" title="Guinness World Record" data-bs-content="In 2025, Ananda created history by achieving Guinness World Record in making the world's largest paneer slab. In 2023, Ananda Dairy was honored with the &quot;Best Quality Dairy Products&quot; award at the Global Achievement Awards organized by Topnotch Foundation.  Ananda Dairy inaugurated its fifth milk processing plant in Raebareli, Uttar Pradesh, enhancing its production capacity. ">2019-2025</button>
                              
            </div>
               
            </div>
        
   </section> -->


<section class="road-map-new py-4">
   <div class="container">
   <div class="row">
      <div class="col">
         <div class="main-timeline">
         
         
            <div class="timeline">
               <a href="#" class="timeline-content">
                  <span class="timeline-year">1989-1999</span>
                  
                  <div class="content">
                  <h3 class="title">
                     <div class="mobile-date">
                        1989-1999                     </div>   
                  Ananda group started from Siyana, Bulandshahar(UP) plant on 15th Nov 1989</h3>
                  <p class="description">
                     It all began with our Siyana factory in Bulandshahr in 1989, when the company was set up by our visionary Chairman, Dr. Radhey Shyam Dixit, during Phase-III of Operation Flood, which is also known as the White Revolution of India. The success of Operation Flood is also known to have made India the largest milk-producing country in the world. Ananda started its journey from Siyana Factory on 15th Nov 1989 and Birth Date of “Ananda Group”                  </p>
                  </div>
               </a>
            </div>
            
            
            <div class="timeline">
               <a href="#" class="timeline-content">
                  <span class="timeline-year">2000-2005</span>
                  
                  <div class="content">
                  <h3 class="title">
                     <div class="mobile-date">
                        2000-2005                     </div>   
                  Ananda retail business</h3>
                  <p class="description">
                      Incorporation of Ananda Agro Retail Business came on 8th July 2003 and incorporation date of Ananda Dairy Foods P. Ltd came on 27th July 2004                  </p>
                  </div>
               </a>
            </div>
            
            
            <div class="timeline">
               <a href="#" class="timeline-content">
                  <span class="timeline-year">2005-2010</span>
                  
                  <div class="content">
                  <h3 class="title">
                     <div class="mobile-date">
                        2005-2010                     </div>   
                  Ananda on a growth ladder</h3>
                  <p class="description">
                     For FY 2007-2008, we achieved a turnover of 100 Cr. This was after the Birth of the “Dairy India” Brand and the takeover of Dairy India P. Ltd in 2008. Ananda Dairy achieved 200 Cr Turnover in FY 2009-10                  </p>
                  </div>
               </a>
            </div>
            
            
            <div class="timeline">
               <a href="#" class="timeline-content">
                  <span class="timeline-year">2010-2015</span>
                  
                  <div class="content">
                  <h3 class="title">
                     <div class="mobile-date">
                        2010-2015                     </div>   
                  Launched Ananda Express Paneer Salesforce in Delhi/NCR</h3>
                  <p class="description">
                     Ananda achieved 300 Cr Turnover in FY 2011-12. We launched Ananda Express Paneer Salesforce in Delhi/NCR on 1st June 2012. The Birth of the “G+” Brand happened especially for Retail Business on 10th Sept 2012. We launched product “T20”, especially for the Tea segment in Sept 2012. 2014 marked the launch of Ananda Express in Lucknow City. In FY 2013-14, we achieved a turnover of 700 Cr.                  </p>
                  </div>
               </a>
            </div>
            
            
            <div class="timeline">
               <a href="#" class="timeline-content">
                  <span class="timeline-year">2015-2019</span>
                  
                  <div class="content">
                  <h3 class="title">
                     <div class="mobile-date">
                        2015-2019                     </div>   
                  Ananda Foundation &amp; Nanda Cattle Feed Plant</h3>
                  <p class="description">
                     We reached a new milestone in 2017 by manufacturing and supplying over 50 products, and our well-monitored milk-processing centers have increased their capacity to handle 16 lakh liters of milk per day. With over 10 lakh liters per day of milk collected from more than 2.5 lakh farmers in more than 5000 village societies, we cater to the dairy needs of our increasing client base. We have 32 chilling centres that ensure that milk is kept safe for a long time before it goes to the nearest processing centre.

Over the years, we’ve launched an ever-growing range of initiatives to source sustainable supplies of fresh, pure, and nutritious products directly from the farm – a sentiment close to Ananda Group’s heart. Ananda Group Turnover in FY 2017-18 is worth 1725 Crore.                  </p>
                  </div>
               </a>
            </div>
            
            
            <div class="timeline">
               <a href="#" class="timeline-content">
                  <span class="timeline-year">2019-2025</span>
                  
                  <div class="content">
                  <h3 class="title">
                     <div class="mobile-date">
                        2019-2025                     </div>   
                  Guinness World Record</h3>
                  <p class="description">
                     In 2025, Ananda created history by achieving Guinness World Record in making the world's largest paneer slab. In 2023, Ananda Dairy was honored with the &quot;Best Quality Dairy Products&quot; award at the Global Achievement Awards organized by Topnotch Foundation.  Ananda Dairy inaugurated its fifth milk processing plant in Raebareli, Uttar Pradesh, enhancing its production capacity.                   </p>
                  </div>
               </a>
            </div>
            
                     </div>
      </div>
   </div>
   </div>    
</section>






   <!--<div class="roadmap-container">
    <div class="road"></div>
    
    

    
               <div class="milestone milestone-1">
            <div class="icon">1989-1999</div>
            <div class="text">
               Ananda group started from Siyana, Bulandshahar(UP) plant on 15th Nov 1989            </div>
         </div>
               <div class="milestone milestone-2">
            <div class="icon">2000-2005</div>
            <div class="text">
               Ananda retail business            </div>
         </div>
               <div class="milestone milestone-3">
            <div class="icon">2005-2010</div>
            <div class="text">
               Ananda on a growth ladder            </div>
         </div>
               <div class="milestone milestone-4">
            <div class="icon">2010-2015</div>
            <div class="text">
               Launched Ananda Express Paneer Salesforce in Delhi/NCR            </div>
         </div>
               <div class="milestone milestone-5">
            <div class="icon">2015-2019</div>
            <div class="text">
               Ananda Foundation &amp; Nanda Cattle Feed Plant            </div>
         </div>
               <div class="milestone milestone-8">
            <div class="icon">2019-2025</div>
            <div class="text">
               Guinness World Record            </div>
         </div>
       
</div>-->





   <!-- CHAIRMAN SECTION START HERE -->


   <section class="chairman-new-section">
      <div class="chairmanSecttion">
         <div class="container chairmanContainer">
            <div class="chairmanImg col-lg-6">
               <img src="{{ asset('storage/people/67a97d7ad8c9a.png') }}" alt="chairman">
               <img class="anandaChairmImg d-none" src="../../developmentalphawizz.com/ananda/ananda-template-2/assets/img/charo-3.html" alt="Image Not Available">
            </div>
            <div class="chairmanHead col-lg-6">
               <div class="chairmanTitle">Chairman's Message  </div>
               <div class="chairmanParaContainer">
                  <div class="chairmanPara"><p><strong>From humble beginnings to a distinctive position in the market, Ananda leads by example. A warm welcome to Ananda! Embarking on a journey of success requires leadership, preparedness, foresight, and strategy—essential elements that pave the way for growth and high-quality operations.</strong></p><p><strong>In the dairy industry, every drop of milk acts as a pivotal force, tilting the balance of life toward health and fitness. Ananda is committed to offering consumers pure milk, ensuring that each drop reflects our dedication to quality. As the dairy industry has evolved in India, so have the standards of production, and Ananda remains at the forefront by sticking to the principles of purity and using 100% natural ingredients.</strong></p><p><strong>Ananda doesn’t just focus on quality products; it is also dedicated to the greater good. By creating employment opportunities and supporting local farmers, Ananda fosters community development and sustainability. This commitment not only strengthens the local economy but also ensures that the milk supplied is sourced ethically and responsibly.</strong><br>&nbsp;</p><h2><br><strong>Dr. Radhey Shyam Dixit</strong></h2></div>

               </div>
               <div class="chairmanBtn"><a class="customButton d-none" href="contact_us.html">GET IN TOUCH</a></div>
            </div>
         </div>
      </div>
   </section>

   <section class="chairman-new-section bacche">
      <div class="chairmanSecttion">
         <div class="container chairmanContainer">
            <div class="section-title text-center col-12">
               <h4 class="title black">From the Director's Desk</h4>
            </div>

                           <div class="chairmanImg col-lg-4">
                  <img src="{{ asset('storage/people/67a97da26203c.png') }}" alt="chairman">
                  <div class="chairmanTitle">Mr. Rahul Dixit  – Director</div>
                  <div class="chairmanParaContainer">
                     <div class="chairmanPara">
                        <p>   Our deep-seated farming heritage has been combined with leading edge dairy processing technology over the years, with a focus on adding value through innovation.
We endeavor to be one of the most competitive companies in the dairy industry, with an emphasis on efficiency in operations and development of new products. Continued customer trust is the driving force and our strength.</p>
                     </div>

                  </div>
               </div>

                              <div class="chairmanImg col-lg-4">
                  <img src="{{ asset('storage/people/67a97d9288428.png') }}" alt="chairman">
                  <div class="chairmanTitle">Mr. Suraj Dixit  – Director</div>
                  <div class="chairmanParaContainer">
                     <div class="chairmanPara">
                        <p>        We at Ananda Dairy are a devoted, dedicated, and motivated workforce trained to ensure procurement of good quality milk, manufacturing and supply of milk & milk products consistently that conform contractual and legal requirements to achieve the highest level of customer satisfaction.</p>
                     </div>

                  </div>
               </div>

                              <div class="chairmanImg col-lg-4">
                  <img src="{{ asset('storage/people/67b81dce06181.png') }}" alt="chairman">
                  <div class="chairmanTitle">Ms. Sunita Dixit – Director</div>
                  <div class="chairmanParaContainer">
                     <div class="chairmanPara">
                        <p>At Ananda Dairy, our journey has always been guided by a deep commitment to quality, innovation, and the well-being of our consumers. Over the years, we have produced dairy products and nurtured a bond of trust and excellence with millions of households.</p>
                     </div>

                  </div>
               </div>

               
         </div>
      </div>
   </section>

   <section class="chairman-new-section bacche">
      <div class="chairmanSecttion">
         <div class="container chairmanContainer">
            <div class="section-title text-center col-12">
               <h4 class="title black">From the Independent Director's Desk</h4>
            </div>

                           <div class="chairmanImg col-lg-4">
                  <img src="{{ asset('storage/people/68246597a96b4.jpg') }}" alt="chairman">
                  <div class="chairmanTitle">Mr. Tarun Shridhar – Independent Director</div>
                  <div class="chairmanParaContainer">
                     <div class="chairmanPara">
                        <p>I see Ananda not just as a dairy company, but as a movement — one that has the potential to reshape how India nourishes itself while uplifting the very hands that make it possible.</p>
                     </div>

                  </div>
               </div>

                              <div class="chairmanImg col-lg-4">
                  <img src="{{ asset('storage/people/68246657432ee.jpg') }}" alt="chairman">
                  <div class="chairmanTitle">Mr. K.M.L. Pathak – Independent Director</div>
                  <div class="chairmanParaContainer">
                     <div class="chairmanPara">
                        <p>   As an Independent Director, I have the privilege of witnessing firsthand the values that drive this organization — integrity, innovation, and inclusivity. Our journey is not merely about delivering quality dairy products but nurturing livelihoods.</p>
                     </div>

                  </div>
               </div>

                              <div class="chairmanImg col-lg-4">
                  <img src="{{ asset('storage/people/68355a89af426.jpg') }}" alt="chairman">
                  <div class="chairmanTitle">Dr. Poonam Malakondaiah – Independent Director</div>
                  <div class="chairmanParaContainer">
                     <div class="chairmanPara">
                        <p> Ananda stands at a powerful intersection — where rural livelihoods meet modern innovation, where age-old practices evolve through technology, and where every drop of milk tells a story of care, dignity, and responsibility.</p>
                     </div>

                  </div>
               </div>

               
         </div>
      </div>
   </section>

   <!-- CHAIRMAN SECTION END HERE -->



   <!-- Testimonial Section start from here -->


   <section class="testimonial-section d-none">
      <div class="container">
         <div class="section-title text-center">
            <p class="subtitle">About</p>
            <h4 class="title black">Testimonials</h4>
         </div>
         <div class="row">
            <div class="col-12">
               <!-- Swiper -->
               <div class="swiper testimonialSwiper">
                  <div class="swiper-wrapper">
                     
                        <div class="swiper-slide">
                           <div class="testimonialSlider">
                              <div class="testimonialhead">
                                 <div class="userImg"><img src="images/67a97da26203c.png"
                                       alt=""></div>
                                 <div class="userNameDiv">
                                    <div class="userPosition">Director</div>
                                    <div class="userName">Mr. Rahul Dixit </div>
                                 </div>
                              </div>
                              <div class="testimonialPara">
                                    Our deep-seated farming heritage has been combined with leading edge dairy processing technology over the years, with a focus on adding value through innovation.
We endeavor to be one of the most competitive companies in the dairy industry, with an emphasis on efficiency in operations and development of new products. Continued customer trust is the driving force and our strength.                              </div>
                           </div>
                        </div>



                     
                        <div class="swiper-slide">
                           <div class="testimonialSlider">
                              <div class="testimonialhead">
                                 <div class="userImg"><img src="images/67a97d9288428.png"
                                       alt=""></div>
                                 <div class="userNameDiv">
                                    <div class="userPosition">Director</div>
                                    <div class="userName">Mr. Suraj Dixit </div>
                                 </div>
                              </div>
                              <div class="testimonialPara">
                                         We at Ananda Dairy are a devoted, dedicated, and motivated workforce trained to ensure procurement of good quality milk, manufacturing and supply of milk & milk products consistently that conform contractual and legal requirements to achieve the highest level of customer satisfaction.                              </div>
                           </div>
                        </div>



                     
                        <div class="swiper-slide">
                           <div class="testimonialSlider">
                              <div class="testimonialhead">
                                 <div class="userImg"><img src="images/67b81dce06181.png"
                                       alt=""></div>
                                 <div class="userNameDiv">
                                    <div class="userPosition">Director</div>
                                    <div class="userName">Ms. Sunita Dixit</div>
                                 </div>
                              </div>
                              <div class="testimonialPara">
                                 At Ananda Dairy, our journey has always been guided by a deep commitment to quality, innovation, and the well-being of our consumers. Over the years, we have produced dairy products and nurtured a bond of trust and excellence with millions of households.                              </div>
                           </div>
                        </div>



                                       </div>
                  <div class="swiper-pagination"></div>
               </div>
            </div>
         </div>

      </div>
   </section>

   <!-- Teammebers Section -->

   <section class="testimonial-section d-none">
      <div class="container">
         <div class="section-title text-center">
            <p class="subtitle">About</p>
            <h4 class="title black">Team Members</h4>
         </div>
         <div class="row">
            <div class="col-12">
               <!-- Swiper -->
               <div class="swiper testimonialSwiper">
                  <div class="swiper-wrapper">
                     
                        <div class="swiper-slide">
                           <div class="testimonialSlider">
                              <div class="testimonialhead">
                                 <div class="userImg"><img src="images/67a97da26203c.png"
                                       alt=""></div>
                                 <div class="userNameDiv">
                                    <div class="userPosition">Director</div>
                                    <div class="userName">Mr. Rahul Dixit </div>
                                 </div>
                              </div>
                              <div class="testimonialPara">
                                    Our deep-seated farming heritage has been combined with leading edge dairy processing technology over the years, with a focus on adding value through innovation.
We endeavor to be one of the most competitive companies in the dairy industry, with an emphasis on efficiency in operations and development of new products. Continued customer trust is the driving force and our strength.                              </div>
                           </div>
                        </div>



                     
                        <div class="swiper-slide">
                           <div class="testimonialSlider">
                              <div class="testimonialhead">
                                 <div class="userImg"><img src="images/67a97d9288428.png"
                                       alt=""></div>
                                 <div class="userNameDiv">
                                    <div class="userPosition">Director</div>
                                    <div class="userName">Mr. Suraj Dixit </div>
                                 </div>
                              </div>
                              <div class="testimonialPara">
                                         We at Ananda Dairy are a devoted, dedicated, and motivated workforce trained to ensure procurement of good quality milk, manufacturing and supply of milk & milk products consistently that conform contractual and legal requirements to achieve the highest level of customer satisfaction.                              </div>
                           </div>
                        </div>



                     
                        <div class="swiper-slide">
                           <div class="testimonialSlider">
                              <div class="testimonialhead">
                                 <div class="userImg"><img src="images/67b81dce06181.png"
                                       alt=""></div>
                                 <div class="userNameDiv">
                                    <div class="userPosition">Director</div>
                                    <div class="userName">Ms. Sunita Dixit</div>
                                 </div>
                              </div>
                              <div class="testimonialPara">
                                 At Ananda Dairy, our journey has always been guided by a deep commitment to quality, innovation, and the well-being of our consumers. Over the years, we have produced dairy products and nurtured a bond of trust and excellence with millions of households.                              </div>
                           </div>
                        </div>



                                       </div>
                  <div class="swiper-pagination"></div>
               </div>
            </div>
         </div>

      </div>
   </section>


   <!-- QUALITY SECTION START HERE -->

   <section class="qualitySection">
      <div class="container qualityContainer">
         <div class="qualityImg"><img src="{{ asset('storage/others/66fa59b43c4c4.png') }}" alt=""></div>
         <div class="qualityHeadText">
            <div class="qualityTitle">Quality Policy  </div>
            <div class="qualityPara">At Ananda Dairy, we are dedicated to delivering the highest quality milk and dairy products, ensuring excellence at every stage of our operations. Our quality policy is rooted in a holistic approach that prioritizes the well-being of our stakeholders, including farmers, employees, customers, and the community.
 
Key Principles:
 
1. Stakeholder Engagement: We believe that quality is a collective responsibility. We actively engage with our farmers, suppliers, and customers to understand their needs and expectations, fostering a collaborative environment that promotes shared success.
 
2. Employee Empowerment: Our employees are the backbone of our organization. We invest in their training and development, encouraging a culture of continuous improvement and innovation. Their expertise and commitment are essential to maintaining our high standards.
 
3. Sustainable Practices: We are committed to sustainable dairy farming practices that benefit not only our business but also the environment and local communities. By focusing on eco-friendly methods, we aim to minimize our ecological footprint while maximizing the health and well-being of our livestock.
 
4. Holistic Approach: Profit maximization is not our sole objective; instead, we prioritize the overall health and sustainability of our operations. Our holistic approach considers the social, economic, and environmental aspects of dairy farming, ensuring that our practices are beneficial for all involved.
 
5. Benefit Schemes: We implement various benefit schemes for our farmers and employees, ensuring fair compensation and incentives that recognize their hard work. By supporting their growth and well-being, we enhance the quality of our products and services.
 
Continuous Improvement
 
We are committed to continually reviewing and improving our processes, products, and services. Through regular assessments and feedback from our stakeholders, we strive to enhance our quality standards and ensure that Ananda Dairy remains a trusted name in the industry.
 
By adhering to this quality policy, Ananda Dairy aims to set the benchmark for excellence in dairy farming while fostering a community of trust, collaboration, and sustainable growth. Together, we can build a future that benefits everyone involved in our journey.
</div>
         </div>
      </div>
   </section>
   <!-- QUALITY SECTION START HERE -->

   <section class="qualitySection">
      <div class="container qualityContainer qualityLightBg">
         <div class="qualityHeadText">
            <div class="qualityTitle">Vision Statement </div>
            <div class="qualityPara">Our vision is to transform the dairy and food industry into a beacon of joy and empowerment for all. We aim to lead through relentless innovation and sustainable practices, nurturing our communities and protecting our planet. Together, we will create a future where every sip and bite not only delights consumers but also inspires meaningful change for generations to come.
</div>
         </div>
         <div class="qualityImg"><img src="{{ asset('storage/others/66fa51f2cabc3.jpg') }}" alt=""></div>
      </div>
   </section>
   <!-- QUALITY SECTION START HERE -->

   <section class="qualitySection pb-5">
      <div class="container qualityContainer">
         <div class="qualityImg"><img src="{{ asset('storage/others/66eedb1e49c41.jpg') }}" alt=""></div>
         <div class="qualityHeadText">
            <div class="qualityTitle">Mision Statement</div>
            <div class="qualityPara">We are devoted to connecting with the farmers who pour their hearts into producing fresh milk, aiming for a turnover of 10,000 crores by FY 2030. This journey is about more than growth; it’s about uplifting our communities and celebrating the stories of dedication and hope behind every drop of milk. Your support makes this dream a reality.</div>
         </div>
      </div>
   </section>

            @endsection