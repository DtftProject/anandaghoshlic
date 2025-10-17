         @extends('layouts.app')
         @section('content')
    <section class="customBreadcrumb" style="background-image: url('{{ asset('storage/background-image.jpeg') }}') ">
        <div>Gallery</div>
        <!-- <img src="https://ananda.in/uploads/6837ef0c52bb9.jpeg" alt=""> -->
    </section>



   <!-- partial -->

   <!-- Categories Start -->
      <div class="section section-padding">
            <div class="container">
                <div class="row">
                     @forelse($galleries as $gallery)
                        <div class="col-lg-4">
                            <a href="{{ asset('storage/'.$gallery->image) }}"  data-lightbox="gallery" data-title="Award from honorable Minister ">
                                <img src="{{ asset('storage/'.$gallery->image) }}"alt="Image" style="width:100%; margin-bottom:10px;">
                            </a>
                        </div>
                    @empty
                        <p>No portfolio categories found.</p>
                    @endforelse
                </div>
            </div>
        </div>
   <!-- Categories End -->


   <!-- Back To Top Start -->
   <div class="sigma_top style-5">
      <i class="far fa-angle-double-up"></i>
   </div>
               @endsection
