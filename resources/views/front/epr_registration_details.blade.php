@extends('layouts.app')

@section('content')
     <section class="customBreadcrumb" style="background-image:  url('{{ asset('storage/background-image.jpeg') }}') ">
            <div>EPR Registration Details</div>
            <!-- <img src="https://ananda.in/uploads/6837eefd6bf01.jpeg" alt=""> -->
        </section>
<div class="container my-5">
    @if($details->count())
        <div class="container">
            <div class="storeCardContainer">
                <div class="row gap30">
                  @foreach ($details as $key => $detail)
                        <div class="col-md-6 col-lg-5 col-12 storeCard">
                                    <div class="shopNameDiv">
                                        <div class="shopName">{{ $detail->name }}</div>
                                        <div class="licNo">Packaging Material: {{ $detail->packaging_material }}</div>
                                        <div class="licNo">Registration Number: {{ $detail->registration_number }}</div>
                                        <div class="licNo">EPR Registration Number: {{ $detail->epr_registration_number }}</div>
                                        <div class="licNo">Category of Plastic Packaging: {{ $detail->category_of_plastic_packaging }}</div>
                                        <div class="licNo">Thickness: {{ $detail->thickness }}</div>
                                        <div class="licNo">Reg. No. of Compostable/Biodegradable Plastic: {{ $detail->reg_no_of_compostable_biodegradable_plastic }}</div>
                                    </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>    
    @else
        <p class="text-center">No registration details found.</p>
    @endif
</div>
@endsection
