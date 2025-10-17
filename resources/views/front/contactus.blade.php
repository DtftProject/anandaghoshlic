 @extends('layouts.app')
 @section('content')
<section class="contactSection" style="background-image: url('{{ asset('storage/68148e7186b37.png') }}')">
        <div class="contactPage container">
            <div class="row">
                <div class="contactHeadContainer col-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
                    <div>
                        <div class="contactTitle">CONTACT US</div>
                        <div class="contactPara"></div>
                        <div class="line"></div>
                        <div class="contactAddressContainer">
                            <div class="contactAddressList">
                                <div class="contactIcon"><span class="material-symbols-outlined">
                                        location_on
                                    </span></div>
                                <div class="contactAddress">                      H-112, Sector 63 Rd, H Block, Sector 63, Noida, Uttar Pradesh 201301</div>
                            </div>
                            <div class="contactAddressList">
                                <div class="contactIcon"><span class="material-symbols-outlined">
                                        call
                                    </span></div>
                                <div class="contactAddress">
                                    <p class="m-0"><a href="tel:9582775555">9582775555</a>,
                                        <a href="tel:"></a>
                                    </p>
                                </div>
                            </div>

                            <div class="contactAddressList">
                                <div class="contactIcon"><span class="material-symbols-outlined">
                                        mail
                                    </span></div>
                                <div class="contactAddress">
                                    <p class="m-0"><a href="mailto:customercare@ananda.in">customercare@ananda.in</a></p>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="sigma_btn-custom mt-4" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            Become a Distributor
                        </button>

                        <a href="careers.html" class="sigma_btn-custom mt-4 ms-2">
                            Get Careers
                        </a>

                    </div>

                </div>
                <div class="contactInputContainer col-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
                  


                    <form id="contactFormContainer" method="POST" enctype="multipart/form-data" method="POST" 
      action="{{ route('front.contact.store') }}"  class="sigma_box box-lg m-0 mf_form_validate ajax_submit">
      @csrf                  
      <h1 class=" testimonialTitle mb-4">GET IN TOUCH</h1>
                        <div class="form-row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <i class="far fa-user"></i>
                                    <input id="contactInputTag" type="text" class="form-control transparent" placeholder="Name" name="name" value="" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <i class="far fa-phone"></i>
                                    <input id="contactInputTag" type="text" class="form-control transparent" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" placeholder="Phone Number" minlength="10" maxlength="12" name="phone" value="" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <i class="far fa-paperclip"></i>
                                    <input id="contactInputTag" type="text" class="form-control transparent" placeholder="Subject" name="subject" value="" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <i class="far fa-envelope"></i>
                                    <input id="contactInputTag" type="text" class="form-control transparent" placeholder="Email Address" name="email" value="" required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <textarea id="contactInputTag" name="message" class="form-control transparent" placeholder="Enter Message" rows="5" required></textarea>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <button type="submit" class="sigma_btn-custom d-block w-100" name="button"> Send <i class="far fa-arrow-right"></i> </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
 @endsection
