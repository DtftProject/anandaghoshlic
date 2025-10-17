@extends('layouts.app')
@section('content')
<section class="customBreadcrumb" 
         style="background-image: url('{{ asset('storage/background-image.jpeg') }}')">
    <div>Product Category</div>
</section>


    <section class="product-grid-section category">
        <div class="container">
                        <div class="row">
                <div class="col-12">

                    <div class="row">
                          @foreach($categories as $category)
                            <div class="col-lg-3 col-md-6 col-12 mb-3">
                                <div class="product-new-box product-categories" style="background-image: url('{{ asset('storage/Subtract.png') }}');">
                                    <!-- <img src="https://ananda.in/uploads/68359c2dbcad5.png" alt="testimonial"> -->
                                    <a href="{{ route('front.products', $category->slug) }}">
                                        <img src="{{ asset('storage/' . $category->image) }}" alt="Product Image" onerror="this.onerror=null; this.src='{{ asset('storage/' . $category->image) }}';">
                                    </a>

                                    <a href="products3162.html?id=26"href="{{ route('front.products', $category->slug) }}" class="classic-btn recipeBtnMobile">
                                        <img src="{{ asset('storage/best-seller-arrow.png') }}" alt="">
                                    </a>
                                     <div class="product-new-text">
                                    <h5>{{ $category->name }}</h5>
                                    <p>{{ $category->description ?? '' }}</p>
                                </div>
                                </div>
                            </div>
                               @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

     @endsection