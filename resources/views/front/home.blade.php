@extends('layouts.app')

@section('content')
    {{-- ✅ Banner Section (dynamic) --}}
    <section id="banner">
        <div class="carousel">
            @foreach($banners as $banner)
                <div class="slide">
                    <img src="{{ asset('storage/banners/' . $banner->image) }}" alt="{{ $banner->title }}">
                    <div class="overlay">
                        <h2>{{ $banner->title }}</h2>
                        <p>{{ $banner->subtitle }}</p>
                        @if($banner->button_text && $banner->button_link)
                            <a href="{{ $banner->button_link }}" class="btn">{{ $banner->button_text }}</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
                <div class="container">
                    <div class="bd-features__item-wrapper pt-80 pb-10">
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-6">
                                <div class="bd-features__item text-center mb-60 aos-init aos-animate" data-aos="fade-right">
                                    <div class="bd-features__icon new">
                                        <img src="{{ asset('storage/icon1.jpg') }}" alt="Image Not Available">
                                    </div>
                                    <div class="bd-features__content">
                                        <h3>Purity of Thought</h3>
                                        <p>Pure thoughts, pure milk—Ananda delivers goodness in every drop!</p>
                                        <!-- <a class="customButton" href="#">Read More</a> -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-6">
                                <div class="bd-features__item text-center mb-60">
                                    <div class="bd-features__icon new">
                                        <img src="{{ asset('storage/icon1.jpg') }}" alt="Image Not Available">
                                    </div>
                                    <div class="bd-features__content">
                                        <h3>Purity of Action</h3>
                                        <p>Not just milk, but a commitment—Ananda ensures purity in every action!</p>
                                        <!-- <a class="customButton" href="#">Read More</a> -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-12">
                                <div class="bd-features__item text-center mb-60 aos-init aos-animate" data-aos="fade-left">
                                    <div class="bd-features__icon new">
                                        <img src="{{ asset('storage/icon1.jpg') }}" alt="Image Not Available">
                                    </div>
                                    <div class="bd-features__content">
                                        <h3>Purity of Deliverance</h3>
                                        <p>Pure in promise, pure in taste—Ananda delivers goodness without a waste!</p>
                                        <!-- <a class="customButton" href="#">Read More</a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    </section>
@endsection
