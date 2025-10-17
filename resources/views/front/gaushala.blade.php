@extends('layouts.app')

@section('content')

    <section class="customBreadcrumb" style="background-image: url('{{ asset('storage/background-image.jpeg') }}') ">
        <div>Ananda Farms</div>
        <!-- <img src="https://ananda.in/uploads/6837e99aa0a5d.jpeg" alt=""> -->
    </section>

    

    <section class="cow-one py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <img src="{{ asset('storage/gaushala/67a8edee1f540.jpg') }}" alt="" class="img-fluid ">
                </div>
                <div class="col-lg-6">
                    <h4>Ananda Farms: A Heaven for Cattle Breeding and Nurturing</h4>
                    <p>Ananda Farm stands as a beacon of innovation and compassion in the realm of cattle breeding and protection. With a commitment to nurturing and safeguarding the welfare of its inhabitants, the gaushala currently houses 379 cows, primarily of the Gir and Sahiwal breeds, known for their high milk production and adaptability. In November 2023, Ananda Dairy took a significant step forward by signing a memorandum of understanding (MoU) with two Brazilian companies. This partnership aims to enhance cattle breeds and optimize animal feed production, utilizing advanced technology. The initiative is poised to empower farmers in Uttar Pradesh, helping them boost milk production sustainably.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="cow-video position-relative d-flex align-items-center justify-content-center">
        <video src="{{ asset('storage/gaushala/67bdbd311bfb3.mp4') }}" autoplay muted loop preload="metadata" playsinline></video>
        <div class="cow-text">
            <h2></h2>
            <p></p>
        </div>
    </section>


    <section class="cow-two py-5">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <h4>Ananda Farms: Symbol of Sustainability</h4>
                    <p>To maintain the freshness of the milk, Ananda Farms employs a series of best practices, including immediate cooling after extraction and maintaining stringent hygiene standards throughout the milking process. This commitment to quality ensures that consumers receive milk that is not only fresh but also safe and nutritious.
In terms of community impact, Ananda Farms supports approximately 50 local employees, providing jobs that are essential for the upkeep and management of the facility. This initiative not only contributes to local employment but also aims to develop a franchise model that will promote self-sustainability in the long run. By blending traditional values with modern practices, Ananda Farms is paving the way for a future where cattle and farmers thrive together in harmony.
</p>
                </div>

                <div class="col-lg-6">
                    <div class="multiply-images" style="display: flex; flex-wrap: wrap; gap: 10px;">
                        <img src="{{ asset('storage/gaushala/67b820df00b6d.jpg') }}" alt="" class="img-fluid" style="width: 34%; height: 152px; object-fit: cover; margin-right: 10px;"><img src="{{ asset('storage/gaushala/67b820df00b6d1.jpg') }}" alt="" class="img-fluid" style="width: 39%; height: 152px; object-fit: cover; margin-right: 10px;"><img src="{{ asset('storage/gaushala/67b820df00b6d2.jpg') }}" alt="" class="img-fluid" style="width: 48%; height: 185px; object-fit: cover; margin-right: 10px;"><img src="{{ asset('storage/gaushala/67b820df00b6d3.jpg') }}" alt="" class="img-fluid" style="width: 41%; height: 172px; object-fit: cover; margin-right: 10px;">                    </div>
                </div>




            </div>
        </div>
    </section>


    <section class="cow-one py-5">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <img src="{{ asset('storage/gaushala/67a9e99beb369.png') }}" alt="" class="img-fluid ">
                </div>

                <div class="col-lg-6">
                    <h4>Buy Ananda Noni Ghee</h4>
                    <p>Experience the rich, wholesome goodness of Ananda Noni Ghee, made from the finest quality milk sourced from our happy, free-grazing cows. Our cows are nurtured with love and care, feeding on naturally grown fodder, ensuring that every drop of ghee is pure and nutritious. Ananda Noni Ghee is not just a cooking ingredient; it's a source of health and vitality, packed with essential nutrients that support your well-being. Enjoy the rich flavor and aroma in your dishes while knowing that you are supporting ethical farming practices.                    </p>

                    <a href="https://linktr.ee/AnandKaro?fbclid=PAZXh0bgNhZW0CMTEAAaccPiUMaZgKM4pczdtRws3j6KfgApY9LnQAw6e3Ok42hp92X3VsWnaj0jMkLg_aem_b33aJdlIx-cO16lxvmLvcA" class="anadaCustomBtn">Buy Now</a>
                </div>


            </div>
        </div>
    </section>
            @endsection